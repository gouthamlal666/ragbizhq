{{-- Standalone on purpose: no layout, database or scripts, so it still renders when something is broken. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Something went wrong | RAG Biz HQ</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #001024; color: #fff; font-family: Montserrat, system-ui, -apple-system, "Segoe UI", sans-serif; text-align: center; padding: 24px; box-sizing: border-box; }
        .code { font-size: 96px; font-weight: 800; line-height: 1; color: #d2a95c; margin: 0; }
        h1 { font-size: 28px; margin: 16px 0 0; text-transform: uppercase; letter-spacing: -0.01em; }
        p.msg { max-width: 420px; margin: 16px auto 0; color: rgba(255, 255, 255, .72); line-height: 1.6; }
        a { display: inline-block; margin-top: 32px; padding: 14px 28px; border-radius: 10px; background: #d2a95c; color: #001024; font-weight: 700; text-decoration: none; }
        a:hover, a:focus-visible { background: #e6c98a; }
    </style>
</head>
<body>
    <main>
        <p class="code">500</p>
        <h1>Something went wrong</h1>
        <p class="msg">We’re sorry, an error occurred on our side. Please try again shortly.</p>
        <a href="/">Back to home</a>
    </main>
</body>
</html>
