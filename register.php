<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('dashboard');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }

    // Validate CSRF
    if (!validateCsrfToken($_POST['csrf_token'])) {
        $errors[] = "Security token mismatch. Please try again.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Check if username or email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        $errors[] = "Username or Email already exists.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $otp = rand(100000, 999999);
        $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, otp, otp_expiry, is_verified) VALUES (?, ?, ?, ?, ?, 0)");
        if ($stmt->execute([$username, $email, $hashed_password, $otp, $expiry])) {
            require_once __DIR__ . '/includes/mailer.php';
            sendOtpMail($email, $otp, 'verification');

            $_SESSION['pending_email'] = $email;
            setFlash('success', 'Registration successful! Please verify your email with the OTP sent.');
            redirect('verify-otp.php?type=verify');
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GlobalBiz</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 20px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .bg-shape-1 {
            position: absolute;
            top: -10%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(67, 97, 238, 0.05);
            border-radius: 50%;
            filter: blur(60px);
            z-index: -1;
        }

        .bg-shape-2 {
            position: absolute;
            bottom: -10%;
            right: -5%;
            width: 500px;
            height: 500px;
            background: rgba(67, 97, 238, 0.05);
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            color: #0f172a;
        }

        .login-wrapper {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            display: flex;
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .login-left {
            flex: 1;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .login-right {
            flex: 1;
            padding: 30px;
            background: #ffffff;
        }

        .welcome-title {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .welcome-title span {
            color: #4361ee;
        }

        .welcome-text {
            color: #64748b;
            font-size: 0.95rem;
            max-width: 300px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        .illustration-container {
            position: relative;
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
        }

        .glass-card-main {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(67, 97, 238, 0.08);
            position: relative;
            z-index: 2;
        }

        .glass-card-mini {
            background: #ffffff;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            position: absolute;
            z-index: 3;
        }

        .mini-card-1 {
            bottom: -20px;
            left: 20px;
            width: 120px;
            height: 80px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
        }

        .bar {
            width: 12px;
            border-radius: 4px;
            background: #e2e8f0;
        }

        .bar-1 {
            height: 30%;
            background: #4361ee;
        }

        .bar-2 {
            height: 60%;
            background: #4361ee;
        }

        .bar-3 {
            height: 45%;
            background: #4361ee;
        }

        .bar-4 {
            height: 80%;
            background: #4361ee;
        }

        .mini-card-2 {
            bottom: 20px;
            right: -10px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .success-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .icon-box-large {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #4361ee;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-right: 15px;
        }

        .skeleton-line {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        .skeleton-line.short {
            width: 60%;
        }

        .skeleton-line.long {
            width: 100%;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            border-color: #4361ee;
        }

        .input-group-text {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #64748b;
        }

        .btn-primary {
            background: #4361ee;
            border: none;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 100px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #3f37c9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #94a3b8;
            font-size: 0.8rem;
            margin: 25px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider::before {
            margin-right: .5em;
        }

        .divider::after {
            margin-left: .5em;
        }

        .social-btn {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 10px;
            border-radius: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            width: 100%;
        }

        .social-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .social-btn img {
            width: 18px;
            height: 18px;
        }

        .user-icon-top {
            width: 60px;
            height: 60px;
            background: #eff6ff;
            color: #4361ee;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 20px;
            position: relative;
        }

        .user-icon-top::before,
        .user-icon-top::after {
            content: '';
            position: absolute;
            width: 4px;
            height: 4px;
            background: #cbd5e1;
            border-radius: 50%;
        }

        .user-icon-top::before {
            left: -15px;
            top: 20px;
            box-shadow: 5px -10px 0 #cbd5e1;
        }

        .user-icon-top::after {
            right: -15px;
            top: 20px;
            box-shadow: -5px -10px 0 #cbd5e1;
        }

        .cityscape {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 100' preserveAspectRatio='none'%3E%3Cpath d='M0,100 L0,80 L20,80 L20,60 L40,60 L40,90 L60,90 L60,50 L90,50 L90,70 L110,70 L110,40 L140,40 L140,80 L160,80 L160,30 L190,30 L190,70 L210,70 L210,20 L240,20 L240,60 L260,60 L260,50 L280,50 L280,90 L300,90 L300,40 L330,40 L330,70 L350,70 L350,10 L380,10 L380,60 L400,60 L400,80 L420,80 L420,50 L450,50 L450,30 L480,30 L480,70 L500,70 L500,90 L520,90 L520,40 L550,40 L550,60 L570,60 L570,20 L600,20 L600,80 L620,80 L620,50 L650,50 L650,70 L670,70 L670,30 L700,30 L700,60 L720,60 L720,90 L740,90 L740,40 L770,40 L770,80 L790,80 L790,20 L820,20 L820,50 L840,50 L840,70 L860,70 L860,10 L890,10 L890,60 L910,60 L910,80 L930,80 L930,40 L960,40 L960,90 L980,90 L980,60 L1000,60 L1000,100 Z' fill='%23f1f5f9' opacity='0.8'/%3E%3C/svg%3E");
            background-size: cover;
            background-position: bottom;
            z-index: 0;
            pointer-events: none;
        }

        @media (max-width: 991px) {
            .login-wrapper {
                flex-direction: column;
                margin: 20px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="bg-shape-1"></div>
    <div class="bg-shape-2"></div>

    <div class="container my-4">
        <div class="login-wrapper">
            <!-- Left Side - Illustration -->
            <div class="login-left">
                <h1 class="welcome-title">Create an <span>Account</span></h1>
                <p class="welcome-text">Join the GlobalBiz community today and start growing your business with us.</p>

                <div class="illustration-container mt-4">
                    <div class="glass-card-main d-flex align-items-center">
                        <div class="icon-box-large">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="skeleton-line long"></div>
                            <div class="skeleton-line short"></div>
                        </div>
                    </div>

                    <div class="glass-card-mini mini-card-1">
                        <div class="bar bar-1"></div>
                        <div class="bar bar-2"></div>
                        <div class="bar bar-3"></div>
                        <div class="bar bar-4"></div>
                    </div>

                    <div class="glass-card-mini mini-card-2">
                        <div class="success-circle">
                            <i class="bi bi-person-plus"></i>
                        </div>
                    </div>
                </div>

                <div class="cityscape"></div>
            </div>

            <!-- Right Side - Form -->
            <div class="login-right">
                <div class="text-center mb-4">
                    <div class="user-icon-top">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Register your account</h3>
                    <p class="text-muted small">Enter your details to get started</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger small py-2 mb-4">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error):
                                echo "<li>$error</li>";
                            endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['flash'])): ?>
                    <div class="alert alert-<?php echo $_SESSION['flash']['type']; ?> rounded-3 border-0 small py-2 mb-4">
                        <?php echo $_SESSION['flash']['message'];
                        unset($_SESSION['flash']); ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 pe-2"><i
                                    class="bi bi-person text-muted"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 ps-1 shadow-none"
                                placeholder="johndoe" required
                                value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 pe-2"><i
                                    class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-1 shadow-none"
                                placeholder="name@example.com" required
                                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 pe-2"><i
                                    class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-1 shadow-none"
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 pe-2"><i
                                    class="bi bi-shield-lock text-muted"></i></span>
                            <input type="password" name="confirm_password"
                                class="form-control border-start-0 ps-1 shadow-none" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit"
                        class="btn btn-primary w-100 d-flex justify-content-between align-items-center">
                        <span class="mx-auto">Register Now</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="mb-0 text-muted small">Already have an account? <a href="login.php"
                            class="text-decoration-none fw-bold" style="color: #4361ee;">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>