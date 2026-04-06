<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - عون</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --bg: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.8);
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

        .login-card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        h2 {
            margin-bottom: 2rem;
            font-weight: 400;
            color: #64748b;
        }

        .social-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 0.875rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .social-btn i {
            width: 20px;
            height: 20px;
        }

        .google {
            background: #ffffff;
            color: #3c4043;
            border: 1px solid #dadce0;
        }

        .google:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .facebook {
            background: #1877f2;
            color: white;
        }

        .facebook:hover {
            background: #166fe5;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(24, 119, 242, 0.2);
        }


        .footer {
            margin-top: 2rem;
            font-size: 0.875rem;
            color: #94a3b8;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeIn 0.8s ease-out;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="logo">
            <i data-lucide="heart" style="fill: var(--primary);"></i>
            عون
        </div>
        <h2>تسجيل الدخول للمتابعة</h2>

        @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.9rem; text-align: right;">
            {{ $errors->first() }}
        </div>
        @endif

        <div class="social-buttons">
            <a href="/api/auth/google/redirect" class="social-btn google">
                <i data-lucide="chrome"></i>
                متابعة باستخدام Google
            </a>

            <a href="/api/auth/facebook/redirect" class="social-btn facebook">
                <i data-lucide="facebook"></i>
                متابعة باستخدام Facebook
            </a>

        </div>

        <div class="footer">
            منصة عون للمساعدات الإنسانية &copy; 2026
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>