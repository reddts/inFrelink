<?php
/* Smarty version 5.0.2, created on 2024-04-24 10:41:46
  from 'file:user/header.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6628716a4bbc04_81500969',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '69b07afd76fb985ecf9b0073f7a2d23798d0d81b' => 
    array (
      0 => 'user/header.tpl',
      1 => 1713926083,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6628716a4bbc04_81500969 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user';
?><!doctype html>
<html lang="zh">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="referrer" content="never">
    <title><?php echo $_smarty_tpl->getValue('config')['appName'];?>
</title>
    <!-- CSS files -->
    <link href="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet"/>
    <!-- JS files -->
    <?php echo '<script'; ?>
 src="/assets/js/fuck.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/qrcode_js@latest/qrcode.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/clipboard@latest/dist/clipboard.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/htmx.org@latest/dist/htmx.min.js"><?php echo '</script'; ?>
>
    <style>
        .home-subtitle {
            font-size: 14px;
        }

        .home-title {
            font-size: 36px;
        }
    </style>
</head>

<?php if ($_smarty_tpl->getValue('user')->is_dark_mode) {?>
<body data-bs-theme="dark">
<?php } else { ?>
<body>
<?php }?>
<div class="page">
    <header class="navbar navbar-expand-md navbar-overlap d-print-none" data-bs-theme="dark">
        <div class="container-xl" style="background-image: none;">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                <img src="/images/logo_48x48.png" height="32" alt="Frelink Logo"
                     class="navbar-brand-image" style="filter: none;">
            </h1>
            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                       aria-label="Open user menu">
                            <span class="avatar avatar-sm"
                                  style="background-image: url(<?php echo $_smarty_tpl->getValue('user')->dice_bear;?>
)"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div><?php echo $_smarty_tpl->getValue('user')->email;?>
</div>
                            <div class="mt-1 small text-secondary"><?php echo $_smarty_tpl->getValue('user')->user_name;?>
</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <?php if ($_smarty_tpl->getValue('user')->is_dark_mode) {?>
                            <a class="dropdown-item" hx-post="/user/switch_theme_mode" hx-swap="none">
                                浅色模式
                            </a>
                        <?php } else { ?>
                            <a class="dropdown-item" hx-post="/user/switch_theme_mode" hx-swap="none">
                                深色模式
                            </a>
                        <?php }?>
                        <a href="/user/logout" class="dropdown-item">登出</a>
                    </div>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="/user">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-home icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        主页
                                    </span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown"
                               data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-user icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        我的
                                    </span>
                            </a>
                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item" href="/user/profile">
                                            <i class="ti ti-info-square"></i>&nbsp;
                                            账户
                                        </a>
                                        <a class="dropdown-item" href="/user/edit">
                                            <i class="ti ti-edit"></i>&nbsp;
                                            资料
                                        </a>
                                        <?php if ($_smarty_tpl->getValue('public_setting')['subscribe_log']) {?>
                                            <a class="dropdown-item" href="/user/subscribe">
                                                <i class="ti ti-rss"></i>&nbsp;
                                                订阅日志
                                            </a>
                                        <?php }?>
                                        <a class="dropdown-item" href="/user/invite">
                                            <i class="ti ti-friends"></i>&nbsp;
                                            邀请
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-extra" data-bs-toggle="dropdown"
                               data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-brand-telegram icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        使用
                                    </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/user/server">
                                    <i class="ti ti-server"></i>&nbsp;
                                    节点
                                </a>
                                <a class="dropdown-item" href="/user/rate">
                                    <i class="ti ti-chart-bar"></i>&nbsp;
                                    流量倍率
                                </a>
                                <?php if ($_smarty_tpl->getValue('public_setting')['traffic_log']) {?>
                                    <a class="dropdown-item" href="/user/traffic">
                                        <i class="ti ti-traffic-lights"></i>&nbsp;
                                        流量日志
                                    </a>
                                <?php }?>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-extra" data-bs-toggle="dropdown"
                               data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-dots-circle-horizontal icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        支援
                                    </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/user/announcement">
                                    <i class="ti ti-speakerphone"></i>&nbsp;
                                    公告
                                </a>
                                <?php if ($_smarty_tpl->getValue('public_setting')['enable_ticket']) {?>
                                    <a class="dropdown-item" href="/user/ticket">
                                        <i class="ti ti-ticket"></i>&nbsp;
                                        工单
                                    </a>
                                <?php }?>
                                <?php if ($_smarty_tpl->getValue('public_setting')['display_docs'] && (!$_smarty_tpl->getValue('public_setting')['display_docs_only_for_paid_user'] || $_smarty_tpl->getValue('user')->class !== 0)) {?>
                                    <a class="dropdown-item" href="/user/docs">
                                        <i class="ti ti-notes"></i>&nbsp;
                                        文档
                                    </a>
                                <?php }?>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-extra" data-bs-toggle="dropdown"
                               data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-shield-check icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        审计
                                    </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/user/detect">
                                    <i class="ti ti-barrier-block"></i>&nbsp;
                                    规则
                                </a>
                                <?php if ($_smarty_tpl->getValue('public_setting')['display_detect_log']) {?>
                                    <a class="dropdown-item" href="/user/detect/log">
                                        <i class="ti ti-notes"></i>&nbsp;
                                        日志
                                    </a>
                                <?php }?>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-layout" data-bs-toggle="dropdown"
                               data-bs-auto-close="outside" role="button" aria-expanded="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-building-store icon"></i>
                                    </span>
                                <span class="nav-link-title">
                                        商店
                                    </span>
                            </a>
                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item" href="/user/product">
                                            <i class="ti ti-list"></i>&nbsp;
                                            商品
                                        </a>
                                        <a class="dropdown-item" href="/user/order">
                                            <i class="ti ti-file-invoice"></i>&nbsp;
                                            订单
                                        </a>
                                        <a class="dropdown-item" href="/user/invoice">
                                            <i class="ti ti-file-dollar"></i>&nbsp;
                                            账单
                                        </a>
                                        <a class="dropdown-item" href="/user/money">
                                            <i class="ti ti-home-dollar"></i>&nbsp;
                                            余额
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <?php if ($_smarty_tpl->getValue('user')->is_admin) {?>
                            <li class="nav-item">
                                <a class="nav-link" href="/admin">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <i class="ti ti-settings icon"></i>
                                    </span>
                                    <span class="nav-link-title">
                                        站点管理
                                    </span>
                                </a>
                            </li>
                        <?php }?>
                    </ul>
                </div>
            </div>
        </div>
    </header>
<?php }
}
