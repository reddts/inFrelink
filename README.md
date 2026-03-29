<img src="public/images/logo_96x96.png" alt="logo" width="150" height="150" align="left" />

<h1>Frelink Panel</h1>

> Across the Great Wall we can reach every corner in the world

<br>
<br>

## 简介

这是一个多功能代理服务管理系统 designed for Shadowsocks(2022) / V2Ray / Trojan / TUIC protocol.

本项目是由 SSPanel UIM FORK过来的，该项目目前已经停更了，在项目的运行过程中发现一些问题，修复了一些问题，有兴趣的可以加入T群共同研究，学习用节点、魔法、科学。

## 安装

requires the following programs to be installed and run normally:

- Git
- Nginx（HTTPS is REQUIRED）
- PHP 8.2+ （OPcache+JIT is highly recommended）
- MariaDB 10.11+（Disable strict mode）
- Redis 7.2+

强烈建议用以上服务器环境，mysql安装不上，因为有些数据字段没有，网上教程关于mysql的都不用看了。

该包不包含vendor ，请compose install安装

服务端为本开源包 节点用XRARY  其他类型的节点服务正在尝试，感兴趣的折腾 不想折腾的 直接移步 <a href="https://www.frelink.top">frelink</a> 看看演示站效果或使用

init_xrayr_acme.sh 文件用于单机获取证书，如果使用 cert_auto_api 则不需要使用

## License

[MIT License](blob/dev/LICENSE)

## Changelog

### 2026-03-29

- 修复用户中心登录页在输入错误邮箱或密码时无提示的问题，改为在页面内稳定显示失败信息。
  - `resources/views/tabler/auth/login.tpl`
- 为用户中心登录页的密码输入框增加显示/隐藏密码图标。
  - `resources/views/tabler/auth/login.tpl`

### 2026-03-17

- 修复 `/mod_mu/nodes/{id}/info` 在 `custom_config` 为空、空字符串或非法 JSON 时可能触发的 500 错误。
  - `src/Controllers/WebAPI/NodeController.php`
- 修复 `/mod_mu/users` 在 Shadowsocks 2022 节点下读取空 `custom_config` 可能触发的 500 错误。
  - `src/Controllers/WebAPI/UserController.php`
- 调整 WebAPI 的 ETag 生成逻辑，`xxh64` 不可用时自动回退到 `sha256`，避免因服务器哈希算法支持不足导致 500。
  - `src/Utils/ResponseHelper.php`
- 修复 `/mod_mu/*` 请求未携带 `key` 或 `key` 为空时继续执行的问题，改为稳定返回 `401 Invalid request, empty ApiKey.`。
  - `src/Middleware/NodeToken.php`

### 2026-03-13

- 修复 `clash` 订阅在新版 Clash Pro 中 `GEOSITE` 不兼容问题，改为 `RULE-SET + rule-providers` 规则方案。
  - `config/appprofile.php`
- 修复 `rule provider Telegram error: unsupported rule type IP-ASN` 兼容问题，替换 Telegram 规则源为不含 `IP-ASN` 的 provider。
  - `config/appprofile.php`
- 修复 `Payment.php` 中 Stripe 未定义数组键告警。
  - `src/Services/Payment.php`

### 2024-04-24

- 修复 Stripe 支付流程。
  - `src/Services/Gateway/Stripe.php`
  - `resources/views/tabler/gateway/stripe.tpl`
- 调整节点检测失败提示。
  - `src/Middleware/NodeToken.php`

### 2024-04-23

- 修复支付宝当面付流程。
  - `src/Services/Gateway/AlipayF2F.php`
  - `resources/views/tabler/gateway/f2f.tpl`
