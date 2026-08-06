<?php
// بدء الجلسة (Session) لتذكر المستخدم بعد تسجيل الدخول
session_start();

// 1. الاتصال بقاعدة البيانات
try {
    $conn = new PDO("mysql:host=localhost;dbname=institute_db;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}

$errors = [];

// 2. معالجة البيانات عند الضغط على زر "تسجيل الدخول"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email == "" || $pass == "") {
        $errors[] = "يرجى ملء جميع الحقول.";
    } else {
        try {
            // البحث عن المستخدم بواسطة البريد الإلكتروني
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // إذا وُجد المستخدم، نتحقق من كلمة المرور المشفرة
            if ($user && password_verify($pass, $user['password'])) {
                
                // تخزين بيانات المستخدم في السيسشن للاستخدام في الصفحات الأخرى
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['fullname'];
                $_SESSION['user_role'] = $user['role'];

                // التوجيه إلى الصفحة الرئيسية للموقع (مثلاً index.php)
                header("Location: index.php");
                exit();
                
            } else {
                $errors[] = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
            }
        } catch (PDOException $e) {
            $errors[] = "حدث خطأ أثناء الاتصال.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول | معهد النخبة</title>
  <style>
    body { font-family: 'Cairo', sans-serif; margin: 0; background-color: #000000; display: flex; justify-content: center; align-items: center; height: 100vh; color: white; }
    .login-box { background-color: #b8962e; width: 420px; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); text-align: center; color: #0A1A44; }
    .login-box h2 { margin-bottom: 20px; color: #D4AF37; font-size: 26px; }
    .login-box input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; font-size: 15px; box-sizing: border-box; }
    .login-btn { width: 100%; padding: 12px; background-color: #000000; border: none; color: white; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
    .login-btn:hover { background-color: #050505; }
    .links { margin-top: 15px; font-size: 14px; }
    .links a { color: #000000; text-decoration: none; font-weight: bold; }
    .links a:hover { color: #D4AF37; }
    .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; text-align: right; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
  </style>
</head>
<body>

  <div class="login-box">
    <h2>تسجيل الدخول</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert">
            <?php foreach ($errors as $error): ?>
                <p style="margin: 0;"><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit" class="login-btn">دخول</button>
    </form>

    <div class="links">
      <p>ليس لديك حساب؟ <a href="instituste.php">إنشاء حساب جديد</a></p>
    </div>
  </div>

</body>
</html>