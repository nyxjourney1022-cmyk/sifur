<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 – Halaman Tidak Ditemukan</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #fffefeff;
            font-family: 'Inter', system-ui, sans-serif;
            text-align: center;
            padding: 2rem;
        }
        #lottie-404 {
            display: block;
            width: 280px;
            height: 280px;
            margin: 0 auto;
        }        h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 2rem;
            color: #000000ff;
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        p {
            color: #000000ff;
            font-size: 0.95rem;
            max-width: 360px;
            line-height: 1.6;
            margin: 0 auto 1.75rem;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #8A5A3B;
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.75rem 1.75rem;
            border-radius: 9999px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-home:hover { background: #6A4429; }
        .code {
            font-family: 'Fraunces', serif;
            font-size: 5rem;
            font-weight: 600;
            color: #000000ff;
            line-height: 1;
            margin-bottom: -1rem;
            user-select: none;
        }
    </style>
</head>
<body>
    <div id="lottie-404" style="width:280px;height:280px;margin:0 auto;"></div>
    <p class="code">404</p>
    <h1>Halaman tidak ditemukan</h1>
    <p>Halaman yang kamu cari tidak ada atau sudah dipindahkan. Kembali ke beranda?</p>
    <a href="/" class="btn-home">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali ke Beranda
    </a>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js"></script>
    <script>
    lottie.loadAnimation({
        container:  document.getElementById('lottie-404'),
        renderer:   'svg',
        loop:       true,
        autoplay:   true,
        path:       '/lottie/kitty-404.json',
    });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Xioo\Documents\Project\SIFUR\sifur\resources\views/errors/404.blade.php ENDPATH**/ ?>