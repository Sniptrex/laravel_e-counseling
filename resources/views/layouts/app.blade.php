<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover,interactive-widget=resizes-content">
    <meta name="theme-color" content="#134e4a">
    <title>{{ $title ?? 'Sistem BK' }}</title>
    <link rel="preload" href="/vendor/figtree/figtree.woff2" as="font" type="font/woff2" crossorigin>
    <link href="/vendor/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/figtree/figtree.css" rel="stylesheet">
    <link href="/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{
            --nav:#134e4a;
            --nav-dark:#0f3f3c;
            --green:#0f766e;
            --student-yellow:#0f766e;
            --green-dark:#115e59;
            --bg:#f4f8f7;
            --card:#ffffff;
            --line:#dfe9e7;
            --text:#1f2a2e;
            --muted:#5d6d70;
            --purple:#0f766e;
            --red:#f59e72;
        }
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100%;background:var(--bg);font-family:Figtree,system-ui,sans-serif;color:var(--text);font-size:18px}
        .side{
            position:fixed;left:0;top:0;width:270px;height:100vh;background:var(--nav);color:#fff;overflow:hidden;
            display:flex;flex-direction:column;
            border-right:1px solid var(--nav-dark);
        }
        .brand{
            height:138px;display:flex;align-items:center;gap:14px;padding:18px;border-bottom:1px solid rgba(255,255,255,.28);
        }
        .school-logo{
            width:82px;
            height:82px;
            background:#fff;
            border-radius:4px;
            position:relative;
            flex:none;
            box-shadow:0 8px 20px rgba(0,0,0,.17);
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            padding:0;
        }
        .school-logo img{
            display:block;
            width:140%;
            height:140%;
            padding:0;
            box-sizing:border-box;
            object-fit:contain;
            object-position:center;
            max-width:none;
        }
        .brand-title{font-size:26px;font-weight:700;line-height:1.05}
        .brand-sub{font-size:18px;line-height:1.15;margin-top:5px}
        .navx{
            display:flex;align-items:center;gap:13px;color:#fff;text-decoration:none;margin:6px 14px;padding:10px 16px;
            min-height:43px;border-radius:23px;font-size:17px;line-height:1.18;
        }
        .navx:hover,.navx.active{background:var(--green);color:#fff}
        .navx .ico{width:25px;height:25px;display:inline-flex;align-items:center;justify-content:center;font-size:21px;flex:none;color:#fff}
        .navx .ico i{color:#fff}
        .nav-divider{height:1px;background:rgba(255,255,255,.28);margin:26px 18px 12px}
        .main{margin-left:270px;min-height:100vh;background:var(--bg)}
        .top{
            height:74px;background:#fff;border-bottom:1px solid #dfe9e7;display:flex;align-items:center;justify-content:flex-end;gap:15px;padding:0 36px;
        }
        .bell{position:relative;width:34px;text-align:center;color:#5d6d70;font-size:24px}
        .notif{position:absolute;top:-12px;right:-4px;min-width:24px;height:24px;line-height:24px;padding:0 7px;border-radius:50%;background:var(--red);color:#fff;font-family:Figtree,system-ui,sans-serif;font-size:12px;font-weight:700;text-align:center}
        .notif.notif-hidden{display:none}
        .ava{width:46px;height:46px;min-width:46px;min-height:46px;border-radius:50%;background:var(--purple);color:#fff;display:flex;align-items:center;justify-content:center;font-family:Figtree,system-ui,sans-serif;font-weight:700;overflow:hidden;line-height:46px}
        .content{padding:34px 42px}
        .form-notification-stack{position:fixed;top:92px;right:28px;z-index:1090;width:min(420px,calc(100vw - 36px));display:flex;flex-direction:column;gap:10px}
        .form-notification{margin:0;box-shadow:0 12px 32px rgba(19,78,74,.18);border:0;border-left:5px solid currentColor;animation:notificationIn .22s ease-out}
        .auto-dismissible-alert{position:relative;padding-right:46px!important}
        .notification-close{position:absolute;top:50%;right:12px;transform:translateY(-50%);width:28px;height:28px;border:0;border-radius:50%;background:transparent;color:currentColor;opacity:.7;display:flex;align-items:center;justify-content:center;font-size:16px;cursor:pointer}
        .notification-close:hover{background:rgba(19,78,74,.08);opacity:1}
        .form-notification.fade-out,.auto-dismissible-alert.fade-out{opacity:0;transform:translateX(20px);transition:.25s ease}
        .pending-attachment-preview{display:none;margin:12px 0 4px;padding:12px;border:1px solid #dfe9e7;border-radius:14px;background:#fff;box-shadow:0 4px 14px rgba(19,78,74,.08);max-width:320px}
        .pending-attachment-preview.show{display:flex;align-items:center;gap:12px}
        .pending-attachment-preview img{width:76px;height:62px;border-radius:10px;object-fit:cover;border:1px solid #dfe9e7}
        .pending-attachment-icon{width:52px;height:52px;border-radius:10px;background:#e8f3f1;color:#0f766e;display:flex;align-items:center;justify-content:center;font-size:24px;flex:none}
        .pending-attachment-info{min-width:0;flex:1}.pending-attachment-name{font-size:14px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.pending-attachment-size{font-size:12px;color:#5d6d70}
        .pending-attachment-remove{width:30px;height:30px;border:0;border-radius:50%;background:#fee2e2;color:#dc2626;display:flex;align-items:center;justify-content:center;flex:none}
        @keyframes notificationIn{from{opacity:0;transform:translateX(20px)}to{opacity:1;transform:translateX(0)}}
        .title{font-size:32px;font-weight:700;margin-bottom:4px}
        .subtitle{font-size:18px;color:var(--muted);margin-bottom:22px}
        .cardx{background:#fff;border:1px solid #dfe9e7;border-radius:2px;padding:24px;box-shadow:0 1px 5px rgba(0,0,0,.025)}
        .stat{background:#fff;border:1px solid #dfe9e7;border-radius:2px;padding:22px;min-height:95px}
        .stat small{color:#5d6d70;font-size:15px}
        .stat h2{font-size:30px;font-weight:700;margin:6px 0 0}
        .btn-green{background:var(--green);border-color:var(--green);color:#fff}
        .btn-green:hover{background:var(--green-dark);border-color:var(--green-dark);color:#fff}
        .btn-darkx{background:#134e4a;border-color:#134e4a;color:#fff}
        .btn-darkx:hover{background:#0f3f3c;border-color:#0f3f3c;color:#fff}
        .table{font-size:17px}
        .table th{background:#eaf1f0;border-bottom:0}
        .form-control,.form-select{font-size:17px;border-color:#dfe9e7;border-radius:3px}
        input,select,textarea,
        input:focus,select:focus,textarea:focus,
        .form-control,.form-select,.form-check-input,
        .form-control:focus,.form-select:focus,.form-check-input:focus,
        .btn-check:focus + .btn,.btn-check:checked + .btn{
            box-shadow:none!important;
        }
        input:focus,select:focus,textarea:focus,
        .form-control:focus,.form-select:focus,.form-check-input:focus{
            outline:none!important;
            border-color:#dfe9e7!important;
        }
        .nav-pills .nav-link{color:#134e4a;font-weight:bold}.nav-pills .nav-link.active{background:#0f766e;color:#fff}.nav-tabs .nav-link{color:#134e4a;font-weight:bold}.nav-tabs .nav-link.active{color:#0f766e}
        .mock-menu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(245px,1fr));gap:20px}
        .mock-menu-card{
            background:#fff;border:1px solid #dfe9e7;border-radius:2px;padding:24px;min-height:170px;
            display:flex;flex-direction:column;justify-content:space-between;box-shadow:0 1px 5px rgba(0,0,0,.025);
            text-decoration:none;color:#1f2a2e;transition:.15s ease;
        }
        .mock-menu-card:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(0,0,0,.08);color:#1f2a2e}
        .mock-menu-icon{width:58px;height:58px;border-radius:12px;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-size:30px;margin-bottom:14px}
        .mock-menu-card h4{font-weight:700;margin:0 0 7px;font-size:24px}
        .mock-menu-card p{margin:0;color:#5d6d70;font-size:17px;line-height:1.35}
        .mock-panel-title{font-size:24px;font-weight:700;margin-bottom:14px}
        .chart-row{display:flex;align-items:center;gap:14px;margin-bottom:13px}
        .chart-label{width:210px;font-size:17px}
        .chart-bar{height:16px;background:#0f766e;display:inline-block}
        .circle-stat{width:108px;height:108px;border-radius:50%;background:conic-gradient(#0f766e 0 72%,#ef233c 72% 100%);flex:none}
        .q-row{border:1px solid #dfe9e7;border-radius:6px;margin-bottom:10px;padding:12px 14px;background:#fff}
        .chat-grid{display:grid;grid-template-columns:330px 1fr;gap:18px}
        .chat-list{height:610px;overflow:auto}
        .chat-box{height:510px;overflow:auto;background:#f4f8f7;border:1px solid #dfe9e7;border-radius:2px;padding:20px}
        .msg{width:fit-content;max-width:72%;padding:12px 15px;margin:10px 0;border-radius:14px;font-size:17px;overflow-wrap:anywhere}
        .me{background:#e8f3f1;margin-left:auto;border-bottom-right-radius:2px}
        .other{background:#fff;border:1px solid #dfe9e7;border-bottom-left-radius:2px}

        .top-left-admin{
            margin-right:auto;
            display:flex;
            align-items:center;
            gap:14px;
        }
        .hamburger-admin{
            width:44px;
            height:44px;
            border:1px solid #dfe9e7;
            background:#fff;
            border-radius:6px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#134e4a;
            font-size:25px;
            cursor:pointer;
            touch-action:manipulation;
        }
        .hamburger-admin:hover{
            background:#e8f3f1;
            color:#0f766e;
        }
        .web-heading-admin{
            font-size:24px;
            font-weight:bold;
            color:#134e4a;
            line-height:1;
        }
        .top-left-admin .web-heading-admin{white-space:nowrap}
        .web-subheading-admin{
            font-size:15px;
            color:#5d6d70;
            line-height:1.1;
            margin-top:3px;
        }
        body.sidebar-hidden .side{
            transform:translateX(-270px);
        }
        body.sidebar-hidden .main{
            margin-left:0;
        }
        .side,.main{
            transition:transform .25s ease,margin-left .25s ease;
        }
        body.sidebar-hidden .top{
            padding-left:36px;
        }

        
        .sidebar-nav{
            display:flex;
            flex-direction:column;
            flex:1;
            min-height:0;
            overflow-y:auto;
            padding-bottom:18px;
        }
        .sidebar-logout{
            margin-top:auto;
            padding-top:16px;
        }
        .sidebar-logout .nav-divider{
            margin-top:10px;
        }

        
        body.role-admin .navx.active,
        body.role-admin .navx:hover{
            background:#0f766e !important;
            color:#fff !important;
        }
        body.role-admin .nav-pills .nav-link.active,
        body.role-admin .nav-tabs .nav-link.active{
            background:#0f766e !important;
            border-color:#0f766e !important;
            color:#fff !important;
        }
        body.role-admin .nav-pills .nav-link,
        body.role-admin .nav-tabs .nav-link{
            color:#0f766e;
            font-weight:bold;
        }
        body.role-admin .text-primary,
        body.role-admin .text-success{
            color:#0f766e !important;
        }
        body.role-admin .btn-green,
        body.role-admin .mock-menu-icon{
            background:#0f766e !important;
            border-color:#0f766e !important;
            color:#fff !important;
        }
        body.role-admin .btn-green:hover{
            background:#0f766e !important;
            border-color:#0f766e !important;
            color:#fff !important;
        }
        body.role-admin .badge.text-bg-success{
            background:#0f766e !important;
        }


        body.role-siswa .navx.active,
        body.role-siswa .navx:hover{
            background:var(--student-yellow) !important;
            color:#fff !important;
        }
        body.role-siswa .navx.active .ico,
        body.role-siswa .navx:hover .ico,
        body.role-siswa .navx.active .ico i,
        body.role-siswa .navx:hover .ico i{
            color:#fff !important;
        }
        body.role-siswa .nav-pills .nav-link.active,
        body.role-siswa .nav-tabs .nav-link.active{
            background:#0f766e !important;
            border-color:#0f766e !important;
            color:#fff !important;
        }

        
        body.role-admin .data-user-table{
            min-width:1180px;
        }
        body.role-admin .data-user-table th,
        body.role-admin .data-user-table td{
            vertical-align:middle;
            white-space:nowrap;
        }
        body.role-admin .data-user-table .jk-select{
            min-width:155px;
        }
        body.role-admin .data-user-table .kelas-select,
        body.role-admin .data-user-table .kelas-input{
            min-width:120px;
        }
        body.role-admin .data-user-table .ttl-input{
            min-width:190px;
        }
        body.role-admin .data-user-table .nama-input{
            min-width:210px;
        }

        
        .notif-wrap{
            position:relative;
        }
        .notif-dropdown{
            position:absolute;
            top:48px;
            right:0;
            width:360px;
            background:#fff;
            border:1px solid #dfe9e7;
            border-radius:10px;
            box-shadow:0 18px 45px rgba(19,78,74,.14);
            z-index:1000;
            display:none;
            overflow-y:auto;
            max-height:460px;
        }
        .notif-dropdown.show{
            display:block;
        }
        .notif-head{
            padding:16px 18px;
            border-bottom:1px solid #dfe9e7;
            font-size:21px;
            font-weight:bold;
            color:#1f2a2e;
        }
        .notif-item{
            display:flex;
            gap:12px;
            padding:14px 18px;
            border-bottom:1px solid #dfe9e7;
            align-items:center;
        }
        .notif-item:last-child{
            border-bottom:0;
        }
        .notif-avatar{
            width:42px;
            height:42px;
            border-radius:50%;
            background:#0f766e;
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:Figtree,system-ui,sans-serif;
            font-weight:bold;
            flex:none;
        }
        .notif-name{
            font-size:18px;
            font-weight:bold;
            color:#1f2a2e;
            line-height:1.1;
        }
        .notif-meta{
            font-size:15px;
            color:#5d6d70;
            margin-top:3px;
        }
        .notif-empty{
            padding:18px;
            color:#5d6d70;
            font-size:17px;
        }

        .guru-terdaftar-card,
        .guru-jadwal-card{
            min-height:278px;
        }
        .guru-terdaftar-content{
            display:flex;
            align-items:center;
            gap:34px;
            flex-wrap:nowrap;
        }
        .guru-pie{
            width:150px;
            height:150px;
            border-radius:50%;
            background:conic-gradient(#ef233c 0 50%, #0f766e 50% 80%, #0f766e 80% 100%);
            flex:0 0 150px;
        }
        .guru-legend{
            font-size:15px;
            line-height:1.75;
            font-weight:500;
            white-space:nowrap;
            min-width:0;
        }
        .legend-dot{
            display:inline-block;
            width:12px;
            height:12px;
            margin-right:8px;
        }
        .guru-statistik-kasus{
            min-height:275px;
            padding-left:28px;
            padding-right:28px;
        }
        .guru-statistik-kasus .chart-row{
            display:grid !important;
            grid-template-columns:250px minmax(140px, 1fr);
            align-items:center;
            column-gap:18px;
            margin-left:0 !important;
            margin-bottom:18px;
        }
        .guru-statistik-kasus .chart-label{
            width:auto !important;
            text-align:left;
            white-space:nowrap;
            font-size:18px;
        }
        .guru-statistik-kasus .chart-bar{
            justify-self:start;
            margin-left:0 !important;
            display:block;
            max-width:100%;
            height:18px;
        }
        .guru-status-card{
            min-height:230px;
            padding:22px;
        }
        .guru-status-card .mock-panel-title{
            font-size:23px;
            line-height:1.2;
            margin-bottom:16px;
        }
        .guru-status-card p{
            font-size:18px;
            line-height:1.45;
            margin-bottom:10px;
        }
        .guru-jadwal-card .table{
            font-size:16px;
        }

        
        .guru-statistik-kasus{
            min-height:275px;
            padding-left:22px !important;
            padding-right:22px !important;
        }
        .guru-statistik-kasus .chart-row{
            grid-template-columns:220px minmax(120px, 1fr) !important;
            column-gap:14px !important;
        }
        .guru-statistik-kasus .chart-label{
            font-size:17px !important;
        }
        .guru-statistik-kasus .chart-bar{
            height:16px !important;
        }
        .guru-status-card{
            min-height:230px;
            padding:22px 26px !important;
        }
        .guru-status-card .mock-panel-title{
            white-space:nowrap;
            font-size:24px !important;
            line-height:1.2;
        }
        .guru-status-card p{
            font-size:18px;
            line-height:1.45;
            margin-bottom:10px;
        }

        
        .admin-section-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:16px;
            flex-wrap:wrap;
        }

        
        .jadwal-detail-header{
            display:flex;
            align-items:center;
            gap:14px;
            margin-bottom:18px;
        }
        .jadwal-back-link{
            width:36px;
            height:36px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#1f2a2e;
            text-decoration:none;
            font-size:24px;
        }
        .jadwal-back-link:hover{
            background:#eaf1f0;
            color:#1f2a2e;
        }
        .jadwal-detail-card{
            border-radius:10px;
            padding:34px;
        }
        .jadwal-detail-grid{
            display:grid;
            grid-template-columns:1fr 1.35fr;
            gap:56px;
        }
        .detail-section-title{
            font-size:19px;
            font-weight:bold;
            border-bottom:1px solid #dfe9e7;
            padding-bottom:10px;
            margin-bottom:14px;
        }
        .detail-field{
            background:#f4f8f7;
            border:1px solid #dfe9e7;
            border-radius:6px;
            padding:13px 16px;
            min-height:72px;
        }
        .detail-label{
            color:#5d6d70;
            font-size:15px;
            margin-bottom:6px;
        }
        .detail-value{
            font-size:16px;
            color:#1f2a2e;
            font-weight:600;
        }
        .status-waiting{
            background:#fde6da;
            color:#9a4a1f;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:auto;
            max-width:86px;
            box-sizing:border-box;
            margin-right:16px;
            padding:3px 6px;
            border-radius:999px;
            text-align:center;
            font-size:12px;
            font-weight:600;
            line-height:1.2;
            white-space:normal;
            overflow-wrap:anywhere;
        }
        .validation-box{
            border-top:1px solid #dfe9e7;
            margin-top:30px;
            padding-top:22px;
        }
        .validation-actions{
            display:flex;
            gap:18px;
            align-items:center;
            margin-top:14px;
        }
        .btn-purple{
            background:#0f766e;
            border-color:#0f766e;
            color:#fff;
        }
        .btn-purple:hover{
            background:#115e59;
            border-color:#115e59;
            color:#fff;
        }
        .btn-soft-danger{
            border-color:#ff6b6b;
            color:#df3e3e;
            background:#fff;
        }
        .btn-soft-danger:hover{
            background:#fff1f1;
            color:#c92f2f;
            border-color:#ff6b6b;
        }

        
        .guru-status-card .btn-sm{
            font-size:15px;
            padding:6px 16px;
        }

        
        .nav-dropdown{
            margin:6px 14px;
        }
        .nav-parent{
            width:calc(100% - 0px);
            border:0;
            text-align:left;
            margin:0;
            cursor:pointer;
        }
        .nav-parent-text{
            flex:1;
        }
        .nav-arrow{
            margin-left:auto;
            font-size:16px;
            transition:.2s ease;
        }
        .nav-dropdown.open .nav-arrow{
            transform:rotate(180deg);
        }
        .submenu-respon{
            display:none;
            padding:6px 0 2px 44px;
        }
        .nav-dropdown.open .submenu-respon{
            display:block;
        }
        .subnav{
            display:flex;
            align-items:center;
            gap:8px;
            color:#fff;
            text-decoration:none;
            padding:9px 12px;
            border-radius:18px;
            margin:4px 0;
            font-size:16px;
            opacity:.9;
        }
        .subnav:hover,.subnav.active{
            background:#0f766e;
            color:#fff;
            opacity:1;
        }
        .respon-tabs{
            display:flex;
            gap:14px;
            margin:14px 0 24px;
        }
        .respon-tab{
            min-width:135px;
            text-align:center;
            border:1px solid #dfe9e7;
            border-radius:7px;
            padding:10px 22px;
            background:#fff;
            color:#3d4c50;
            text-decoration:none;
            font-weight:600;
        }
        .respon-tab.active{
            background:#0f766e;
            color:#fff;
            border-color:#0f766e;
        }
        .chat-mock-card{
            background:#fff;
            border-radius:14px;
            overflow:hidden;
            box-shadow:0 2px 12px rgba(19,78,74,.04);
            border:1px solid #eaf1f0;
        }
        .chat-mock-grid{
            display:grid;
            grid-template-columns:330px minmax(0,1fr);
            min-height:565px;
        }
        .chat-sidebar-panel{
            border-right:1px solid #dfe9e7;
            padding:26px 20px;
        }
        .chat-side-title{
            font-size:18px;
            font-weight:bold;
            margin-bottom:14px;
        }
        .chat-contact{
            display:flex;
            gap:13px;
            align-items:center;
            padding:14px 12px;
            border:1px solid #dfe9e7;
            border-radius:9px;
            margin-bottom:10px;
            color:#1f2a2e;
            text-decoration:none;
            min-height:72px;
        }
        .chat-contact.active{
            background:#d9ece9;
            border-color:#a9d2cc;
        }
        .chat-avatar{
            width:43px;
            height:43px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            font-weight:bold;
            background:#d9ece9;
            color:#0f766e;
            flex:none;
        }
        .chat-avatar.alt1{background:#d9ece9;color:#0f766e}
        .chat-avatar.alt2{background:#d9ece9;color:#0f766e}
        .chat-avatar.alt3{background:#fde6da;color:#9a4a1f}
        .chat-contact-body{
            min-width:0;
            flex:1;
        }
        .chat-contact-name{
            font-size:16px;
            font-weight:bold;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .chat-contact-snippet{
            font-size:15px;
            color:#5d6d70;
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }
        .chat-time{
            color:#5d6d70;
            font-size:14px;
            align-self:flex-start;
        }
        .unread-pill{
            min-width:21px;
            height:21px;
            padding:0 6px;
            border-radius:50%;
            background:#0f766e;
            color:#fff;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            font-size:12px;
            margin-left:5px;
        }
        .chat-main-panel{
            display:flex;
            flex-direction:column;
            min-width:0;
        }
        .chat-main-header{
            min-height:82px;
            border-bottom:1px solid #dfe9e7;
            padding:20px 24px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
        }
        .chat-user-info{
            display:flex;
            align-items:center;
            gap:16px;
        }
        .chat-status-dot{
            width:7px;
            height:7px;
            background:#0f766e;
            border-radius:50%;
            display:inline-block;
            margin-right:5px;
        }
        .topic-badge{
            border:1px solid #dfe9e7;
            border-radius:8px;
            background:#f4f8f7;
            min-width:170px;
            padding:10px 18px;
            text-align:center;
            color:#3d4c50;
            font-size:15px;
        }
        .chat-conversation{
            background:#f4f8f7;
            margin:18px 22px 16px;
            border-radius:12px;
            padding:20px 18px;
            flex:1;
            overflow:auto;
        }
        .day-divider{
            background:#dfe9e7;
            color:#5d6d70;
            border-radius:16px;
            width:120px;
            text-align:center;
            padding:4px 0;
            margin:0 auto 18px;
            font-size:14px;
        }
        .bubble-row{
            display:flex;
            gap:10px;
            margin-bottom:18px;
            align-items:flex-end;
        }
        .bubble-row.me{
            justify-content:flex-end;
        }
        .bubble{
            width:fit-content;
            max-width:520px;
            border:1px solid #dfe9e7;
            border-radius:10px;
            padding:6px 9px;
            background:#fff;
            color:#3d4c50;
            font-size:14px;
            line-height:1.3;
            overflow-wrap:anywhere;
        }
        .bubble.me{
            background:#d9ece9;
            border-color:#a9d2cc;
            color:#1f2a2e;
        }
        .bubble::after{content:"";display:block;clear:both}
        .bubble-time{
            display:inline-block;
            float:right;
            text-align:right;
            margin:2px 0 0 24px;
            font-size:12px;
            opacity:.75;
            white-space:nowrap;
        }
        .chat-input-area{
            border-top:1px solid #dfe9e7;
            padding:18px 22px;
        }
        .chat-input-wrap{
            display:flex;
            align-items:center;
            gap:12px;
        }
        .chat-input-wrap input{
            border:1px solid #dfe9e7;
            border-radius:9px;
            padding:13px 16px;
        }
        .send-btn{
            width:48px;
            height:48px;
            border-radius:8px;
            background:#0f766e;
            color:#fff;
            border:0;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:23px;
        }
        .attach-icon{
            font-size:22px;
            color:#5d6d70;
        }
        .empty-chat-state{
            min-height:520px;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            color:#5d6d70;
            background:#f4f8f7;
        }
        @media(max-width:1000px){
            .chat-mock-grid{grid-template-columns:1fr}
            .chat-sidebar-panel{border-right:0;border-bottom:1px solid #dfe9e7}
        }

        
        .respon-clean-page{
            background:#f4f8f7;
            margin:-34px -42px;
            padding:34px 42px 48px;
            min-height:calc(100vh - 74px);
        }
        .respon-clean-page .chat-mock-card,
        .respon-clean-page .chat-conversation,
        .respon-clean-page .chat-sidebar-panel,
        .respon-clean-page .chat-main-panel{
            background:#fff !important;
        }
        .respon-clean-page .chat-conversation{
            border:1px solid #dfe9e7;
        }
        .kategori-dashboard-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:18px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }
        .kategori-stats-row{
            display:grid;
            grid-template-columns:repeat(3,minmax(150px,1fr)) minmax(280px,1.5fr);
            gap:18px;
            align-items:center;
            margin-bottom:26px;
        }
        .kategori-stat-card{
            background:#fff;
            border-radius:12px;
            border:1px solid #eaf1f0;
            padding:18px 20px;
            display:flex;
            align-items:center;
            gap:14px;
            min-height:80px;
        }
        .kategori-stat-avatar{
            width:42px;
            height:42px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
            background:#d9ece9;
            color:#0f766e;
        }
        .kategori-stat-avatar.orange{background:#fde6da;color:#9a4a1f}
        .kategori-stat-avatar.green{background:#d9ece9;color:#0f766e}
        .kategori-search-form{
            display:flex;
            gap:14px;
            align-items:center;
        }
        .kategori-search-form .form-control{
            border-radius:8px;
            min-height:42px;
        }
        .kategori-layout{
            display:grid;
            grid-template-columns:minmax(0,1.5fr) minmax(360px,.78fr);
            gap:22px;
        }
        .kategori-panel{
            background:#fff;
            border-radius:14px;
            border:1px solid #eaf1f0;
            padding:24px;
        }
        .kategori-filter-row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
            margin-bottom:18px;
        }
        .kategori-table th{
            background:#0f766e !important;
            color:#fff;
            font-size:15px;
            vertical-align:middle;
        }
        .kategori-table td{
            vertical-align:middle;
            font-size:15px;
        }
        .status-soft{
            display:inline-flex;
            justify-content:center;
            align-items:center;
            min-width:90px;
            border-radius:999px;
            padding:4px 14px;
            font-size:14px;
            background:#d9ece9;
            color:#0f766e;
        }
        .status-soft.diproses,.status-soft.progress{
            background:#fde6da;
            color:#9a4a1f;
        }
        .status-soft.selesai{
            background:#d9ece9;
            color:#0f766e;
        }
        .kategori-selected-student{
            display:flex;
            align-items:center;
            gap:13px;
            border:1px solid #dfe9e7;
            border-radius:10px;
            padding:12px 14px;
            margin-bottom:18px;
            background:#f4f8f7;
        }
        .kategori-form-title{
            font-size:18px;
            font-weight:bold;
            margin-bottom:18px;
        }
        @media(max-width:1100px){
            .kategori-stats-row{grid-template-columns:1fr}
            .kategori-layout{grid-template-columns:1fr}
        }

        
        body:has(.respon-clean-page) .main,
        body:has(.respon-clean-page) .content{
            background:#f4f8f7 !important;
        }

        
        .nav-dropdown .nav-parent,
        .nav-dropdown .nav-parent.active,
        .nav-dropdown .nav-parent:hover{
            background:transparent !important;
            color:#fff !important;
        }
        .nav-dropdown .nav-parent .ico,
        .nav-dropdown .nav-parent .ico i,
        .nav-dropdown .nav-parent .nav-arrow{
            color:#fff !important;
        }

        
        .pagination{
            gap:14px;
            justify-content:center;
            margin-top:20px;
        }
        .pagination .page-link{
            min-width:52px;
            height:46px;
            border:1px solid #dfe9e7;
            border-radius:7px !important;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#3d4c50;
            background:#fff;
            font-size:17px;
            box-shadow:0 1px 3px rgba(19,78,74,.04);
        }
        .pagination .page-item.active .page-link{
            background:#0f766e;
            border-color:#0f766e;
            color:#fff;
        }
        .pagination .page-item.disabled .page-link{
            color:#bccbc8;
            background:#fff;
        }
        .profile-menu-wrap{
            position:relative;
            display:flex;
            align-items:center;
            gap:12px;
        }
        .profile-link-top{
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
            color:#1f2a2e;
        }
        .ava .menu-profile-img{width:100%;height:100%;object-fit:cover;object-position:center;border-radius:50%;display:block}
        .ava img{
            width:100%;
            height:100%;
            object-fit:cover;
            border-radius:50%;
            display:block;
        }
        .profile-photo-page-card{overflow:visible;position:relative}
        .profile-photo-head{display:flex;align-items:center;gap:38px;flex-wrap:wrap;margin-bottom:28px}
        .profile-photo-info{min-width:260px}
        .profile-photo-preview{
            width:136px;
            height:136px;
            min-width:136px;
            min-height:136px;
            border:3px solid #eaf1f0;
            border-radius:50%;
            overflow:hidden;
            background:#f4f8f7;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .profile-photo-preview img,
        .profile-photo-preview .profile-photo-img{
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center;
            border-radius:50%;
            display:block;
        }
        .profile-dropdown{
            display:none;
            position:absolute;
            top:58px;
            right:0;
            width:230px;
            background:#fff;
            border:1px solid #dfe9e7;
            border-radius:10px;
            box-shadow:0 18px 40px rgba(19,78,74,.15);
            z-index:80;
            padding:10px;
        }
        .profile-dropdown.show{display:block}
        .profile-dropdown a{
            display:flex;
            align-items:center;
            gap:8px;
            padding:10px 12px;
            border-radius:8px;
            color:#1f2a2e;
            text-decoration:none;
        }
        .profile-dropdown a:hover{background:#eaf1f0}
        .nav-dropdown .nav-parent,
        .nav-dropdown .nav-parent.active,
        .nav-dropdown .nav-parent:hover{
            background:transparent !important;
            color:#fff !important;
        }

        
        .kategori-table .siswa-col,
        .kategori-table .siswa-cell{
            min-width:190px;
            width:190px;
        }
        .kategori-table .siswa-line{
            white-space:nowrap;
        }
        .kategori-table .siswa-date{
            white-space:nowrap;
            margin-top:4px;
        }
        .kategori-table .btn-icon-action{
            width:38px;
            height:34px;
            padding:0;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .kategori-table .btn-icon-action i{
            font-size:16px;
        }

        </style>
    <link href="{{ asset('css/tema.css') }}?v={{ filemtime(public_path('css/tema.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}" rel="stylesheet">
    <link href="{{ asset('css/tata-letak.css') }}?v={{ filemtime(public_path('css/tata-letak.css')) }}" rel="stylesheet">
</head>
<body class="{{ session('auth_role') === 'admin' ? 'role-admin' : (session('auth_role') === 'guru_bk' ? 'role-guru' : (session('auth_role') === 'siswa' ? 'role-siswa' : '')) }}">

@php
    $adminPageTitle = 'Dashboard';
    if (request()->routeIs('admin.users.create')) {
        $adminPageTitle = 'Form Tambah Data User';
    } elseif (request()->routeIs('admin.users.edit')) {
        $adminPageTitle = 'Form Edit Data User';
    } elseif (request()->routeIs('admin.users')) {
        $adminPageTitle = 'Data User';
    } elseif (request()->routeIs('dashboard')) {
        $adminPageTitle = 'Dashboard';
    }

    $guruPageTitle = 'Dashboard';
    if (request()->routeIs('kuesioner.master.create')) {
        $guruPageTitle = 'Form Tambah Kuesioner';
    } elseif (request()->routeIs('kuesioner.master.edit')) {
        $guruPageTitle = 'Form Edit Kuesioner';
    } elseif (request()->routeIs('kuesioner.master')) {
        $guruPageTitle = 'Data Kuesioner';
    } elseif (request()->routeIs('jadwal.detail')) {
        $guruPageTitle = 'Detail Pengajuan Jadwal';
    } elseif (request()->routeIs('jadwal.validasi')) {
        $guruPageTitle = 'Jadwal Pertemuan';
    } elseif (request()->routeIs('guru.laporan.create')) {
        $guruPageTitle = 'Tambah Laporan Konseling';
    } elseif (request()->routeIs('guru.laporan.edit')) {
        $guruPageTitle = 'Edit Laporan Konseling';
    } elseif (request()->routeIs('guru.laporan')) {
        $guruPageTitle = 'Data Laporan Konseling';
    } elseif (request()->routeIs('guru.respon') || request()->routeIs('guru.respon.konseling') || request()->routeIs('guru.respon.ecurhat') || request()->routeIs('chat.history') || request()->routeIs('chat.room')) {
        $guruPageTitle = 'Respon Obrolan';
    } elseif (request()->routeIs('guru.kategori.create')) {
        $guruPageTitle = 'Tambah Kategori Kasus';
    } elseif (request()->routeIs('guru.kategori.edit')) {
        $guruPageTitle = 'Edit Kategori Kasus';
    } elseif (request()->routeIs('guru.kategori')) {
        $guruPageTitle = 'Data Kategori Kasus';
    } elseif (request()->routeIs('dashboard') && session('auth_role') === 'guru_bk') {
        $guruPageTitle = 'Dashboard';
    }
@endphp

@php
    $siswaPageTitle = 'Dashboard Siswa';
    if (request()->routeIs('siswa.booking.create')) {
        $siswaPageTitle = 'Ajukan Booking';
    } elseif (request()->routeIs('siswa.booking.index')) {
        $siswaPageTitle = 'Riwayat Booking';
    } elseif (request()->routeIs('siswa.kuesioner')) {
        $siswaPageTitle = 'Isi Kuesioner';
    } elseif (request()->routeIs('chat.history')) {
        $siswaPageTitle = 'Riwayat Obrolan';
    } elseif (request()->routeIs('chat.start') || request()->routeIs('chat.room')) {
        $siswaPageTitle = 'Konseling Chat / E-Curhat';
    }

    if (request()->routeIs('profile.edit')) {
        $adminPageTitle = $guruPageTitle = $siswaPageTitle = 'Data Diri';
    }
@endphp

@php
    $loginNotifications = collect();
    $profilePhoto = session('auth_photo');

    try {
        if (session('auth_role') === 'guru_bk') {
            $dbProfilePhoto = \Illuminate\Support\Facades\DB::table('guru_bk')->where('id_guru', session('auth_id'))->value('foto_profile');
            $profilePhoto = $dbProfilePhoto ?: $profilePhoto;
            session(['auth_photo' => $profilePhoto]);

            $jadwalNotif = \Illuminate\Support\Facades\DB::table('booking_jadwal')
                ->join('siswa', 'siswa.id_siswa', '=', 'booking_jadwal.id_siswa')
                ->where('booking_jadwal.id_guru', session('auth_id'))
                ->where('booking_jadwal.id_status_booking', 'ST002')
                ->latest('booking_jadwal.created_at')
                ->get()
                ->map(function ($j) {
                    return (object) [
                        'nama' => $j->nama_siswa,
                        'role' => 'Jadwal Pertemuan',
                        'waktu' => 'Mengajukan jadwal pertemuan',
                        'tanggal' => $j->created_at,
                    ];
                });

            $chatNotif = \Illuminate\Support\Facades\DB::table('pesan_obrolan')
                ->join('obrolan', 'obrolan.id_obrolan', '=', 'pesan_obrolan.id_obrolan')
                ->join('siswa', 'siswa.id_siswa', '=', 'obrolan.id_siswa')
                ->where('obrolan.id_guru', session('auth_id'))
                ->where('pesan_obrolan.pengirim', 'Siswa')
                ->where('pesan_obrolan.is_read', false)
                ->latest('pesan_obrolan.dikirim_pada')
                ->get()
                ->map(function ($c) {
                    return (object) [
                        'nama' => !empty($c->opsi_anonim) ? 'Anonim' : $c->nama_siswa,
                        'role' => $c->opsi_chat ? 'E-Curhat' : 'Konseling Chat',
                        'waktu' => 'Mengirim obrolan',
                        'tanggal' => $c->dikirim_pada,
                    ];
                });

            $loginNotifications = $jadwalNotif->merge($chatNotif)->sortByDesc('tanggal')->values();
        } elseif (session('auth_role') === 'siswa') {
            $dbProfilePhoto = \Illuminate\Support\Facades\DB::table('siswa')->where('id_siswa', session('auth_id'))->value('foto_profile');
            $profilePhoto = $dbProfilePhoto ?: $profilePhoto;
            session(['auth_photo' => $profilePhoto]);

            $bookingNotif = \Illuminate\Support\Facades\DB::table('booking_jadwal')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'booking_jadwal.id_guru')
                ->join('status_progress as status_booking_master', 'status_booking_master.id_status', '=', 'booking_jadwal.id_status_booking')
                ->where('booking_jadwal.id_siswa', session('auth_id'))
                ->whereIn('booking_jadwal.id_status_booking', ['ST003', 'ST004'])
                ->select('booking_jadwal.*', 'guru_bk.nama_guru', 'status_booking_master.nama_status as status_booking')
                ->latest('booking_jadwal.created_at')
                ->get()
                ->map(function ($b) {
                    return (object) [
                        'nama' => $b->nama_guru,
                        'role' => 'Jadwal Konseling',
                        'waktu' => 'Status booking: ' . $b->status_booking,
                        'tanggal' => $b->created_at,
                    ];
                });

            $guruBalasNotif = \Illuminate\Support\Facades\DB::table('pesan_obrolan')
                ->join('obrolan', 'obrolan.id_obrolan', '=', 'pesan_obrolan.id_obrolan')
                ->join('guru_bk', 'guru_bk.id_guru', '=', 'obrolan.id_guru')
                ->where('obrolan.id_siswa', session('auth_id'))
                ->where('pesan_obrolan.pengirim', 'Guru')
                ->where('pesan_obrolan.is_read', false)
                ->latest('pesan_obrolan.dikirim_pada')
                ->get()
                ->map(function ($m) {
                    return (object) [
                        'nama' => $m->nama_guru,
                        'role' => 'Balasan Guru BK',
                        'waktu' => 'Mengirim tanggapan obrolan',
                        'tanggal' => $m->dikirim_pada,
                    ];
                });

            $terakhirIsiKuesioner = \Illuminate\Support\Facades\DB::table('hasil_kuesioner')
                ->where('id_siswa', session('auth_id'))
                ->max('created_at');

            $kuesionerBaruNotif = \Illuminate\Support\Facades\DB::table('data_kuesioner')
                ->where('aktif', true)
                ->when($terakhirIsiKuesioner, fn ($query) => $query->where('created_at', '>', $terakhirIsiKuesioner))
                ->latest('created_at')
                ->get()
                ->map(function ($kuesioner) {
                    return (object) [
                        'nama' => 'Kuesioner Baru',
                        'role' => 'Kuesioner',
                        'waktu' => \Illuminate\Support\Str::limit($kuesioner->pertanyaan, 45),
                        'tanggal' => $kuesioner->created_at,
                    ];
                });

            $loginNotifications = $bookingNotif
                ->merge($guruBalasNotif)
                ->merge($kuesionerBaruNotif)
                ->sortByDesc('tanggal')
                ->values();
        } elseif (session('auth_role') === 'admin') {
            $loginNotifications = \Illuminate\Support\Facades\DB::table('aktivitas_login')
                ->latest('logged_in_at')
                ->limit(50)
                ->get()
                ->map(function ($activity) {
                    return (object) [
                        'nama' => $activity->user_name,
                        'role' => match ($activity->role) {
                            'guru_bk' => 'Guru BK Login',
                            'siswa' => 'Siswa Login',
                            default => 'Admin Login',
                        },
                        'waktu' => \Carbon\Carbon::parse($activity->logged_in_at)->translatedFormat('d M Y, H:i'),
                        'tanggal' => $activity->logged_in_at,
                        'event_id' => $activity->id,
                    ];
                });
        }
    } catch (\Throwable $e) {
        $loginNotifications = collect();
    }

    $profilePhotoUrl = \App\Support\FotoProfil::url($profilePhoto);
    $notificationVersion = hash('sha256', $loginNotifications->count().'|'.optional($loginNotifications->first())->tanggal.'|'.optional($loginNotifications->first())->event_id);
@endphp


<aside class="side">
    <div class="brand">
        <div class="school-logo"><img src="{{ asset('assets/logo-smpn31.png') }}" alt="Logo SMPN 31"></div>
        <div>
            <div class="brand-title">Sistem BK</div>
            <div class="brand-sub">
                {{ session('auth_role')==='guru_bk' ? 'Guru BK Menu' : (session('auth_role')==='siswa' ? 'Siswa Menu' : 'Admin Menu') }}
            </div>
        </div>
    </div>

    <nav class="py-3 sidebar-nav">
        <a class="navx {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><span class="ico"><i class="bi bi-grid"></i></span>Dashboard</a>

        @if(session('auth_role')==='admin')
            <a class="navx {{ (request()->routeIs('admin.users') || request()->routeIs('admin.users.create') || request()->routeIs('admin.users.edit'))?'active':'' }}" href="{{ route('admin.users') }}"><span class="ico"><i class="bi bi-person-lines-fill"></i></span>Data User</a>
        @endif

        @if(session('auth_role')==='guru_bk')
            <a class="navx {{ (request()->routeIs('kuesioner.master') || request()->routeIs('kuesioner.master.create') || request()->routeIs('kuesioner.master.edit'))?'active':'' }}" href="{{ route('kuesioner.master') }}"><span class="ico"><i class="bi bi-ui-checks-grid"></i></span>Data Kuesioner</a>
            <a class="navx {{ request()->routeIs('jadwal.validasi', 'jadwal.detail') ? 'active' : '' }}" href="{{ route('jadwal.validasi') }}"><span class="ico"><i class="bi bi-calendar2-plus"></i></span>Jadwal Pertemuan</a>
            <a class="navx {{ request()->routeIs('guru.laporan') || request()->routeIs('guru.laporan.create') || request()->routeIs('guru.laporan.edit') ?'active':'' }}" href="{{ route('guru.laporan') }}"><span class="ico"><i class="bi bi-clipboard2-data"></i></span>Data Laporan Konseling</a>
            <div class="nav-dropdown {{ (request()->routeIs('guru.respon') || request()->routeIs('guru.respon.konseling') || request()->routeIs('guru.respon.ecurhat') || request()->routeIs('chat.history') || request()->routeIs('chat.room')) ? 'open' : '' }}">
                <button type="button" class="navx nav-parent {{ (request()->routeIs('guru.respon') || request()->routeIs('guru.respon.konseling') || request()->routeIs('guru.respon.ecurhat') || request()->routeIs('chat.history') || request()->routeIs('chat.room')) ? 'active' : '' }}" id="responMenuToggle">
                    <span class="ico"><i class="bi bi-chat-dots"></i></span>
                    <span class="nav-parent-text">Respon Obrolan</span>
                    <span class="nav-arrow"><i class="bi bi-chevron-down"></i></span>
                </button>
                <div class="submenu-respon">
                    <a class="subnav {{ request()->routeIs('guru.respon.konseling') ? 'active' : '' }}" href="{{ route('guru.respon.konseling') }}">
                        <i class="bi bi-chat-left-text"></i> Konseling Chat
                    </a>
                    <a class="subnav {{ request()->routeIs('guru.respon.ecurhat') ? 'active' : '' }}" href="{{ route('guru.respon.ecurhat') }}">
                        <i class="bi bi-chat-heart"></i> E-Curhat
                    </a>
                </div>
            </div>
            <a class="navx {{ request()->routeIs('guru.kategori') || request()->routeIs('guru.kategori.create') || request()->routeIs('guru.kategori.edit') ?'active':'' }}" href="{{ route('guru.kategori') }}"><span class="ico"><i class="bi bi-diagram-3"></i></span>Data Kategori Kasus</a>
        @endif

        @if(session('auth_role')==='siswa')
            <a class="navx {{ request()->routeIs('siswa.booking.create')?'active':'' }}" href="{{ route('siswa.booking.create') }}"><span class="ico"><i class="bi bi-calendar2-plus"></i></span>Ajukan Booking</a>
            <a class="navx {{ request()->routeIs('siswa.booking.index')?'active':'' }}" href="{{ route('siswa.booking.index') }}"><span class="ico"><i class="bi bi-clock-history"></i></span>Riwayat Booking</a>
            <a class="navx {{ request()->routeIs('siswa.kuesioner')?'active':'' }}" href="{{ route('siswa.kuesioner') }}"><span class="ico"><i class="bi bi-clipboard-check"></i></span>Isi Kuesioner</a>
            <a class="navx {{ request()->routeIs('chat.history')?'active':'' }}" href="{{ route('chat.history') }}"><span class="ico"><i class="bi bi-chat-left-text"></i></span>Riwayat Obrolan</a>
            <a class="navx {{ (request()->routeIs('chat.start') || request()->routeIs('chat.room'))?'active':'' }}" href="{{ route('chat.start') }}"><span class="ico"><i class="bi bi-chat-heart"></i></span>Konseling Chat /<br>E-Curhat</a>
        @endif

        <div class="sidebar-logout">
            <div class="nav-divider"></div>
            <form action="{{ route('logout') }}" method="post" class="px-3">@csrf
                <button class="navx border-0 bg-transparent w-100 text-start"><span class="ico"><i class="bi bi-box-arrow-left"></i></span>Keluar</button>
            </form>
        </div>
    </nav>
</aside>
<div class="menu-backdrop" id="menuBackdrop"></div>
<script>
// Dipasang sebelum tombol menu dirender dan tanpa menunggu file JavaScript lain, supaya
// tombol garis tiga langsung berfungsi begitu terlihat.
(function () {
    const body = document.body;
    const key = 'sistem_bk_{{ session('auth_role') === 'guru_bk' ? 'guru' : (session('auth_role') ?: 'admin') }}_sidebar_hidden';
    // Di tablet dan ponsel menu tampil sebagai laci; statusnya tidak disimpan.
    const layarKecil = window.matchMedia('(max-width:1024px)');

    // localStorage dapat ditolak browser (mis. cookie diblokir); menu harus tetap berfungsi.
    try {
        if (localStorage.getItem(key) === '1') body.classList.add('sidebar-hidden');
    } catch (e) {}

    function aturLaci(buka) {
        body.classList.toggle('sidebar-open', buka);
        document.querySelector('button.hamburger-admin')?.setAttribute('aria-expanded', buka ? 'true' : 'false');
    }

    document.addEventListener('click', function (event) {
        if (event.target.closest('#menuBackdrop')) {
            aturLaci(false);
            return;
        }
        if (!event.target.closest('button.hamburger-admin')) return;
        if (layarKecil.matches) {
            aturLaci(!body.classList.contains('sidebar-open'));
            return;
        }
        const tersembunyi = body.classList.toggle('sidebar-hidden');
        try { localStorage.setItem(key, tersembunyi ? '1' : '0'); } catch (e) {}
    });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') aturLaci(false); });
    // Safari lama hanya mengenal addListener.
    if (layarKecil.addEventListener) layarKecil.addEventListener('change', () => aturLaci(false));
    else layarKecil.addListener(() => aturLaci(false));

    // Kembali lewat tombol Back: halaman dipulihkan apa adanya, jadi laci dan tombol
    // "Memproses..." yang tertinggal perlu dikembalikan.
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;
        aturLaci(false);
        document.querySelectorAll('form[data-submitting]').forEach(form => delete form.dataset.submitting);
        document.querySelectorAll('[data-original-text]').forEach(function (tombol) {
            tombol.innerHTML = tombol.dataset.originalText;
            tombol.style.pointerEvents = '';
            tombol.removeAttribute('aria-disabled');
            delete tombol.dataset.originalText;
        });
    });
})();
</script>

<main class="main">
    <div class="top">
        @if(session('auth_role') === 'admin')
            <div class="top-left-admin">
                @if(request()->routeIs('admin.users.create') || request()->routeIs('admin.users.edit'))
                    <a href="{{ route('admin.users') }}" class="hamburger-admin text-decoration-none" title="Kembali ke Data User">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @else
                    <button type="button" class="hamburger-admin" id="sidebarToggleAdmin" title="Tampilkan/Sembunyikan Menu">
                        <i class="bi bi-list"></i>
                    </button>
                @endif
                <div>
                    <div class="web-heading-admin">{{ $adminPageTitle }}</div>
                </div>
            </div>
        @elseif(session('auth_role') === 'guru_bk')
            <div class="top-left-admin">
                @if(request()->routeIs('kuesioner.master.create') || request()->routeIs('kuesioner.master.edit'))
                    <a href="{{ route('kuesioner.master') }}" class="hamburger-admin text-decoration-none" title="Kembali ke Data Kuesioner">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @elseif(request()->routeIs('jadwal.detail'))
                    <a href="{{ route('jadwal.validasi', ['status' => 'ST002']) }}" class="hamburger-admin text-decoration-none" title="Kembali ke Jadwal Pertemuan">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @elseif(request()->routeIs('guru.laporan.create') || request()->routeIs('guru.laporan.edit'))
                    <a href="{{ route('guru.laporan') }}" class="hamburger-admin text-decoration-none" title="Kembali ke Data Laporan Konseling">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @elseif(request()->routeIs('guru.kategori.create') || request()->routeIs('guru.kategori.edit'))
                    <a href="{{ route('guru.kategori') }}" class="hamburger-admin text-decoration-none" title="Kembali ke Data Kategori Kasus">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @else
                    <button type="button" class="hamburger-admin" id="sidebarToggleGuru" title="Tampilkan/Sembunyikan Menu">
                        <i class="bi bi-list"></i>
                    </button>
                @endif
                <div>
                    <div class="web-heading-admin">{{ $guruPageTitle }}</div>
                </div>
            </div>
        
        @elseif(session('auth_role') === 'siswa')
            <div class="top-left-admin">
                @if(request()->routeIs('chat.room'))
                    <a href="{{ route('chat.history') }}" class="hamburger-admin text-decoration-none" title="Kembali ke Riwayat Obrolan">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                @else
                    <button type="button" class="hamburger-admin" id="sidebarToggleSiswa" title="Tampilkan/Sembunyikan Menu">
                        <i class="bi bi-list"></i>
                    </button>
                @endif
                <div>
                    <div class="web-heading-admin">{{ $siswaPageTitle }}</div>
                </div>
            </div>
        @endif
        <div class="notif-wrap">
            <button type="button" class="bell border-0 bg-transparent" id="notifLoginToggle" title="Notifikasi">
                <i class="bi bi-bell"></i><span
                    class="notif {{ $loginNotifications->count() === 0 ? 'notif-hidden' : '' }}"
                    id="notifBadge"
                    data-count="{{ $loginNotifications->count() }}"
                    data-version="{{ $notificationVersion }}"
                    data-read-key="sistem_bk_notif_seen_{{ session('auth_role') }}_{{ session('auth_id') }}"
                >{{ $loginNotifications->count() }}</span>
            </button>

            <div class="notif-dropdown" id="notifLoginDropdown">
                <div class="notif-head">{{ session('auth_role') === 'guru_bk' ? 'Notifikasi Guru BK' : 'Notifikasi' }}</div>
                @forelse($loginNotifications as $item)
                    <div class="notif-item">
                        <div class="notif-avatar">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                        <div>
                            <div class="notif-name">{{ $item->nama }}</div>
                            <div class="notif-meta">{{ $item->role }} • {{ $item->waktu }}</div>
                        </div>
                    </div>
                @empty
                    <div class="notif-empty">Belum ada notifikasi.</div>
                @endforelse
            </div>
        </div>
        <div class="profile-menu-wrap">
            <a href="{{ route('profile.edit') }}" class="profile-link-top" id="profileMenuToggle">
                <div class="ava">
                    @if($profilePhotoUrl)
                        <img class="menu-profile-img" src="{{ $profilePhotoUrl }}?v={{ session('auth_photo_version', time()) }}" alt="Foto Profil">
                    @else
                        {{ strtoupper(substr(session('auth_name') ?? 'US',0,2)) }}
                    @endif
                </div>
                <div>
                    <div style="font-weight:bold">{{ session('auth_name') }}</div>
                    <small class="text-muted">{{ session('auth_role')==='guru_bk' ? 'Guru BK' : (session('auth_role')==='siswa' ? 'Siswa' : 'Administrator') }}</small>
                </div>
            </a>
        </div>
    </div>

    <div class="form-notification-stack" id="formNotificationStack" aria-live="polite">
        @if(session('success'))
            <div class="alert alert-success form-notification" role="alert"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger form-notification" role="alert"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger form-notification" role="alert">
                <i class="bi bi-x-circle-fill me-2"></i>Gagal menyimpan data.
                <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
    </div>

    <div class="content">
        @yield('content')
    </div>
</main>

<script async src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationStack = document.getElementById('formNotificationStack');

    function hideNotification(notification) {
        if (!notification || !notification.isConnected || notification.classList.contains('fade-out')) return;
        notification.classList.add('fade-out');
        window.setTimeout(() => notification.remove(), 260);
    }

    function prepareNotification(notification) {
        if (!notification || notification.dataset.autoDismissReady === '1') return;
        notification.dataset.autoDismissReady = '1';
        notification.classList.add('auto-dismissible-alert');

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'notification-close';
        closeButton.setAttribute('aria-label', 'Tutup notifikasi');
        closeButton.innerHTML = '<i class="bi bi-x-lg"></i>';
        closeButton.addEventListener('click', () => hideNotification(notification));
        notification.appendChild(closeButton);

        window.setTimeout(() => hideNotification(notification), 4000);
    }

    function showFormNotification(message, type) {
        if (!notificationStack) return;
        const notification = document.createElement('div');
        notification.className = 'alert form-notification alert-' + (type === 'success' ? 'success' : 'danger');
        notification.setAttribute('role', 'alert');
        const icon = document.createElement('i');
        icon.className = 'bi ' + (type === 'success' ? 'bi-check-circle-fill' : 'bi-x-circle-fill') + ' me-2';
        notification.append(icon, document.createTextNode(message));
        notificationStack.appendChild(notification);
        prepareNotification(notification);
    }

    // Keterangan tetap (info/peringatan di halaman) tidak ikut hilang otomatis.
    document.querySelectorAll('.form-notification, .alert-danger, .alert-success').forEach(prepareNotification);

    document.querySelectorAll('form').forEach(function (form) {
        if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;

        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }

            if (!navigator.onLine) {
                event.preventDefault();
                showFormNotification('Gagal menyimpan data. Periksa koneksi internet Anda; data belum tersimpan.', 'error');
                return;
            }

            const submitter = event.submitter;
            queueMicrotask(function () {
                // onsubmit="return confirm(...)" dapat membatalkan event setelah listener ini berjalan.
                // Jangan mengubah tombol jika pengguna memilih Tidak/Batal.
                if (event.defaultPrevented) return;

                if (form.dataset.submitting === '1') return;
                form.dataset.submitting = '1';

                if (!submitter || submitter.dataset.originalText) return;
                submitter.dataset.originalText = submitter.innerHTML;
                submitter.setAttribute('aria-disabled', 'true');
                submitter.style.pointerEvents = 'none';
                submitter.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
            });
        });
    });

    window.addEventListener('offline', function () {
        showFormNotification('Koneksi terputus. Pastikan koneksi kembali stabil sebelum menyimpan data.', 'error');
    });

    document.querySelectorAll('input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            const previewTarget = input.dataset.previewTarget ? document.getElementById(input.dataset.previewTarget) : null;
            if (previewTarget) {
                if (previewTarget.dataset.objectUrl) {
                    URL.revokeObjectURL(previewTarget.dataset.objectUrl);
                    delete previewTarget.dataset.objectUrl;
                }
                previewTarget.replaceChildren();
                previewTarget.classList.remove('show');
                if (!input.files?.length) return;

                const file = input.files[0];
                let visual;
                if (file.type.startsWith('image/')) {
                    const objectUrl = URL.createObjectURL(file);
                    previewTarget.dataset.objectUrl = objectUrl;
                    visual = document.createElement('img');
                    visual.src = objectUrl;
                    visual.alt = 'Pratinjau lampiran';
                } else {
                    visual = document.createElement('div');
                    visual.className = 'pending-attachment-icon';
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-file-earmark-text';
                    visual.appendChild(icon);
                }

                const info = document.createElement('div');
                info.className = 'pending-attachment-info';
                const name = document.createElement('div');
                name.className = 'pending-attachment-name';
                name.textContent = file.name;
                const size = document.createElement('div');
                size.className = 'pending-attachment-size';
                size.textContent = (file.size / 1024).toFixed(1) + ' KB • Siap dikirim';
                info.append(name, size);

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'pending-attachment-remove';
                remove.title = 'Hapus lampiran';
                const removeIcon = document.createElement('i');
                removeIcon.className = 'bi bi-x-lg';
                remove.appendChild(removeIcon);
                remove.addEventListener('click', function () {
                    input.value = '';
                    input.dispatchEvent(new Event('change'));
                });

                previewTarget.append(visual, info, remove);
                previewTarget.classList.add('show');
                previewTarget.scrollIntoView({behavior: 'smooth', block: 'nearest'});
                return;
            }

            const oldName = input.parentElement?.querySelector('.selected-file-name[data-for="' + input.id + '"]');
            oldName?.remove();
            if (!input.files?.length || !input.id) return;

            const label = document.querySelector('label[for="' + input.id + '"]');
            if (!label) return;

            const fileName = document.createElement('span');
            fileName.className = 'selected-file-name small text-success ms-2';
            fileName.dataset.for = input.id;
            const checkIcon = document.createElement('i');
            checkIcon.className = 'bi bi-check-circle me-1';
            fileName.append(checkIcon, document.createTextNode(input.files[0].name));
            label.insertAdjacentElement('afterend', fileName);
        });
    });

    // Di ponsel portrait tiap baris tabel tampil sebagai kartu; label diambil dari judul kolom.
    document.querySelectorAll('.table-responsive > table').forEach(function (table) {
        const judul = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
        if (!judul.length) return;
        table.querySelectorAll('tbody tr').forEach(function (baris) {
            if (baris.cells.length !== judul.length) return;
            Array.from(baris.cells).forEach((sel, i) => {
                sel.dataset.label = judul[i];
                sel.classList.toggle('label-panjang', judul[i].length > 16);
            });
        });
        table.classList.add('tabel-kartu');
    });

    // Chat satu panel: tombol untuk berpindah antara percakapan dan daftar obrolan.
    document.querySelectorAll('[data-chat-list-toggle]').forEach(function (toggle) {
        toggle.addEventListener('click', () => toggle.closest('.chat-app-wrap, .chat-mock-grid').classList.add('chat-pane-list'));
    });
    if (window.matchMedia('(max-width:900px)').matches) {
        document.querySelectorAll('.chat-body, .chat-conversation, .room-body').forEach(box => { box.scrollTop = box.scrollHeight; });
        if (new URLSearchParams(location.search).has('room')) {
            document.querySelector('.history-detail-panel')?.scrollIntoView();
        }
    }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const notifBtn = document.getElementById('notifLoginToggle');
    const notifDrop = document.getElementById('notifLoginDropdown');
    const notifBadge = document.getElementById('notifBadge');

    if (!notifBtn || !notifDrop) return;

    const notifCount = notifBadge ? parseInt(notifBadge.dataset.count || '0', 10) : 0;
    const notifVersion = notifBadge ? (notifBadge.dataset.version || String(notifCount)) : '0';
    const readKey = notifBadge ? notifBadge.dataset.readKey : null;
    let hasOpenedNotification = false;

    function hideNotificationBadge() {
        if (!notifBadge) return;
        notifBadge.classList.add('notif-hidden');
        if (readKey && notifCount > 0) {
            try { localStorage.setItem(readKey, notifVersion); } catch (e) {}
        }
    }

    function closeNotificationDropdown() {
        const wasOpen = notifDrop.classList.contains('show');
        notifDrop.classList.remove('show');

        // Angka pemberitahuan hilang setelah user membuka semua notifikasi lalu menutup dropdown.
        if (wasOpen && hasOpenedNotification) {
            hideNotificationBadge();
        }
    }

    // Jika jumlah notifikasi sudah pernah dibaca pada browser ini, badge tetap disembunyikan.
    let versiDibaca = null;
    try { versiDibaca = localStorage.getItem(readKey); } catch (e) {}
    if (notifBadge && readKey && notifCount > 0 && versiDibaca === notifVersion) {
        notifBadge.classList.add('notif-hidden');
    }

    if (notifBadge && notifCount === 0) {
        notifBadge.classList.add('notif-hidden');
    }

    notifBtn.addEventListener('click', function (e) {
        e.stopPropagation();

        if (notifDrop.classList.contains('show')) {
            closeNotificationDropdown();
            return;
        }

        notifDrop.classList.add('show');
        hasOpenedNotification = true;
    });

    notifDrop.addEventListener('click', function (e) {
        e.stopPropagation();
    });

    document.addEventListener('click', function () {
        closeNotificationDropdown();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeNotificationDropdown();
        }
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        form.setAttribute('autocomplete', 'off');
    });
    document.querySelectorAll('input:not([type="hidden"]), textarea').forEach(function (field) {
        field.setAttribute('autocomplete', 'off');
    });

    const responToggle = document.getElementById('responMenuToggle');
    if (responToggle) {
        responToggle.addEventListener('click', function () {
            const box = responToggle.closest('.nav-dropdown');
            if (box) box.classList.toggle('open');
        });
    }
});
</script>

</body>
</html>
