<?php
declare(strict_types=1);
session_start();

// عدّلي المسار حسب مشروعچ
require __DIR__ . '/config/db.php'; // لازم يوفر $pdo (PDO)

// مصفوفات للأخطاء والنجاح
$login_errors = [];
$register_errors = [];
$register_success = null;

// لو اكو POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $form_type = $_POST['form_type'] ?? '';

    // ================== تسجيل الدخول ==================
    if ($form_type === 'login') {
        $email = trim($_POST['login_email'] ?? '');
        $password = $_POST['login_password'] ?? '';

        if ($email === '' || $password === '') {
            $login_errors[] = 'يرجى إدخال البريد الإلكتروني وكلمة المرور.';
        } else {
            // نجيب المستخدم حسب الإيميل
            $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role, is_active 
                                   FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $login_errors[] = 'بيانات تسجيل الدخول غير صحيحة.';
            } elseif ((int)$user['is_active'] !== 1) {
                $login_errors[] = 'حسابك غير مفعل، يرجى مراجعة الإدارة.';
            } elseif (!password_verify($password, $user['password_hash'])) {
                $login_errors[] = 'بيانات تسجيل الدخول غير صحيحة.';
            } else {
                // نجاح – نخزن بالسيشن
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                // هنا سوي ريدايركت للصفحة المناسبة
                // مثلاً: لو طالب -> صفحة اختيار الكراج
                // header('Location: user_home.php'); exit;
                header('Location: index.php');
                exit;
            }
        }
    }

    // ================== إنشاء حساب جديد ==================
    if ($form_type === 'register') {
        $name = trim($_POST['reg_name'] ?? '');
        $email = trim($_POST['reg_email'] ?? '');
        $password = $_POST['reg_password'] ?? '';

        // تحققات بسيطة
        if ($name === '') {
            $register_errors[] = 'يرجى إدخال اسم المستخدم.';
        }
        if ($email === '') {
            $register_errors[] = 'يرجى إدخال البريد الإلكتروني.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $register_errors[] = 'صيغة البريد الإلكتروني غير صحيحة.';
        }
        if ($password === '') {
            $register_errors[] = 'يرجى إدخال كلمة المرور.';
        } elseif (strlen($password) < 6) {
            $register_errors[] = 'يجب أن تكون كلمة المرور 6 أحرف على الأقل.';
        }

        if (empty($register_errors)) {
            // نتأكد الإيميل مو مكرر
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $register_errors[] = 'هذا البريد الإلكتروني مستخدم بالفعل.';
            } else {
                // نعمل هاش للباسورد
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // إدخال المستخدم (role = user, is_active = 1)
                $stmt = $pdo->prepare("
                    INSERT INTO users (name, email, password_hash, role, is_active, created_at)
                    VALUES (?, ?, ?, 'user', 1, NOW())
                ");
                $stmt->execute([$name, $email, $hash]);

                $register_success = 'تم إنشاء الحساب بنجاح، يمكنك الآن تسجيل الدخول.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" type="image/png" href="assets/image/favicon.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/style_regis.css">
    <link rel="stylesheet" href="assets/style_index.css">
</head>

<body>

<header>
    <div class="navbar">
        <div class="logo"><a href="#"><img src="assets/image/favicon_trnB.png" alt="UNIPARK LOGO"></a></div>
        <ul class="links">
            <li><a href="index.php">الرئيسية</a></li>
            <li><a href="#">الحجوزات</a></li>
            <li><a href="#">من نحن</a></li>
            <li><a href="#">تواصل معنا</a></li>
        </ul>
        <a href="registration.php" class="login_btn">تسجيل الدخول / انشاء حساب</a>
        <div class="toggle_btn">
            <i class="fa-solid fa-bars"></i>
        </div>
    </div>

    <div class="dropdown_menu">
        <li><a href="index.php">الرئيسية</a></li>
        <li><a href="#">الحجوزات</a></li>
        <li><a href="#">من نحن</a></li>
        <li><a href="#">تواصل معنا</a></li>
        <li><a href="registration.php" class="login_btn">تسجيل الدخول / انشاء حساب</a></li>
    </div>
</header>

<div class="page">
    <div class="container">

        <!-- صندوق تسجيل الدخول -->
        <div class="from-box login">
            <form action="" method="post">
                <input type="hidden" name="form_type" value="login">
                <h1>login-تسجيل الدخول</h1>

                <?php if (!empty($login_errors)): ?>
                    <div class="error-box">
                        <?php foreach ($login_errors as $e): ?>
                            <p><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="email" name="login_email" placeholder="البريد الإلكتروني"
                           required
                           value="<?php echo isset($_POST['login_email']) ? htmlspecialchars($_POST['login_email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class='bx bxs-user'></i>
                </div>

                <div class="input-box">
                    <input type="password" name="login_password" placeholder="كلمة المرور" required>
                    <i class='bx bxs-lock'></i>
                </div>

                <div class="forgot-link">
                    <a href="forgot_password.php">هل نسيت كلمة المرور ؟</a>
                </div>
                <button type="submit" class="btn">login-دخول</button>
                <p>او سجل باستخدام منصات التواصل </p>
                <div class="social-icons">
                    <a href="#"><i class="bx bxl-google"></i></a>
                </div>
            </form>
        </div>

        <!-- صندوق إنشاء حساب -->
        <div class="from-box Register">
            <form action="" method="post">
                <input type="hidden" name="form_type" value="register">
                <h1>Registration-انشاء حساب</h1>

                <?php if (!empty($register_errors)): ?>
                    <div class="error-box">
                        <?php foreach ($register_errors as $e): ?>
                            <p><?php echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($register_success): ?>
                    <div class="success-box">
                        <p><?php echo htmlspecialchars($register_success, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="reg_name" placeholder="اسم المستخدم" required
                           value="<?php echo isset($_POST['reg_name']) ? htmlspecialchars($_POST['reg_name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="reg_email" placeholder="البريد الالكتروني" required
                           value="<?php echo isset($_POST['reg_email']) ? htmlspecialchars($_POST['reg_email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <i class='bx bxs-envelope'></i>
                </div>

                <div class="input-box">
                    <input type="password" name="reg_password" placeholder="كلمة المرور" required>
                    <i class='bx bxs-lock'></i>
                </div>

                <button type="submit" class="btn">Register-انشاء</button>
                <p>او انشاء حساب باستخدام منصات التواصل </p>
                <div class="social-icons">
                    <a href="#"><i class="bx bxl-google"></i></a>
                </div>
            </form>
        </div>

        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <a href="#"><img src="assets/image/favicon_trn.png" alt=""></a>
                <h1>مرحبا ,اهلا بك</h1>
                <p>ليس لديك حساب ؟</p>
                <button class="btn Register-btn">Register-انشاء حساب</button>
            </div>

            <div class="toggle-panel toggle-right">
                <a href="#"><img src="assets/image/favicon_trn.png" alt=""></a>
                <h1>اهلا بعودتك</h1>
                <p> لديك حساب</p>
                <button class="btn login-btn">login-تسجيل دخول</button>
            </div>
        </div>

    </div>
</div>

<script src="assets/script.js"></script>

</body>
</html>
