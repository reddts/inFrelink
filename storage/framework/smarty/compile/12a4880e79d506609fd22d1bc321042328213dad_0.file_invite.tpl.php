<?php
/* Smarty version 5.0.2, created on 2024-05-15 01:24:40
  from 'file:user/invite.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_66439e58634c44_96625682',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '12a4880e79d506609fd22d1bc321042328213dad' => 
    array (
      0 => 'user/invite.tpl',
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
function content_66439e58634c44_96625682 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/user';
$_smarty_tpl->renderSubTemplate('file:user/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">邀请注册</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">查看邀请注册链接和邀请返利记录</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="row row-deck row-cards">
                        <div class="col-sm-12 col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h3 class="card-title">邀请规则</h3>
                                    <ul>
                                        <li>邀请注册的用户在账单确认后，你可获得其账单金额的 <code><?php echo $_smarty_tpl->getValue('invite_reward_rate');?>
%</code>
                                            作为返利
                                        </li>
                                        <li>部分商品的返利比例可能不遵循上面的比例</li>
                                    </ul>
                                    <p>你目前通过邀请好友获得的总返利为 <code><?php echo $_smarty_tpl->getValue('paybacks_sum');?>
</code> 元</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h3 class="card-title">邀请链接</h3>
                                    <input class="form-control" id="invite-url" value="<?php echo $_smarty_tpl->getValue('invite_url');?>
" disabled>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex">
                                        <button class="btn text-red btn-link"
                                                hx-post="/user/invite/reset" hx-swap="none">
                                            重置
                                        </button>
                                        <button data-clipboard-text="<?php echo $_smarty_tpl->getValue('invite_url');?>
"
                                           class="copy btn btn-primary ms-auto">复制</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 my-3">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">返利记录</h3>
                        </div>
                        <div class="table-responsive">
                            <table class="table card-table table-vcenter text-nowrap datatable">
                                <thead>
                                <tr>
                                    <th>记录ID</th>
                                    <th>邀请用户ID</th>
                                    <th>邀请用户昵称</th>
                                    <th>返利金额</th>
                                    <th>返利时间</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('paybacks'), 'payback');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('payback')->value) {
$foreach0DoElse = false;
?>
                                    <tr>
                                        <td><?php echo $_smarty_tpl->getValue('payback')->id;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('payback')->userid;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('payback')->user_name;?>
</td>
                                        <td><?php echo $_smarty_tpl->getValue('payback')->ref_get;?>
 元</td>
                                        <td><?php echo $_smarty_tpl->getValue('payback')->datetime;?>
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
