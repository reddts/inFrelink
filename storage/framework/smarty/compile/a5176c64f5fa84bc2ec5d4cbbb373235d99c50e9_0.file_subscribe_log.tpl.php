<?php
/* Smarty version 5.0.2, created on 2024-04-21 17:17:38
  from 'file:user/subscribe_log.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624d9b2b53897_70003640',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a5176c64f5fa84bc2ec5d4cbbb373235d99c50e9' => 
    array (
      0 => 'user/subscribe_log.tpl',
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
function content_6624d9b2b53897_70003640 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">订阅记录</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">在最近 <?php echo $_smarty_tpl->getValue('subscribe_log_retention_days');?>
 天内所有的订阅记录</span>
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
                                    <th>类型</th>
                                    <th>IP</th>
                                    <th>归属</th>
                                    <th>时间</th>
                                    <th>标识</th>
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
                                        <td><?php echo $_smarty_tpl->getValue('log')->type;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->request_ip;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->location;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->request_time;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('log')->request_user_agent;?>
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
