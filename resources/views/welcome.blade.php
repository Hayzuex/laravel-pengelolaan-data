<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Uji Hosting Project Laravel</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #111827;
            padding: 24px;
        }
        .container {
            text-align: center;
            max-width: 600px;
            width: 100%;
        }
        h1 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 500;
            margin: 0 0 18px 0;
            color: #111827;
        }
        .meta {
            font-size: 1rem;
            line-height: 1.7;
            color: #374151;
            margin: 0 0 24px 0;
        }
        .meta code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.92em;
        }
        .student {
            margin-top: 10px;
            font-size: 0.95rem;
            color: #4b5563;
        }
        a.cta {
            display: inline-block;
            color: #4f46e5;
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
        }
        a.cta:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Uji Hosting Project Laravel</h1>
        <div class="meta">
            <div>{{ $_SERVER['SERVER_SOFTWARE'] ?? 'PHP Development Server' }}</div>
            <div>PHP version: {{ PHP_VERSION }} &bull; Laravel v{{ app()->version() }}</div>
            <div>Document Root: <code>{{ $_SERVER['DOCUMENT_ROOT'] ?? public_path() }}</code></div>
            <div class="student">Sulthanah Sandya Bahy &mdash; J0404251136 (B1)</div>
        </div>
        <a class="cta" href="https://laravel.com/docs" target="_blank" rel="noopener noreferrer">Getting Started</a>
    </main>
</body>
</html>
