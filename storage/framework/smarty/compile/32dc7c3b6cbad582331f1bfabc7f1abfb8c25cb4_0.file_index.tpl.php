<?php
/* Smarty version 5.0.2, created on 2024-04-21 17:27:08
  from 'file:user/detect/index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624dbecdbee15_47502375',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '32dc7c3b6cbad582331f1bfabc7f1abfb8c25cb4' => 
    array (
      0 => 'user/detect/index.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:user/header.tpl' => 1,
    'file:user/footer.tpl' => 1,
  ),
))) {
function content_6624dbecdbee15_47502375 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user/detect';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<!-- 审计规则是用来防止 DMCA 和邮件 Spam，不是用来给用户建墙用的，不要以为你在中国开机场同时把“违法网站”墙了，被抓了能少判哪怕一天的刑期 -->
<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">审计规则</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">目前站点中所使用的审计规则</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>名称</th>
                                    <th>描述</th>
                                    <th>正则表达式</th>
                                    <th>类型</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rules'), 'rule');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('rule')->value) {
$foreach0DoElse = false;
?>
                                    <tr>
                                        <td>#<?php echo $_smarty_tpl->getValue('rule')->id;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('rule')->name;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('rule')->text;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('rule')->regex;?>
</td>
                                        <?php if ($_smarty_tpl->getValue('rule')->type === 1) {?>
                                            <td>数据包明文匹配</td>
                                        <?php }?>
                                        <?php if ($_smarty_tpl->getValue('rule')->type === 2) {?>
                                            <td>数据包 hex 匹配</td>
                                        <?php }?>
                                    </tr>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $_smarty_tpl->renderSubTemplate('file:user/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
