

<?php $__env->startSection('content'); ?>
<style>
    .auth-section { background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%); min-height: 100vh; display: flex; align-items: flex-start; padding: 24px 0; }
    .auth-card { border: 0; border-radius: 28px; overflow: hidden; background: #fff; box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08); }
    .auth-card .row { min-height: 560px; }
    .auth-left { padding: 32px 40px; }
    .auth-title { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 6px; }
    .auth-subtitle { color: #6b7280; font-size: 13px; margin-bottom: 20px; }
    .auth-label { font-size: 12px; font-weight: 700; color: #374151; margin-bottom: 6px; }
    .auth-input { height: 42px; border-radius: 12px !important; border: 1px solid #e5e7eb; padding: 0 14px; font-size: 13px; transition: all .25s ease; box-shadow: none !important; }
    .auth-input:focus { border-color: #4f46e5; background: #fff; box-shadow: 0 0 0 4px rgba(79, 70, 229, .08) !important; }
    .auth-btn { height: 42px; border-radius: 12px; font-size: 13px; font-weight: 700; border: 0; transition: all .25s ease; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
    .auth-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(79, 70, 229, .25); }
    .auth-link { color: #4f46e5; transition: .2s ease; }
    .auth-link:hover { color: #4338ca; text-decoration: none; }
    .auth-image-side { position: relative; width: 100%; height: 100%; min-height: 560px; overflow: hidden; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); }
    .auth-side-image { width: 100%; height: 100%; object-fit: cover; display: block; }
    .auth-image-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(17,24,39,.5), rgba(17,24,39,.1)); }
    .social-login li a { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #f9fafb; color: #374151; transition: all .25s ease; }
    .social-login li a:hover { transform: translateY(-3px); background: #4f46e5; color: #fff; }
    .divider { position: relative; text-align: center; margin: 24px 0; }
    .divider::before { content: ""; position: absolute; top: 50%; left: 0; width: 100%; height: 1px; background: #e5e7eb; }
    .divider span { position: relative; background: #fff; padding: 0 14px; color: #9ca3af; font-size: 13px; }
    .auth-login-box { background: #f9fafb; border: 1px solid #eef2f7; border-radius: 16px; padding: 16px; }

    /* Steps */
    .reg-steps { display: flex; justify-content: center; gap: 8px; margin-bottom: 22px; }
    .reg-steps .dot { width: 34px; height: 6px; border-radius: 6px; background: #e5e7eb; transition: .3s; }
    .reg-steps .dot.active { background: #4f46e5; }
    .reg-step { display: none; }
    .reg-step.active { display: block; }
    .otp-panel { border: 1px solid #e8eaf3; border-radius: 20px; background: linear-gradient(180deg, #fbfbff 0%, #fff 100%); padding: 24px 22px 20px; text-align: center; }
    .otp-icon { width: 58px; height: 58px; margin: 0 auto 15px; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: #4f46e5; background: #eeedff; }
    .otp-icon svg { width: 27px; height: 27px; }
    .otp-title { color: #111827; font-size: 20px; line-height: 1.3; font-weight: 800; margin: 0 0 7px; }
    .otp-description { color: #6b7280; font-size: 13px; line-height: 1.6; margin: 0 auto 13px; max-width: 330px; }
    .otp-email-badge { display: inline-block; max-width: 100%; margin-bottom: 20px; padding: 7px 12px; border: 1px solid #e6e7f5; border-radius: 999px; color: #4338ca; background: #f5f4ff; font-size: 13px; font-weight: 700; overflow-wrap: anywhere; }
    .otp-code-label { display: block; margin-bottom: 8px; color: #374151; text-align: left; font-size: 12px; font-weight: 700; }
    .otp-input { letter-spacing: 12px; text-align: center; font-size: 24px; font-weight: 700; height: 58px; border-radius: 14px !important; border: 1px solid #dfe3ed; background: #fff; }
    .otp-input::placeholder { color: #c5cad5; letter-spacing: 9px; }
    .otp-input:focus { border-color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, .08) !important; }
    .otp-help { color: #8b93a3; font-size: 11px; margin: 9px 0 18px; }
    .otp-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 15px; }
    .otp-actions .btn-link { color: #5b54d6; font-size: 12px; font-weight: 600; text-decoration: none; }
    .otp-actions .btn-link:hover { color: #3730a3; text-decoration: underline; }
    .otp-actions .btn-link:disabled { color: #9ca3af; text-decoration: none; cursor: not-allowed; }
    .reg-msg { font-size: 13px; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; display: none; }
    .reg-msg.error { display: block; background: #fef2f2; color: #b91c1c; }
    .reg-msg.success { display: block; background: #ecfdf5; color: #047857; }

    @media (max-width: 991px) {
        .auth-left { padding: 35px 25px; }
        .auth-title { font-size: 28px; }
        .auth-image-side { display: none; }
    }
</style>

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card auth-card">
                    <div class="row no-gutters">
                        <div class="col-lg-6">
                            <div class="auth-left">
                                <div class="text-center mb-4">
                                    <h1 class="auth-title"><?php echo e(translate('Create an account')); ?></h1>
                                    <p class="auth-subtitle"><?php echo e(translate('Join EcoMall to shop faster, track orders, and save your favorite products.')); ?></p>
                                </div>

                                <div class="reg-steps">
                                    <span class="dot active" id="dot-1"></span>
                                    <span class="dot" id="dot-2"></span>
                                    <span class="dot" id="dot-3"></span>
                                </div>

                                <div id="reg-msg" class="reg-msg"></div>

                                
                                <?php if($errors->any()): ?>
                                    <div class="reg-msg error" style="display:block">
                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div><?php echo e($error); ?></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>

                                <form id="reg-form" class="form-default" role="form" action="<?php echo e(route('register')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>

                                    
                                    <div class="reg-step active" id="step-1">
                                        <div class="form-group mb-2">
                                            <label for="name" class="auth-label"><?php echo e(translate('Full Name')); ?></label>
                                            <input type="text" class="form-control auth-input" value="<?php echo e(old('name')); ?>" placeholder="<?php echo e(translate('Full Name')); ?>" name="name" id="name" autocomplete="off">
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="email" class="auth-label"><?php echo e(translate('Email')); ?></label>
                                            <input type="email" class="form-control auth-input" value="<?php echo e(old('email')); ?>" placeholder="<?php echo e(translate('Email')); ?>" name="email" id="email" autocomplete="off">
                                        </div>

                                        <button type="button" class="btn btn-primary btn-block auth-btn" id="btn-send-otp">
                                            <?php echo e(translate('Send OTP')); ?>

                                        </button>
                                    </div>

                                    
                                    <div class="reg-step" id="step-2">
                                        <div class="otp-panel">
                                            <div class="otp-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.8"/>
                                                    <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <h2 class="otp-title"><?php echo e(translate('Check your email')); ?></h2>
                                            <p class="otp-description"><?php echo e(translate('We sent a 6-digit verification code to')); ?></p>
                                            <div class="otp-email-badge" id="otp-email-text"></div>

                                            <div class="form-group mb-0 text-left">
                                                <label for="otp" class="otp-code-label"><?php echo e(translate('Enter your 6-digit code')); ?></label>
                                                <input type="text" class="form-control auth-input otp-input" id="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" placeholder="------" autocomplete="one-time-code" aria-label="<?php echo e(translate('6-digit verification code')); ?>">
                                            </div>
                                            <p class="otp-help"><?php echo e(translate('The code is valid for 10 minutes. Check your spam folder if you do not see it.')); ?></p>

                                            <button type="button" class="btn btn-primary btn-block auth-btn" id="btn-verify-otp">
                                                <?php echo e(translate('Verify email')); ?>

                                            </button>
                                        </div>

                                        <div class="otp-actions">
                                            <button type="button" class="btn btn-link p-0 auth-link fs-13" id="btn-change-email">
                                                <?php echo e(translate('Change email')); ?>

                                            </button>
                                            <button type="button" class="btn btn-link p-0 auth-link fs-13" id="btn-resend-otp">
                                                <?php echo e(translate('Resend OTP')); ?>

                                            </button>
                                        </div>
                                    </div>

                                    
                                    <div class="reg-step" id="step-3">
                                        <p class="text-center text-muted fs-13 mb-3">
                                            <?php echo e(translate('Email verified. Please create your password.')); ?>

                                        </p>

                                        <div class="form-group mb-2">
                                            <label for="password" class="auth-label"><?php echo e(translate('Password')); ?></label>
                                            <input type="password" class="form-control auth-input" placeholder="<?php echo e(translate('Password')); ?>" name="password" id="password">
                                            <div class="text-right mt-1">
                                                <span class="fs-12 fw-400 text-gray-dark"><?php echo e(translate('Password must contain at least 6 digits')); ?></span>
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label for="password_confirmation" class="auth-label"><?php echo e(translate('Confirm Password')); ?></label>
                                            <input type="password" class="form-control auth-input" placeholder="<?php echo e(translate('Confirm Password')); ?>" name="password_confirmation" id="password_confirmation">
                                        </div>

                                        <div class="mb-4">
                                            <label class="aiz-checkbox">
                                                <input type="checkbox" name="checkbox_example_1" required>
                                                <span><?php echo e(translate('By signing up you agree to our ')); ?> <a href="<?php echo e(route('terms')); ?>" class="fw-600 auth-link"><?php echo e(translate('terms and conditions.')); ?></a></span>
                                                <span class="aiz-square-check"></span>
                                            </label>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-block auth-btn">
                                            <?php echo e(translate('Create Account')); ?>

                                        </button>
                                    </div>
                                </form>

                                
                                <?php if(get_setting('google_login') == 1 || get_setting('facebook_login') == 1 || get_setting('twitter_login') == 1 || get_setting('apple_login') == 1): ?>
                                    <div id="social-box">
                                        <div class="divider">
                                            <span><?php echo e(translate('Or Join With')); ?></span>
                                        </div>

                                        <ul class="list-inline social-login text-center mb-4">
                                            <?php if(get_setting('facebook_login') == 1): ?>
                                                <li class="list-inline-item mx-1">
                                                    <a href="<?php echo e(route('social.login', ['provider' => 'facebook'])); ?>"><i class="lab la-facebook-f"></i></a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if(get_setting('google_login') == 1): ?>
                                                <li class="list-inline-item mx-1">
                                                    <a href="<?php echo e(route('social.login', ['provider' => 'google'])); ?>"><i class="lab la-google"></i></a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if(get_setting('twitter_login') == 1): ?>
                                                <li class="list-inline-item mx-1">
                                                    <a href="<?php echo e(route('social.login', ['provider' => 'twitter'])); ?>"><i class="lab la-twitter"></i></a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if(get_setting('apple_login') == 1): ?>
                                                <li class="list-inline-item mx-1">
                                                    <a href="<?php echo e(route('social.login', ['provider' => 'apple'])); ?>"><i class="lab la-apple"></i></a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <div class="auth-login-box text-center mt-3">
                                    <p class="fs-13 text-muted mb-1"><?php echo e(translate('Already have an account?')); ?></p>
                                    <a href="<?php echo e(route('user.login')); ?>" class="auth-link fw-700 fs-15"><?php echo e(translate('Log In')); ?></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6 d-none d-lg-flex p-0">
                            <div class="auth-image-side">
                                <img
                                    src="<?php echo e(get_setting('register_page_image') && is_numeric(get_setting('register_page_image'))
                                            ? uploaded_asset(get_setting('register_page_image'))
                                            : (get_setting('login_page_image') && is_numeric(get_setting('login_page_image'))
                                                ? uploaded_asset(get_setting('login_page_image'))
                                                : 'https://static.vecteezy.com/system/resources/thumbnails/003/689/228/small_2x/online-registration-or-sign-up-login-for-account-on-smartphone-app-user-interface-with-secure-password-mobile-application-for-ui-web-banner-access-cartoon-people-illustration-vector.jpg')); ?>"
                                    alt="<?php echo e(translate('Register Image')); ?>"
                                    class="auth-side-image"
                                >
                                <div class="auth-image-overlay"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script type="text/javascript">
    (function () {
        var url = "<?php echo e(route('user.registration')); ?>";

        var $name   = document.getElementById('name');
        var $email  = document.getElementById('email');
        var $otp    = document.getElementById('otp');
        var $msg    = document.getElementById('reg-msg');
        var social  = document.getElementById('social-box');

        var btnSend   = document.getElementById('btn-send-otp');
        var btnVerify = document.getElementById('btn-verify-otp');
        var btnResend = document.getElementById('btn-resend-otp');
        var btnChange = document.getElementById('btn-change-email');

        function showStep(n) {
            for (var i = 1; i <= 3; i++) {
                document.getElementById('step-' + i).classList.toggle('active', i === n);
                document.getElementById('dot-' + i).classList.toggle('active', i <= n);
            }
            if (social) social.style.display = (n === 1) ? 'block' : 'none';
            hideMsg();
        }

        function showMsg(text, type) {
            $msg.textContent = text;
            $msg.className = 'reg-msg ' + type;
        }

        function hideMsg() {
            $msg.className = 'reg-msg';
            $msg.textContent = '';
        }

        function callOtp(action, extra, done) {
            var params = new URLSearchParams(Object.assign({
                otp_action: action,
                name: $name.value,
                email: $email.value
            }, extra || {}));

            fetch(url + '?' + params.toString(), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (r) { return r.json(); })
            .then(done)
            .catch(function () {
                showMsg('Something went wrong. Please try again.', 'error');
                setLoading(false);
            });
        }

        var currentBtn = null, currentText = '';
        function setLoading(on, btn) {
            if (on) {
                currentBtn = btn; currentText = btn.textContent;
                btn.disabled = true; btn.textContent = '...';
            } else if (currentBtn) {
                currentBtn.disabled = false; currentBtn.textContent = currentText; currentBtn = null;
            }
        }

        // Resend countdown
        var timer = null;
        function startCountdown() {
            var left = 60;
            btnResend.disabled = true;
            clearInterval(timer);
            timer = setInterval(function () {
                left--;
                btnResend.textContent = 'Resend OTP (' + left + 's)';
                if (left <= 0) {
                    clearInterval(timer);
                    btnResend.disabled = false;
                    btnResend.textContent = 'Resend OTP';
                }
            }, 1000);
            btnResend.textContent = 'Resend OTP (60s)';
        }

        // STEP 1 -> send OTP
        btnSend.addEventListener('click', function () {
            if (!$name.value.trim()) { showMsg('Please enter your full name', 'error'); return; }
            if (!$email.value.trim()) { showMsg('Please enter your email', 'error'); return; }

            setLoading(true, btnSend);
            callOtp('send', {}, function (res) {
                setLoading(false);
                if (res.status == 1) {
                    document.getElementById('otp-email-text').textContent = $email.value;
                    $otp.value = '';
                    showStep(2);
                    showMsg(res.message, 'success');
                    startCountdown();
                } else {
                    showMsg(res.message, 'error');
                }
            });
        });

        // STEP 2 -> verify OTP
        btnVerify.addEventListener('click', function () {
            if ($otp.value.trim().length !== 6) { showMsg('Please enter the 6-digit OTP', 'error'); return; }

            setLoading(true, btnVerify);
            callOtp('verify', { otp: $otp.value.trim() }, function (res) {
                setLoading(false);
                if (res.status == 1) {
                    // lock name & email so they cannot be changed after verify
                    $name.readOnly = true;
                    $email.readOnly = true;
                    showStep(3);
                    showMsg(res.message, 'success');
                } else {
                    showMsg(res.message, 'error');
                }
            });
        });

        // Resend OTP
        btnResend.addEventListener('click', function () {
            callOtp('send', {}, function (res) {
                if (res.status == 1) { showMsg(res.message, 'success'); startCountdown(); }
                else { showMsg(res.message, 'error'); }
            });
        });

        // Change email
        btnChange.addEventListener('click', function () {
            clearInterval(timer);
            showStep(1);
        });

        // Check password before final submit
        document.getElementById('reg-form').addEventListener('submit', function (e) {
            var p1 = document.getElementById('password').value;
            var p2 = document.getElementById('password_confirmation').value;
            if (p1.length < 6) { e.preventDefault(); showMsg('Password must be at least 6 characters', 'error'); return; }
            if (p1 !== p2)     { e.preventDefault(); showMsg('Password and confirm password do not match', 'error'); return; }
        });

        // Enter key goes to the correct button
        $email.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); btnSend.click(); } });
        $name.addEventListener('keydown',  function (e) { if (e.key === 'Enter') { e.preventDefault(); btnSend.click(); } });
        $otp.addEventListener('keydown',   function (e) { if (e.key === 'Enter') { e.preventDefault(); btnVerify.click(); } });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home2/dpdc782/ecomall/resources/views/frontend/user_registration.blade.php ENDPATH**/ ?>