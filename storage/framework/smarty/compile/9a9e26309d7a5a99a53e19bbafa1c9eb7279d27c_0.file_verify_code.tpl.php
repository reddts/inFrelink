<?php
/* Smarty version 5.0.2, created on 2024-04-24 11:35:31
  from 'file:verify_code.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_66287e031d6cd1_56879245',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9a9e26309d7a5a99a53e19bbafa1c9eb7279d27c' => 
    array (
      0 => 'verify_code.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:header.tpl' => 1,
    'file:footer.tpl' => 1,
  ),
))) {
function content_66287e031d6cd1_56879245 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/email';
$_smarty_tpl->renderSubTemplate('file:header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<body style="background-color:#EEEEEE;">
<div style="text-align: center">
    <div border="0" cellpadding="0" cellspacing="0" width="100%"
         style="padding-top:30px;table-layout:fixed;background-color:#EEEEEE;" id="bodyTable">
        <div align="center" valign="top" style="padding-right:10px;padding-left:10px;" id="bodyCell">
            <div border="0" cellpadding="0" cellspacing="0"
                 style="background-color:#FFFFFF;max-width:600px;text-align: center" width="100%" class="wrapperTable">
                <div align="center" valign="top">
                    <div border="0" cellpadding="0" cellspacing="0" width="100%" class="logoTable">
                        <div align="center" valign="middle" style="padding-top:60px;padding-bottom:60px">
                            <h2 class="bigTitle">
                                邮箱验证
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
            <div border="0" cellpadding="0" cellspacing="0" style="max-width:600px;text-align: center" width="100%"
                 class="wrapperTable">
                <div align="center" valign="top">
                    <div border="0" cellpadding="0" cellspacing="0" style="background-color:#FFFFFF" width="100%"
                         class="oneColumn">
                        <div align="center" valign="top"
                             style="padding-bottom:60px;padding-left:20px;padding-right:20px;" class="description">
                            <p class="midText">
                                你请求的邮箱验证代码为: <b style="color:#505050"><?php echo $_smarty_tpl->getValue('code');?>
</b> <br>
                                本验证代码在 <?php echo $_smarty_tpl->getValue('expire');?>
 前有效。<br>
                                如果此验证码非你本人申请，请忽视此邮件。<br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php $_smarty_tpl->renderSubTemplate('file:footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
