<?php
/* Smarty version 5.0.2, created on 2024-04-21 17:25:50
  from 'file:admin/docs/create.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624db9e9dace3_81065436',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '77665b101b7f65faa420178a05c04c7f871a3210' => 
    array (
      0 => 'admin/docs/create.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:admin/header.tpl' => 1,
    'file:admin/footer.tpl' => 1,
  ),
))) {
function content_6624db9e9dace3_81065436 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler/admin/docs';
$_smarty_tpl->renderSubTemplate('file:admin/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<?php echo '<script'; ?>
 src="//cdnjs.cloudflare.com/ajax/libs/tinymce/7.0.0/tinymce.min.js"><?php echo '</script'; ?>
>

<div class="page-wrapper">
    <div class="container-xl">
        <div class="page-header d-print-none text-white">
            <div class="row align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <span class="home-title">创建文档</span>
                    </h2>
                    <div class="page-pretitle my-3">
                        <span class="home-subtitle">创建站点文档</span>
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <button href="#" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#generate-ai-content">
                            <i class="icon ti ti-robot"></i>
                            AI 文档生成
                        </button>
                        <button id="create-doc" href="#" class="btn btn-primary">
                            <i class="icon ti ti-device-floppy"></i>
                            保存
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label col-3 col-form-label">文档标题</label>
                        <div class="col">
                            <input id="title" type="text" class="form-control" value="">
                        </div>
                    </div>
                    <div class="mb-3">
                        <form method="post">
                            <textarea id="tinymce"></textarea>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal modal-blur fade" id="generate-ai-content" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">使用 LLM 自动生成文档</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input id="question" class="form-control" rows="12" placeholder="请输入文档生成问题"></input>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-auto" data-bs-dismiss="modal">取消</button>
                    <button id="generate" type="button" class="btn btn-primary" data-bs-dismiss="modal">生成</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo '<script'; ?>
>
    document.addEventListener("DOMContentLoaded", function () {
        let options = {
            selector: '#tinymce',
            menubar: false,
            statusbar: false,
            plugins:
                'advlist autolink lists link image charmap preview anchor searchreplace visualblocks ' +
                'code insertdatetime media table',
            toolbar: 'undo redo | bold italic backcolor link | styles | fontsize | lineheight | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | removeformat',
            content_style: 'body { font-size: 14px; }',
            <?php if ($_smarty_tpl->getValue('user')->is_dark_mode) {?>
            skin: 'oxide-dark',
            content_css: 'dark',
            <?php }?>
        }
        tinyMCE.init(options);
    })

    $("#generate").click(function () {
        $.ajax({
            url: "/admin/docs/generate",
            type: 'POST',
            dataType: "json",
            data: {
                question: $("#question").val(),
            },
            success: function (data) {
                if (data.ret === 1) {
                    $('#success-noreload-message').text(data.msg);
                    $('#success-noreload-dialog').modal('show');
                    tinyMCE.activeEditor.setContent(data.content);
                } else {
                    $('#fail-message').text(data.msg);
                    $('#fail-dialog').modal('show');
                }
            }
        })
    });

    $("#create-doc").click(function () {
        $.ajax({
            url: '/admin/docs',
            type: 'POST',
            dataType: "json",
            data: {
                title: $("#title").val(),
                content: tinyMCE.get('tinymce').getContent(),
            },
            success: function (data) {
                if (data.ret === 1) {
                    $('#success-message').text(data.msg);
                    $('#success-dialog').modal('show');
                    window.setTimeout("location.href=top.document.referrer", <?php echo $_smarty_tpl->getValue('config')['jump_delay'];?>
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

<?php $_smarty_tpl->renderSubTemplate('file:admin/footer.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
