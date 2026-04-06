<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نجاح تسجيل الدخول - عون</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --bg: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.9);
            --text: #1e293b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            color: var(--text);
        }

        .success-card {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            padding: 3rem;
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.6);
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon-box {
            background: #d1fae5;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--primary);
        }

        h1 {
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        p {
            color: #64748b;
            margin-bottom: 2rem;
        }

        .token-container {
            background: #f1f5f9;
            padding: 1rem;
            border-radius: 16px;
            font-family: monospace;
            font-size: 0.9rem;
            word-break: break-all;
            margin-bottom: 2rem;
            position: relative;
            border: 1px dashed #cbd5e1;
            color: #334155;
        }

        .copy-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .copy-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }

        .back-link {
            display: block;
            margin-top: 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--text);
        }
    </style>
</head>

<body>
    <div class="success-card">
        <div class="icon-box">
            <i data-lucide="check-circle-2" size="48"></i>
        </div>
        <h1>تم تسجيل الدخول بنجاح!</h1>
        <p>مرحباً بك مجدداً في عون. تم إنشاء الـ Token الخاص بك للاستخدام في الـ API.</p>

        <div class="token-container" id="token">
            {{ $token }}
        </div>

        <button class="copy-btn" onclick="copyToken()">
            <i data-lucide="copy"></i>
            نسخ الـ Token
        </button>

        <a href="/social-login" class="back-link">العودة لصفحة الدخول</a>
    </div>

    <script>
        lucide.createIcons();

        function copyToken() {
            const token = document.getElementById('token').innerText;
            navigator.clipboard.writeText(token).then(() => {
                alert('تم نسخ الـ Token بنجاح!');
            });
        }
    </script>
</body>

</html>