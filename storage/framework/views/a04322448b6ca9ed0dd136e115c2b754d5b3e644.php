<table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#e8ebef">
    <?php
    $logo = get_setting('header_logo');
    ?>
    <tr>
        <td align="center" valign="top" style="padding:50px 10px;">
            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                    <td align="center">
                        <table width="600" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td bgcolor="#ffffff" style="border-radius:12px; overflow:hidden; font-family:Arial,sans-serif;">

                                    <!-- Header -->
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td style="background-color:#2e57ae; padding:24px 30px;">
                                                <?php if($logo): ?>
                                                    <img src="<?php echo e(uploaded_asset($logo)); ?>" height="28" alt="<?php echo e(env('APP_NAME')); ?>" style="display:block;" />
                                                <?php else: ?>
                                                    <span style="color:#ffffff; font-size:20px; font-weight:bold;"><?php echo e(env('APP_NAME')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- END Header -->

                                    <!-- Body -->
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td style="padding:40px 30px 20px 30px; text-align:center;">
                                                <div style="font-size:22px; font-weight:bold; color:#1f2125; padding-bottom:12px;">
                                                    <?php echo e(translate('Your EcoMall registration OTP')); ?>

                                                </div>
                                                <div style="font-size:15px; line-height:22px; color:#5c6470; padding-bottom:28px;">
                                                    <?php echo e(translate('Hello')); ?> <?php echo e($name ?? translate('there')); ?>,<br>
                                                    <?php echo e(translate('use this code to complete your registration')); ?>.
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="center" style="padding-bottom:28px;">
                                                <table border="0" cellspacing="0" cellpadding="0">
                                                    <tr>
                                                        <td style="background-color:#f2f4f8; border:1px solid #e2e6ec; border-radius:8px; padding:18px 36px;">
                                                            <span style="font-size:34px; font-weight:bold; letter-spacing:10px; color:#2e57ae; font-family:'Courier New', monospace;">
                                                                <?php echo e($code); ?>

                                                            </span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:0 30px 40px 30px; text-align:center;">
                                                <div style="font-size:13px; line-height:20px; color:#8a92a0;">
                                                    <?php echo e(translate('This code is valid for 10 minutes. If you did not request it, please ignore this email.')); ?>

                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- END Body -->

                                    <!-- Footer -->
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td style="border-top:1px solid #eceff3; padding:20px 30px; text-align:center;">
                                                <span style="font-size:12px; color:#a3aab5;"><?php echo e(env('APP_NAME')); ?> &middot; <?php echo e(env('APP_URL')); ?></span>
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- END Footer -->

                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<?php /**PATH /home2/dpdc782/ecomall/resources/views/emails/otp_signup.blade.php ENDPATH**/ ?>