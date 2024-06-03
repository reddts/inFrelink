<?php
/* Smarty version 5.0.2, created on 2024-04-21 17:27:10
  from 'file:user/detect/log.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624dbeeeccd33_83334439',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6564e0ea448191d03899ee850c2517cb920e13fe' => 
    array (
      0 => 'user/detect/log.tpl',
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
function content_6624dbeeeccd33_83334439 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user/detect';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">审计记录</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">系统中所有审计记录</span>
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
                                    <th>事件ID</th>
                                    <th>节点ID</th>
                                    <th>节点名称</th>
                                    <th>规则ID</th>
                                    <th>名称</th>
                                    <th>描述</th>
                                    <th>正则表达式</th>
                                    <th>类型</th>
                                    <th>时间</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('logs'), 'log');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('log')->value) {
$foreach0DoElse = false;
?>
                                    <tr>
                                        <td>#<?php echo $_smarty_tpl->getValue('log')->id;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->node_id;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->node_name;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->list_id;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->rule->name;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->rule->text;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->rule->regex;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->rule->type;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->datetime;?>
</td>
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
