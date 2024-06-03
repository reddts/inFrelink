<?php
/* Smarty version 5.0.2, created on 2024-04-21 13:33:03
  from 'file:live_chat.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.0.2',
  'unifunc' => 'content_6624a50fe33087_88666016',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd3f94fe31398f27265c5b112630f56ba0c470b5a' => 
    array (
      0 => 'live_chat.tpl',
      1 => 1712762115,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6624a50fe33087_88666016 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/www/wwwroot/default/resources/views/tabler';
if ($_smarty_tpl->getValue('public_setting')['live_chat'] === 'crisp') {?>
    <?php echo '<script'; ?>
>
        window.$crisp = [];
        window.CRISP_WEBSITE_ID = "<?php echo $_smarty_tpl->getValue('public_setting')["crisp_id"];?>
";
        (function () {
            d = document;
            s = d.createElement("script");
            s.src = "https://client.crisp.chat/l.js";
            s.async = 1;
            d.getElementsByTagName("head")[0].appendChild(s);
        })();
        $crisp.push(["safe", true])
        $crisp.push(["set", "user:nickname", "<?php echo $_smarty_tpl->getValue('user')->user_name;?>
"],
            ["set", "user:email", "<?php echo $_smarty_tpl->getValue('user')->email;?>
"],
            ["set", "session:data",
                [[
                    ["user_id", "<?php echo $_smarty_tpl->getValue('user')->id;?>
"],
                    ["user_class", "<?php echo $_smarty_tpl->getValue('user')->class;?>
"],
                    ["reg_email", "<?php echo $_smarty_tpl->getValue('user')->email;?>
"],
                    ["class_expire_time", "<?php echo $_smarty_tpl->getValue('user')->class_expire;?>
"],
                    ["available_traffic", "<?php echo $_smarty_tpl->getValue('user')->unusedTraffic();?>
"],
                    ["balance", "<?php echo $_smarty_tpl->getValue('user')->money;?>
"]
                ]]
            ]);
    <?php echo '</script'; ?>
>
<?php }?>

<?php if ($_smarty_tpl->getValue('public_setting')['live_chat'] === 'livechat') {?>
    <?php echo '<script'; ?>
>
        window.__lc = window.__lc ||
        {
        };
        window.__lc.license = "<?php echo $_smarty_tpl->getValue('public_setting')['livechat_license'];?>
";
        window.__lc.params = [
            {
                name: '用户编号', value: '<?php echo $_smarty_tpl->getValue('user')->id;?>
'
            },
            {
                name: '用户类别', value: '<?php echo $_smarty_tpl->getValue('user')->class;?>
'
            },
            {
                name: '注册邮箱', value: '<?php echo $_smarty_tpl->getValue('user')->email;?>
'
            },
            {
                name: '等级时间', value: '<?php echo $_smarty_tpl->getValue('user')->class_expire;?>
'
            },
            {
                name: '剩余流量', value: '<?php echo $_smarty_tpl->getValue('user')->unusedTraffic();?>
'
            },
            {
                name: '账户余额', value: '<?php echo $_smarty_tpl->getValue('user')->money;?>
'
            }
        ];

        (function (n, t, c) {
            function i(n) {
                return e._h ? e._h.apply(null, n) : e._q.push(n)
            }

            let e = {
                _q: [],
                _h: null,
                _v: "2.0",
                on: function () {
                    i(["on", c.call(arguments)])
                },
                once: function () {
                    i(["once", c.call(arguments)])
                },
                off: function () {
                    i(["off", c.call(arguments)])
                },
                get: function () {
                    if (!e._h) throw new Error("[LiveChatWidget] You can't use getters before load.");
                    return i(["get", c.call(arguments)])
                },
                call: function () {
                    i(["call", c.call(arguments)])
                },
                init: function () {
                    let n = t.createElement("script");
                    n.async = !0,
                        n.type = "text/javascript",
                        n.src = "https://cdn.livechatinc.com/tracking.js",
                        t.head.appendChild(n)
                }
            };
            !n.__lc.asyncInit && e.init(),
                n.LiveChatWidget = n.LiveChatWidget || e
        }(window, document, [].slice))
    <?php echo '</script'; ?>
>
<?php }
}
}
