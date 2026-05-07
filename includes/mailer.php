<?php
/**
 * SMTP Mailer Utility
 * Uses PHP mail() function with proper headers for SMTP delivery.
 * For shared hosting, this is usually pre-configured to work with the local MTA.
 */

require_once __DIR__ . '/config.php';

function sendMail($to, $subject, $message) {
    $from_name = APP_NAME;
    $from_email = 'no-reply@gobizmart.com';
    
    // Headers for HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
    $headers .= "Reply-To: {$from_email}" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Template for the email
    $html_message = "
    <html>
    <head>
        <style>
            .email-container { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden; }
            .header { background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%); color: white; padding: 30px; text-align: center; }
            .content { padding: 30px; }
            .footer { background: #f8f9fa; color: #777; padding: 20px; text-align: center; font-size: 12px; }
            .btn { display: inline-block; padding: 12px 30px; background: #4361ee; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; margin-top: 20px; }
            .otp-code { font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #4361ee; margin: 20px 0; display: block; }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='header'>
                <h1>" . APP_NAME . "</h1>
            </div>
            <div class='content'>
                {$message}
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                <p>This is an automated message, please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return @mail($to, $subject, $html_message, $headers);
}

/**
 * Send OTP for verification or password reset
 */
function sendOtpMail($to, $otp, $type = 'verification') {
    if ($type == 'reset') {
        $subject = "Password Reset OTP - " . APP_NAME;
        $message = "
            <h2>Password Reset Request</h2>
            <p>You requested to reset your password. Use the OTP code below to proceed:</p>
            <span class='otp-code'>{$otp}</span>
            <p>This code will expire in 15 minutes. If you did not request this, please ignore this email.</p>
        ";
    } else {
        $subject = "Verify Your Account - " . APP_NAME;
        $message = "
            <h2>Welcome to " . APP_NAME . "!</h2>
            <p>Thank you for joining us. Please verify your email address using the OTP code below:</p>
            <span class='otp-code'>{$otp}</span>
            <p>This code will expire in 15 minutes.</p>
        ";
    }
    
    return sendMail($to, $subject, $message);
}

/**
 * Notify user of business approval
 */
function notifyUserApproval($to, $business_name) {
    $subject = "Your Listing is Approved! - " . APP_NAME;
    $message = "
        <h2>Great News!</h2>
        <p>Your business listing <strong>{$business_name}</strong> has been approved by our team and is now live on the platform.</p>
        <p>You can now view your listing and share it with your customers.</p>
        <a href='" . APP_URL . "' class='btn'>Visit Website</a>
    ";
    return sendMail($to, $subject, $message);
}

/**
 * Notify user of business rejection
 */
function notifyUserRejection($to, $business_name) {
    $subject = "Update on your Business Listing - " . APP_NAME;
    $message = "
        <h2>Hello,</h2>
        <p>We reviewed your listing <strong>{$business_name}</strong> and unfortunately, we couldn't approve it at this time.</p>
        <p>Please ensure your listing details comply with our guidelines and try again.</p>
        <p>You can edit your listing from your dashboard.</p>
        <a href='" . APP_URL . "/user/listings.php' class='btn'>Go to Dashboard</a>
    ";
    return sendMail($to, $subject, $message);
}

