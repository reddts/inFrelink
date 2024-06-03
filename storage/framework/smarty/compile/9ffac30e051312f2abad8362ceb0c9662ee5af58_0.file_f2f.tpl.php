<?php
/* Smarty version 5.0.2, created on 2024-04-23 13:40:39
  from 'file:/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/f2f.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_662749d75de617_19584230',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9ffac30e051312f2abad8362ceb0c9662ee5af58' => 
    array (
      0 => '/www/wwwroot/default/resources/views/tabler/user/invoice/../../gateway/f2f.tpl',
      1 => 1713850837,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_662749d75de617_19584230 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/gateway';
?><div class="card-inner">
    <h4>
        支付宝当面付
    </h4>
    <p class="card-heading"></p>
    <input hidden id="amount-f2fpay" name="amount-f2fpay" value="<?php echo $_smarty_tpl->getValue('invoice')->price;?>
">
    <input hidden id="invoice_id" name="invoice_id" value="<?php echo $_smarty_tpl->getValue('invoice')->id;?>
">
    <div id="f2f-qrcode" class="qrcode-class"></div>
    <button class="btn btn-flat waves-attach" id="f2fpay-button" type="button" onclick="f2fpay();">
        生成付款二维码
    </button>
</div>
<style>
.qrcode-class img{
    margin:0 auto;
}
</style>

<?php echo '<script'; ?>
>
    let f2fQrcode = $('#f2fpay-button');

    function f2fpay() {
        $.ajax({
            type: "POST",
            url: "/user/payment/purchase/f2f",
            dataType: "json",
            data: {
                amount: $('#amount-f2fpay').val(),
                invoice_id: $('#invoice_id').val(),
            },
            success: (data) => {
                if (data.ret === 1) {
                    f2fQrcode.remove();
                    $('#f2f-qrcode').append('<div class="text-center"><p>手机支付宝扫描支付</p></div>');
                    new QRCode("f2f-qrcode", {
                        text: data.qrcode,
                        width: 200,
                        height: 200,
                        colorDark: '#000000',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.H,
                    });
                    $('#f2f-qrcode').append('<div class="text-center my-3"><p>支付成功后请手动刷新页面</p></div>');
                    $('#f2fQrcode').attr('href', data.qrcode);
                    
                } else {
                    $('#fail-message').text(data.msg);
                    $('#fail-dialog').modal('show');
                }
            }
        })
    }
<?php echo '</script'; ?>
>
<?php }
}
