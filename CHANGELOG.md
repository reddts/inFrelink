# Changelog

## 2026-03-17

- 修复 `/mod_mu/nodes/{id}/info` 在 `custom_config` 为空、空字符串或非法 JSON 时可能触发的 500 错误。
- 修复 `/mod_mu/users` 在 Shadowsocks 2022 节点下读取空 `custom_config` 可能触发的 500 错误。
- 调整 WebAPI 的 ETag 生成逻辑，`xxh64` 不可用时自动回退到 `sha256`，避免因服务器哈希算法支持不足导致 500。
- 修复 `/mod_mu/*` 请求未携带 `key` 或 `key` 为空时继续执行的问题，改为稳定返回 `401 Invalid request, empty ApiKey.`。
