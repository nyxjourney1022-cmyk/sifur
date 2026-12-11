<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 – Server Error</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #0a0a0a;
            font-family: 'Inter', system-ui, sans-serif;
            text-align: center;
            padding: 2rem;
        }
        #lottie-500 {
            width: 300px;
            height: 300px;
            margin: 0 auto;
        }
        .badge {
            display: inline-block;
            background: #1a1a1a;
            color: #f97316;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.3rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid #f9731630;
            margin-bottom: 0.75rem;
        }
        h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 2rem;
            color: #ffffff;
            margin: 0 0 0.5rem;
        }
        p {
            color: #9ca3af;
            font-size: 0.9rem;
            max-width: 380px;
            line-height: 1.6;
            margin: 0 auto 0.5rem;
        }
        .code-label {
            font-family: 'Fraunces', serif;
            font-size: 4.5rem;
            font-weight: 600;
            color: #fcfcfcff;
            line-height: 1;
            margin-bottom: -0.5rem;
            user-select: none;
        }
        .actions {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.7rem 1.5rem;
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }
        .btn-primary { background: #8A5A3B; color: #fff; }
        .btn-primary:hover { background: #6A4429; }
        .btn-ghost {
            background: transparent;
            color: #9ca3af;
            border: 1px solid #2a2a2a;
        }
        .btn-ghost:hover { border-color: #4a4a4a; color: #fff; }
        .divider {
            width: 40px;
            height: 1px;
            background: #2a2a2a;
            margin: 1.5rem auto 0;
        }
        .hint { margin-top: 1rem; font-size: 0.75rem; color: #4b5563; }
        .error-detail {
            margin-top: 1.5rem;
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            font-size: 0.75rem;
            color: #6b7280;
            font-family: 'Courier New', monospace;
            max-width: 400px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div id="lottie-500"></div>
    <p class="code-label">500</p>
    <span class="badge">🔥 Internal Server Error</span>
    <h1>Terjadi kesalahan server</h1>
    <p>Server mengalami kondisi tidak terduga dan tidak dapat memproses permintaan ini.</p>

    <div class="actions">
        <button class="btn btn-primary" onclick="location.reload()">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Coba Lagi
        </button>
        <a href="/" class="btn btn-ghost">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Beranda
        </a>
    </div>

    <div class="divider"></div>
    <p class="hint">Error ID: <?php echo e(isset($exception) ? substr(md5($exception->getMessage()), 0, 8) : 'N/A'); ?> · Laporkan ke administrator</p>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script>
    lottie.loadAnimation({
        container:  document.getElementById('lottie-500'),
        renderer:   'svg',
        loop:       true,
        autoplay:   true,
        path:       '/lottie/man-robot.json',
        rendererSettings: {
            preserveAspectRatio: 'xMidYMid meet',
            progressiveLoad:     false,
        },
    });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/errors/500.blade.php ENDPATH**/ ?>