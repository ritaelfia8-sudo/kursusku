<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | KursusKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root{--ink:#2e1065;--paper:#f6f3ff;--brand:#7c3aed;--brand-d:#6d28d9;--brand-l:#ede9fe;--sun:#a78bfa;--mut:#6b6485;--line:#e3dcf5;--red:#d1303f}
        *{box-sizing:border-box}
        body{margin:0;font-family:"DM Sans",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink);background:var(--paper);line-height:1.55}
        h1,h2,h3,.brand{font-family:"Bricolage Grotesque","DM Sans",system-ui,sans-serif}
        .wrap{max-width:1120px;margin:0 auto;padding:0 22px}

        /* header */
        .nav{display:flex;align-items:center;justify-content:space-between;height:70px}
        .brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:21px;color:var(--ink);text-decoration:none;letter-spacing:-.01em}
        .logo{position:relative;width:36px;height:36px;border-radius:11px;background:var(--brand);color:#fff;display:grid;place-items:center;font-weight:800}
        .logo::after{content:"";position:absolute;right:-4px;top:-4px;width:12px;height:12px;border-radius:50%;background:var(--sun);border:2px solid var(--paper)}
        .nav-link{font-size:14px;font-weight:500;color:var(--ink);text-decoration:none;padding:8px 16px;border-radius:999px;border:1.5px solid var(--ink);transition:.15s}
        .nav-link:hover{background:var(--ink);color:#fff}

        /* kartu peserta (dipakai form & halaman sukses) */
        .pass{position:relative;background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 24px 50px -18px rgba(46,16,101,.35),0 2px 0 rgba(46,16,101,.04)}
        .pass-head{display:flex;justify-content:space-between;align-items:center;background:linear-gradient(90deg,#4c1d95,#7c3aed);color:#fff;padding:16px 22px;border-bottom:5px solid var(--sun)}
        .pass-head b{font-family:"Bricolage Grotesque",sans-serif;font-size:17px;letter-spacing:-.01em}
        .pass-head span{font-size:12.5px;opacity:.75}
        .pass-who{display:flex;align-items:center;gap:16px;padding:22px 22px 20px}
        .pass-who img{flex:none;width:76px;height:76px;border-radius:50%;object-fit:cover;background:var(--brand-l);border:3px solid var(--sun)}
        .pass-who h3{margin:0;font-size:21px;line-height:1.2;letter-spacing:-.01em;word-break:break-word}
        .pass-who p{margin:2px 0 0;font-size:14px;color:var(--mut);word-break:break-all}
        .tear{position:relative;margin:0 22px;border-top:2px dashed var(--line)}
        .tear::before,.tear::after{content:"";position:absolute;top:-14px;width:26px;height:26px;border-radius:50%;background:var(--paper)}
        .tear::before{left:-35px}.tear::after{right:-35px}
        .pass-course{padding:20px 22px 24px}
        .pass-course small{display:block;font-size:13px;color:var(--mut)}
        .pass-course h4{margin:2px 0 4px;font-family:"Bricolage Grotesque",sans-serif;font-size:19px;letter-spacing:-.01em}
        .pass-course .muted{color:var(--mut);font-size:14px}
        .ph{color:#b0a6d1}

        .btn{display:inline-block;padding:13px 22px;border:0;border-radius:14px;background:var(--brand);color:#fff;font:700 15.5px "DM Sans",sans-serif;text-decoration:none;cursor:pointer;transition:.15s}
        .btn:hover{background:var(--brand-d);transform:translateY(-1px)}
        .btn.ghost{background:transparent;color:var(--ink);border:1.5px solid var(--ink)}
        .btn.ghost:hover{background:var(--ink);color:#fff}
        footer{padding:26px 0 40px;text-align:center;color:var(--mut);font-size:13.5px}
    </style>
    @stack('head')
</head>
<body>
<header>
    <div class="wrap nav">
        <a class="brand" href="{{ url('/') }}"><span class="logo">K</span>KursusKu</a>
        <a class="nav-link" href="{{ url('/login') }}">Login Staff</a>
    </div>
</header>

@yield('content')

<footer class="wrap">&copy; {{ date('Y') }} KursusKu. Pendaftaran peserta tidak memerlukan akun.</footer>
@stack('scripts')
</body>
</html>
