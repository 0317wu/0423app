<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DI Helper Demo</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; line-height: 1.7;">

    <p style="color:#555; margin-top:0;">Service 注入 Helper，Route 再注入 Service</p>

    <div style="margin-top:18px; padding:14px 16px; border:1px solid #ddd; border-radius:12px; background:#fafafa;">
        <strong>輸出訊息：</strong>
        <div style="margin-top:8px; font-size:18px;">
            {{ $message }}
        </div>
    </div>

    <div style="margin-top:18px; display:flex; gap:12px; flex-wrap:wrap;">
    <!-- ✅ 三個 Service 按鈕 -->
    <a href="{{ route('service.a') }}"
       style="display:inline-block; padding:10px 16px; background:#16a34a; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🅰 ServiceA
    </a>

    <a href="{{ route('service.b') }}"
       style="display:inline-block; padding:10px 16px; background:#2563eb; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🅱 ServiceB
    </a>

    <a href="{{ route('service.c') }}"
       style="display:inline-block; padding:10px 16px; background:#9333ea; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🅲 ServiceC
    </a>

    <!-- 其他功能按鈕 -->
    <a href="/chain"
       style="display:inline-block; padding:10px 16px; background:#111827; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🔗 Chain
    </a>

    <a href="/podcasts"
       style="display:inline-block; padding:10px 16px; background:#4f46e5; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🎧 Podcasts
    </a>

    <a href="/welcome"
       style="display:inline-block; padding:10px 16px; background:#6b7280; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
        🏠 Welcome
    </a>
</div>

    <p style="margin-top:18px; color:#666; font-size:14px;">
        如果你沒有做 /podcasts，把第二個按鈕改成 <code>/home</code> 或 <code>/dashboard</code> 也可以。
    </p>
</body>
</html>