<?php
/* Smarty version 5.0.2, created on 2024-04-21 13:44:35
  from 'file:user/product.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624a7c38afcd1_34268832',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ef27a1577367b645d0b9e27a7c2a7ada899cc251' => 
    array (
      0 => 'user/product.tpl',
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
function content_6624a7c38afcd1_34268832 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">商品列表</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">浏览你所需要的商品</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-12">
                    <div class="card">
                        <ul class="nav nav-tabs nav-fill" data-bs-toggle="tabs">
                            <li class="nav-item">
                                <a href="#tabp" class="nav-link active" data-bs-toggle="tab">
                                    <i class="ti ti-rotate-360 icon"></i>
                                    &nbsp;时间流量包
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#bandwidth" class="nav-link" data-bs-toggle="tab">
                                    <i class="ti ti-arrows-down-up icon"></i>
                                    &nbsp;流量包
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#time" class="nav-link" data-bs-toggle="tab">
                                    <i class="ti ti-clock icon"></i>
                                    &nbsp;时间包
                                </a>
                            </li>
                        </ul>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane active show" id="tabp">
                                    <div class="row">
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('tabps'), 'tabp');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('tabp')->value) {
$foreach0DoElse = false;
?>
                                            <div class="col-md-3 col-sm-12 my-3">
                                                <div class="card card-md">
                                                    <div class="card-body text-center">
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('tabp')->id;?>
-name"
                                                             class="text-uppercase text-secondary font-weight-medium">
                                                            <?php echo $_smarty_tpl->getValue('tabp')->name;?>
</div>
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('tabp')->id;?>
-price"
                                                             class="display-6 my-3">
                                                            <p class="fw-bold"><?php echo $_smarty_tpl->getValue('tabp')->price;?>
</p>
                                                            <i class="ti ti-currency-yuan"></i>
                                                        </div>
                                                        <div class="list-group list-group-flush">
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block">
                                                                            Lv. <?php echo $_smarty_tpl->getValue('tabp')->content->class;?>
</div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            等级
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('tabp')->content->class_time;?>

                                                                            天
                                                                        </div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            等级时长
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('tabp')->content->bandwidth;?>

                                                                            GB
                                                                        </div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            可用流量
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <?php if ($_smarty_tpl->getValue('tabp')->content->speed_limit === '0') {?>
                                                                            <div class="text-reset d-block">不限制</div>
                                                                        <?php } else { ?>
                                                                            <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('tabp')->content->speed_limit;?>

                                                                                Mbps
                                                                            </div>
                                                                        <?php }?>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            连接速度
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <?php if ($_smarty_tpl->getValue('tabp')->content->ip_limit === '0') {?>
                                                                            <div class="text-reset d-block">不限制</div>
                                                                        <?php } else { ?>
                                                                            <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('tabp')->content->ip_limit;?>
</div>
                                                                        <?php }?>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            同时连接 IP 数
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <?php if ($_smarty_tpl->getValue('tabp')->stock === -1 || $_smarty_tpl->getValue('tabp')->stock > 0) {?>
                                                                <div class="col">
                                                                    <a href="/user/order/create?product_id=<?php echo $_smarty_tpl->getValue('tabp')->id;?>
"
                                                                       class="btn btn-primary w-100 my-3">购买</a>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col">
                                                                    <a href="" class="btn btn-primary w-100 my-3"
                                                                       disabled>告罄</a>
                                                                </div>
                                                            <?php }?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                    </div>
                                </div>
                                <div class="tab-pane show" id="bandwidth">
                                    <div class="row">
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('bandwidths'), 'bandwidth');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('bandwidth')->value) {
$foreach1DoElse = false;
?>
                                            <div class="col-md-3 col-sm-12 my-3">
                                                <div class="card card-md">
                                                    <div class="card-body text-center">
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('bandwidth')->id;?>
-name"
                                                             class="text-uppercase text-secondary font-weight-medium">
                                                            <?php echo $_smarty_tpl->getValue('bandwidth')->name;?>
</div>
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('bandwidth')->id;?>
-price"
                                                             class="display-6 my-3">
                                                            <p class="fw-bold"><?php echo $_smarty_tpl->getValue('bandwidth')->price;?>
</p>
                                                            <i class="ti ti-currency-yuan"></i>
                                                        </div>
                                                        <div class="list-group list-group-flush">
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('bandwidth')->content->bandwidth;?>

                                                                            GB
                                                                        </div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            可用流量
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <?php if ($_smarty_tpl->getValue('bandwidth')->stock === -1 || $_smarty_tpl->getValue('bandwidth')->stock > 0) {?>
                                                                <div class="col">
                                                                    <a href="/user/order/create?product_id=<?php echo $_smarty_tpl->getValue('bandwidth')->id;?>
"
                                                                       class="btn btn-primary w-100 my-3">购买</a>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col">
                                                                    <a href="" class="btn btn-primary w-100 my-3"
                                                                       disabled>告罄</a>
                                                                </div>
                                                            <?php }?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                    </div>
                                </div>
                                <div class="tab-pane show" id="time">
                                    <div class="row">
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('times'), 'time');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('time')->value) {
$foreach2DoElse = false;
?>
                                            <div class="col-md-3 col-sm-12 my-3">
                                                <div class="card card-md">
                                                    <div class="card-body text-center">
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('time')->id;?>
-name"
                                                             class="text-uppercase text-secondary font-weight-medium">
                                                            <?php echo $_smarty_tpl->getValue('time')->name;?>

                                                        </div>
                                                        <div id="product-<?php echo $_smarty_tpl->getValue('time')->id;?>
-price"
                                                             class="display-6 my-3"><p
                                                                    class="fw-bold"><?php echo $_smarty_tpl->getValue('time')->price;?>
</p>
                                                            <i class="ti ti-currency-yuan"></i>
                                                        </div>
                                                        <div class="list-group list-group-flush">
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block">
                                                                            Lv. <?php echo $_smarty_tpl->getValue('time')->content->class;?>
</div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            等级
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('time')->content->class_time;?>

                                                                            天
                                                                        </div>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            等级时长
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <?php if ($_smarty_tpl->getValue('time')->content->speed_limit === '0') {?>
                                                                            <div class="text-reset d-block">不限制</div>
                                                                        <?php } else { ?>
                                                                            <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('time')->content->speed_limit;?>

                                                                                Mbps
                                                                            </div>
                                                                        <?php }?>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            连接速度
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <div class="row align-items-center">
                                                                    <div class="col text-truncate">
                                                                        <?php if ($_smarty_tpl->getValue('time')->content->ip_limit === '0') {?>
                                                                            <div class="text-reset d-block">不限制</div>
                                                                        <?php } else { ?>
                                                                            <div class="text-reset d-block"><?php echo $_smarty_tpl->getValue('time')->content->ip_limit;?>
</div>
                                                                        <?php }?>
                                                                        <div class="d-block text-secondary text-truncate mt-n1">
                                                                            同时连接 IP 数
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2">
                                                            <?php if ($_smarty_tpl->getValue('time')->stock === -1 || $_smarty_tpl->getValue('time')->stock > 0) {?>
                                                                <div class="col">
                                                                    <a href="/user/order/create?product_id=<?php echo $_smarty_tpl->getValue('time')->id;?>
"
                                                                       class="btn btn-primary w-100 my-3">购买</a>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col">
                                                                    <a href="" class="btn btn-primary w-100 my-3"
                                                                       disabled>告罄</a>
                                                                </div>
                                                            <?php }?>
                                                        </div>
                                                    </div>
                                                </div>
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
    </div>

    <?php $_smarty_tpl->renderSubTemplate('file:user/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
