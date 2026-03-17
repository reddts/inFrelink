#!/usr/bin/env bash
set -euo pipefail

XRAYR_SERVICE="${XRAYR_SERVICE:-XrayR}"
LIMIT_NOFILE="${LIMIT_NOFILE:-1048576}"
LIMIT_NPROC="${LIMIT_NPROC:-1048576}"
NF_CONNTRACK_MAX="${NF_CONNTRACK_MAX:-1048576}"
SWAP_SIZE_MB="${SWAP_SIZE_MB:-1024}"
ENABLE_SWAP="${ENABLE_SWAP:-true}"
DISABLE_UNUSED_SERVICES="${DISABLE_UNUSED_SERVICES:-true}"
DISABLE_APT_TIMERS="${DISABLE_APT_TIMERS:-false}"
ENABLE_ECN="${ENABLE_ECN:-0}"
SET_TXQUEUELEN="${SET_TXQUEUELEN:-10000}"
NIC_RING_RX="${NIC_RING_RX:-4096}"
NIC_RING_TX="${NIC_RING_TX:-4096}"

BACKUP_DIR="/root/xrayr_opt_backup_$(date +%F_%H%M%S)"
SYSCTL_FILE="/etc/sysctl.d/99-xrayr-relay.conf"
LIMITS_FILE="/etc/security/limits.d/99-xrayr.conf"
SYSTEMD_GLOBAL_DIR="/etc/systemd/system.conf.d"
SYSTEMD_GLOBAL_FILE="${SYSTEMD_GLOBAL_DIR}/99-xrayr-limits.conf"
SERVICE_OVERRIDE_DIR="/etc/systemd/system/${XRAYR_SERVICE}.service.d"
SERVICE_OVERRIDE_FILE="${SERVICE_OVERRIDE_DIR}/override.conf"
JOURNALD_FILE="/etc/systemd/journald.conf.d/99-xrayr.conf"
SWAPFILE="/swapfile"

log() {
  printf '[INFO] %s\n' "$*"
}

warn() {
  printf '[WARN] %s\n' "$*" >&2
}

detect_nic() {
  local nic=""
  nic="$(ip route get 1.1.1.1 2>/dev/null | awk '/dev/ {for (i=1;i<=NF;i++) if ($i=="dev") {print $(i+1); exit}}')"
  if [[ -z "${nic}" ]]; then
    nic="$(ls /sys/class/net 2>/dev/null | grep -E '^(ens|enp|eth)' | head -n1 || true)"
  fi
  printf '%s\n' "${nic:-eth0}"
}

detect_xrayr_service() {
  local candidate
  for candidate in "${XRAYR_SERVICE}" XrayR xrayr; do
    if systemctl list-unit-files "${candidate}.service" --no-legend >/dev/null 2>&1; then
      XRAYR_SERVICE="${candidate}"
      return 0
    fi
  done
  return 1
}

require_root() {
  if [[ "${EUID}" -ne 0 ]]; then
    printf '[ERR ] run with root or sudo\n' >&2
    exit 1
  fi
}

backup_files() {
  mkdir -p "${BACKUP_DIR}"
  log "backup -> ${BACKUP_DIR}"

  for f in \
    /etc/sysctl.d \
    /etc/security/limits.d \
    /etc/systemd/system.conf.d \
    /etc/systemd/journald.conf.d \
    "/etc/systemd/system/${XRAYR_SERVICE}.service.d" \
    /etc/fstab
  do
    if [[ -e "${f}" ]]; then
      cp -a "${f}" "${BACKUP_DIR}/" 2>/dev/null || true
    fi
  done
}

install_packages() {
  export DEBIAN_FRONTEND=noninteractive
  log "install base packages"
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
  log "write ${SYSCTL_FILE}"
  mkdir -p /etc/sysctl.d
  cat > "${SYSCTL_FILE}" <<EOF
net.core.default_qdisc=fq
net.ipv4.tcp_congestion_control=bbr
net.core.somaxconn=65535
net.core.netdev_max_backlog=32768
net.ipv4.tcp_max_syn_backlog=262144
net.core.rmem_default=262144
net.core.wmem_default=262144
net.core.rmem_max=67108864
net.core.wmem_max=67108864
net.ipv4.tcp_rmem=4096 262144 67108864
net.ipv4.tcp_wmem=4096 262144 67108864
net.ipv4.udp_rmem_min=8192
net.ipv4.udp_wmem_min=8192
net.ipv4.ip_local_port_range=10240 65535
net.ipv4.tcp_keepalive_time=600
net.ipv4.tcp_keepalive_intvl=30
net.ipv4.tcp_keepalive_probes=5
net.ipv4.tcp_fin_timeout=15
net.ipv4.tcp_tw_reuse=1
net.ipv4.tcp_mtu_probing=1
net.ipv4.tcp_fastopen=3
net.ipv4.tcp_slow_start_after_idle=0
net.ipv4.tcp_ecn=${ENABLE_ECN}
net.ipv4.tcp_syncookies=1
net.ipv4.conf.all.accept_redirects=0
net.ipv4.conf.default.accept_redirects=0
net.ipv4.conf.all.send_redirects=0
net.ipv4.conf.default.send_redirects=0
net.ipv4.conf.all.accept_source_route=0
net.ipv4.conf.default.accept_source_route=0
net.netfilter.nf_conntrack_max=${NF_CONNTRACK_MAX}
net.netfilter.nf_conntrack_tcp_timeout_established=1200
net.netfilter.nf_conntrack_tcp_timeout_time_wait=30
net.netfilter.nf_conntrack_tcp_timeout_close_wait=30
net.netfilter.nf_conntrack_tcp_timeout_fin_wait=30
net.netfilter.nf_conntrack_tcp_be_liberal=1
vm.swappiness=10
vm.vfs_cache_pressure=50
EOF

  sysctl --load "${SYSCTL_FILE}" >/dev/null
}

