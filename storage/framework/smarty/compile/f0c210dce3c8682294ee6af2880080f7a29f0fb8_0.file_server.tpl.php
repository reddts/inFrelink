<?php
/* Smarty version 5.0.2, created on 2024-04-21 14:32:32
  from 'file:user/server.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624b300db03a6_96675960',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f0c210dce3c8682294ee6af2880080f7a29f0fb8' => 
    array (
      0 => 'user/server.tpl',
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
function content_6624b300db03a6_96675960 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user';
$_smarty_tpl->renderSubTemplate("file:user/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">节点列表</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">查看节点在线情况</span>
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
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="row row-deck row-cards">
                                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('servers'), 'server');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('server')->value) {
$foreach0DoElse = false;
?>
                                        <div class="col-lg-4 col-md-6 col-sm-12">
                                            <div class="card">
                                                <?php if ($_smarty_tpl->getValue('server')['class'] === 0) {?>
                                                    <div class="ribbon bg-blue">免费</div>
                                                <?php } else { ?>
                                                    <div class="ribbon bg-blue">LV. <?php echo $_smarty_tpl->getValue('server')['class'];?>
</div>
                                                <?php }?>
                                                <div class="card-body">
                                                    <div class="row g-3 align-items-center">
                                                        <div class="col-auto">
                                                            <span class="status-indicator status-<?php echo $_smarty_tpl->getValue('server')['color'];?>

                                                                 status-indicator-animated">
                                                                <span class="status-indicator-circle"></span>
                                                                <span class="status-indicator-circle"></span>
                                                                <span class="status-indicator-circle"></span>
                                                            </span>
                                                        </div>
                                                        <div class="col">
                                                            <h2 class="page-title" style="font-size: 16px;">
                                                                <?php echo $_smarty_tpl->getValue('server')['name'];?>
&nbsp;
                                                                <span class="card-subtitle my-2"
                                                                      style="font-size: 10px;">  <?php echo $_smarty_tpl->getValue('server')['node_bandwidth'];?>
 /
                                                                    <?php echo $_smarty_tpl->getValue('server')['node_bandwidth_limit'];?>

                                                                </span>
                                                            </h2>
                                                            <div class="text-secondary badges-list">
                                                                <span class="badge bg-blue-lt">
                                                                    <i class="ti ti-users"></i>
                                                                    <?php echo $_smarty_tpl->getValue('server')['online_user'];?>
</span>
                                                                <span class="badge bg-blue-lt">
                                                                    <?php if ($_smarty_tpl->getValue('server')['is_dynamic_rate']) {?>
                                                                        动态倍率
                                                                    <?php } else { ?>
                                                                        <?php echo $_smarty_tpl->getValue('server')['traffic_rate'];?>
 倍
                                                                    <?php }?>
                                                                </span>
                                                                <span class="badge bg-blue-lt"><?php echo $_smarty_tpl->getValue('server')['sort'];?>
</span>
                                                                <?php if ($_smarty_tpl->getValue('server')['connection_type'] !== 0) {?>
                                                                <span class="badge bg-blue-lt">IPv6</span>
                                                                <?php }?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <?php if ($_smarty_tpl->getValue('user')->class < $_smarty_tpl->getValue('server')['class']) {?>
                                                <div class="card bg-primary-lt">
                                                    <div class="card-body">
                                                        <p class="text-secondary">
                                                            <i class="ti ti-info-circle icon text-blue"></i>
                                                            你当前的账户等级小于节点等级，因此无法使用。可前往 <a
                                                                    href="/user/product">商品页面</a> 订购时间流量包
                                                        </p>
                                                    </div>
                                                </div>
                                            <?php }?>
                                        </div>
                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $_smarty_tpl->renderSubTemplate("file:user/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
