<?php
/* Smarty version 5.0.2, created on 2024-04-21 13:33:03
  from 'file:index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624a50f940163_73123416',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fe53020823c22dd76dfae4217bf2c28b579e9c8f' => 
    array (
      0 => 'index.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6624a50f940163_73123416 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler';
?><!DOCTYPE HTML>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <title><?php echo $_smarty_tpl->getValue('config')['appName'];?>
</title>
    <?php if ($_smarty_tpl->getValue('user')->isLogin) {?>
        <?php echo '<script'; ?>
>
            window.location.href = "/user"
        <?php echo '</script'; ?>
>
    <?php } else { ?>
        <?php echo '<script'; ?>
>
            window.location.href = "/auth/login"
        <?php echo '</script'; ?>
>
    <?php }?>
</head>
</html>
<?php }
}
