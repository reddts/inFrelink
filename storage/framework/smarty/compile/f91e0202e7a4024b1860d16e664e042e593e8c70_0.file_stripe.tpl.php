<?php
/* Smarty version 5.0.2, created on 2024-04-24 11:09:14
  from 'file:/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/stripe.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_662877da035681_79131491',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f91e0202e7a4024b1860d16e664e042e593e8c70' => 
    array (
      0 => '/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/stripe.tpl',
      1 => 1713928130,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_662877da035681_79131491 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/gateway';
?><link rel="stylesheet"
      href="https://<?php echo $_smarty_tpl->getValue('config')['jsdelivr_url'];?>
/npm/@tabler/core@latest/dist/css/tabler-payments.min.css">

<div class="card-inner">
    <h4>
        <b>Stripe</b>
    </h4>
    <p class="card-heading"></p>
    <p>可以使用带有
        <span class="payment payment-xs payment-provider-unionpay me-auto"></span>
        <span class="payment payment-xs payment-provider-mastercard me-auto"></span>
        <span class="payment payment-xs payment-provider-visa me-auto"></span>
        等标识的信用卡或借记卡,支付宝或其他钱包</p>
    </p><b>国际支付通道有一定的汇率差！</b></p>
    <form hx-post="/user/payment/purchase/stripe" method="post" hx-target="#errorInfo">
        <div class="form-group form-group-label">
            <input id="price" name="price" value="<?php echo $_smarty_tpl->getValue('invoice')->price;?>
" hidden>
            <input id="invoice_id" name="invoice_id" value="<?php echo $_smarty_tpl->getValue('invoice')->id;?>
" hidden>
            <button class="btn btn-flat waves-attach" type="submit"><i class="icon ti ti-credit-card"></i></button>
        </div>
    </form>
    <div id="errorInfo">
      <span></span>
    </div>
</div>

<?php }
}
