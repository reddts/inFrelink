<?php
/* Smarty version 5.0.2, created on 2024-04-21 17:43:48
  from 'file:admin/detect.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624dfd45d1d63_04747171',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b29499aa6a57bee547c4e238e8f54a7439079846' => 
    array (
      0 => 'admin/detect.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:admin/header.tpl' => 1,
    'file:datatable.tpl' => 1,
    'file:admin/footer.tpl' => 1,
  ),
))) {
function content_6624dfd45d1d63_04747171 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/admin';
$_smarty_tpl->renderSubTemplate('file:admin/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">审计规则</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">查看站点中的审计规则</span>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="btn-list">
                        <button href="#" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#add-detect-dialog">
                            <i class="icon ti ti-plus"></i>
                            添加审计规则
                        </button>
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
                            <table id="data-table" class="table card-table table-vcenter text-nowrap datatable">
                                <thead>
                                <tr>
                                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('details')['field'], 'value', false, 'key');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('key')->value => $_smarty_tpl->getVariable('value')->value) {
$foreach0DoElse = false;
?>
                                        <th><?php echo $_smarty_tpl->getValue('value');?>
</th>
                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal modal-blur fade" id="add-detect-dialog" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">添加审计规则</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('details')['add_dialog'], 'from');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('from')->value) {
$foreach1DoElse = false;
?>
                        <?php if ($_smarty_tpl->getValue('from')['type'] === 'input') {?>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label"><?php echo $_smarty_tpl->getValue('from')['info'];?>
</label>
                                <div class="col">
                                    <input id="<?php echo $_smarty_tpl->getValue('from')['id'];?>
" type="text" class="form-control"
                                           placeholder="<?php echo $_smarty_tpl->getValue('from')['placeholder'];?>
">
                                </div>
                            </div>
                        <?php }?>
                        <?php if ($_smarty_tpl->getValue('from')['type'] === 'textarea') {?>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label"><?php echo $_smarty_tpl->getValue('from')['info'];?>
</label>
                                <textarea id="<?php echo $_smarty_tpl->getValue('from')['id'];?>
" class="col form-control" rows="<?php echo $_smarty_tpl->getValue('from')['rows'];?>
"
                                          placeholder="<?php echo $_smarty_tpl->getValue('from')['placeholder'];?>
"></textarea>
                            </div>
                        <?php }?>
                        <?php if ($_smarty_tpl->getValue('from')['type'] === 'select') {?>
                            <div class="form-group mb-3 row">
                                <label class="form-label col-3 col-form-label"><?php echo $_smarty_tpl->getValue('from')['info'];?>
</label>
                                <div class="col">
                                    <select id="<?php echo $_smarty_tpl->getValue('from')['id'];?>
" class="col form-select">
                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('from')['select'], 'value', false, 'key');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('key')->value => $_smarty_tpl->getVariable('value')->value) {
$foreach2DoElse = false;
?>
                                            <option value="<?php echo $_smarty_tpl->getValue('key');?>
"><?php echo $_smarty_tpl->getValue('value');?>
</option>
                                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                    </select>
                                </div>
                            </div>
                        <?php }?>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">取消</button>
                    <button id="add-detect-button" type="button" class="btn btn-primary" data-bs-dismiss="modal">提交
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php $_smarty_tpl->renderSubTemplate('file:datatable.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

    <?php echo '<script'; ?>
>
        tableConfig.ajax = {
            url: '/admin/detect/ajax',
            type: 'POST',
            dataSrc: 'rules'
        };
        tableConfig.order = [
            [0, 'desc']
        ];
        tableConfig.columnDefs = [
            {
                targets: [0],
                orderable: false
            },
        ];

        let table = new DataTable('#data-table', tableConfig);

        $("#add-detect-button").click(function () {
            $.ajax({
                type: "POST",
                url: "/admin/detect/add",
                dataType: "json",
                data: {
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('details')['add_dialog'], 'from');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('from')->value) {
$foreach3DoElse = false;
?>
                    <?php echo $_smarty_tpl->getValue('from')['id'];?>
: $('#<?php echo $_smarty_tpl->getValue('from')['id'];?>
').val(),
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                },
                success: function (data) {
                    if (data.ret === 1) {
                        $('#success-message').text(data.msg);
                        $('#success-dialog').modal('show');
                        reloadTableAjax();
                    } else {
                        $('#fail-message').text(data.msg);
                        $('#fail-dialog').modal('show');
                    }
                }
            })
        });

        function deleteRule(rule_id) {
            $('#notice-message').text('确定删除此审计规则？');
            $('#notice-dialog').modal('show');
            $('#notice-confirm').off('click').on('click', function () {
                $.ajax({
                    url: "/admin/detect/" + rule_id,
                    type: 'DELETE',
                    dataType: "json",
                    success: function (data) {
                        if (data.ret === 1) {
                            $('#success-noreload-message').text(data.msg);
                            $('#success-noreload-dialog').modal('show');
                            reloadTableAjax();
                        } else {
                            $('#fail-message').text(data.msg);
                            $('#fail-dialog').modal('show');
                        }
                    }
                })
            });
        }

        function loadTable() {
            table;
        }

        function reloadTableAjax() {
            table.ajax.reload(null, false);
        }

        loadTable();
    <?php echo '</script'; ?>
>

    <?php $_smarty_tpl->renderSubTemplate('file:admin/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
