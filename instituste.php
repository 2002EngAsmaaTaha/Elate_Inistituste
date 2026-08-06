<?php
// 1. الاتصال بقاعدة البيانات
try {
    $conn = new PDO("mysql:host=localhost;dbname=elite_institute_all;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("فشل الاتصال: " . $e->getMessage());
}

$errors = [];
$success_message = "";

// 2. معالجة البيانات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'] ?? '';
    $email    = $_POST['email'] ?? '';
    $pass     = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';   // تم إصلاح الشرط بإضافة || التي تعني (أو)
    if ($fullname == "" || $email == "" || $pass == "") {
        $errors[] = "يرجى ملء جميع الحقول.";
    } else {
        try {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$fullname, $email, $hashed_password, $role])) {
                $success_message = "تم إنشاء الحساب بنجاح!";
            }
        } catch (PDOException $e) {
            $errors[] = "البريد الإلكتروني مسجل مسبقاً أو حدث خطأ.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إنشاء حساب | معهد النخبة</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body { 
      font-family: 'Cairo', sans-serif; 
      margin: 0; 
      background-color: #111111; /* تم تعديله ليتناسق مع السحب الأسود الفاخر للموقع */
      display: flex; 
      justify-content: center; 
      align-items: center; 
      height: 100vh; 
      color: white; 
    }
    .register-box { 
      background-color: #b8962e; 
      width: 420px; 
      padding: 30px; 
      border-radius: 12px; 
      box-shadow: 0 4px 15px rgba(0,0,0,0.5); 
      text-align: center; 
      color: #0A1A44; 
    }
    .register-box h2 { 
      margin-top: 0;
      margin-bottom: 20px; 
      color: #000000; 
      font-size: 26px; 
    }
    .register-box input, .register-box select { 
      width: 100%; 
      padding: 12px; 
      margin: 10px 0; 
      border-radius: 6px; 
      border: 1px solid #ccc; 
      font-size: 15px; 
      font-family: 'Cairo', sans-serif;
      box-sizing: border-box; 
    }
    .register-btn { 
      width: 100%; 
      padding: 12px; 
      background-color: #D4AF37; 
      border: none; 
      color: black; /* تم تعديله للأسود ليصبح النص واضحاً فوق اللون الذهبي */
      font-size: 16px; 
      font-weight: bold; 
      border-radius: 6px; 
      cursor: pointer; 
      margin-top: 10px; 
      font-family: 'Cairo', sans-serif;
    }
    .register-btn:hover { 
      background-color: #b8962e; 
    }
    .links { 
      margin-top: 15px; 
      font-size: 14px; 
    }
    .links a { 
      color: #000000; 
      text-decoration: none; 
      font-weight: bold; 
    }
    .links a:hover { 
      color: #D4AF37; 
    }
    .alert { 
      padding: 10px; 
      border-radius: 6px; 
      margin-bottom: 15px; 
      font-size: 14px; 
      text-align: right; 
    }
    .alert-danger { 
      background-color: #f8d7da; 
      color: #721c24; 
      border: 1px solid #f5c6cb; 
    }
    .alert-success { 
      background-color: #d4edda; 
      color: #155724; 
      border: 1px solid #c3e6cb; 
    }
  </style>
</head>
<body>

  <div class="register-box">
    <h2>إنشاء حساب جديد</h2>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p style="margin: 0;"><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success">
            <p style="margin: 0;"><?php echo $success_message; ?></p>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="text" name="fullname" placeholder="الاسم الكامل" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <select name="role" required>
          <option value="طالب">طالب</option>
          <option value="مدرّس">مدرّس</option>
        </select>
        <button type="submit" class="register-btn">إنشاء حساب</button>
    </form>
    
    <div class="links">
        <p>لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
    </div>
  </div>
</body>
</html>