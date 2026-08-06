<?php
/**
 * إعدادات الاتصال بقاعدة البيانات
 */
$host    = 'localhost';
$db      = 'elite_institute_all';
$user    = 'root'; 
$pass    = '';     
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // عرض رسالة خطأ نظيفة في حال فشل الاتصال بقاعدة البيانات
    die("<div style='color:red; text-align:center; margin-top:50px; font-family:sans-serif;'><h2>فشل الاتصال بقاعدة البيانات!</h2><p>تأكد من تشغيل السيرفر ومن صحة اسم قاعدة البيانات.</p></div>");
}

/**
 * جلب البيانات من الجداول
 */
// 1. جلب الدورات
$courses_stmt = $pdo->query('SELECT * FROM courses');
$courses = $courses_stmt->fetchAll();

// 2. جلب آراء الطلاب
$testimonials_stmt = $pdo->query('SELECT * FROM testimonials');
$testimonials = $testimonials_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>معهد النخبة | منصة تعليمية فاخرة</title>

  <style>
    /* الإعدادات العامة للعينات والخطوط */
    body {
      margin: 0;
      font-family: 'Cairo', sans-serif;
      background-color: #111;
      color: white;
    }

    /* الهيدر / القائمة العلوية */
    header {
      background-color: #000;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #D4AF37;
    }

    header h1 {
      color: #D4AF37;
      font-size: 28px;
      margin: 0;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
    }

    nav a:hover {
      color: #D4AF37;
    }

    /* قسم الهيرو / الواجهة الترحيبية */
    .hero {
      text-align: center;
      padding: 120px 20px;
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                  url('photo/logo.png') center/cover;
      border-bottom: 2px solid #D4AF37;
    }

    .hero h2 {
      font-size: 42px;
      color: #D4AF37;
      margin-bottom: 15px;
    }

    .hero p {
      font-size: 18px;
      color: #ddd;
      margin-bottom: 30px;
    }

    .hero button {
      padding: 15px 35px;
      background-color: #D4AF37;
      border: none;
      color: black;
      font-size: 18px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    .hero button:hover {
      background-color: #b8962e;
    }

    /* الميزات والتفاصيل */
    .features {
      max-width: 1100px;
      margin: 60px auto;
      text-align: center;
    }

    .features h3 {
      color: #D4AF37;
      margin-bottom: 30px;
      font-size: 28px;
    }

    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
    }

    .feature-box {
      background-color: #1a1a1a;
      padding: 25px;
      border-radius: 10px;
      border: 1px solid #333;
    }

    .feature-box h4 {
      color: #D4AF37;
      margin-bottom: 10px;
    }

    /* قسم الدورات التعليمية */
    .courses {
      max-width: 1100px;
      margin: 60px auto;
    }

    .courses h3 {
      color: #D4AF37;
      text-align: center;
      margin-bottom: 30px;
      font-size: 28px;
    }

    .course-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
    }

    .course-card {
      background-color: #1a1a1a;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #333;
      transition: 0.3s;
    }

    .course-card:hover {
      border-color: #D4AF37;
      transform: translateY(-5px);
    }

    .course-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .course-card h4 {
      color: #D4AF37;
      padding: 15px;
      margin: 0;
    }
    /* قسم آراء وتقييمات الطلاب */
    .testimonials {
      max-width: 1100px;
      margin: 60px auto;
      text-align: center;
    }

    .testimonials h3 {
      color: #D4AF37;
      margin-bottom: 30px;
      font-size: 28px;
    }

    .test-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
    }

    .test-box {
      background-color: #1a1a1a;
      padding: 20px;
      border-radius: 10px;
      border-right: 3px solid #D4AF37;
      line-height: 1.6;
    }

    /* قسم الدعوة للتسجيل (CTA) */
    .cta {
      text-align: center;
      padding: 60px 20px;
      background-color: #000;
      border-top: 2px solid #D4AF37;
      border-bottom: 2px solid #D4AF37;
    }

    .cta h3 {
      color: #D4AF37;
      font-size: 30px;
      margin-bottom: 20px;
    }

    .cta button {
      padding: 15px 35px;
      background-color: #D4AF37;
      border: none;
      color: black;
      font-size: 18px;
      font-weight: bold;
      border-radius: 8px;
      cursor: pointer;
    }

    /* ذيل الصفحة / الفوتر */
    footer {
      background-color: #000;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
      border-top: 2px solid #D4AF37;
      color: #ccc;
    }
  </style>
</head>

<body>

<header>
  <h1>معهد النخبة</h1>
 
  <div class="navbar" style="background-color: #000; padding: 15px;">
    <a href="index.php" style="color: #d4af37; margin: 10px;">الرئيسية</a>
    <a href="elite.php" style="color: #d4af37; margin: 10px;">المدونة</a>
    <a href="course-details.php" style="color: #d4af37; margin: 10px;">الدورات</a>
     <a href="" style="color: #d4af37; margin: 10px;">تسجيل الدخول</a>
    <a href="login.php" style="color: #d4af37; margin: 10px;">انشاء حساب</a>
    <a href="teacher.php" style="color: #d4af37; margin: 10px;">لوحة الاستاذ</a>
    
    <a href="gmemini_chat.php" style="color: #d4af37; margin: 10px; font-weight: bold;">✨ المساعد الذكي (Gemini)</a>
</div>
<hr style="border-color: #d4af37;">
</header>

<section class="hero">
  <h2>ارتقِ بمهاراتك مع أفضل المعاهد التعليمية</h2>
  <p>لغات – برمجة – تصميم – مهارات مهنية</p>
  <button>ابدأ الآن</button>
</section>

<section class="features">
  <h3>لماذا تختار معهد النخبة؟</h3>
  <div class="feature-grid">
    <div class="feature-box">
      <h4>مدرّسون محترفون</h4>
      <p>أفضل الخبراء في مجالات اللغات والبرمجة والتصميم.</p>
    </div>
    <div class="feature-box">
      <h4>شهادات معتمدة</h4>
      <p>شهادات رسمية يمكنك إضافتها لسيرتك الذاتية.</p>
    </div>
    <div class="feature-box">
      <h4>تعليم تفاعلي</h4>
      <p>منصة حديثة مع اختبارات وتمارين عملية.</p>
    </div>
  </div>
</section>

<section class="courses">
  <h3>أشهر الدورات</h3>
  <div class="course-grid">س
    <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
            <div class="course-card">
              <img src="<?php echo htmlspecialchars($course['image_url']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
              <h4><?php echo htmlspecialchars($course['title']); ?></h4>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; color: #aaa;">لا توجد دورات متاحة حالياً.</p>
    <?php endif; ?>
  </div>
</section>

<section class="testimonials">
  <h3>آراء طلابنا</h3>
  <div class="test-grid">
    <?php if (!empty($testimonials)): ?>
        <?php foreach ($testimonials as $test): ?>
            <div class="test-box">
                "<?php echo htmlspecialchars($test['feedback']); ?>" – <strong><?php echo htmlspecialchars($test['student_name']); ?></strong>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; color: #aaa;">لا توجد آراء طلاب حالياً.</p>
    <?php endif; ?>
  </div>
</section>

<section class="cta">
  <h3>ابدأ رحلتك التعليمية الآن</h3>
  <button>سجّل الآن</button>
</section>

<footer>
  © <?php echo date("Y"); ?> معهد النخبة للتدريب والتعليم – جميع الحقوق محفوظة
</footer>

</body>
</html>