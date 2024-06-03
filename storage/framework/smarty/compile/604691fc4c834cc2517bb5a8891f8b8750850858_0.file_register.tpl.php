<?php
/* Smarty version 5.0.2, created on 2024-04-24 11:35:25
  from 'file:auth/register.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_66287dfd56ac04_13613733',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '604691fc4c834cc2517bb5a8891f8b8750850858' => 
    array (
      0 => 'auth/register.tpl',
      1 => 1713926167,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:header.tpl' => 1,
    'file:captcha/div.tpl' => 1,
    'file:captcha/ajax.tpl' => 1,
    'file:captcha/js.tpl' => 1,
    'file:footer.tpl' => 1,
  ),
))) {
function content_66287dfd56ac04_13613733 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/auth';
$_smarty_tpl->renderSubTemplate('file:header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<body class="border-top-wide border-primary d-flex flex-column">
<div class="page page-center">
    <div class="container-tight my-auto">
        <div class="text-center mb-4">
            <a href="#" class="navbar-brand navbar-brand-autodark">
                <img src="/images/logo_96x96.png" height="64" alt="Frelink Logo">
            </a>
        </div>
        <div class="card card-md">
            <?php if ($_smarty_tpl->getValue('public_setting')['reg_mode'] !== 'close') {?>
                <div class="card-body">
                    <h2 class="card-title text-center mb-4">注册账户</h2>
                    <div class="mb-3">
                        <input id="name" type="text" class="form-control" placeholder="昵称">
                    </div>
                    <div class="mb-3">
                        <input id="email" type="email" class="form-control" placeholder="电子邮箱">
                    </div>
                    <?php if ($_smarty_tpl->getValue('public_setting')['reg_email_verify']) {?>
                    <div class="mb-3">
                        <div class="input-group mb-2">
                            <input id="emailcode" type="text" class="form-control" placeholder="邮箱验证码">
                            <button id="send-verify-email" class="btn text-blue" type="button"
                                    hx-post="/auth/send" hx-swap="none" hx-disabled-elt="this"
                                    hx-vals='js:{ email: document.getElementById("email").value }'>
                                获取
                            </button>
                        </div>
                    </div>
                    <?php }?>
                    <div class="mb-3">
                        <div class="input-group input-group-flat">
                            <input id="password" type="password" class="form-control" placeholder="登录密码">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group input-group-flat">
                            <input id="confirm_password" type="password" class="form-control" placeholder="重复登录密码">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group input-group-flat">
                            <input id="invite_code" type="text" class="form-control"
                                   placeholder="注册邀请码<?php if ($_smarty_tpl->getValue('public_setting')['reg_mode'] === 'open') {?>（可选）<?php } else { ?>（必填）<?php }?>"
                                   value="<?php echo $_smarty_tpl->getValue('invite_code');?>
">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input id="tos" type="checkbox" class="form-check-input"/>
                            <span class="form-check-label">
                                    我已阅读并同意 <a href="/tos" tabindex="-1"> 服务条款与隐私政策 </a>
                                </span>
                        </label>
                    </div>
                    <div class="mb-3">
                        <div class="input-group mb-3">
                        <?php if ($_smarty_tpl->getValue('public_setting')['enable_reg_captcha']) {?>
                            <?php $_smarty_tpl->renderSubTemplate('file:captcha/div.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                        <?php }?>
                        </div>
                    </div>
                    <div class="form-footer">
                        <button class="btn btn-primary w-100"
                                hx-post="/auth/register" hx-swap="none" hx-vals='js:{
                                    <?php if ($_smarty_tpl->getValue('public_setting')['reg_email_verify']) {?>
                                        emailcode: document.getElementById("emailcode").value,
                                    <?php }?>
                                    <?php if ($_smarty_tpl->getValue('public_setting')['enable_reg_captcha']) {?>
                                        <?php $_smarty_tpl->renderSubTemplate('file:captcha/ajax.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                                    <?php }?>
                                    name: document.getElementById("name").value,
                                    email: document.getElementById("email").value,
                                    password: document.getElementById("password").value,
                                    confirm_password: document.getElementById("confirm_password").value,
                                    invite_code: document.getElementById("invite_code").value,
                                    tos: document.getElementById("tos").checked,
                                 }'>
                            注册新账户
                        </button>
                    </div>
                </div>
            <?php } else { ?>
                <div class="card-body">
                    <p>还没有开放注册，过两天再来看看吧</p>
                </div>
            <?php }?>
        </div>
        <div class="text-center text-secondary mt-3">
            已有账户？ <a href="/auth/login" tabindex="-1">点击登录</a>
        </div>
    </div>
</div>

<?php if ($_smarty_tpl->getValue('public_setting')['enable_reg_captcha']) {?>
    <?php $_smarty_tpl->renderSubTemplate('file:captcha/js.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}?>

<?php $_smarty_tpl->renderSubTemplate('file:footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
