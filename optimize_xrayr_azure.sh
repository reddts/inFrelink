#!/usr/bin/env bash
set -euo pipefail

# =========================================================
# Azure VM + Ubuntu 24.04 + XrayR relay node optimizer
# =========================================================

XRAYR_SERVICE="${XRAYR_SERVICE:-xrayr}"
SET_PUBLIC_DNS="${SET_PUBLIC_DNS:-true}"     # true / false
PUBLIC_DNS_1="${PUBLIC_DNS_1:-1.1.1.1}"
PUBLIC_DNS_2="${PUBLIC_DNS_2:-8.8.8.8}"
FALLBACK_DNS_1="${FALLBACK_DNS_1:-9.9.9.9}"
FALLBACK_DNS_2="${FALLBACK_DNS_2:-1.0.0.1}"

LIMIT_NOFILE="${LIMIT_NOFILE:-1048576}"
LIMIT_NPROC="${LIMIT_NPROC:-1048576}"
NF_CONNTRACK_MAX="${NF_CONNTRACK_MAX:-1048576}"

BACKUP_DIR="/root/xrayr_azure_opt_backup_$(date +%F_%H%M%S)"
SYSCTL_FILE="/etc/sysctl.d/99-xrayr-azure-opt.conf"
LIMITS_FILE="/etc/security/limits.d/99-xrayr.conf"
SYSTEMD_GLOBAL_DIR="/etc/systemd/system.conf.d"
SYSTEMD_GLOBAL_FILE="${SYSTEMD_GLOBAL_DIR}/99-xrayr-limits.conf"
JOURNALD_DIR="/etc/systemd/journald.conf.d"
JOURNALD_FILE="${JOURNALD_DIR}/99-xrayr.conf"
RESOLVED_DIR="/etc/systemd/resolved.conf.d"
RESOLVED_FILE="${RESOLVED_DIR}/99-xrayr.conf"
SERVICE_OVERRIDE_DIR="/etc/systemd/system/${XRAYR_SERVICE}.service.d"
SERVICE_OVERRIDE_FILE="${SERVICE_OVERRIDE_DIR}/override.conf"

GREEN="\033[1;32m"
YELLOW="\033[1;33m"
RED="\033[1;31m"
NC="\033[0m"

log()  { echo -e "${GREEN}[INFO]${NC} $*"; }
warn() { echo -e "${YELLOW}[WARN]${NC} $*"; }
err()  { echo -e "${RED}[ERR ]${NC} $*" >&2; }

require_root() {
  if [[ "${EUID}" -ne 0 ]]; then
    err "请用 root 或 sudo 执行。"
    exit 1
  fi
}

detect_nic() {
  local nic=""
  nic="$(ip route get 1.1.1.1 2>/dev/null | awk '/dev/ {for(i=1;i<=NF;i++) if ($i=="dev") {print $(i+1); exit}}')"
  if [[ -z "${nic}" ]]; then
    nic="$(ls /sys/class/net | grep -E '^(eth0|ens5|enp|eth)' | head -n1 || true)"
  fi
  echo "${nic:-eth0}"
}

backup_files() {
  mkdir -p "${BACKUP_DIR}"
  log "备份关键配置到 ${BACKUP_DIR}"

  for f in \
    /etc/sysctl.conf \
    /etc/security/limits.conf \
    /etc/systemd/system.conf \
    /etc/systemd/user.conf \
    /etc/systemd/journald.conf \
    /etc/systemd/resolved.conf \
    /etc/sysctl.d \
    /etc/security/limits.d \
    /etc/systemd/system.conf.d \
    /etc/systemd/journald.conf.d \
    /etc/systemd/resolved.conf.d \
    "/etc/systemd/system/${XRAYR_SERVICE}.service.d"
  do
    if [[ -e "$f" ]]; then
      cp -a "$f" "${BACKUP_DIR}/" 2>/dev/null || true
    fi
  done
}

install_packages() {
  log "安装基础工具包"
  export DEBIAN_FRONTEND=noninteractive
  apt-get update -y
  apt-get install -y \
    ethtool \
    irqbalance \
    curl \
    jq \
    htop \
    sysstat \
    mtr-tiny \
    iptables \
    iproute2 \
    net-tools \
    procps \
    dnsutils \
    ca-certificates
}

