<?php
// 1. الاتصال بقاعدة البيانات باستخدام PDO (الطريقة الأكثر أماناً)
$host = 'localhost';
$db   = 'elite_institute_all';
$user = 'root'; // اسم المستخدم الافتراضي في السيرفر المحلي
$pass = '';     // كلمة المرور الافتراضية تكون فارغة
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
     die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// 2. جلب المقالات من قاعدة البيانات
$stmt = $pdo->query('SELECT * FROM posts ORDER BY created_at DESC');
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المدونة | معهد النخبة</title>

  <style>
    body {
      margin: 0;
      font-family: 'Cairo', sans-serif;
      background-color: #111;
      color: white;
    }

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
      font-size: 26px;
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

    .container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
    }

    h2 {
      color: #D4AF37;
      text-align: center;
      margin-bottom: 30px;
    }

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }

    .blog-card {
      background-color: #1a1a1a;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid #333;
      transition: 0.3s;
    }

    .blog-card:hover {
      border-color: #D4AF37;
      transform: translateY(-5px);
    }

    .blog-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .blog-content {
      padding: 20px;
    }

    .blog-content h3 {
      color: #D4AF37;
      margin-bottom: 10px;
    }

    .blog-content p {
      color: #ccc;
      line-height: 1.7;
      font-size: 14px;
    }

    .read-btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #D4AF37;
      color: black;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }

    .read-btn:hover {
      background-color: #b8962e;
    }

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
  <nav>
    <a href="#">الرئيسية</a>
    <a href="#">الدورات</a>
    <a href="#">المدونة</a>
    <a href="#">عن المعهد</a>
    <a href="#">تواصل معنا</a>
  </nav>
</header>

<div class="container">

  <h2>المدونة التعليمية</h2>

  <div class="blog-grid">

    <?php if (!empty($posts)): ?>
        <?php foreach ($posts as $post): ?>
            <div class="blog-card">
              <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
              <div class="blog-content">
                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                <p><?php echo htmlspecialchars($post['content']); ?></p>
                <a class="read-btn" href="article.php?id=<?php echo $post['id']; ?>">قراءة المزيد</a>
              </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; grid-column: 1/-1;">لا توجد مقالات حالياً.</p>
    <?php endif; ?>

  </div>

</div>

<footer>
  © <?php echo date("Y"); ?> معهد النخبة للتدريب والتعليم – جميع الحقوق محفوظة
</footer>

</body>
</html>