<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>503 – Sedang Maintenance</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #ffffffff;
            font-family: 'Inter', system-ui, sans-serif;
            text-align: center;
            padding: 2rem;
        }
        #lottie-503 {
            display: block;
            width: 260px;
            height: 260px;
            margin: 0 auto;
        }
        h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 2rem;
            color: #000000ff;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        p {
            color: #000000ff;
            font-size: 0.95rem;
            max-width: 380px;
            line-height: 1.6;
            margin: 0 auto 1.75rem;
        }
        .btn-reload {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #8A5A3B;
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.75rem 1.75rem;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-reload:hover { background: #6A4429; }
        .badge {
            display: inline-block;
            background: #EBE3D4;
            color: #8A5A3B;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            margin-bottom: 0.75rem;
        }
    </style>
</head>
<body>
    <div id="lottie-503" style="width:260px;height:260px;margin:0 auto;"></div>
    <span class="badge">🔧 Maintenance</span>
    <h1>Sedang dalam perbaikan</h1>
    <p>Kami sedang melakukan pembaruan. Halaman akan kembali normal sebentar lagi — coba refresh dalam beberapa menit.</p>
    <button class="btn-reload" onclick="location.reload()">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Coba Lagi
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script>
    lottie.loadAnimation({
        container:  document.getElementById('lottie-503'),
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
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/errors/503.blade.php ENDPATH**/ ?>