write_sysctl() {
  log "写入 sysctl 优化: ${SYSCTL_FILE}"
  cat > "${SYSCTL_FILE}" <<EOF
# =========================================================
# XrayR relay optimization for Azure VM
# =========================================================

# Queue / congestion control
net.core.default_qdisc=fq
net.ipv4.tcp_congestion_control=bbr

# Backlog / queue
net.core.somaxconn=65535
net.core.netdev_max_backlog=32768
net.ipv4.tcp_max_syn_backlog=262144

# Socket buffer
net.core.rmem_default=262144
net.core.wmem_default=262144
net.core.rmem_max=67108864
net.core.wmem_max=67108864
net.ipv4.tcp_rmem=4096 262144 67108864
net.ipv4.tcp_wmem=4096 262144 67108864
net.ipv4.udp_rmem_min=8192
net.ipv4.udp_wmem_min=8192

# Local port range
net.ipv4.ip_local_port_range=10240 65535

# Keepalive
net.ipv4.tcp_keepalive_time=600
net.ipv4.tcp_keepalive_intvl=30
net.ipv4.tcp_keepalive_probes=5

# TIME_WAIT / FIN
net.ipv4.tcp_fin_timeout=15
net.ipv4.tcp_tw_reuse=1

# MTU probing
net.ipv4.tcp_mtu_probing=1

# Conntrack
net.netfilter.nf_conntrack_max=${NF_CONNTRACK_MAX}
net.netfilter.nf_conntrack_tcp_timeout_established=1200
net.netfilter.nf_conntrack_tcp_timeout_time_wait=30
net.netfilter.nf_conntrack_tcp_timeout_close_wait=30
net.netfilter.nf_conntrack_tcp_timeout_fin_wait=30

# Basic hardening
net.ipv4.conf.all.accept_redirects=0
net.ipv4.conf.default.accept_redirects=0
net.ipv4.conf.all.send_redirects=0
net.ipv4.conf.default.send_redirects=0
net.ipv4.conf.all.accept_source_route=0
net.ipv4.conf.default.accept_source_route=0
EOF

  sysctl --system >/dev/null
}

write_limits() {
  log "写入 limits: ${LIMITS_FILE}"
  cat > "${LIMITS_FILE}" <<EOF
* soft nofile ${LIMIT_NOFILE}
* hard nofile ${LIMIT_NOFILE}
* soft nproc  ${LIMIT_NPROC}
* hard nproc  ${LIMIT_NPROC}
root soft nofile ${LIMIT_NOFILE}
root hard nofile ${LIMIT_NOFILE}
root soft nproc  ${LIMIT_NPROC}
root hard nproc  ${LIMIT_NPROC}
EOF

  mkdir -p "${SYSTEMD_GLOBAL_DIR}"
  log "写入 systemd 全局限制: ${SYSTEMD_GLOBAL_FILE}"
  cat > "${SYSTEMD_GLOBAL_FILE}" <<EOF
[Manager]
DefaultLimitNOFILE=${LIMIT_NOFILE}
DefaultLimitNPROC=${LIMIT_NPROC}
EOF
}

write_service_override() {
  mkdir -p "${SERVICE_OVERRIDE_DIR}"
  log "写入 ${XRAYR_SERVICE} 的 systemd override: ${SERVICE_OVERRIDE_FILE}"
  cat > "${SERVICE_OVERRIDE_FILE}" <<EOF
[Service]
LimitNOFILE=${LIMIT_NOFILE}
LimitNPROC=${LIMIT_NPROC}
Restart=always
RestartSec=3
EOF
}

write_journald() {
  mkdir -p "${JOURNALD_DIR}"
  log "写入 journald 限制: ${JOURNALD_FILE}"
  cat > "${JOURNALD_FILE}" <<EOF
[Journal]
SystemMaxUse=200M
SystemKeepFree=200M
MaxFileSec=7day
RuntimeMaxUse=100M
EOF
}

