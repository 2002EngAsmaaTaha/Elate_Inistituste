<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'مدرّس') {
    header("Location: login.php");
    exit();
}
// 1. الاتصال بقاعدة البيانات
$host = "localhost";
$dbname = "teacher_dashboard";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("<div style='color:white; background:red; padding:10px;'>فشل الاتصال بقاعدة البيانات. الخطأ: " . $e->getMessage() . "</div>");
}

// 2. معالجة نموذج رفع درس جديد
$status_message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lesson_title'])) {
    $lesson_title = trim($_POST['lesson_title']);
    
    if (!empty($lesson_title)) {
        try {
            $ins_lesson = $conn->prepare("INSERT INTO lessons (title) VALUES (:title)");
            $ins_lesson->execute([':title' => "📘 " . $lesson_title]);
            
            $ins_note = $conn->prepare("INSERT INTO notifications (message) VALUES (:msg)");
            $ins_note->execute([':msg' => "📢 تم رفع درس جديد بنجاح: " . $lesson_title]);
            
            $status_message = "<p style='color: #D4AF37; text-align: center; font-weight: bold; background: #222; padding: 10px; border-radius: 5px; border: 1px solid #D4AF37;'>تم رفع الدرس بنجاح وبث الإشعار! 🎉</p>";
        } catch (PDOException $e) {
            $status_message = "<p style='color: #ff4d4d; text-align: center; background: #222; padding: 10px; border-radius: 5px;'>حدث خطأ: " . $e->getMessage() . "</p>";
        }
    }
}

