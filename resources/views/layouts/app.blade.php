<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Future BEK')</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; margin: 0; background: #f6f7fb; color: #1e293b; }
        .container { width: min(1100px, 92%); margin: 0 auto; }
        header { background: #0f172a; color: #fff; padding: 20px 0; }
        nav a { color: #fff; margin-left: 16px; text-decoration: none; }
        section { padding: 42px 0; }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit,minmax(240px,1fr)); }
        .card { background: #fff; border-radius: 10px; padding: 18px; border: 1px solid #e2e8f0; }
        .hero { background: linear-gradient(135deg,#0f172a,#1d4ed8); color:#fff; padding:60px 0; }
        .alert { background:#dcfce7; color:#166534; border:1px solid #86efac; padding:12px; border-radius:8px; margin-bottom:16px; }
        input, textarea { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:10px; margin-top:6px; }
        button { background:#1d4ed8; color:#fff; border:none; border-radius:8px; padding:10px 16px; cursor:pointer; }
        footer { background:#0f172a; color:#fff; text-align:center; padding:18px 0; }
    </style>
</head>
<body>
<header>
    <div class="container">
        <strong>Future BEK</strong>
        <nav style="float:left;">
            <a href="#products">المنتجات</a>
            <a href="#services">الخدمات</a>
            <a href="#projects">المشاريع</a>
            <a href="#contact">تواصل معنا</a>
        </nav>
    </div>
</header>

@yield('content')

<footer>
    مصنع فيوتشر للبناء الميكانيكي
</footer>
</body>
</html>
