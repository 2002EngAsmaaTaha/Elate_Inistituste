<?php
// 1. الاتصال بقاعدة البيانات
$host = "localhost";
$dbname = "institute_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}

// 2. تحديد رقم الدورة المراد عرضها (افتراضياً 1 إذا لم يتم تمرير رقم في الرابط)
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// 3. جلب بيانات الدورة من القاعدة
$query = "SELECT * FROM courses WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $course_id, PDO::PARAM_INT);
$stmt->execute();
$course = $stmt->fetch(PDO::FETCH_ASSOC);

// إذا لم تكن الدورة موجودة
if (!$course) {
    die("<div style='color: white; background-color: #111; text-align: center; padding: 50px; font-family: Cairo, sans-serif;'><h2>عذراً، الدورة غير موجودة!</h2></div>");
}

// 4. معالجة عملية التسجيل عند الضغط على الزر
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'enroll') {
    try {
        $enroll_query = "INSERT INTO enrollments (course_id) VALUES (:course_id)";
        $enroll_stmt = $conn->prepare($enroll_query);
        $enroll_stmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
        $enroll_stmt->execute(); 
        $message = "<div class='alert alert-success'>🎉 تم تسجيلك في الدورة بنجاح!</div>";
    } catch(PDOException $e) {
        $message = "<div class='alert alert-danger'>حدث خطأ أثناء التسجيل: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الدورة - <?php echo htmlspecialchars($course['title']); ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* التنسيقات المدمجة لضمان عمل الشكل 100% */
        body.details-body {
            margin: 0;
            font-family: 'Cairo', sans-serif;
            background-color: #111111;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        .details-container {
            width: 100%;
            max-width: 700px;
            text-align: center;
        }

        h1.title {
            color: #D4AF37;
            font-size: 32px;
            margin-bottom: 25px;
        }

        .course-card {
            background-color: #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #333;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            text-align: right; /* محاذاة النص لليمين لأنها لغة عربية */
        }

        .course-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-bottom: 2px solid #D4AF37;
        }

        .course-title {
            color: #D4AF37;
            font-size: 26px;
            margin: 20px 20px 10px 20px;
        }

        .course-info {
            color: #aaa;
            font-size: 15px;
            margin: 5px 20px;
            font-weight: 600;
        }

        .course-desc {
            color: #ddd;
            line-height: 1.8;
            font-size: 15px;
            margin: 20px;
            padding-top: 15px;
            border-top: 1px solid #333;
        }

        /* تنسيق الأزرار الذهبية للفخامة */
        .gold-btn {display: block;
            width: calc(100% - 40px);
            margin: 20px auto;
            padding: 14px;
            background-color: #D4AF37;
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            font-family: 'Cairo', sans-serif;
            transition: 0.3s;
            text-align: center;
        }

        .gold-btn:hover {
            background-color: #b8962e;
            transform: translateY(-2px);
        }

        /* تنسيق التنبيهات ورسائل النجاح والخطأ */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            font-size: 15px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body class="details-body">

    <div class="details-container">
        <h1 class="title">تفاصيل الدورة</h1>
        
        <?php echo $message; ?>
        
        <div class="course-card">
            <img src="<?php echo htmlspecialchars($course['image_url']); ?>" class="course-img" alt="<?php echo htmlspecialchars($course['title']); ?>">
            
            <h2 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h2>
            
            <p class="course-info">👤 المدرب: <?php echo htmlspecialchars($course['instructor'] ?? 'غير محدد'); ?></p>
            <p class="course-info">⏱️ المدة: <?php echo htmlspecialchars($course['duration'] ?? 'غير محدد'); ?></p>
            <p class="course-info">📊 المستوى: <?php echo htmlspecialchars($course['level'] ?? 'غير محدد'); ?></p>
            
            <p class="course-desc">
                 <?php echo nl2br(htmlspecialchars($course['description'] ?? 'لا يوجد وصف متاح لهذه الدورة حالياً.')); ?>
            </p>
            
            <form action="" method="POST">
                <input type="hidden" name="action" value="enroll">
                <button type="submit" class="gold-btn">التسجيل في الدورة</button>
            </form>
        </div>
    </div>

</body>
</html>