// 3. جلب البيانات من الجداول لعرضها
$lessons = $conn->query("SELECT * FROM lessons ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$notifications = $conn->query("SELECT * FROM notifications ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// 4. تعريف الإحصائيات هنا (قبل استخدامها في الأسفل لمنع الـ Warning)
$total_lessons = count($lessons);
$total_students = count($students);
$active_courses = 4; 
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة المدرّس | معهد النخبة</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #111111 !important;
      color: #ffffff !important;
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 260px;
      background-color: #000000 !important;
      border-left: 3px solid #D4AF37 !important;
      height: 100vh;
      padding: 20px;
      position: fixed;
      top: 0;
      right: 0;
      z-index: 100;
    }

    .sidebar h2 {
      color: #D4AF37 !important;
      text-align: center;
      margin-bottom: 30px;
      font-size: 24px;
    }

    .sidebar a {
      display: block;
      padding: 12px;
      margin: 10px 0;
      color: #ffffff !important;
      text-decoration: none;
      background-color: #1a1a1a !important;
      border-radius: 6px;
      transition: 0.3s ease;
      font-weight: 500;
    }

    .sidebar a:hover {
      background-color: #D4AF37 !important;
      color: #000000 !important;
    }

    /* Main content */
    .main {
      margin-right: 280px;
      padding: 30px;
      width: calc(100% - 280px);
      background-color: #111111;
    }

    .header {
      background-color: #1a1a1a !important;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 1px solid #333333 !important;
    }

    .header h2 {
      color: #D4AF37 !important;
    }

    .section {
      background-color: #1a1a1a !important;
      padding: 20px;
      border-radius: 10px;
      border: 1px solid #333333 !important;
      margin-bottom: 25px;
    }
    .section h3 {
      color: #D4AF37 !important;
      margin-bottom: 15px;
      font-size: 18px;
      border-bottom: 1px solid #222;
      padding-bottom: 8px;
    }

    .lesson-item, .student-item {
      background-color: #222222 !important;
      padding: 14px;
      border-radius: 6px;
      margin-bottom: 10px;
      border-right: 4px solid #D4AF37 !important;
      color: #ffffff;
    }

    .upload-box {
      background-color: #222222 !important;
      padding: 25px;
      border-radius: 10px;
      text-align: center;
      border: 2px dashed #D4AF37 !important;
      margin-top: 10px;
    }

    .upload-box p {
      margin-bottom: 15px;
      color: #cccccc;
    }

    .upload-box input[type="text"] {
      width: 70%;
      padding: 12px;
      background-color: #111111 !important;
      border: 1px solid #444444 !important;
      color: #ffffff !important;
      border-radius: 6px;
      margin-bottom: 15px;
      font-size: 14px;
      text-align: center;
    }

    .upload-btn {
      background-color: #D4AF37 !important;
      color: #000000 !important;
      padding: 12px 25px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      font-size: 15px;
      transition: 0.3s;
    }
    
    .upload-btn:hover {
      background-color: #bfa032 !important;
    }

    .stats {
      display: flex;
      gap: 20px;
    }

    .stat-box {
      flex: 1;
      background-color: #222222 !important;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
      border: 1px solid #333333 !important;
    }

    .stat-box h4 {
      color: #D4AF37 !important;
      margin-bottom: 10px;
      font-size: 16px;
    }
    
    .stat-box p {
      font-size: 28px;
      font-weight: bold;
      color: #ffffff;
    }

    .notifications .note {
      background-color: #222222 !important;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 10px;
      border-right: 4px solid #D4AF37 !important;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <h2>معهد النخبة</h2>
    <a href="#">لوحة التحكم</a>
    <a href="#">الدروس</a>
    <a href="#">رفع محتوى</a>
    <a href="#">الطلاب</a>
    <a href="#">الإحصائيات</a>
    <a href="#">الإشعارات</a>
    <a href="#" style="background-color:#D4AF37 !important; color:black !important; font-weight: bold;">تسجيل الخروج</a>
  </div>

  <div class="main">

    <div class="header">
      <h2>مرحباً، أستاذ أحمد 👋</h2>
      <p style="color: #aaa;">آخر نشاط: قبل قليل</p>
    </div>

    <div class="section">
      <h3>الدروس التي قمت بإضافتها</h3>
      <?php if (!empty($lessons)): ?>
          <?php foreach ($lessons as $lesson): ?>
              <div class="lesson-item"><?php echo htmlspecialchars($lesson['title']); ?></div>
          <?php endforeach; ?>
      <?php else: ?>
          <p style="color: #aaa;">لا توجد دروس مرفوعة حالياً.</p>
      <?php endif; ?>
    </div>

    <div class="section">
      <h3>رفع درس جديد</h3>
      <?php echo $status_message; ?>
      <div class="upload-box">
        <form action="" method="POST">
            <p>📝 أدخل عنوان الدرس الجديد ليتم نشره في لوحة الطلاب فوراً:</p>
            <input type="text" name="lesson_title" placeholder="مثال: درس 4: المصفوفات والدوال في البرمجة" required><br>
            <button type="submit" class="upload-btn">رفع ونشر الدرس الجديد</button>
        </form>
      </div>
    </div>

    <div class="section">
      <h3>طلابك النشطين</h3>
      <?php if (!empty($students)): ?>
          <?php foreach ($students as $student): ?>
              <div class="student-item">👤 <?php echo htmlspecialchars($student['name']); ?> – <span style="color: #D4AF37;"><?php echo htmlspecialchars($student['course_name']); ?></span></div>
          <?php endforeach; ?>
      <?php else: ?>
          <p style="color: #aaa;">لا يوجد طلاب مسجلين بعد في هذه الدورة.</p>
      <?php endif; ?>
    </div>
    <div class="section">
      <h3>الإحصائيات الحالية للمعهد</h3>
      <div class="stats">
        <div class="stat-box">
          <h4>عدد الطلاب الكلي</h4>
          <p><?php echo $total_students; ?></p>
        </div>
        <div class="stat-box">
          <h4>الدروس المرفوعة</h4>
          <p><?php echo $total_lessons; ?></p>
        </div>
        <div class="stat-box">
          <h4>الدورات النشطة</h4>
          <p><?php echo $active_courses; ?></p>
        </div>
      </div>
    </div>

    <div class="section notifications">
      <h3>آخر الإشعارات</h3>
      <?php if (!empty($notifications)): ?>
          <?php foreach ($notifications as $note): ?>
              <div class="note"><?php echo htmlspecialchars($note['message']); ?></div>
          <?php endforeach; ?>
      <?php else: ?>
          <div class="note" style="color: #aaa;">لا توجد إشعارات جديدة بانتظارك.</div>
      <?php endif; ?>
    </div>

  </div>

</body>
</html>