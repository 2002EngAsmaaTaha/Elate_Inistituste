<?php
// 1. تعريف المتغيرات الأساسية وتعيين قيم فارغة لها لتجنب ظهور أي خطأ (Warning)
$status_message = "";

// 2. الاتصال بقاعدة البيانات
$host = "localhost";
$dbname = "contact_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("<div style='color:white; background:red; padding:10px;'>فشل الاتصال بقاعدة البيانات: " . $e->getMessage() . "</div>");
}

// 3. معالجة إرسال الفورم عند الضغط على زر "إرسال"
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $message_text = trim($_POST['message_text']);
    
    // التحقق من أن جميع الحقول ممتلئة
    if (!empty($full_name) && !empty($email) && !empty($message_text)) {
        try {
            // تجهيز استعلام الإدخال الآمن لمنع الـ SQL Injection
            $stmt = $conn->prepare("INSERT INTO messages (full_name, email, message_text) VALUES (:name, :email, :text)");
            $stmt->execute([
                ':name' => $full_name,
                ':email' => $email,
                ':text' => $message_text
            ]);
            
            // رسالة نجاح تظهر بالتصميم الذهبي
            $status_message = "<div style='color: #D4AF37; background: #222; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; border: 1px solid #D4AF37; font-weight: bold;'>🎉 تم إرسال رسالتك بنجاح! شكراً لتواصلك معنا.</div>";
        } catch (PDOException $e) {
            $status_message = "<div style='color: #ff4d4d; background: #222; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center;'>حدث خطأ أثناء الإرسال: " . $e->getMessage() . "</div>";
        }
    } else {
        $status_message = "<div style='color: #ffcc00; background: #222; padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center;'>الرجاء تعبئة كافة الحقول المطلوبة.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تواصل معنا | معهد النخبة</title>

  <style>
    /* تم دمج التنسيقات هنا لضمان عمل الأشكال والألوان فوراً وبشكل مستقر */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #111111 !important;
      color: #ffffff !important;
    }

    header {
      background-color: #000000 !important;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #D4AF37 !important;
    }

    header h1 {
      color: #D4AF37 !important;
      font-size: 26px;
    }

    nav a {
      color: #ffffff !important;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #D4AF37 !important;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 20px;
    }

    h2 {
      color: #D4AF37 !important;
      margin-bottom: 20px;
      text-align: center;
      font-size: 28px;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .contact-box {
      background-color: #1a1a1a !important;
      padding: 25px;
      border-radius: 10px;
      border: 1px solid #333333 !important;
    }

    .contact-box h3 {
      color: #D4AF37 !important;
      margin-bottom: 15px;
      font-size: 20px;
    }

    .contact-box p {
      color: #cccccc !important;
      line-height: 1.7;
      margin-bottom: 10px;
    }
    .contact-box input,
    .contact-box textarea {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #444444 !important;
      background-color: #111111 !important;
      color: #ffffff !important;
      font-size: 15px;
      font-family: inherit;
    }
    
    .contact-box input:focus,
    .contact-box textarea:focus {
        border-color: #D4AF37 !important;
        outline: none;
    }

    .send-btn {
      width: 100%;
      padding: 12px;
      background-color: #D4AF37 !important;
      border: none;
      color: #000000 !important;
      font-size: 16px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.3s;
    }

    .send-btn:hover {
      background-color: #b8962e !important;
    }

    iframe {
      width: 100%;
      height: 250px;
      border-radius: 10px;
      border: 2px solid #D4AF37 !important;
      margin-top: 10px;
    }

    footer {
      background-color: #000000 !important;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      border-top: 2px solid #D4AF37 !important;
      color: #cccccc !important;
      font-size: 14px;
    }
  </style>
</head>

<body>

<header>
  <h1>معهد النخبة</h1>
  <nav>
    <a href="#">الرئيسية</a>
    <a href="#">الدورات</a>
    <a href="#">عن المعهد</a>
    <a href="#">تواصل معنا</a>
  </nav>
</header>

<div class="container">

  <h2>تواصل معنا</h2>
  
  <?php echo $status_message; ?>

  <div class="contact-grid">

    <div class="contact-box">
      <h3>أرسل رسالة</h3>

      <form action="" method="POST">
          <input type="text" name="full_name" placeholder="الاسم الكامل" required>
          <input type="email" name="email" placeholder="البريد الإلكتروني" required>
          <textarea name="message_text" rows="5" placeholder="اكتب رسالتك هنا..." required></textarea>

          <button type="submit" name="submit_contact" class="send-btn">إرسال الرسالة</button>
      </form>
    </div>

    <div class="contact-box">
      <h3>معلومات التواصل</h3>

      <p>📍 العنوان: دمشق – شارع النخبة</p>
      <p>📞 الهاتف: 0999 999 999</p>
      <p>✉ البريد الإلكتروني: info@eliteacademy.com</p>

      <h3 style="margin-top:20px;">موقعنا على الخريطة</h3>

      <iframe 
        src="https://maps.google.com/maps?q=Damascus&t=&z=13&ie=UTF8&iwloc=&output=embed">
      </iframe>
    </div>

  </div>

</div>

<footer>
  © 2026 معهد النخبة للتدريب والتعليم – جميع الحقوق محفوظة
</footer>

</body>
</html>