write_limits() {
  log "write ${LIMITS_FILE}"
  mkdir -p /etc/security/limits.d
  cat > "${LIMITS_FILE}" <<EOF
* soft nofile ${LIMIT_NOFILE}
* hard nofile ${LIMIT_NOFILE}
* soft nproc ${LIMIT_NPROC}
* hard nproc ${LIMIT_NPROC}
root soft nofile ${LIMIT_NOFILE}
root hard nofile ${LIMIT_NOFILE}
root soft nproc ${LIMIT_NPROC}
root hard nproc ${LIMIT_NPROC}
EOF

  mkdir -p "${SYSTEMD_GLOBAL_DIR}"
  log "write ${SYSTEMD_GLOBAL_FILE}"
  cat > "${SYSTEMD_GLOBAL_FILE}" <<EOF
[Manager]
DefaultLimitNOFILE=${LIMIT_NOFILE}
DefaultLimitNPROC=${LIMIT_NPROC}
EOF
}

write_service_override() {
  mkdir -p "${SERVICE_OVERRIDE_DIR}"
  log "write ${SERVICE_OVERRIDE_FILE}"
  cat > "${SERVICE_OVERRIDE_FILE}" <<EOF
[Service]
LimitNOFILE=${LIMIT_NOFILE}
LimitNPROC=${LIMIT_NPROC}
TasksMax=infinity
Restart=always
RestartSec=3
EOF
}

write_journald() {
  mkdir -p "$(dirname "${JOURNALD_FILE}")"
  log "write ${JOURNALD_FILE}"
  cat > "${JOURNALD_FILE}" <<EOF
[Journal]
SystemMaxUse=200M
SystemKeepFree=200M
RuntimeMaxUse=100M
MaxFileSec=7day
EOF
}

ensure_swap() {
  if [[ "${ENABLE_SWAP}" != "true" ]]; then
    warn "skip swap"
    return
  fi

  if swapon --show | grep -q "^${SWAPFILE} "; then
    log "swap already enabled"
  else
    log "create ${SWAP_SIZE_MB}M swap"
    if [[ ! -f "${SWAPFILE}" ]]; then
      fallocate -l "${SWAP_SIZE_MB}M" "${SWAPFILE}" || dd if=/dev/zero of="${SWAPFILE}" bs=1M count="${SWAP_SIZE_MB}" status=none
      chmod 600 "${SWAPFILE}"
      mkswap "${SWAPFILE}" >/dev/null
    fi
    swapon "${SWAPFILE}"
  fi

  if ! grep -q "^${SWAPFILE} " /etc/fstab; then
    echo "${SWAPFILE} none swap sw 0 0" >> /etc/fstab
  fi
}

tune_nic() {
  local nic queues mask cpu_count
  nic="$(detect_nic)"
  log "tune nic ${nic}"

  ip link set dev "${nic}" txqueuelen "${SET_TXQUEUELEN}" 2>/dev/null || true
  ethtool -G "${nic}" rx "${NIC_RING_RX}" tx "${NIC_RING_TX}" >/dev/null 2>&1 || true
  ethtool -K "${nic}" tso on gso on gro on rx on tx on >/dev/null 2>&1 || true

  cpu_count="$(nproc 2>/dev/null || echo 1)"
  mask="$(printf '%x' $(( (1 << (cpu_count > 16 ? 16 : cpu_count)) - 1 )))"
  for queues in /sys/class/net/"${nic}"/queues/rx-*; do
    [[ -e "${queues}/rps_cpus" ]] || continue
    echo "${mask}" > "${queues}/rps_cpus" 2>/dev/null || true
    echo 32768 > "${queues}/rps_flow_cnt" 2>/dev/null || true
  done
  if [[ -w /proc/sys/net/core/rps_sock_flow_entries ]]; then
    echo 65536 > /proc/sys/net/core/rps_sock_flow_entries || true
  fi
}

