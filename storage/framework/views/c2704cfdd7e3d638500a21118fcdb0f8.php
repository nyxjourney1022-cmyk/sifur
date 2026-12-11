<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 – Akses Ditolak</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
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
        #lottie-403 {
            width: 300px;
            height: 300px;
            margin: 0 auto;
        }
        .badge {
            display: inline-block;
            background: #1a1a1a;
            color: #a855f7;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.3rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid #a855f730;
            margin-bottom: 0.75rem;
        }
        h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 2rem;
            color: #000000ff;
            margin: 0 0 0.5rem;
        }
        p {
            color: #030303ff;
            font-size: 0.9rem;
            max-width: 380px;
            line-height: 1.6;
            margin: 0 auto 0.5rem;
        }
        .code-label {
            font-family: 'Fraunces', serif;
            font-size: 4.5rem;
            font-weight: 600;
            color: #1f1f1f;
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
    </style>
</head>
<body>
    <div id="lottie-403"></div>
    <p class="code-label">403</p>
    <span class="badge">Akses Ditolak</span>
    <h1>Kamu tidak punya akses</h1>
    <p>Halaman ini hanya untuk admin. Kalau kamu merasa ini kesalahan, silakan login dengan akun yang tepat.</p>

    <div class="actions">
        <?php if(auth()->guard()->check()): ?>
        <a href="/" class="btn btn-primary">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Kembali ke Beranda
        </a>
        <?php else: ?>
        <a href="/login" class="btn btn-primary">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
            </svg>
            Login sebagai Admin
        </a>
        <a href="/" class="btn btn-ghost">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Beranda
        </a>
        <?php endif; ?>
    </div>

    <div class="divider"></div>
    <p class="hint">Error 403 · Forbidden · <?php echo e(request()->path()); ?></p>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script>
    lottie.loadAnimation({
        container:  document.getElementById('lottie-403'),
        renderer:   'svg',
        loop:       true,
        autoplay:   true,
        path:       '/lottie/no-access.json',
        rendererSettings: {
            preserveAspectRatio: 'xMidYMid meet',
            progressiveLoad:     false,
        },
    });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/errors/403.blade.php ENDPATH**/ ?>