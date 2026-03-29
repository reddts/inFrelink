{include file='header.tpl'}

<body class="border-top-wide border-primary d-flex flex-column">
<div class="page page-center">
    <div class="container-tight my-auto">
        <div class="text-center mb-4">
            <a href="#" class="navbar-brand navbar-brand-autodark">
                <img src="/images/logo_96x96.png" height="64" alt="Frelink Logo">
            </a>
        </div>
        <div class="card card-md">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">登录到用户中心</h2>
                <div id="login-error" class="alert alert-danger d-none" role="alert"></div>
                <div class="mb-3">
                    <label class="form-label">邮箱</label>
                    <input id="email" type="email" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label">
                        登录密码
                        <span class="form-label-description">
                                <a href="/password/reset">忘记密码</a>
                            </span>
                    </label>
                    <div class="input-group input-group-flat">
                        <input id="password" type="password" class="form-control" autocomplete="off">
                        <span class="input-group-text">
                            <a id="toggle-password" href="#" class="link-secondary" title="显示密码"
                               aria-label="显示密码">
                                <i id="toggle-password-icon" class="ti ti-eye"></i>
                            </a>
                        </span>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">两步认证</label>
                    <input id="mfa_code" type="email" class="form-control" placeholder="如果没有设置两步认证可留空">
                </div>
                <div class="mb-2">
                    <label class="form-check">
                        <input id="remember_me" type="checkbox" class="form-check-input"/>
                        <span class="form-check-label">记住此设备</span>
                    </label>
                </div>
                <div class="mb-3">
                    <div class="input-group mb-3">
                    {if $public_setting['enable_login_captcha']}
                        {include file='captcha/div.tpl'}
                    {/if}
                    </div>
                </div>
                <div class="form-footer">
                    <button id="login-submit" type="button" class="btn btn-primary w-100"
                            hx-post="/auth/login" hx-swap="none" hx-vals='js:{
                                {if $public_setting['enable_login_captcha']}
                                    {include file='captcha/ajax.tpl'}
                                {/if}
                                email: document.getElementById("email").value,
                                password: document.getElementById("password").value,
                                mfa_code: document.getElementById("mfa_code").value,
                                remember_me: document.getElementById("remember_me").checked,
                             }'>
                        登录
                    </button>
                </div>
            </div>
        </div>
        <div class="text-center text-secondary mt-3">
            还没有账户？ <a href="/auth/register" tabindex="-1">点击注册</a>
        </div>
    </div>
</div>

{if $public_setting['enable_login_captcha']}
    {include file='captcha/js.tpl'}
{/if}

<script>
    (function () {
        const loginButton = document.getElementById('login-submit');
        const loginError = document.getElementById('login-error');
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('toggle-password');
        const togglePasswordIcon = document.getElementById('toggle-password-icon');

        function showLoginError(message) {
            loginError.textContent = message;
            loginError.classList.remove('d-none');
        }

        function hideLoginError() {
            loginError.textContent = '';
            loginError.classList.add('d-none');
        }

        htmx.on('htmx:beforeRequest', function (evt) {
            if (evt.detail.elt !== loginButton) {
                return;
            }

            hideLoginError();
        });

        htmx.on('htmx:afterRequest', function (evt) {
            if (evt.detail.elt !== loginButton ||
                evt.detail.xhr.getResponseHeader('HX-Redirect')) {
                return;
            }

            let response;

            try {
                response = JSON.parse(evt.detail.xhr.responseText);
            } catch (error) {
                showLoginError('登录失败，请稍后重试。');
                return;
            }

            if (response.ret !== 1) {
                showLoginError(response.msg || '登录失败，请检查输入后重试。');
            }
        });

        htmx.on('htmx:responseError', function (evt) {
            if (evt.detail.elt !== loginButton) {
                return;
            }

            showLoginError('登录请求失败，请稍后重试。');
        });

        htmx.on('htmx:sendError', function (evt) {
            if (evt.detail.elt !== loginButton) {
                return;
            }

            showLoginError('网络异常，请检查连接后重试。');
        });

        togglePassword.addEventListener('click', function (evt) {
            evt.preventDefault();

            const isPasswordVisible = passwordInput.type === 'text';
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            togglePasswordIcon.className = isPasswordVisible ? 'ti ti-eye' : 'ti ti-eye-off';
            togglePassword.title = isPasswordVisible ? '显示密码' : '隐藏密码';
            togglePassword.setAttribute('aria-label', isPasswordVisible ? '显示密码' : '隐藏密码');
        });
    })();
</script>

{include file='footer.tpl'}
