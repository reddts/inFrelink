<?php
/* Smarty version 5.0.2, created on 2024-04-21 13:33:03
  from 'file:header.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624a50fe1ec86_75257145',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '85b1128e33e60599eee93db9538c08481809ed08' => 
    array (
      0 => 'header.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6624a50fe1ec86_75257145 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler';
?><!doctype html>
<html lang="zh">

<head>
    <meta charset="utf-8"/>
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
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
/npm/htmx.org@latest/dist/htmx.min.js"><?php echo '</script'; ?>
>
</head>
<?php }
}
