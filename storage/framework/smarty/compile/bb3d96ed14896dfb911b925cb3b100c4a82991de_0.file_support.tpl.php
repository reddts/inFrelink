<?php
/* Smarty version 5.0.2, created on 2024-04-21 13:47:24
  from 'file:admin/setting/support.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624a86c021723_87457154',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bb3d96ed14896dfb911b925cb3b100c4a82991de' => 
    array (
      0 => 'admin/setting/support.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:admin/header.tpl' => 1,
    'file:admin/footer.tpl' => 1,
  ),
))) {
function content_6624a86c021723_87457154 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/admin/setting';
$_smarty_tpl->renderSubTemplate('file:admin/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">客服设置</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">设置站点的客服系统</span>
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a id="save-setting" href="#" class="btn btn-primary">
                            <i class="icon ti ti-device-floppy"></i>
                            保存
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                                <li class="nav-item">
                                    <a href="#support" class="nav-link active" data-bs-toggle="tab">网页客服</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#ticket" class="nav-link" data-bs-toggle="tab">工单</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane active show" id="support">
                                    <div class="card-body">
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">客服系统提供商</label>
                                            <div class="col">
                                                <select id="live_chat" class="col form-select"
                                                        value="<?php echo $_smarty_tpl->getValue('settings')['live_chat'];?>
">
                                                    <option value="none"
                                                            <?php if ($_smarty_tpl->getValue('settings')['live_chat'] === "none") {?>selected<?php }?>>无
                                                    </option>
                                                    <option value="crisp"
                                                            <?php if ($_smarty_tpl->getValue('settings')['live_chat'] === "crisp") {?>selected<?php }?>>Crisp
                                                    </option>
                                                    <option value="livechat"
                                                            <?php if ($_smarty_tpl->getValue('settings')['live_chat'] === "livechat") {?>selected<?php }?>>
                                                        LiveChat
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">Crisp ID</label>
                                            <div class="col">
                                                <input id="crisp_id" type="text" class="form-control"
                                                       value="<?php echo $_smarty_tpl->getValue('settings')['crisp_id'];?>
">
                                            </div>
                                        </div>
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">LiveChat License</label>
                                            <div class="col">
                                                <input id="livechat_license" type="text" class="form-control"
                                                       value="<?php echo $_smarty_tpl->getValue('settings')['livechat_license'];?>
">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="ticket">
                                    <div class="card-body">
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">启用工单系统</label>
                                            <div class="col">
                                                <select id="enable_ticket" class="col form-select"
                                                        value="<?php echo $_smarty_tpl->getValue('settings')['enable_ticket'];?>
">
                                                    <option value="0" <?php if (!$_smarty_tpl->getValue('settings')['enable_ticket']) {?>selected<?php }?>>
                                                        关闭
                                                    </option>
                                                    <option value="1" <?php if ($_smarty_tpl->getValue('settings')['enable_ticket']) {?>selected<?php }?>>
                                                        开启
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">启用工单邮件提醒</label>
                                            <div class="col">
                                                <select id="mail_ticket" class="col form-select"
                                                        value="<?php echo $_smarty_tpl->getValue('settings')['mail_ticket'];?>
">
                                                    <option value="0" <?php if (!$_smarty_tpl->getValue('settings')['mail_ticket']) {?>selected<?php }?>>
                                                        关闭
                                                    </option>
                                                    <option value="1" <?php if ($_smarty_tpl->getValue('settings')['mail_ticket']) {?>selected<?php }?>>开启
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group mb-3 row">
                                            <label class="form-label col-3 col-form-label">用戶工单配額（每月）</label>
                                            <div class="col">
                                                <input id="ticket_limit" type="text" class="form-control"
                                                       value="<?php echo $_smarty_tpl->getValue('settings')['ticket_limit'];?>
">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php echo '<script'; ?>
>
            $("#save-setting").click(function () {
                $.ajax({
                    url: '/admin/setting/support',
                    type: 'POST',
                    dataType: "json",
                    data: {
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('update_field'), 'key');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('key')->value) {
$foreach0DoElse = false;
?>
                        <?php echo $_smarty_tpl->getValue('key');?>
: $('#<?php echo $_smarty_tpl->getValue('key');?>
').val(),
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    },
                    success: function (data) {
                        if (data.ret === 1) {
                            $('#success-message').text(data.msg);
                            $('#success-dialog').modal('show');
                        } else {
                            $('#fail-message').text(data.msg);
                            $('#fail-dialog').modal('show');
                        }
                    }
                })
            });
        <?php echo '</script'; ?>
>

        <?php $_smarty_tpl->renderSubTemplate('file:admin/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
