<?php
/* Smarty version 5.0.2, created on 2024-04-21 14:32:14
  from 'file:user/invoice/view.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624b2ee8652c9_26815343',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'aee10fe7dd8d8a66deef0397d4e698b0acdba9b4' => 
    array (
      0 => 'user/invoice/view.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:user/header.tpl' => 1,
    'file:../../gateway/".((string)$_smarty_tpl->getValue(\'payment_name\')).".tpl' => 1,
    'file:user/footer.tpl' => 1,
  ),
))) {
function content_6624b2ee8652c9_26815343 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user/invoice';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<?php echo '<script'; ?>
 src="//<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/jquery/dist/jquery.min.js"><?php echo '</script'; ?>
>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title my-3">账单 #<?php echo $_smarty_tpl->getValue('invoice')->id;?>
</span>
                    </h2>
                    <div class="page-pretitle">
                        <span class="home-subtitle">账单详情</span>
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <?php if ($_smarty_tpl->getValue('invoice')->status === 'unpaid') {?>
                <div class="col-sm-12 col-md-6 col-lg-9">
                    <?php } else { ?>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <?php }?>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">基本信息</h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">订单ID</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->order_id;?>
</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">订单金额</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->price;?>
</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">订单状态</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->status_text;?>
</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">创建时间</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->create_time;?>
</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">更新时间</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->update_time;?>
</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">支付时间</div>
                                        <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('invoice')->pay_time;?>
</div>
                                    </div>
                                    <?php if ($_smarty_tpl->getValue('invoice')->status === 'paid_gateway') {?>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">支付网关单号</div>
                                            <div class="datagrid-content"><?php echo $_smarty_tpl->getValue('paylist')->tradeno;?>
</div>
                                        </div>
                                    <?php }?>
                                </div>
                            </div>
                        </div>
                        <div class="card my-3">
                            <div class="card-header">
                                <h3 class="card-title">账单详情</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="invoice_content_table" class="table table-vcenter card-table">
                                        <thead>
                                        <tr>
                                            <th>名称</th>
                                            <th>价格</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('invoice_content'), 'invoice_content_detail');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('invoice_content_detail')->value) {
$foreach0DoElse = false;
?>
                                            <tr>
                                                <td><?php echo $_smarty_tpl->getValue('invoice_content_detail')->name;?>
</td>
                                                <td><?php echo $_smarty_tpl->getValue('invoice_content_detail')->price;?>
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
                    <?php if ($_smarty_tpl->getValue('invoice')->status === 'unpaid') {?>
                        <div class="col-sm-12 col-md-6 col-lg-3">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">余额支付</h3>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        当前账户可用余额：<code><?php echo $_smarty_tpl->getValue('user')->money;?>
</code> 元
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex">
                                        <button id="pay-balance" class="btn btn-blue" type="button">支付</button>
                                    </div>
                                </div>
                            </div>
                            <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('payments')) > 0) {?>
                                <div class="card my-3">
                                    <div class="card-header">
                                        <h3 class="card-title">网关支付</h3>
                                    </div>
                                    <div class="card-body">
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('payments'), 'payment');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('payment')->value) {
$foreach1DoElse = false;
?>
                                            <div class="mb-3">
                                                <?php  $_prefixVariable1 = $_smarty_tpl->getValue('payment');
$_smarty_tpl->assign('payment_name', $_prefixVariable1::_name(), false, NULL);?>
                                                <?php $_smarty_tpl->renderSubTemplate("file:../../gateway/".((string)$_smarty_tpl->getValue('payment_name')).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                                            </div>
                                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                    </div>
                                </div>
                            <?php }?>
                        </div>
                    <?php }?>
                </div>
            </div>
        </div>

        <?php echo '<script'; ?>
>
            $("#pay-balance").click(function () {
                $.ajax({
                    url: '/user/invoice/pay_balance',
                    type: 'POST',
                    dataType: "json",
                    data: {
                        invoice_id: <?php echo $_smarty_tpl->getValue('invoice')->id;?>
,
                    },
                    success: function (data) {
                        if (data.ret === 1) {
                            $('#success-message').text(data.msg);
                            $('#success-dialog').modal('show');
                            setTimeout(function () {
                                $(location).attr('href', '/user/invoice');
                            }, <?php echo $_smarty_tpl->getValue('config')['jump_delay'];?>
);
                        } else {
                            $('#fail-message').text(data.msg);
                            $('#fail-dialog').modal('show');
                        }
                    }
                })
            });
        <?php echo '</script'; ?>
>

        <?php $_smarty_tpl->renderSubTemplate('file:user/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