disable_unused_services() {
  if [[ "${DISABLE_UNUSED_SERVICES}" != "true" ]]; then
    warn "skip service cleanup"
    return
  fi

  for unit in \
    packagekit.service \
    multipathd.service \
    multipathd.socket \
    networkd-dispatcher.service \
    open-iscsi.service \
    iscsid.service \
    iscsid.socket \
    pollinate.service \
    lvm2-monitor.service \
    ua-reboot-cmds.service \
    ubuntu-advantage.service \
    open-vm-tools.service \
    vgauth.service
  do
    if systemctl list-unit-files "${unit}" --no-legend >/dev/null 2>&1; then
      log "disable ${unit}"
      systemctl disable --now "${unit}" >/dev/null 2>&1 || true
    fi
  done

  for unit in \
    ModemManager.service \
    apport.service \
    apport-autoreport.path \
    apport-forward.socket \
    whoopsie.service \
    motd-news.timer \
    update-notifier-download.timer \
    update-notifier-motd.timer \
    fwupd-refresh.timer \
    motd-news.service \
    man-db.timer \
    e2scrub_all.timer \
    fstrim.timer
  do
    if systemctl list-unit-files "${unit}" --no-legend >/dev/null 2>&1; then
      log "disable ${unit}"
      systemctl disable --now "${unit}" >/dev/null 2>&1 || true
    fi
  done

  if [[ "${DISABLE_APT_TIMERS}" == "true" ]]; then
    for unit in apt-daily.timer apt-daily-upgrade.timer unattended-upgrades.service; do
      if systemctl list-unit-files "${unit}" --no-legend >/dev/null 2>&1; then
        log "disable ${unit}"
        systemctl disable --now "${unit}" >/dev/null 2>&1 || true
      fi
    done
  fi
}

reload_services() {
  log "enable irqbalance"
  systemctl enable --now irqbalance >/dev/null 2>&1 || true

  log "reload systemd"
  systemctl daemon-reexec
  systemctl daemon-reload

  log "restart journald"
  systemctl restart systemd-journald

  if detect_xrayr_service; then
    log "restart ${XRAYR_SERVICE}"
    systemctl enable "${XRAYR_SERVICE}" >/dev/null 2>&1 || true
    systemctl restart "${XRAYR_SERVICE}"
  else
    warn "${XRAYR_SERVICE}.service not found"
  fi
}

show_summary() {
  local nic
  nic="$(detect_nic)"
  echo
  echo "================ summary ================"
  echo "backup dir: ${BACKUP_DIR}"
  echo "nic: ${nic}"
  echo "xrayr service: ${XRAYR_SERVICE}"
  echo
  echo "===== aws metadata ====="
  curl -fsS http://169.254.169.254/latest/meta-data/instance-id 2>/dev/null || true
  echo
  curl -fsS http://169.254.169.254/latest/meta-data/instance-type 2>/dev/null || true
  echo
  curl -fsS http://169.254.169.254/latest/meta-data/local-ipv4 2>/dev/null || true
  echo
  echo
  echo "===== kernel ====="
  sysctl net.ipv4.tcp_congestion_control || true
  sysctl net.core.default_qdisc || true
  sysctl net.core.somaxconn || true
  sysctl net.core.netdev_max_backlog || true
  sysctl net.ipv4.tcp_max_syn_backlog || true
  sysctl net.ipv4.ip_local_port_range || true
  sysctl net.ipv4.tcp_mtu_probing || true
  sysctl net.ipv4.tcp_ecn || true
  sysctl net.netfilter.nf_conntrack_max || true
  sysctl vm.swappiness || true
  echo
  echo "===== nic ====="
  ethtool -i "${nic}" 2>/dev/null || true
  ethtool -g "${nic}" 2>/dev/null || true
  ip -br link show "${nic}" || true
  echo
  echo "===== socket ====="
  ss -s || true
  echo
  echo "===== xrayr ====="
  systemctl is-active "${XRAYR_SERVICE}" || true
  echo
  swapon --show || true
  echo
  echo "===== disabled units ====="
  systemctl is-enabled \
    packagekit.service \
    multipathd.service \
    networkd-dispatcher.service \
    open-iscsi.service \
    lvm2-monitor.service \
    ubuntu-advantage.service 2>/dev/null || true
  echo
  echo "AWS internal DNS is preserved by default."
  echo "Reboot is recommended after applying this script."
}

main() {
  require_root
  detect_xrayr_service || true
  backup_files
  install_packages
  write_sysctl
  write_limits
  write_service_override
  write_journald
  ensure_swap
  tune_nic
  disable_unused_services
  reload_services
  show_summary
}

main "$@"
