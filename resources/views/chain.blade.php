<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DI Chain Demo</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; line-height: 1.7;">
    <h1>零配置依賴注入：ServiceA→HelperA、ServiceB→HelperB、ServiceC→HelperC</h1>
    <p style="color:#555;">FirstService 再注入 ServiceA/ServiceB/ServiceC，一次拿到全部訊息。</p>

    <div style="margin-top:18px; padding:14px 16px; border:1px solid #ddd; border-radius:12px; background:#fafafa;">
        <h3 style="margin-top:0;">輸出結果</h3>
        <ul>
            <li><strong>A：</strong>{{ $messages['A'] }}</li>
            <li><strong>B：</strong>{{ $messages['B'] }}</li>
            <li><strong>C：</strong>{{ $messages['C'] }}</li>
        </ul>
    </div>

    <div style="margin-top:18px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="/"
           style="display:inline-block; padding:10px 16px; background:#111827; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
           🏠 回首頁
        </a>
        <a href="/podcasts"
           style="display:inline-block; padding:10px 16px; background:#4f46e5; color:#fff; border-radius:10px; text-decoration:none; font-weight:700;">
           🎧 去 Podcasts
        </a>
    </div>
</body>
</html>