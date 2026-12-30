<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover,interactive-widget=resizes-content">
    <meta name="theme-color" content="#134e4a">
    <title>Lupa Password</title>
    <link rel="preload" href="/vendor/figtree/figtree.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/figtree/figtree.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            --blue:#0f766e;
            --blue-dark:#134e4a;
            --line:#dfe9e7;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            min-height:100vh;
            font-family:Figtree,system-ui,sans-serif;
            background:#f4f8f7;
            color:#1f2a2e;
        }
        .page{
            min-height:100vh;
            display:grid;
            grid-template-columns:50% 50%;
        }
        .left-side{
            position:relative;
            background:var(--blue-dark);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:60px;
            overflow:hidden;
        }
        .left-side:before{
            content:"";
            position:absolute;
            width:420px;
            height:420px;
            border-radius:50%;
            background:rgba(255,255,255,.08);
            top:-110px;
            left:-130px;
        }
        .left-side:after{
            content:"";
            position:absolute;
            width:300px;
            height:300px;
            border-radius:50%;
            background:rgba(245,158,114,.28);
            bottom:-90px;
            right:-70px;
        }
        .brand-block{
            position:relative;
            z-index:2;
            text-align:center;
        }
        .mock-logo{
            width:132px;
            height:132px;
            border-radius:10px;
            background:#fff;
            margin:0 auto 28px;
            position:relative;
            box-shadow:0 16px 45px rgba(0,0,0,.22);
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:0;
        }
        .mock-logo img{
            width:155%;
            height:155%;
            object-fit:contain;
        }
        .brand-title{
            font-size:44px;
            font-weight:bold;
            line-height:1.12;
            margin-bottom:14px;
        }
        .brand-sub{
            font-size:22px;
            color:#e8f3f1;
        }
        .right-side{
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:56px;
        }
        .card-help{
            width:520px;
            border:1px solid var(--line);
            border-radius:14px;
            padding:38px;
            box-shadow:0 18px 55px rgba(19,78,74,.10);
        }
        .icon-box{
            width:66px;
            height:66px;
            border-radius:16px;
            background:#0f766e;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:32px;
            margin-bottom:20px;
        }
        h1{
            font-size:38px;
            font-weight:bold;
            margin:0 0 14px;
        }
        .desc{
            font-size:21px;
            color:#5d6d70;
            line-height:1.45;
            margin-bottom:26px;
        }
        .detail{
            border:1px solid #dfe9e7;
            border-radius:10px;
            padding:18px 20px;
            margin-bottom:14px;
            font-size:20px;
        }
        .detail b{
            color:#1f2a2e;
        }
        .btn-back{
            display:inline-flex;
            align-items:center;
            gap:8px;
            background:#0f766e;
            color:#fff;
            text-decoration:none;
            border-radius:12px;
            padding:12px 24px;
            font-size:19px;
            font-weight:bold;
            margin-top:12px;
        }
        .btn-back:hover{
            background:#134e4a;
            color:#fff;
        }
        @media(max-width:900px){
            .page{grid-template-columns:1fr}
            .left-side{min-height:300px;padding:36px 22px}
            .right-side{padding:30px 22px}
            .card-help{width:100%;padding:28px}
        }
        @media(max-width:600px){
            .left-side{min-height:0;padding:calc(24px + env(safe-area-inset-top,0px)) 20px 24px}
            .right-side{padding:20px 14px 20px}
            .card-help{padding:20px}
            h1{font-size:28px}
            .desc,.detail{font-size:18px;overflow-wrap:anywhere}
        }
        @media(min-width:560px) and (max-height:500px) and (orientation:landscape){
            .page{grid-template-columns:36% 64%}
            .mock-logo{width:80px;height:80px;margin-bottom:12px}
            .brand-title{font-size:28px;margin-bottom:6px}
            .brand-sub{font-size:16px}
            .left-side{min-height:0;padding:16px 16px 16px calc(16px + env(safe-area-inset-left,0px))}
            .right-side{padding:16px calc(20px + env(safe-area-inset-right,0px)) 16px 20px}
            .card-help{padding:20px}
            h1{font-size:26px}
            .desc,.detail{font-size:17px;margin-bottom:12px}
        }
        /* iPhone landscape: gulir isi, bukan dokumennya (lihat public/css/responsive.css) */
        @supports(-webkit-touch-callout:none){
            @media(orientation:landscape) and (max-width:1024px){
                html,body{height:100%;overflow:hidden}
                body{position:fixed;inset:0;min-height:0}
                .page{height:100%;min-height:0!important;overflow-y:auto;overscroll-behavior:contain}
            }
        }
    </style>
</head>
<body>
<div class="page">
    <section class="left-side">
        <div class="brand-block">
            <div class="mock-logo"><img src="{{ asset('assets/logo-smpn31.png') }}" alt="Logo SMPN 31 Kota Tangerang"></div>
            <div class="brand-title">Sistem BK</div>
            <div class="brand-sub">E-Counseling SMPN 31 Kota Tangerang</div>
        </div>
    </section>

    <section class="right-side">
        <div class="card-help">
            <div class="icon-box"><i class="bi bi-person-lock"></i></div>
            <h1>Lupa Kata Sandi</h1>
            @if(session('warning'))
                <div class="alert alert-warning text-start" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
                </div>
            @endif
            <div class="desc">
                Jika pengguna lupa password, hubungi IT Administrator sekolah yang berada di ruang tata usaha (TU).
            </div>

            <div class="detail"><b>Nama Admin:</b> Admin Sekolah</div>
            <div class="detail"><b>Jam Tersedia:</b> 08.00 - 15.00</div>
            <div class="detail"><b>Ruangan:</b> Tata Usaha</div>

            <a href="{{ route('login') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </section>
</div>
</body>
</html>
