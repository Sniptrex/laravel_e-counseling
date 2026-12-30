<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover,interactive-widget=resizes-content">
    <meta name="theme-color" content="#134e4a">
    <title>Login</title>
    <link rel="preload" href="/vendor/figtree/figtree.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/figtree/figtree.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            --blue:#0f766e;
            --blue-dark:#134e4a;
            --green:#0f766e;
            --line:#dfe9e7;
            --text:#1f2a2e;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            min-height:100vh;
            font-family:Figtree,system-ui,sans-serif;
            background:#f4f8f7;
            color:var(--text);
        }
        .login-page{
            min-height:100vh;
            display:grid;
            grid-template-columns:50% 50%;
        }
        .left-side{
            position:relative;
            background:var(--blue-dark);
            color:#fff;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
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
            max-width:520px;
            transform:translateY(-52px);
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
            line-height:1.35;
            color:#e8f3f1;
        }
        .right-side{
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:56px;
        }
        .form-box{
            width:430px;
        }
        .form-box h1{
            font-size:42px;
            font-weight:bold;
            margin:0 0 34px;
            color:#1f2a2e;
        }
        .form-label{
            font-size:20px;
            font-weight:bold;
            margin-bottom:8px;
        }
        .field-wrap{
            position:relative;
        }
        .field-wrap .field-icon{
            position:absolute;
            left:16px;
            top:50%;
            transform:translateY(-50%);
            color:#5d6d70;
            font-size:20px;
        }
        .form-control{
            height:54px;
            font-size:19px;
            border:1px solid #dfe9e7;
            border-radius:12px;
            padding-left:48px;
            font-family:Figtree,system-ui,sans-serif;
            background:#fff;
        }
        input,input:focus,.form-control,.form-control:focus{
            box-shadow:none!important;
        }
        input:focus,.form-control:focus{
            outline:none!important;
            border-color:#0f766e!important;
        }
        .toggle-password{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            border:0;
            background:transparent;
            color:#5d6d70;
            font-size:20px;
        }
        .forgot{
            color:#0f766e;
            text-decoration:none;
            font-size:18px;
        }

        .login-subtitle{
            font-size:20px;
            color:#5d6d70;
            margin:-24px 0 30px;
        }
        .support-text{
            margin-top:18px;
            text-align:center;
            font-size:18px;
            color:#3d4c50;
        }
        .administrator-link{
            color:#0f766e;
            font-weight:bold;
            text-decoration:none;
        }
        .administrator-link:hover{
            text-decoration:underline;
        }

        .demo-note{margin-top:20px;padding:14px 16px;border:1px solid #a9d2cc;border-radius:12px;background:#e8f3f1;font-size:17px;line-height:1.35}
        .demo-note-title{font-weight:bold;color:#134e4a;margin-bottom:8px}
        .demo-note-list{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:8px}
        .demo-note-list span{display:block;font-size:15px;color:#5d6d70}
        .demo-akun{min-width:0;padding:8px 10px;border:1px solid #a9d2cc;border-radius:10px;background:#fff;color:#1f2a2e;font:inherit;text-align:left;cursor:pointer;touch-action:manipulation;transition:background .15s,border-color .15s}
        .demo-akun:hover{border-color:#0f766e}
        .demo-akun:focus-visible{outline:2px solid #0f766e;outline-offset:2px}
        .demo-akun.terpilih{background:#0f766e;border-color:#0f766e;color:#fff}
        .demo-note-list .demo-akun.terpilih span{color:#d9ece9}
        .forgot:hover{text-decoration:underline}
        .btn-login{
            width:100%;
            height:54px;
            margin-top:14px;
            border:0;
            border-radius:12px;
            background:#0f766e;
            color:#fff;
            font-size:21px;
            font-weight:bold;
            font-family:Figtree,system-ui,sans-serif;
        }
        .btn-login:hover{background:#134e4a}
        @media(max-width:900px){
            .login-page{grid-template-columns:1fr}
            .left-side{min-height:320px;padding:42px 24px}
            .brand-block{transform:translateY(-15px)}
            .right-side{padding:34px 24px}
            .form-box{width:100%}
        }
        @media(max-width:600px){
            .login-page{grid-template-rows:auto 1fr;min-height:100dvh}
            .left-side{min-height:0;padding:calc(24px + env(safe-area-inset-top,0px)) 20px 24px}
            .brand-block{transform:none}
            .mock-logo{width:84px;height:84px;margin-bottom:14px}
            .brand-title{font-size:32px;margin-bottom:6px}
            .brand-sub{font-size:18px}
            .right-side{align-items:flex-start;padding:28px 20px 28px}
            .form-box h1{font-size:32px}
        }
        /* Ponsel landscape: tetap dua kolom, ukuran diringkas */
        @media(min-width:560px) and (max-height:500px) and (orientation:landscape){
            .login-page{grid-template-columns:40% 60%;min-height:100dvh}
            .left-side{min-height:0;padding:16px 16px 16px calc(16px + env(safe-area-inset-left,0px))}
            .brand-block{transform:none}
            .mock-logo{width:80px;height:80px;margin-bottom:12px}
            .brand-title{font-size:28px;margin-bottom:6px}
            .brand-sub{font-size:16px}
            .right-side{padding:14px calc(28px + env(safe-area-inset-right,0px)) 14px 28px}
            .form-box{width:100%;max-width:430px}
            .form-box h1{font-size:26px;margin-bottom:10px}
            .login-subtitle{display:none}
            .form-label{font-size:17px;margin-bottom:4px}
            .form-control,.btn-login{height:44px}
            .support-text{margin-top:10px;font-size:16px}
        }
        /* iPhone landscape: gulir isi, bukan dokumennya (lihat public/css/responsive.css) */
        @supports(-webkit-touch-callout:none){
            @media(orientation:landscape) and (max-width:1024px){
                html,body{height:100%;overflow:hidden}
                body{position:fixed;inset:0;min-height:0}
                .login-page{height:100%;min-height:0!important;overflow-y:auto;overscroll-behavior:contain}
            }
        }
    </style>
</head>
<body>
<div class="login-page">
    <section class="left-side">
        <div class="brand-block">
            <div class="mock-logo"><img src="{{ asset('assets/logo-smpn31.png') }}" alt="Logo SMPN 31 Kota Tangerang"></div>
            <div class="brand-title">Sistem BK</div>
            <div class="brand-sub">E-Counseling SMPN 31 Kota Tangerang</div>
            <div class="brand-slogan">Ruang aman untuk <span>tumbuh bersama</span></div>
        </div>
    </section>

    <section class="right-side">
        <div class="form-box">
            <h1>Masuk Ke Akun</h1>
            <p class="login-subtitle">Masukan data anda</p>

            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

            <form method="post" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">ID</label>
                    <div class="field-wrap">
                        <i class="bi bi-person-vcard field-icon"></i>
                        <input name="login" value="{{ old('login') }}" class="form-control" placeholder="ID" required autofocus>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <div class="field-wrap">
                        <i class="bi bi-lock field-icon"></i>
                        <input id="password" name="password" type="password" class="form-control" placeholder="Password" required style="padding-right:48px">
                        <button type="button" class="toggle-password" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.innerHTML=p.type==='password'?'<i class=&quot;bi bi-eye&quot;></i>':'<i class=&quot;bi bi-eye-slash&quot;></i>'"><i class="bi bi-eye"></i></button>
                    </div>
                </div>

                <button class="btn-login">Login</button>

                <div class="support-text">
                    Lupa Password? Hubungi
                    <a href="{{ route('password.help') }}" class="administrator-link">Administrator</a>
                </div>
            </form>

            <div class="demo-note">
                <div class="demo-note-title"><i class="bi bi-info-circle me-1"></i>Akun Demo</div>
                <div class="demo-note-list">
                    <button type="button" class="demo-akun" data-login="ADM001" aria-label="Isi dengan akun demo Admin"><span>Admin</span><b>ADM001</b></button>
                    <button type="button" class="demo-akun" data-login="GR001" aria-label="Isi dengan akun demo Guru BK"><span>Guru BK</span><b>GR001</b></button>
                    <button type="button" class="demo-akun" data-login="SW001" aria-label="Isi dengan akun demo Siswa"><span>Siswa</span><b>SW001</b></button>
                </div>
                <div>Klik akun untuk mengisi otomatis. Password: <b>password</b></div>
            </div>
        </div>
    </section>
</div>
<script>
// Klik akun demo mengisi ID dan password; tombol Login tetap ditekan sendiri.
document.querySelectorAll('.demo-akun').forEach(function (akun, _, semua) {
    akun.addEventListener('click', function () {
        document.querySelector('[name="login"]').value = akun.dataset.login;
        document.getElementById('password').value = 'password';
        semua.forEach(lain => lain.classList.toggle('terpilih', lain === akun));
    });
});
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert').forEach(function (notification) {
        notification.style.position = 'relative';
        notification.style.paddingRight = '44px';

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.setAttribute('aria-label', 'Tutup notifikasi');
        closeButton.innerHTML = '&times;';
        Object.assign(closeButton.style, {
            position: 'absolute', right: '12px', top: '50%', transform: 'translateY(-50%)',
            border: '0', background: 'transparent', fontSize: '24px', lineHeight: '1',
            color: 'currentColor', cursor: 'pointer', opacity: '.75'
        });

        const closeNotification = function () {
            if (!notification.isConnected || notification.dataset.closing === '1') return;
            notification.dataset.closing = '1';
            notification.style.transition = 'opacity .25s ease, transform .25s ease';
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-6px)';
            window.setTimeout(() => notification.remove(), 260);
        };

        closeButton.addEventListener('click', closeNotification);
        notification.appendChild(closeButton);
        window.setTimeout(closeNotification, 4000);
    });
});
</script>
</body>
</html>
