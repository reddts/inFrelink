<?php
/* Smarty version 5.0.2, created on 2024-04-23 11:25:30
  from 'file:/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/epay.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_66272a2a0d8315_12788842',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4a49e3df65e455eb4c0fae99d3e78400f94ee924' => 
    array (
      0 => '/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/epay.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_66272a2a0d8315_12788842 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/gateway';
?><div class="card-inner">
    <h4>
        EPay
    </h4>
    <p class="card-heading"></p>
    <form class="epay" name="epay" method="post">
        <?php if ($_smarty_tpl->getValue('public_setting')['epay_alipay']) {?>
        <button class="btn btn-flat waves-attach"
                hx-post="/user/payment/purchase/epay" hx-swap="none"
                hx-vals='js:{
                    price: <?php echo $_smarty_tpl->getValue('invoice')->price;?>
,
                    invoice_id: <?php echo $_smarty_tpl->getValue('invoice')->id;?>
,
                    type: "alipay",
                    redir: window.location.href
                }'>
            <img src="/images/alipay.png" height="50px"/>
        </button>
        <?php }?>
        <?php if ($_smarty_tpl->getValue('public_setting')['epay_wechat']) {?>
        <button class="btn btn-flat waves-attach"
                hx-post="/user/payment/purchase/epay" hx-swap="none"
                hx-vals='js:{
                    price: <?php echo $_smarty_tpl->getValue('invoice')->price;?>
,
                    invoice_id: <?php echo $_smarty_tpl->getValue('invoice')->id;?>
,
                    type: "wxpay",
                    redir: window.location.href
                }'>
            <img src="/images/wechat.png" height="50px"/>
        </button>
        <?php }?>
        <?php if ($_smarty_tpl->getValue('public_setting')['epay_qq']) {?>
        <button class="btn btn-flat waves-attach"
                hx-post="/user/payment/purchase/epay" hx-swap="none"
                hx-vals='js:{
                    price: <?php echo $_smarty_tpl->getValue('invoice')->price;?>
,
                    invoice_id: <?php echo $_smarty_tpl->getValue('invoice')->id;?>
,
                    type: "qqpay",
                    redir: window.location.href
                }'>
            <img src="/images/qqpay.png" height="50px"/>
        </button>
        <?php }?>
        <?php if ($_smarty_tpl->getValue('public_setting')['epay_usdt']) {?>
        <button class="btn btn-flat waves-attach"
                hx-post="/user/payment/purchase/epay" hx-swap="none"
                hx-vals='js:{
                    price: <?php echo $_smarty_tpl->getValue('invoice')->price;?>
,
                    invoice_id: <?php echo $_smarty_tpl->getValue('invoice')->id;?>
,
                    type: "usdt",
                    redir: window.location.href
                }'>
            <img src="/images/usdt.png" height="50px"/>
        </button>
        <?php }?>
    </form>
</div>
<?php }
}