write_resolved() {
  if [[ "${SET_PUBLIC_DNS}" != "true" ]]; then
    warn "跳过公共 DNS 写入（SET_PUBLIC_DNS=${SET_PUBLIC_DNS}）"
    return
  fi

  mkdir -p "${RESOLVED_DIR}"
  log "写入 systemd-resolved DNS: ${RESOLVED_FILE}"
  cat > "${RESOLVED_FILE}" <<EOF
[Resolve]
DNS=${PUBLIC_DNS_1} ${PUBLIC_DNS_2}
FallbackDNS=${FALLBACK_DNS_1} ${FALLBACK_DNS_2}
DNSStubListener=yes
EOF
}

ensure_mtu_1500() {
  local nic
  nic="$(detect_nic)"
  log "将 ${nic} 设为 MTU 1500"
  ip link set dev "${nic}" mtu 1500 || true

  mkdir -p /etc/systemd/network
  cat > /etc/systemd/network/10-${nic}-mtu.link <<EOF
[Match]
OriginalName=${nic}

[Link]
MTUBytes=1500
EOF
}

enable_services() {
  log "启用 irqbalance"
  systemctl enable --now irqbalance

  log "重载 systemd"
  systemctl daemon-reexec
  systemctl daemon-reload

  log "重启 journald"
  systemctl restart systemd-journald

  if systemctl list-unit-files | grep -q '^systemd-resolved.service'; then
    log "重启 systemd-resolved"
    systemctl enable --now systemd-resolved
    systemctl restart systemd-resolved
  fi

  if systemctl list-unit-files | grep -q "^${XRAYR_SERVICE}.service"; then
    log "重启 ${XRAYR_SERVICE}"
    systemctl enable "${XRAYR_SERVICE}" >/dev/null 2>&1 || true
    systemctl restart "${XRAYR_SERVICE}"
  else
    warn "未发现 ${XRAYR_SERVICE}.service，已跳过服务重启。"
  fi
}

show_summary() {
  local nic
  nic="$(detect_nic)"

  echo
  echo "========================================================="
  echo "Optimization summary"
  echo "========================================================="
  echo "Backup dir           : ${BACKUP_DIR}"
  echo "NIC                  : ${nic}"
  echo "XrayR service        : ${XRAYR_SERVICE}"
  echo "SET_PUBLIC_DNS       : ${SET_PUBLIC_DNS}"
  echo

  echo "===== Azure metadata ====="
  curl -s -H Metadata:true \
    "http://169.254.169.254/metadata/instance?api-version=2021-02-01" | jq '.compute.vmSize,.network.interface[0].ipv4.ipAddress[0].privateIpAddress' 2>/dev/null || true
  echo

  echo "===== NIC driver ====="
  ethtool -i "${nic}" 2>/dev/null || true
  echo

  echo "===== Kernel params ====="
  sysctl net.ipv4.tcp_congestion_control || true
  sysctl net.core.default_qdisc || true
  sysctl net.core.somaxconn || true
  sysctl net.core.netdev_max_backlog || true
  sysctl net.ipv4.tcp_max_syn_backlog || true
  sysctl net.netfilter.nf_conntrack_max || true
  sysctl net.ipv4.ip_local_port_range || true
  echo

  echo "===== Limits ====="
  echo "Current shell nofile: $(ulimit -n)"
  systemctl show "${XRAYR_SERVICE}" 2>/dev/null | grep -E 'LimitNOFILE|LimitNPROC' || true
  echo

  echo "===== MTU ====="
  ip link show "${nic}" || true
  echo

  echo "===== XrayR status ====="
  systemctl status "${XRAYR_SERVICE}" --no-pager 2>/dev/null || true
  echo

  echo "===== Socket summary ====="
  ss -s || true
  echo

  echo "===== DNS status ====="
  resolvectl status 2>/dev/null | sed -n '1,80p' || true
  echo

  echo "完成。建议现在执行一次重启，确保 limits 与内核状态完全稳定。"
  echo "重启命令: reboot"
}

main() {
  require_root
  backup_files
  install_packages
  write_sysctl
  write_limits
  write_service_override
  write_journald
  write_resolved
  ensure_mtu_1500
  enable_services
  show_summary
}

main "$@"