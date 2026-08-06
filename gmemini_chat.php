<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'مدرّس') {
    header("Location: login.php");
    exit();
}
// تفعيل عرض الأخطاء للتأكد من عمل الكود أثناء البرمجة
ini_set('display_errors', 1);
error_reporting(E_ALL);

$response_text = "";

// تحقق إذا قام المستخدم بإرسال سؤال
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_message'])) {
    $user_message = trim($_POST['user_message']);
    
    if (!empty($user_message)) {
        // 1. ضع مفتاح الـ API الخاص بك هنا (تستخرجه مجاناً من Google AI Studio)
        $api_key = "ضع_مفتاح_الـ_API_الخاص_بكامل_هنا"; 
        
        // رابط الـ API الخاص بـ Gemini (باستخدام إصدار مستقر لعام 2026)
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;
        
        // 2. تجهيز البيانات لإرسالها لـ Gemini
        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $user_message]
                    ]
                ]
            ]
        ];
        
        // 3. إرسال الطلب عبر cURL في PHP
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        
        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $response_text = "خطأ في الاتصال بالسيرفر: " . curl_error($ch);
        } else {
            $json_response = json_decode($response, true);
            // استخراج النص القادم من رد Gemini
            if (isset($json_response['candidates'][0]['content']['parts'][0]['text'])) {
                $response_text = $json_response['candidates'][0]['content']['parts'][0]['text'];
            } else {
                $response_text = "عذراً، حدث خطأ في معالجة الرد أو أن المفتاح غير صحيح.";
            }
        }
        curl_close($ch);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مساعد المعهد الذكي - Gemini</title>
    <style>
        /* التنسيق بالألوان الأسود والذهبي */
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .chat-container {
            width: 90%;
            max-width: 600px;
            background-color: #1a1a1a;
            border: 2px solid #d4af37; /* لون ذهبي */
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(212, 175, 55, 0.15);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            background-color: #0a0a0a;
            color: #d4af37;
            padding: 20px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: bold;
            border-bottom: 2px solid #d4af37;
            letter-spacing: 1px;
        }

        .chat-body {
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
            background-color: #151515;
        }

        .message-box {
            margin-bottom: 15px;
            padding: 12px 18px;
            border-radius: 8px;
            line-height: 1.6;
        }

        .user-msg {
            background-color: #222;
            border-right: 4px solid #d4af37;
            color: #fff;
        }

        .gemini-msg {
            background-color: #0a0a0a;
            border-right: 4px solid #fff;
            color: #d4af37;
            white-space: pre-wrap; /* للحفاظ على تنسيق الأسطر المرتجعة من الذكاء الاصطناعي */
        }

        .chat-footer {
            padding: 15px;
            background-color: #0a0a0a;
            border-top: 1px solid #333;
        }
        .input-group {
            display: flex;
            gap: 10px;
        }

        .chat-input {
            flex: 1;
            background-color: #222;
            border: 1px solid #d4af37;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
        }

        .chat-input:focus {
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.5);
        }

        .btn-submit {
            background-color: #d4af37;
            color: #000;
            border: none;
            padding: 0 25px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #f3cf55;
        }
        
        .back-link {
            margin-top: 15px;
            color: #d4af37;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="chat-container">
    <div class="chat-header">
        ✨ مساعد المعهد الذكي (Gemini AI)
    </div>
    
    <div class="chat-body">
        <?php if (isset($user_message)): ?>
            <div class="message-box user-msg">
                <strong>أنت:</strong> <?php echo htmlspecialchars($user_message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($response_text)): ?>
            <div class="message-box gemini-msg">
                <strong>Gemini:</strong> <?php echo nl2br(htmlspecialchars($response_text)); ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; color: #888; font-size: 0.9rem; padding: 20px;">
                مرحباً بك! اسألني أي شيء يخص المعهد أو الدراسة.
            </div>
        <?php endif; ?>
    </div>
    
    <div class="chat-footer">
        <form method="POST" action="">
            <div class="input-group">
                <input type="text" name="user_message" class="chat-input" placeholder="اكتب سؤالك هنا..." required autocomplete="off">
                <button type="submit" class="btn-submit">إرسال</button>
            </div>
        </form>
    </div>
</div>

<a href="index.php" class="back-link">← العودة لصفحة المعهد الرئيسية</a>

</body>
</html>