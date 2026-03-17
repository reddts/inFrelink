#!/usr/bin/env bash
set -euo pipefail

ACME_BIN="/root/.acme.sh/acme.sh"
ACME_HOME="/root/.acme.sh"
CERT_DIR="/etc/XrayR/cert"
CERT_FILE="${CERT_DIR}/certificate.cert"
KEY_FILE="${CERT_DIR}/private.key"

CRON_CMD="\"${ACME_HOME}\"/acme.sh --cron --home \"${ACME_HOME}\" > /dev/null 2>&1"
CRON_LINE="0 3 * * * ${CRON_CMD}"

DOMAIN="${1:-}"

echo "=================================================="
echo "XrayR + acme.sh 证书自动化初始化脚本"
echo "=================================================="
echo "注意：本脚本使用 acme.sh 的 --standalone 模式申请证书"
echo "因此必须保证 80 端口未被占用，否则证书申请/续签会失败。"
echo "=================================================="
echo

if [[ -z "$DOMAIN" ]]; then
  read -rp "请输入域名: " DOMAIN
fi

if [[ -z "$DOMAIN" ]]; then
  echo "错误：域名不能为空"
  exit 1
fi

if [[ ! -x "$ACME_BIN" ]]; then
  echo "错误：未找到 acme.sh: $ACME_BIN"
  echo "请先安装 acme.sh"
  exit 1
fi

if ss -lntp 2>/dev/null | grep -q ':80 '; then
  echo "错误：检测到 80 端口已被占用。"
  echo "请先释放 80 端口后再运行本脚本。"
  echo
  echo "可用以下命令查看占用："
  echo "  ss -lntp | grep ':80'"
  exit 1
fi

HOST_PART="${DOMAIN%%.*}"
ACCOUNT_EMAIL="${HOST_PART}@frelink.top"

echo "域名: $DOMAIN"
echo "主机名: $HOST_PART"
echo "注册邮箱: $ACCOUNT_EMAIL"
echo "acme.sh: $ACME_BIN"
echo "证书目录: $CERT_DIR"
echo

mkdir -p "$CERT_DIR"

echo "[1/6] 设置默认证书颁发机构为 ZeroSSL ..."
"$ACME_BIN" --set-default-ca --server zerossl

echo
echo "[2/6] 注册 acme 账户 ..."
echo "使用邮箱: $ACCOUNT_EMAIL"
"$ACME_BIN" --register-account -m "$ACCOUNT_EMAIL" || true

echo
echo "[3/6] 申请证书 ..."
"$ACME_BIN" --issue -d "$DOMAIN" --standalone --keylength ec-256

echo
echo "[4/6] 安装证书到 XrayR ..."
"$ACME_BIN" --install-cert -d "$DOMAIN" \
  --ecc \
  --fullchain-file "$CERT_FILE" \
  --key-file "$KEY_FILE" \
  --reloadcmd "systemctl restart XrayR"

chmod 644 "$CERT_FILE"
chmod 600 "$KEY_FILE"

echo
echo "[5/6] 写入 cron 定时任务 ..."
TMP_CRON="$(mktemp)"

if crontab -l >/dev/null 2>&1; then
  crontab -l > "$TMP_CRON"
else
  : > "$TMP_CRON"
fi

if grep -Fq "$CRON_CMD" "$TMP_CRON"; then
  echo "已存在 acme.sh 自动续签 cron，跳过添加"
else
  echo "$CRON_LINE" >> "$TMP_CRON"
  crontab "$TMP_CRON"
  echo "已添加 cron:"
  echo "$CRON_LINE"
fi

rm -f "$TMP_CRON"

echo
echo "[6/6] 显示结果 ..."
echo "证书文件: $CERT_FILE"
echo "私钥文件: $KEY_FILE"
echo
echo "当前 cron："
crontab -l

echo
echo "初始化完成。"
echo "后续将由 acme.sh 自动执行以下流程："
echo "1. 每天 03:00 运行 acme.sh --cron"
echo "2. 自动检查证书是否需要续签"
echo "3. 自动续签证书"
echo "4. 自动写入 /etc/XrayR/cert"
echo "5. 自动执行 systemctl restart XrayR"
echo
echo "再次提醒：由于使用 --standalone，续签时也必须保证 80 端口可用。"
