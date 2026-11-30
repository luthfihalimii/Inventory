<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'ENT Inventory'); ?> · EEPIS News & Network Team</title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/ent-logo.svg')); ?>">
    <script>
      (()=>{const authenticated=<?php echo e(auth()->check() ? 'true' : 'false'); ?>;const saved=authenticated?(localStorage.getItem('ent-theme')||'system'):'system';const dark=window.matchMedia('(prefers-color-scheme: dark)').matches;document.documentElement.dataset.theme=saved==='system'?(dark?'dark':'light'):saved;document.documentElement.dataset.themePreference=saved;})();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <style>
      :root {
        color-scheme: light;
        --navy: #194A75;
        --teal: #2BB2B5;
        --gold: #B48632;
        --bg: #F3F5F4;
        --surface: #FFFFFF;
        --surface-2: #F3F5F4;
        --text: #18354D;
        --muted: #667784;
        --line: #D9E0E4;
        --blue-soft: #E5EEF5;
        --teal-soft: #DEF4F3;
        --success: #28705D;
        --success-soft: #E5F2EE;
        --warning: #8A671F;
        --warning-soft: #F4ECD9;
        --amber-soft: #F4ECD9;
        --danger: #AA4B47;
        --danger-soft: #F7E9E7;
        --info: #3E7088;
        --shadow: 0 12px 30px rgba(24,53,77,.09);
        --sidebar: 264px;
      }

      html[data-theme="dark"] {
        color-scheme: dark;
        --bg: #0D1724;
        --surface: #142235;
        --surface-2: #192B40;
        --text: #E5EDF6;
        --muted: #9AADC2;
        --line: #2A3D52;
        --blue-soft: #1B3853;
        --teal-soft: #173C40;
        --success: #8CC8AD;
        --success-soft: #193A34;
        --warning: #E0C27C;
        --warning-soft: #3E3522;
        --amber-soft: #3E3522;
        --danger: #E0A09A;
        --danger-soft: #3C2628;
        --info: #8AB8CB;
        --shadow: 0 8px 24px rgba(0,0,0,.18);
      }
      *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--bg);color:var(--text);font:14px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;transition:background .2s,color .2s}a{color:var(--navy);text-decoration:none}html[data-theme="dark"] a{color:#7CCBD0}a:hover{text-decoration:none}button,input,select,textarea{font:inherit}button{cursor:pointer}button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid rgba(36,180,180,.35);outline-offset:2px}
      .app-shell{min-height:100vh}.sidebar{position:fixed;inset:0 auto 0 0;width:var(--sidebar);background:var(--navy);color:#fff;display:flex;flex-direction:column;z-index:50;padding:20px 14px 14px;transition:width .25s ease,transform .25s ease;overflow-y:auto}.brand-block{display:flex;align-items:center;gap:12px;padding:0 8px 22px;border-bottom:1px solid rgba(255,255,255,.14);min-height:76px}.brand-logo{width:54px;height:54px;border-radius:10px;object-fit:contain;flex:none;border:1px solid rgba(255,255,255,.22);background:rgba(255,255,255,.04);padding:3px}.brand-copy{min-width:0}.brand-copy strong{display:block;font-size:14px;line-height:1.25;letter-spacing:.2px;color:#FFFFFF;opacity:1;white-space:normal;overflow-wrap:anywhere}.brand-copy span{display:block;font-size:10px;color:#C3D7E8;margin-top:4px;letter-spacing:.5px}.brand-copy small{display:block;color:#74D4D0;font-size:10px;font-weight:700;margin-top:5px;letter-spacing:1.2px;text-transform:uppercase}.sidebar-nav{padding-top:14px;flex:1}.nav-label{font-size:10px;font-weight:800;letter-spacing:1.2px;color:#9FB7CB;padding:17px 11px 7px;text-transform:uppercase}.nav-link{display:flex;align-items:center;gap:12px;padding:10px 11px;margin:2px 0;border-radius:9px;color:#DCE8F2;font-size:13px;font-weight:550;transition:background .16s,color .16s,transform .16s;white-space:nowrap}.nav-link i{width:19px;text-align:center;font-size:15px;flex:none}.nav-link:hover{background:rgba(255,255,255,.10);color:#fff;transform:translateX(2px)}.nav-link.active{background:var(--teal);color:#103B52;font-weight:750}.sidebar-bottom{border-top:1px solid rgba(255,255,255,.14);padding-top:12px}.nav-link.external{color:#D2E8E7}.nav-link.external i:last-child{font-size:10px;margin-left:auto}.sidebar-footnote{font-size:10px;color:#AFC3D5;padding:10px 10px 0;line-height:1.5}
      .main-area{margin-left:var(--sidebar);min-height:100vh;display:flex;flex-direction:column;transition:margin-left .25s ease}.sidebar-collapsed .sidebar{width:78px}.sidebar-collapsed .main-area{margin-left:78px}.sidebar-collapsed .brand-block{justify-content:center;padding-inline:0}.sidebar-collapsed .brand-copy,.sidebar-collapsed .nav-label,.sidebar-collapsed .nav-link span,.sidebar-collapsed .sidebar-footnote,.sidebar-collapsed .nav-link.external i:last-child{display:none}.sidebar-collapsed .nav-link{justify-content:center;padding-inline:8px}.sidebar-collapsed .nav-link i{width:auto;font-size:17px}.topbar{height:72px;background:var(--surface);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 34px;position:sticky;top:0;z-index:30}.topbar-left,.topbar-right{display:flex;align-items:center;gap:14px}.menu-toggle,.icon-button{width:38px;height:38px;border:1px solid var(--line);border-radius:10px;background:var(--surface);color:var(--muted);display:inline-flex;align-items:center;justify-content:center;transition:all .16s;position:relative}.menu-toggle:hover,.icon-button:hover{color:var(--navy);border-color:var(--teal);background:var(--teal-soft)}.topbar-context{font-size:12px;color:var(--muted)}.topbar-context strong{color:var(--text);font-size:13px;display:block}.user-menu{display:flex;align-items:center;gap:10px;padding-left:12px;border-left:1px solid var(--line)}.user-avatar,.avatar{width:36px;height:36px;border-radius:11px;background:var(--blue-soft);color:var(--navy);font-weight:800;display:grid;place-items:center}.user-meta strong{display:block;font-size:12px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.user-meta span{font-size:10px;color:var(--muted)}.content-wrap{width:100%;max-width:1500px;margin:0 auto;padding:30px 34px 42px;flex:1}.page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:24px}.page-heading h1{font-size:27px;line-height:1.2;margin:4px 0 7px;letter-spacing:-.7px}.page-heading p{margin:0}.eyebrow{font-size:10px;color:var(--teal);font-weight:800;letter-spacing:1.4px}.muted,.sub{color:var(--muted)}.breadcrumb{display:flex;gap:8px;align-items:center;color:var(--muted);font-size:11px;margin-bottom:10px}.breadcrumb i{font-size:9px}
      .page-head{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:18px}.page-head h1{margin:0;font-size:25px}.sub{color:var(--muted)}.empty{text-align:center;color:var(--muted);padding:24px}.btn.secondary{background:var(--surface-2);border-color:var(--line);color:var(--text)}.btn.danger{background:#FEE2E2;color:#991B1B}.btn.small{padding:6px 9px;font-size:11px}.panel,.card{background:var(--surface);border:1px solid var(--line);border-radius:15px;padding:21px;box-shadow:var(--shadow);margin-bottom:18px}.panel h2,.card h2{font-size:15px;margin:0 0 4px;letter-spacing:-.2px}.panel-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:18px}.panel-heading p{font-size:12px;color:var(--muted);margin:4px 0 0}.icon-tile{width:38px;height:38px;border-radius:11px;background:var(--teal-soft);color:#168D91;display:grid;place-items:center;flex:none}.stats-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}.stat-card{padding:18px;background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow);transition:transform .18s,box-shadow .18s}.stat-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(15,23,42,.08)}.stat-top{display:flex;align-items:center;justify-content:space-between;color:var(--muted);font-size:11px;font-weight:650}.stat-icon{width:34px;height:34px;display:grid;place-items:center;border-radius:10px;background:var(--blue-soft);color:var(--navy)}.stat-value{font-size:28px;line-height:1.2;font-weight:800;letter-spacing:-1px;margin-top:14px;display:block}.stat-foot{font-size:10px;color:var(--muted);margin-top:5px}
      .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid transparent;border-radius:9px;padding:9px 13px;font-size:12px;font-weight:700;transition:transform .15s,background .15s,border-color .15s,box-shadow .15s}.btn:not([class*="btn-"]){background:var(--navy);color:#fff}.btn:hover{transform:translateY(-1px)}input[type="checkbox"],input[type="radio"]{width:auto;min-height:auto;accent-color:var(--teal)}.btn-primary{background:var(--navy);color:#fff}.btn-primary:hover{background:#123C61;color:#fff;box-shadow:0 5px 14px rgba(25,74,117,.2)}.btn-teal{background:var(--teal);color:#103B52}.btn-secondary{background:var(--surface-2);border-color:var(--line);color:var(--text)}.btn-danger{background:#FEE2E2;color:#991B1B}.btn.secondary{background:var(--surface-2);border-color:var(--line);color:var(--text)}.btn.danger{background:#FEE2E2;color:#991B1B}.btn-ghost{background:transparent;color:var(--muted);border-color:var(--line)}.btn-sm{padding:6px 9px;font-size:11px}.actions,.form-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}.field{display:flex;flex-direction:column;gap:6px}.field label{font-size:12px;font-weight:700}.field small{font-size:11px;color:var(--muted)}.field input,.field select,.field textarea,input,select,textarea{width:100%;border:1px solid var(--line);border-radius:9px;padding:10px 12px;background:var(--surface);color:var(--text);font:inherit;min-height:40px}.field textarea{min-height:110px;resize:vertical}.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--teal);outline:3px solid rgba(36,180,180,.12)}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.field.full{grid-column:1/-1}.stack-form{display:grid;gap:15px}.form-divider{height:1px;background:var(--line);margin:3px 0}.form-actions{padding-top:4px}.table-tools{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:15px}.search-field{position:relative;min-width:220px;max-width:360px;flex:1}.search-field i{position:absolute;left:12px;top:13px;color:var(--muted);font-size:12px}.search-field input{padding-left:34px}.table-wrap{overflow:auto;border:1px solid var(--line);border-radius:11px}table{width:100%;border-collapse:separate;border-spacing:0;min-width:650px}th,td{text-align:left;padding:12px 13px;border-bottom:1px solid var(--line);vertical-align:middle}th{position:sticky;top:0;cursor:pointer;user-select:none;background:var(--surface-2);z-index:1;color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.65px;font-weight:800}td{font-size:12px}tbody tr{transition:background .14s}tbody tr:hover{background:var(--surface-2)}tbody tr:last-child td{border-bottom:0}.empty-state{text-align:center;padding:42px 18px;color:var(--muted)}.empty-state i{font-size:25px;color:#9AAABD;margin-bottom:10px}.empty-state strong{display:block;color:var(--text);font-size:13px;margin-bottom:4px}.badge,.status{display:inline-flex;align-items:center;padding:4px 9px;border-radius:999px;font-size:10px;font-weight:800;background:var(--surface-2);color:var(--muted);white-space:nowrap}.status-success{background:#DCFCE7;color:#166534}.status-warning{background:#FEF3C7;color:#92400E}.status-danger{background:#FEE2E2;color:#991B1B}.status-info{background:#DBEAFE;color:#1E40AF}.pagination{padding-top:18px;display:flex;justify-content:center;align-items:center;gap:6px;flex-wrap:wrap}.pagination nav{width:100%}.pagination nav>div:first-child{display:none}.pagination nav>div:last-child{display:flex;justify-content:center;align-items:center;gap:5px;flex-wrap:wrap}.pagination a,.pagination span[aria-current],.pagination span[aria-disabled]{min-width:34px;height:34px;padding:0 10px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--line);border-radius:8px;background:var(--surface);font-size:11px;color:var(--text)}.pagination span[aria-current]{background:var(--navy);border-color:var(--navy);color:#fff;font-weight:800}.pagination span[aria-disabled]{opacity:.45}.pagination svg{width:14px;height:14px}nav[role="navigation"]{font-size:11px}nav[role="navigation"] a,nav[role="navigation"] span[aria-current],nav[role="navigation"] span[aria-disabled]{border-radius:8px!important}nav[role="navigation"] a{border:1px solid var(--line)!important;background:var(--surface)!important;color:var(--text)!important;padding:7px 11px!important}nav[role="navigation"] span[aria-current] span{background:var(--navy);color:#fff;border-radius:7px;padding:6px 10px}nav[role="navigation"] a:hover{border-color:var(--teal)!important;background:var(--teal-soft)!important}      #itemAvailabilityCalendar{--fc-border-color:var(--line);--fc-page-bg-color:var(--surface);--fc-neutral-bg-color:var(--surface-2);--fc-today-bg-color:var(--teal-soft)}.fc .fc-toolbar{gap:10px;flex-wrap:wrap}.fc .fc-toolbar-title{font-size:17px;font-weight:800}.fc .fc-button{border-radius:8px!important;padding:7px 10px!important;box-shadow:none!important}.fc .fc-daygrid-day-number{font-size:11px;color:var(--text);padding:7px}.fc .fc-col-header-cell-cushion{font-size:10px;color:var(--muted);padding:8px 4px}.fc .fc-event{border-radius:5px;padding:2px 4px;font-size:10px}.fc .fc-list-event-title,.fc .fc-list-event-time{font-size:11px}.alert{padding:12px 14px;border-radius:10px;margin-bottom:14px;background:#DCFCE7;color:#166534;font-size:12px}.alert.error{background:#FEE2E2;color:#991B1B}.alert ul{margin:4px 0 0;padding-left:18px}
      .notification-wrap{position:relative}.notification-dot{position:absolute;right:5px;top:5px;width:8px;height:8px;background:#E85D5D;border:2px solid var(--surface);border-radius:50%}.notification-popover{position:absolute;right:0;top:48px;width:min(360px,calc(100vw - 30px));background:var(--surface);border:1px solid var(--line);border-radius:13px;box-shadow:0 18px 50px rgba(15,23,42,.16);display:none;z-index:80;overflow:hidden}.notification-popover.open{display:block;animation:drop-in .18s ease both}.popover-head{padding:14px 16px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}.popover-head strong{font-size:13px}.notification-list{max-height:340px;overflow:auto}.notification-item{padding:12px 16px;border-bottom:1px solid var(--line);display:block;color:var(--text)}.notification-item:hover{background:var(--surface-2)}.notification-item strong{font-size:12px;display:block}.notification-item span{display:block;color:var(--muted);font-size:11px;margin-top:3px}.popover-foot{padding:11px 16px;text-align:center;font-size:11px;font-weight:750}.dropdown{position:relative}.dropdown-menu{display:none;position:absolute;right:0;top:46px;min-width:190px;background:var(--surface);border:1px solid var(--line);border-radius:11px;box-shadow:var(--shadow);padding:6px;z-index:80}.dropdown-menu.open{display:block;animation:drop-in .16s ease}.dropdown-menu a,.dropdown-menu button{width:100%;border:0;background:transparent;padding:9px 10px;border-radius:7px;text-align:left;color:var(--text);font-size:12px;display:flex;gap:9px;align-items:center}.dropdown-menu a:hover,.dropdown-menu button:hover{background:var(--surface-2)}
      .settings-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.span-2{grid-column:1/-1}.profile-summary{display:flex;align-items:center;gap:12px;padding:15px;background:var(--surface-2);border:1px solid var(--line);border-radius:12px;margin-bottom:14px}.profile-summary .avatar{width:44px;height:44px;font-size:17px}.profile-summary strong,.profile-summary span{display:block}.profile-summary span{font-size:11px;color:var(--muted)}.detail-list{margin:0}.detail-list div{display:flex;justify-content:space-between;gap:14px;padding:10px 0;border-bottom:1px solid var(--line)}.detail-list div:last-child{border-bottom:0}.detail-list dt{font-size:11px;color:var(--muted)}.detail-list dd{margin:0;font-size:11px;font-weight:700;text-align:right}.theme-options{display:flex;gap:10px;flex-wrap:wrap}.theme-option{display:flex;align-items:center;gap:9px;padding:11px 15px;border:1px solid var(--line);background:var(--surface-2);color:var(--text);border-radius:10px;font-size:12px;font-weight:650}.theme-option.active{border-color:var(--teal);background:var(--teal-soft);color:#168D91}.footer{padding:16px 34px;border-top:1px solid var(--line);color:var(--muted);font-size:10px;display:flex;justify-content:space-between;gap:10px}.footer a{color:var(--muted)}.global-back{display:none;justify-content:flex-start;margin:0 0 12px}.global-back button{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line);background:var(--surface);color:var(--navy);border-radius:9px;padding:7px 11px;font-size:12px;font-weight:650}.global-back button:hover{background:var(--blue-soft);border-color:var(--teal)}.password-notice{display:flex;align-items:center;gap:13px;padding:16px 18px;margin:0 0 18px;border:1px solid #EAB308;background:#FEF3C7;color:#713F12;border-radius:13px}.password-notice-icon{width:40px;height:40px;display:grid;place-items:center;flex:none;background:#FDE68A;border-radius:11px;font-size:17px}.password-notice>div{flex:1}.password-notice strong{font-size:13px}.password-notice p{font-size:11px;margin:3px 0 0}.password-notice .btn{white-space:nowrap}@media(max-width:650px){.password-notice{align-items:flex-start;flex-wrap:wrap}.password-notice .btn{margin-left:53px}}
      .auth-page{min-height:100vh;display:grid;grid-template-columns:1fr 1fr;background:var(--surface)}.auth-visual{background:linear-gradient(145deg,#194A75,#123554);color:#fff;padding:8vw;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}.auth-visual:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(36,180,180,.25);border-radius:50%;right:-150px;bottom:-150px;box-shadow:0 0 0 50px rgba(36,180,180,.04),0 0 0 100px rgba(36,180,180,.03)}.auth-brand{display:flex;align-items:center;gap:14px}.auth-brand img{width:64px;height:64px;border-radius:14px}.auth-brand strong{font-size:17px}.auth-brand span{display:block;font-size:11px;color:#BBD0E1}.auth-copy{position:relative;z-index:1;max-width:520px}.auth-copy h1{font-size:clamp(32px,4vw,52px);line-height:1.1;letter-spacing:-1.5px;margin:0 0 18px}.auth-copy p{color:#D0E1EF;font-size:14px;max-width:420px}.auth-side{display:grid;place-items:center;padding:35px}.auth-card{width:min(420px,100%)}.auth-card h2{font-size:26px;margin:10px 0 5px}.auth-card>p{font-size:12px;color:var(--muted);margin:0 0 24px}.auth-card .brand-mark{width:44px;height:44px;border-radius:12px;object-fit:cover}.auth-foot{font-size:10px;color:var(--muted);margin-top:22px;text-align:center}.forgot-note{margin-top:15px;padding:12px;background:var(--blue-soft);border-radius:9px;color:var(--muted);font-size:11px}
      .print-brand{display:none}.session-modal[hidden]{display:none!important}.mobile-overlay{display:none}.scroll-top{position:fixed;right:22px;bottom:76px;width:42px;height:42px;border:0;border-radius:12px;background:var(--navy);color:#fff;box-shadow:0 8px 22px rgba(25,74,117,.25);opacity:0;pointer-events:none;transform:translateY(8px);transition:all .2s;z-index:25}.scroll-top.visible{opacity:1;pointer-events:auto;transform:translateY(0)}.toast-stack{position:fixed;right:20px;top:86px;z-index:100;display:grid;gap:8px}.toast{background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--success);padding:12px 15px;border-radius:10px;box-shadow:var(--shadow);font-size:12px;animation:toast-in .25s ease both}.skeleton{background:linear-gradient(90deg,var(--surface-2),var(--line),var(--surface-2));background-size:200% 100%;animation:shimmer 1.3s infinite;border-radius:8px}.confirm-form{display:inline}.table-actions{display:flex;gap:6px;align-items:center}.mobile-only{display:none}
      @keyframes drop-in{from{opacity:0;transform:translateY(-5px)}to{opacity:1;transform:translateY(0)}}@keyframes toast-in{from{opacity:0;transform:translateX(10px)}to{opacity:1;transform:translateX(0)}}@keyframes shimmer{to{background-position:-200% 0}}@media print{.print-brand{display:flex!important;align-items:center;gap:12px;border-bottom:2px solid #194A75;padding:0 0 14px;margin-bottom:18px}.print-brand img{width:48px;height:48px;object-fit:cover}.print-brand strong,.print-brand span{display:block}.print-brand span{font-size:10px;color:#555}.sidebar,.topbar,.footer,.btn,.scroll-top,.notification-wrap{display:none!important}.main-area{margin:0!important}.content-wrap{padding:0!important;max-width:none!important}.panel,.card,.stat-card{box-shadow:none!important;break-inside:avoid}body{background:#fff!important;color:#111!important}table{min-width:0!important}th{position:static!important;background:#eee!important}}
      @media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
      @media(max-width:1100px){:root{--sidebar:235px}.content-wrap{padding:25px 24px}.topbar{padding:0 24px}.stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
      @media(max-width:760px){.sidebar-collapsed .sidebar{width:280px}.sidebar-collapsed .main-area{margin-left:0}.sidebar-collapsed .brand-copy,.sidebar-collapsed .nav-label,.sidebar-collapsed .nav-link span,.sidebar-collapsed .sidebar-footnote,.sidebar-collapsed .nav-link.external i:last-child{display:initial}.dashboard-grid{grid-template-columns:1fr!important}.sidebar{transform:translateX(-100%);width:280px}.sidebar.open{transform:translateX(0)}.main-area{margin-left:0}.mobile-overlay.show{display:block;position:fixed;inset:0;background:rgba(7,19,32,.45);z-index:40}.topbar{height:64px;padding:0 16px}.mobile-only{display:inline-flex}.topbar-context{display:none}.content-wrap{padding:22px 16px 32px}.page-heading{align-items:flex-start;flex-direction:column}.settings-grid{grid-template-columns:1fr}.span-2{grid-column:auto}.footer{padding:14px 16px;flex-direction:column}.auth-page{grid-template-columns:1fr}.auth-visual{display:none}.auth-side{min-height:100vh;padding:24px}.user-meta{display:none}}
      .btn-ghost{background:var(--surface);color:var(--text);border-color:var(--line)}
      .menu-toggle{display:none}
      .user-menu{appearance:none;border:0;border-left:1px solid var(--line);background:transparent;color:var(--text);font:inherit;text-align:left;cursor:pointer;border-radius:10px;padding:6px 10px 6px 12px}
      .user-menu:hover{background:var(--surface-2)}
      .notification-popover{top:calc(100% + 10px);width:min(390px,calc(100vw - 24px));border-radius:16px;box-shadow:0 22px 56px rgba(8,24,42,.22)}
      .popover-head{padding:16px 18px;gap:12px}
      .popover-head>div{display:grid;gap:2px}
      .popover-head>div strong{font-size:15px}
      .popover-head>div span{font-size:11px;color:var(--muted)}
      .notification-count{padding:6px 9px;border-radius:999px;background:var(--blue-soft);color:var(--navy);font-size:10px;font-weight:750;white-space:nowrap}
      .notification-list{padding:5px 8px;max-height:360px}
      .notification-item{display:flex;align-items:flex-start;gap:11px;margin:3px 0;padding:12px;border:1px solid transparent;border-radius:12px;color:var(--text);transition:background .16s,border-color .16s}
      .notification-item:hover{background:var(--surface-2);border-color:var(--line)}
      .notification-item.is-unread{background:var(--blue-soft)}
      .notification-item-icon{width:40px;height:40px;display:grid;place-items:center;flex:none;border:1px solid var(--line);border-radius:50%;background:var(--teal-soft);color:var(--text);font-size:16px}
      .notification-item .notification-item-icon{display:grid;place-items:center;align-self:flex-start;flex:0 0 40px;margin:0;line-height:1}
      .notification-item-icon i{font-size:16px;line-height:1}
      .notification-item-content{display:grid;gap:4px;flex:1;min-width:0}
      .notification-item-content strong{font-size:12px;line-height:1.4;color:var(--text)}
      .notification-item-message{font-size:11px;line-height:1.45;color:var(--muted)}
      .notification-item-content time{font-size:10px;color:var(--muted)}
      .notification-unread-indicator{width:8px;height:8px;margin-top:5px;flex:none;border-radius:50%;background:var(--teal)}
      .notification-empty{display:grid;justify-items:center;gap:5px;padding:24px 12px;text-align:center;color:var(--muted)}
      .notification-empty i{font-size:21px;color:var(--teal)}
      .notification-empty strong{font-size:12px;color:var(--text)}
      .notification-empty span{font-size:11px}
      .popover-foot{display:flex;align-items:center;justify-content:center;gap:7px;padding:13px;border-top:1px solid var(--line);background:var(--surface-2)}
      .fc .fc-button-group{display:inline-flex;gap:8px}
      .fc .fc-button-group>.fc-button{margin:0!important;border-radius:9px!important}
      #itemAvailabilityCalendar .fc .fc-button{min-height:36px;border:1px solid var(--line)!important;border-radius:9px!important;background:var(--surface-2)!important;color:var(--text)!important;font-size:11px!important;box-shadow:none!important}
      #itemAvailabilityCalendar .fc .fc-button:hover:not(:disabled){border-color:var(--teal)!important;background:var(--teal-soft)!important;color:var(--navy)!important}
      #itemAvailabilityCalendar .fc .fc-button-primary:not(:disabled).fc-button-active{border-color:var(--navy)!important;background:var(--navy)!important;color:#fff!important}
      @media(max-width:760px){.menu-toggle{display:inline-flex}}
      @media(max-width:600px){
        .notification-popover{position:fixed;top:calc(72px + env(safe-area-inset-top,0px));left:12px;right:12px;width:auto;max-height:calc(100vh - 88px);max-height:calc(100dvh - 88px - env(safe-area-inset-top,0px));border-radius:14px}
        .notification-popover.open{display:flex}
        .notification-list{flex:1;min-height:0;max-height:none;overflow-y:auto;overscroll-behavior:contain}
        .popover-head{align-items:flex-start;gap:8px;flex-wrap:wrap;padding:13px}
        .popover-head>div{flex:1 1 150px;min-width:0}
        .popover-head>div strong{font-size:14px}
        .notification-count{max-width:100%;white-space:normal;text-align:center}
        .notification-item{gap:8px;padding:10px 8px}
        .notification-item-content,.notification-item-message{overflow-wrap:anywhere}
        .popover-foot{min-height:46px;padding:11px}
        .toast-stack{top:82px;left:12px;right:12px;width:auto}
        .toast{max-width:100%;overflow-wrap:anywhere}
      }
      @media(max-width:480px){
        .stats-grid{grid-template-columns:1fr 1fr;gap:9px}
        .stat-card{padding:13px}
        .stat-value{font-size:23px}
        .panel,.card{padding:15px}
        .form-grid{grid-template-columns:1fr}
        .field.full{grid-column:auto}
        .topbar{gap:8px;padding-inline:12px}
        .topbar-left{flex:1;gap:7px;min-width:0}
        .topbar-context{min-width:0;max-width:120px}
        .topbar-context strong{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .topbar-context span,.user-meta{display:none}
        .topbar-right{flex:none;gap:5px}
        .user-menu{gap:0;padding:4px 0 4px 6px}
        .theme-options{display:grid;grid-template-columns:1fr 1fr}
        .theme-option:last-child{grid-column:1/-1}
      }
    </style>
    <style>
      body {
        font-family: "DM Sans", Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        -webkit-font-smoothing: antialiased;
      }

      h1, h2, h3, .brand-copy strong, .topbar-context strong {
        font-family: Manrope, "DM Sans", Inter, ui-sans-serif, system-ui, sans-serif;
      }

      .nav-link { border-radius: 8px; }
      .nav-link.active { background: var(--teal); color: #103B52; }
      .sidebar .nav-link > i:first-child {
        display: grid;
        width: 20px;
        height: 20px;
        place-items: center;
        color: #AFC7D9;
        font-size: 14px;
      }
      .sidebar .nav-link:hover > i:first-child { color: #FFFFFF; }
      .sidebar .nav-link.active > i:first-child { color: #103B52; }
      .topbar { background: rgba(255,255,255,.94); backdrop-filter: blur(14px); }
      html[data-theme="dark"] .topbar { background: rgba(20,34,53,.94); }
      button:focus-visible, a:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
        outline-color: rgba(43,178,181,.35);
      }
      .content-wrap { max-width: 1440px; }
      .page-heading h1 { font-size: clamp(28px, 3vw, 36px); letter-spacing: -.045em; }
      .panel, .card { border-radius: 12px; box-shadow: var(--shadow); }
      .panel-heading { padding-bottom: 2px; }
      .stat-card { border-radius: 8px; box-shadow: 0 2px 12px rgba(24,53,77,.045); }
      .stat-card:hover { box-shadow: 0 10px 24px rgba(24,53,77,.10); }
      .btn, .icon-button, .menu-toggle { border-radius: 9px; }
      .btn-primary { background: var(--navy); }
      .btn-primary:hover { background: #153F63; }
      .btn-teal { background: var(--teal); color: #103B52; }
      .btn-danger, .btn.danger { background: var(--danger-soft); color: var(--danger); }
      .status-success { background: var(--success-soft); color: var(--success); }
      .status-warning { background: var(--warning-soft); color: var(--warning); }
      .status-danger { background: var(--danger-soft); color: var(--danger); }
      .status-info { background: var(--blue-soft); color: var(--info); }
      .alert { background: var(--success-soft); color: var(--success); }
      .alert.error { background: var(--danger-soft); color: var(--danger); }
      .icon-tile { color: var(--teal); }
      .theme-option.active { color: var(--navy); }
      .password-notice { border-color: var(--gold); background: var(--warning-soft); color: var(--warning); }
      .password-notice-icon { background: var(--amber-soft); }
      .inventory-counts .available strong, .text-green { color: var(--success); }
      .inventory-counts .borrowed strong, .text-amber { color: var(--warning); }
      .legend-dot.loan { background: var(--navy); }
      .legend-dot.today { background: var(--success); }
      .field input:focus, .field select:focus, .field textarea:focus {
        border-color: var(--teal);
        outline: 3px solid rgba(43,178,181,.14);
      }
      .table-wrap { border-radius: 9px; }
      .inventory-card { border-radius: 10px; }
      .auth-visual { background: var(--navy); }
      .auth-copy .eyebrow { color: var(--teal) !important; }
      .auth-visual:after {
        border-color: rgba(43,178,181,.25);
        box-shadow: 0 0 0 50px rgba(43,178,181,.04), 0 0 0 100px rgba(43,178,181,.03);
      }

      @media(max-width:760px) {
        .auth-visual { display: flex; min-height: 320px; padding: 30px 24px; }
        .auth-copy { margin: 42px 0; }
        .auth-copy h1 { font-size: clamp(34px,10vw,48px); }
        .auth-side { min-height: auto; padding: 38px 24px; }
      }

      @media(max-width:480px) {
        .auth-visual { min-height: 270px; }
        .auth-copy { margin: 30px 0; }
        .auth-side { padding: 32px 20px; }
        .page-heading h1 { font-size: 27px; }
        .content-wrap { padding-inline: 14px; }
      }

      @media(prefers-reduced-motion:reduce) {
        *, *:before, *:after {
          scroll-behavior: auto !important;
          animation-duration: .01ms !important;
          transition-duration: .01ms !important;
        }
      }
    </style>
    <style>
      body { font-size: 15px; }
      .content-wrap { padding: 24px 28px 30px; }
      .page-heading { margin-bottom: 18px; }
      .page-heading h1 { line-height: 1.15; }
      .page-heading p { max-width: 70ch; font-size: 14px; line-height: 1.55; }
      .panel, .card { padding: 18px; margin-bottom: 12px; }
      .panel h2, .card h2 { font-size: 17px; }
      .panel-heading { margin-bottom: 14px; }
      .panel-heading p { font-size: 13px; }
      .stats-grid { gap: 12px; margin-bottom: 16px; }
      .stat-card { padding: 16px; }
      .stat-top { font-size: 12px; }
      .stat-foot { font-size: 11px; }
      .btn { padding: 9px 14px; font-size: 13px; }
      .btn-sm { padding: 7px 10px; font-size: 12px; }
      .field label { font-size: 13px; }
      .field small { font-size: 12px; }
      th { font-size: 11px; }
      td { font-size: 13px; }
      .status, .badge { font-size: 11px; }
      .breadcrumb { font-size: 12px; }
      .empty-state { padding: 24px 16px; }
      .empty-state strong { font-size: 17px; }
      .empty-state span { font-size: 14px; }
      .inventory-category, .inventory-code { font-size: 11px; }
      .inventory-description { font-size: 13px; }
      .inventory-card-footer > span { font-size: 12px; }

      @media(max-width:760px) {
        .content-wrap { padding: 18px 14px 24px; }
        .panel, .card { padding: 15px; }
        .stats-grid { gap: 10px; }
      }

      @media(max-width:480px) {
        .page-heading { margin-bottom: 14px; }
        .page-heading p { font-size: 13px; }
        .panel, .card { padding: 13px; }
      }
      .auth-theme-toggle { position: fixed; top: 18px; right: 18px; z-index: 140; background: var(--surface); }
    </style>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>
<?php if(auth()->check()): ?>
<?php
  $currentUser=auth()->user();
  $isAdmin=$currentUser->roles()->where('nama','ADMIN')->exists();
  $isSuper=$currentUser->roles()->where('nama','SUPER_ADMIN')->exists();
  $isMember=!$isAdmin&&!$isSuper;
  $unreadCount=$currentUser->unreadNotifications()->count();
  $recentNotifications=$currentUser->notifications()->latest()->limit(5)->get();
  $roleLabel=$isAdmin?'ADMIN / KORLAB':($isSuper?'SUPER ADMIN / WEBMASTER':'ANGGOTA ENT');
?>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand-block" href="<?php echo e(route('dashboard')); ?>" aria-label="ENT Inventory - Dashboard"><img class="brand-logo" src="<?php echo e(asset('images/ent-logo.svg')); ?>" alt="Logo ENT"><span class="brand-copy"><strong>EEPIS News &<br>Network Team</strong><small>ENT Inventory</small></span></a>
    <nav class="sidebar-nav" aria-label="Navigasi utama">
      <div class="nav-label">Workspace</div>
      <a class="nav-link <?php echo e(request()->routeIs('dashboard')?'active':''); ?>" href="<?php echo e(route('dashboard')); ?>"><i class="fa-solid fa-table-columns"></i><span>Dashboard</span></a>
      <div class="nav-label">Operasional</div>
      <a class="nav-link <?php echo e(request()->routeIs('inventory-items.*')?'active':''); ?>" href="<?php echo e(route('inventory-items.index')); ?>"><i class="fa-solid fa-boxes-stacked"></i><span>Daftar Inventaris</span></a>
      <a class="nav-link <?php echo e(request()->routeIs('loan-requests.*')?'active':''); ?>" href="<?php echo e(route('loan-requests.index')); ?>"><i class="fa-solid fa-clipboard-list"></i><span><?php echo e($isMember?'Peminjaman Saya':'Pengajuan Peminjaman'); ?></span></a>
      <a class="nav-link <?php echo e(request()->routeIs('return-records.*')?'active':''); ?>" href="<?php echo e(route('return-records.index')); ?>"><i class="fa-solid fa-arrow-rotate-left"></i><span>Pengembalian</span></a>
      <?php if($isAdmin): ?>
        <div class="nav-label">Manajemen Inventaris</div>
        <a class="nav-link <?php echo e(request()->routeIs('inventory-units.*')?'active':''); ?>" href="<?php echo e(route('inventory-units.index')); ?>"><i class="fa-solid fa-cube"></i><span>Unit Inventaris</span></a>
        <a class="nav-link <?php echo e(request()->routeIs('item-categories.*')?'active':''); ?>" href="<?php echo e(route('item-categories.index')); ?>"><i class="fa-solid fa-tag"></i><span>Kategori Barang</span></a>
      <?php endif; ?>
      <?php if($isSuper): ?>
        <div class="nav-label">Manajemen Anggota</div>
        <a class="nav-link <?php echo e(request()->routeIs('members.*')?'active':''); ?>" href="<?php echo e(route('members.index')); ?>"><i class="fa-solid fa-user-group"></i><span>Data Anggota</span></a>
      <?php endif; ?>
      <div class="nav-label">Operasional Tambahan</div>
      <a class="nav-link <?php echo e(request()->routeIs('item-issues.*')?'active':''); ?>" href="<?php echo e(route('item-issues.index')); ?>"><i class="fa-solid fa-circle-exclamation"></i><span>Pelaporan Masalah</span></a>
      <?php if($isMember): ?><a class="nav-link <?php echo e(request()->routeIs('loan-cart.*')?'active':''); ?>" href="<?php echo e(route('loan-cart.index')); ?>"><i class="fa-solid fa-cart-plus"></i><span>Keranjang Peminjaman</span></a><?php endif; ?>
      <div class="nav-label">Informasi & Sistem</div>
      <a class="nav-link <?php echo e(request()->routeIs('sop')?'active':''); ?>" href="<?php echo e(route('sop')); ?>"><i class="fa-solid fa-book"></i><span>SOP Peminjaman</span></a>
      <?php if($isAdmin||$isSuper): ?><div class="nav-label">Monitoring & Laporan</div><?php if($isSuper): ?><a class="nav-link <?php echo e(request()->routeIs('audit-logs.*')?'active':''); ?>" href="<?php echo e(route('audit-logs.index')); ?>"><i class="fa-solid fa-clock-rotate-left"></i><span>Audit Log</span></a><?php endif; ?><a class="nav-link <?php echo e(request()->routeIs('reports.*')?'active':''); ?>" href="<?php echo e(route('reports.index')); ?>"><i class="fa-solid fa-file-export"></i><span>Laporan</span></a><?php endif; ?>
      <div class="nav-label">Akun & Sistem</div>
      <a class="nav-link <?php echo e(request()->routeIs('notifications.*','announcements.*')?'active':''); ?>" href="<?php echo e(route('notifications.index')); ?>"><i class="fa-regular fa-bell"></i><span>Notifikasi & pengumuman</span></a>
      <a class="nav-link <?php echo e(request()->routeIs('account.settings','account.settings.update')?'active':''); ?>" href="<?php echo e(route('account.settings')); ?>"><i class="fa-solid fa-sliders"></i><span>Pengaturan Akun</span></a>
    </nav>
    <div class="sidebar-bottom"><div class="sidebar-footnote">EEPIS News & Network Team<br>Internal Inventory Workspace</div></div>
  </aside>
  <div class="mobile-overlay" id="mobileOverlay"></div>
  <div class="main-area">
    <header class="topbar"><div class="topbar-left"><button class="menu-toggle" id="menuToggle" aria-label="Ciutkan atau buka navigasi"><i class="fa-solid fa-bars"></i></button><div class="topbar-context"><strong><?php echo $__env->yieldContent('title','Dashboard'); ?></strong><span>EEPIS News & Network Team · Inventory</span></div></div>
      <div class="topbar-right">
        <div class="notification-wrap">
          <button class="icon-button" id="notificationToggle" aria-label="Buka notifikasi" aria-controls="notificationPopover" aria-expanded="false">
            <i class="fa-regular fa-bell" aria-hidden="true"></i>
            <?php if($unreadCount): ?><span class="notification-dot" aria-hidden="true"></span><?php endif; ?>
          </button>
          <section class="notification-popover" id="notificationPopover" aria-label="Notifikasi terbaru">
            <header class="popover-head">
              <div><strong>Notifikasi</strong><span>Aktivitas terbaru akunmu</span></div>
              <span class="notification-count"><?php echo e($unreadCount); ?> belum dibaca</span>
            </header>
            <div class="notification-list">
              <?php $__empty_1 = true; $__currentLoopData = $recentNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a class="notification-item <?php echo e($notification->read_at ? '' : 'is-unread'); ?>" href="<?php echo e(route('notifications.index')); ?>">
                  <span class="notification-item-icon"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
                  <span class="notification-item-content">
                    <strong><?php echo e($notification->data['title'] ?? 'Notifikasi'); ?></strong>
                    <span class="notification-item-message"><?php echo e(\Illuminate\Support\Str::limit($notification->data['message'] ?? '', 100)); ?></span>
                    <time datetime="<?php echo e($notification->created_at?->toIso8601String()); ?>"><?php echo e($notification->created_at?->locale('id')->diffForHumans() ?? 'Baru saja'); ?></time>
                  </span>
                  <?php if(!$notification->read_at): ?><span class="notification-unread-indicator" aria-label="Belum dibaca"></span><?php endif; ?>
                </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="notification-empty"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i><strong>Belum ada notifikasi</strong><span>Aktivitas terbaru akan muncul di sini.</span></div>
              <?php endif; ?>
            </div>
            <a class="popover-foot" href="<?php echo e(route('notifications.index')); ?>">Buka pusat informasi <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </section>
        </div>
        <button type="button" class="icon-button theme-toggle" id="themeToggle" aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap"><i class="fa-solid fa-moon" id="themeToggleIcon" aria-hidden="true"></i></button>
        <div class="dropdown user-dropdown"><button type="button" class="user-menu" id="userMenuToggle" aria-label="Buka menu akun" aria-controls="userMenu" aria-expanded="false"><span class="user-avatar"><?php echo e(strtoupper(substr($currentUser->member?->nama ?? $currentUser->username ?? 'E',0,1))); ?></span><span class="user-meta"><strong><?php echo e($currentUser->member?->nama ?? $currentUser->username); ?></strong><span><?php echo e($roleLabel); ?></span></span></button><div class="dropdown-menu" id="userMenu"><a href="<?php echo e(route('account.settings')); ?>"><i class="fa-solid fa-user-gear"></i> Pengaturan akun</a><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit"><i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar</button></form></div></div>
      </div>
    </header>
    <main class="content-wrap"><div class="print-brand"><img src="<?php echo e(asset('images/ent-logo.svg')); ?>" alt="Logo ENT"><div><strong>EEPIS News & Network Team</strong><span>ENT Inventory Management System · Dicetak <?php echo e(now()->locale('id')->translatedFormat('D, j M Y \j\a\m H.i')); ?> WIB</span></div></div><?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php echo $__env->make('partials.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php echo $__env->make('partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php echo $__env->yieldContent('content'); ?></main>
    <footer class="footer"><span>© <?php echo e(date('Y')); ?> EEPIS News & Network Team · ENT Inventory v1.0</span></footer>
  </div>
</div>
<div class="session-modal" id="sessionModal" hidden style="position:fixed;inset:0;background:rgba(7,19,32,.55);z-index:120;display:grid;place-items:center;padding:20px"><section class="panel" style="width:min(420px,100%);margin:0"><div class="icon-tile" style="margin-bottom:12px"><i class="fa-regular fa-clock"></i></div><h2>Sesi akan berakhir</h2><p class="muted" style="font-size:12px">Sesi login akan segera berakhir karena batas waktu sesi. Lanjutkan sesi agar tidak kehilangan akses.</p><div class="actions"><button class="btn btn-primary" id="continueSession">Lanjutkan sesi</button><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-secondary" type="submit">Keluar</button></form></div></section></div>
<?php if(auth()->check() && auth()->user()->roles()->where('nama','USER')->exists()): ?>
<?php ($floatingCartCount = array_sum((array) session('loan_cart', []))); ?>
<a class="floating-cart" href="<?php echo e(route('loan-cart.index')); ?>" aria-label="Buka keranjang peminjaman" <?php if($floatingCartCount < 1): ?> hidden <?php endif; ?>><span class="floating-cart-icon"><i class="fa-solid fa-cart-shopping"></i></span><span class="floating-cart-label">Keranjang <small><?php echo e($floatingCartCount); ?> unit</small></span><span class="floating-cart-count"><?php echo e($floatingCartCount); ?></span></a>
<?php endif; ?>
<button class="scroll-top" id="scrollTop" aria-label="Kembali ke atas" title="Kembali ke atas"><i class="fa-solid fa-arrow-up"></i></button>
<div class="toast-stack" id="toastStack" aria-live="polite"></div>
<?php else: ?>
  <?php echo $__env->yieldContent('content'); ?>
<?php endif; ?>
<style>
.floating-cart{position:fixed;right:24px;bottom:26px;z-index:70;display:flex;align-items:center;gap:10px;padding:10px 14px 10px 10px;border:1px solid var(--line);border-radius:999px;background:var(--surface);color:var(--text);box-shadow:0 12px 34px rgba(15,35,55,.18);text-decoration:none;transition:transform .2s,box-shadow .2s,opacity .2s,visibility .2s}.floating-cart[hidden]{display:none!important}.floating-cart.is-obstructed{opacity:0;visibility:hidden;pointer-events:none}.floating-cart:hover{transform:translateY(-3px);box-shadow:0 16px 38px rgba(15,35,55,.22)}.floating-cart-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;background:var(--blue-soft);color:var(--navy)}.floating-cart-label{font-weight:700;font-size:12px}.floating-cart-label small{display:block;color:var(--muted);font-weight:500;font-size:10px}.floating-cart-count{min-width:23px;height:23px;padding:0 6px;display:grid;place-items:center;border-radius:20px;background:var(--teal);color:white;font-size:11px;font-weight:800}.export-dropdown{position:relative}.export-dropdown summary{list-style:none;cursor:pointer}.export-dropdown summary::-webkit-details-marker{display:none}.export-menu{position:absolute;right:0;top:calc(100% + 7px);z-index:80;min-width:145px;padding:6px;background:var(--surface);border:1px solid var(--line);border-radius:10px;box-shadow:0 12px 30px rgba(15,35,55,.15)}.export-menu a{display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:7px;color:var(--text);text-decoration:none;font-size:12px}.export-menu a:hover{background:var(--surface-2)}.searchable-select-wrap{position:relative;display:inline-flex;min-width:145px;max-width:210px}.searchable-select-input{width:100%;min-width:145px;padding:9px 30px 9px 11px;border:1px solid var(--line);border-radius:9px;background:var(--surface);color:var(--text);font:inherit;font-size:12px}.searchable-select-native{position:absolute!important;inset:0;width:100%;height:100%;opacity:0;pointer-events:none}.searchable-select-wrap:after{content:'⌄';position:absolute;right:11px;top:50%;transform:translateY(-55%);color:var(--muted);pointer-events:none}.content-wrap:before{content:'';position:absolute;top:76px;right:5%;width:180px;height:180px;border-radius:50%;background:radial-gradient(circle,var(--blue-soft) 0 2px,transparent 3px);background-size:18px 18px;opacity:.28;pointer-events:none;z-index:0}.content-wrap>*{position:relative}.panel,.card{transition:border-color .18s,box-shadow .18s}.panel:hover,.card:hover{border-color:color-mix(in srgb,var(--line),var(--teal) 22%)}@media(max-width:640px){.floating-cart{right:14px;bottom:16px}.floating-cart-label{display:none}.searchable-select-wrap{max-width:none;flex:1}}
.searchable-select-native{display:none!important}
.searchable-select-input{min-width:0;padding-right:36px;font-size:14px;-webkit-appearance:none;appearance:none}
.searchable-select-input::-webkit-list-button{display:none}
.searchable-select-wrap:after{content:"";position:absolute;top:calc(50% - 4px);right:14px;width:6px;height:6px;border:solid var(--muted);border-width:0 1.5px 1.5px 0;transform:rotate(45deg);pointer-events:none}
.searchable-select-wrap.is-open{z-index:90}
.searchable-select-menu{position:absolute;top:calc(100% + 6px);left:0;z-index:90;width:max-content;min-width:100%;max-width:min(320px,calc(100vw - 28px));padding:6px;border:1px solid var(--line);border-radius:11px;background:var(--surface);box-shadow:0 14px 34px rgba(15,35,55,.18)}
.searchable-select-wrap.align-right .searchable-select-menu{right:0;left:auto}
.searchable-select-menu[hidden],.searchable-select-option[hidden],.searchable-select-empty[hidden]{display:none}
.searchable-select-options{max-height:260px;overflow:auto}
.searchable-select-option{display:block;width:100%;padding:10px 11px;border:0;border-radius:7px;background:transparent;color:var(--text);font:inherit;font-size:14px;text-align:left;white-space:normal}
.searchable-select-option:hover,.searchable-select-option.active{background:var(--blue-soft)}
.searchable-select-option[aria-selected="true"]{color:var(--navy);font-weight:750}
html[data-theme="dark"] .searchable-select-option[aria-selected="true"]{color:var(--teal)}
.searchable-select-option:disabled{color:var(--muted);cursor:not-allowed}
.searchable-select-empty{margin:0;padding:10px 11px;color:var(--muted);font-size:13px}
.calendar-native{display:none!important}
.date-picker-wrap{position:relative;display:inline-flex;flex:0 1 165px;min-width:145px;max-width:100%;vertical-align:middle}
.date-picker-wrap.is-open{z-index:110}
.date-picker-input{width:100%;min-width:0;padding-right:42px;font-variant-numeric:tabular-nums}
.date-picker-toggle{position:absolute;right:5px;top:50%;width:32px;height:32px;transform:translateY(-50%);display:grid;place-items:center;border:0;border-radius:7px;background:transparent;color:var(--muted)}
.date-picker-toggle:hover{background:var(--blue-soft);color:var(--navy)}
html[data-theme="dark"] .date-picker-toggle:hover{color:var(--teal)}
.date-picker-toggle:disabled{cursor:not-allowed;opacity:.5}
.date-picker-popover{position:absolute;top:calc(100% + 7px);left:0;z-index:110;width:304px;max-width:calc(100vw - 24px);padding:12px;border:1px solid var(--line);border-radius:14px;background:var(--surface);color:var(--text);box-shadow:0 18px 44px rgba(15,35,55,.2)}
.date-picker-wrap.align-right .date-picker-popover{right:0;left:auto}
.date-picker-wrap.align-above .date-picker-popover{top:auto;bottom:calc(100% + 7px)}
.date-picker-popover[hidden]{display:none}
.date-picker-header{display:grid;grid-template-columns:36px 1fr 36px;align-items:center;gap:6px;margin-bottom:8px}
.date-picker-month{font:750 14px/1.2 Manrope,"DM Sans",sans-serif;text-align:center;text-transform:capitalize}
.date-picker-nav{width:34px;height:34px;display:grid;place-items:center;border:1px solid transparent;border-radius:9px;background:transparent;color:var(--text)}
.date-picker-nav:hover:not(:disabled){border-color:var(--line);background:var(--surface-2)}
.date-picker-nav:disabled{opacity:.35;cursor:not-allowed}
.date-picker-weekdays,.date-picker-days{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:3px}
.date-picker-weekdays{margin-bottom:4px}
.date-picker-weekdays span{padding:5px 0;color:var(--muted);font-size:10px;font-weight:750;text-align:center}
.date-picker-day{aspect-ratio:1;min-height:0;display:grid;place-items:center;padding:0;border:1px solid transparent;border-radius:9px;background:transparent;color:var(--text);font-size:13px;font-variant-numeric:tabular-nums}
.date-picker-day:hover:not(:disabled){background:var(--blue-soft)}
.date-picker-day.is-outside{color:var(--muted);opacity:.55}
.date-picker-day.is-today:not(.is-selected){border-color:var(--teal);color:var(--navy);font-weight:750}
html[data-theme="dark"] .date-picker-day.is-today:not(.is-selected){color:var(--teal)}
.date-picker-day.is-selected{background:var(--navy);color:#fff;font-weight:800}
.date-picker-day:disabled{opacity:.3;cursor:not-allowed}
.date-picker-footer{display:flex;justify-content:space-between;align-items:center;margin-top:8px;padding-top:8px;border-top:1px solid var(--line)}
.date-picker-action{padding:6px 8px;border:0;border-radius:7px;background:transparent;color:var(--navy);font-size:12px;font-weight:750}
html[data-theme="dark"] .date-picker-action{color:var(--teal)}
.date-picker-action:hover:not(:disabled){background:var(--blue-soft)}
.date-picker-action:disabled{opacity:.4;cursor:not-allowed}
.field>.date-picker-wrap{width:100%;min-width:0;flex:1 1 100%}
.dashboard-period .date-picker-wrap{width:auto;min-width:145px;flex:0 1 165px}
.dashboard-period .date-picker-input{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.28);color:#fff}
.dashboard-period .date-picker-toggle{color:rgba(255,255,255,.78)}
.dashboard-period .date-picker-toggle:hover{background:rgba(255,255,255,.12);color:#fff}
.loan-filter-form .date-picker-wrap{width:145px;min-width:0;flex:0 1 145px}
@media(max-width:640px){.date-picker-popover{width:min(304px,calc(100vw - 24px))}.dashboard-period .date-picker-wrap{min-width:145px}}
@media(max-width:480px){.dashboard-period .date-picker-wrap{width:100%;min-width:0;flex:1 1 calc(50% - 4px)}}
@media print{.floating-cart,.scroll-top{display:none!important}}
</style>
<script>
(()=>{
 const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
 const sidebar=$('#sidebar'),overlay=$('#mobileOverlay');
 if(innerWidth>760){document.body.classList.remove('sidebar-collapsed');localStorage.removeItem('ent-sidebar')}
 $('#menuToggle')?.addEventListener('click',()=>{if(innerWidth<=760){sidebar?.classList.toggle('open');overlay?.classList.toggle('show')}});
 window.addEventListener('resize',()=>{if(innerWidth>760){sidebar?.classList.remove('open');overlay?.classList.remove('show');document.body.classList.remove('sidebar-collapsed');localStorage.removeItem('ent-sidebar')}});
 $$('.sidebar .nav-link').forEach(link=>{const label=$('span',link)?.textContent?.trim();if(label&&!link.title)link.title=label});
 overlay?.addEventListener('click',()=>{sidebar?.classList.remove('open');overlay.classList.remove('show')});
 const notif=$('#notificationPopover');$('#notificationToggle')?.addEventListener('click',e=>{e.stopPropagation();notif?.classList.toggle('open');$('#notificationToggle').setAttribute('aria-expanded',notif?.classList.contains('open')?'true':'false')});
 const userMenu=$('#userMenu'),userMenuToggle=$('#userMenuToggle');
 const setUserMenuOpen=isOpen=>{userMenu?.classList.toggle('open',isOpen);userMenuToggle?.setAttribute('aria-expanded',isOpen?'true':'false')};
 userMenuToggle?.addEventListener('click',e=>{e.stopPropagation();setUserMenuOpen(!userMenu?.classList.contains('open'))});
 document.addEventListener('click',e=>{if(!e.target.closest('.notification-wrap'))notif?.classList.remove('open');if(!e.target.closest('.user-dropdown'))setUserMenuOpen(false)});
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&userMenu?.classList.contains('open')){setUserMenuOpen(false);userMenuToggle?.focus()}});
 const syncThemeToggle=()=>{const isDark=document.documentElement.dataset.theme==='dark';const label=isDark?'Aktifkan mode terang':'Aktifkan mode gelap';const toggle=$('#themeToggle');const icon=$('#themeToggleIcon');toggle?.setAttribute('aria-label',label);toggle?.setAttribute('title',label);icon?.classList.toggle('fa-sun',isDark);icon?.classList.toggle('fa-moon',!isDark)};
 const setTheme=(choice)=>{localStorage.setItem('ent-theme',choice);document.documentElement.dataset.themePreference=choice;document.documentElement.dataset.theme=choice==='system'?(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):choice;$$('[data-theme-choice]').forEach(b=>b.classList.toggle('active',b.dataset.themeChoice===choice));syncThemeToggle()};
 $('#themeToggle')?.addEventListener('click',()=>setTheme(document.documentElement.dataset.theme==='dark'?'light':'dark'));
 $$('[data-theme-choice]').forEach(b=>b.addEventListener('click',()=>setTheme(b.dataset.themeChoice)));
 const sessionModal=$('#sessionModal');const sessionLife=Number(<?php echo json_encode(config('session.lifetime', 120), 512) ?>)*60*1000;let expiryTimer=null;const startSessionTimers=()=>{clearTimeout(expiryTimer);if(!sessionModal)return;expiryTimer=setTimeout(()=>{sessionModal.hidden=false;sessionModal.style.display='grid'},Math.max(1000,sessionLife-120000))};startSessionTimers();$('#continueSession')?.addEventListener('click',async()=>{const btn=$('#continueSession');btn.disabled=true;try{const response=await fetch(<?php echo json_encode(route('session.keepalive'), 15, 512) ?>,{method:'POST',headers:{'X-CSRF-TOKEN':$('meta[name=csrf-token]')?.content||'','Accept':'application/json'}});if(!response.ok)throw new Error();sessionModal.hidden=true;sessionModal.style.display='none';startSessionTimers()}catch(e){window.location.href=<?php echo json_encode(route('login'), 15, 512) ?>}finally{btn.disabled=false}}); const preference=localStorage.getItem('ent-theme')||'system';$$('[data-theme-choice]').forEach(b=>b.classList.toggle('active',b.dataset.themeChoice===preference));syncThemeToggle();matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change',()=>{if((localStorage.getItem('ent-theme')||'system')==='system')setTheme('system')});
 $('#globalBackButton')?.addEventListener('click',()=>{if(document.referrer && new URL(document.referrer).origin===location.origin){history.back()}else{location.href=<?php echo json_encode(route('dashboard'), 15, 512) ?>}});
 const scroll=$('#scrollTop');window.addEventListener('scroll',()=>scroll?.classList.toggle('visible',window.scrollY>360),{passive:true});scroll?.addEventListener('click',()=>window.scrollTo({top:0,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'}));
 $$('[data-confirm]').forEach(el=>{
   if(el.tagName==='FORM') el.addEventListener('submit',e=>{if(!confirm(el.dataset.confirm||'Lanjutkan tindakan ini?'))e.preventDefault()});
   else el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm||'Lanjutkan tindakan ini?'))e.preventDefault()});
 });
 $$('form').forEach(form=>form.addEventListener('submit',(event)=>{if(event.defaultPrevented||form.matches('[data-quick-add]'))return;const button=form.querySelector('button[type=submit],button:not([type])');if(button&&!button.disabled){button.dataset.originalLabel=button.innerHTML;button.innerHTML='<i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...';button.disabled=true}}));
 $$('form[data-unsaved-form]').forEach(form=>{let dirty=false;form.addEventListener('input',()=>dirty=true);form.addEventListener('change',()=>dirty=true);form.addEventListener('submit',()=>dirty=false);window.addEventListener('beforeunload',e=>{if(dirty){e.preventDefault();e.returnValue=''}})});
 const parseCalendarDate=value=>{
   const text=value.trim();
   let year,month,day;
   let match=text.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
   if(match){year=Number(match[1]);month=Number(match[2]);day=Number(match[3])}
   else{match=text.match(/^(\d{1,2})[./-](\d{1,2})[./-](\d{4})$/);if(!match)return null;day=Number(match[1]);month=Number(match[2]);year=Number(match[3])}
   const date=new Date(year,month-1,day);
   return date.getFullYear()===year&&date.getMonth()===month-1&&date.getDate()===day?date:null;
 };
 const calendarIsoDate=date=>[date.getFullYear(),String(date.getMonth()+1).padStart(2,'0'),String(date.getDate()).padStart(2,'0')].join('-');
 const calendarDisplayDate=date=>[String(date.getDate()).padStart(2,'0'),String(date.getMonth()+1).padStart(2,'0'),date.getFullYear()].join('/');
 $$('input[type="date"]').forEach((native,index)=>{
   if(native.dataset.calendarReady)return;
   native.dataset.calendarReady='true';
   const wrapper=document.createElement('div');wrapper.className='date-picker-wrap';
   const input=document.createElement('input');input.type='text';input.className='date-picker-input';input.inputMode='numeric';input.autocomplete='off';input.placeholder='dd/mm/yyyy';
   input.required=native.required;input.disabled=native.disabled;input.readOnly=native.readOnly;
   const inputId=native.id;if(inputId){input.id=inputId;native.removeAttribute('id')}
   const accessibleName=native.getAttribute('aria-label');if(accessibleName)input.setAttribute('aria-label',accessibleName);
   const describedBy=native.getAttribute('aria-describedby');if(describedBy)input.setAttribute('aria-describedby',describedBy);
   const toggle=document.createElement('button');toggle.type='button';toggle.className='date-picker-toggle';toggle.setAttribute('aria-label','Buka kalender');toggle.setAttribute('aria-haspopup','dialog');toggle.setAttribute('aria-expanded','false');toggle.disabled=native.disabled||native.readOnly;toggle.innerHTML='<i class="fa-regular fa-calendar-days" aria-hidden="true"></i>';
   const popover=document.createElement('div');popover.className='date-picker-popover';popover.id='date-picker-popover-'+index;popover.hidden=true;popover.setAttribute('role','dialog');popover.setAttribute('aria-label','Pilih tanggal');
   input.setAttribute('aria-haspopup','dialog');input.setAttribute('aria-expanded','false');input.setAttribute('aria-controls',popover.id);
   const header=document.createElement('div');header.className='date-picker-header';
   const previous=document.createElement('button');previous.type='button';previous.className='date-picker-nav';previous.setAttribute('aria-label','Bulan sebelumnya');previous.innerHTML='<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>';
   const monthTitle=document.createElement('strong');monthTitle.className='date-picker-month';
   const next=document.createElement('button');next.type='button';next.className='date-picker-nav';next.setAttribute('aria-label','Bulan berikutnya');next.innerHTML='<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';
   header.append(previous,monthTitle,next);
   const weekdays=document.createElement('div');weekdays.className='date-picker-weekdays';weekdays.setAttribute('aria-hidden','true');
   ['Sen','Sel','Rab','Kam','Jum','Sab','Min'].forEach(label=>{const day=document.createElement('span');day.textContent=label;weekdays.appendChild(day)});
   const days=document.createElement('div');days.className='date-picker-days';days.setAttribute('role','group');days.setAttribute('aria-label','Tanggal pada bulan ini');
   const footer=document.createElement('div');footer.className='date-picker-footer';
   const clear=document.createElement('button');clear.type='button';clear.className='date-picker-action';clear.textContent='Hapus';
   const todayButton=document.createElement('button');todayButton.type='button';todayButton.className='date-picker-action';todayButton.textContent='Hari ini';
   footer.append(clear,todayButton);popover.append(header,weekdays,days,footer);
   const originalValue=native.value;let lastValue=originalValue;let viewDate=parseCalendarDate(originalValue)||new Date();
   native.required=false;native.tabIndex=-1;native.setAttribute('aria-hidden','true');native.classList.add('calendar-native');
   native.parentNode.insertBefore(wrapper,native);wrapper.append(input,toggle,popover,native);
   const isInRange=date=>{const value=calendarIsoDate(date);return(!native.min||value>=native.min)&&(!native.max||value<=native.max)};
   const renderCalendar=()=>{
     monthTitle.textContent=new Intl.DateTimeFormat('id-ID',{month:'short',year:'numeric'}).format(viewDate);
     const year=viewDate.getFullYear(),month=viewDate.getMonth();
     const minimum=parseCalendarDate(native.min),maximum=parseCalendarDate(native.max);
     previous.disabled=Boolean(minimum&&year===minimum.getFullYear()&&month<=minimum.getMonth());
     next.disabled=Boolean(maximum&&year===maximum.getFullYear()&&month>=maximum.getMonth());
     days.replaceChildren();
     const firstOfMonth=new Date(year,month,1);
     const firstVisibleDay=new Date(year,month,1-((firstOfMonth.getDay()+6)%7));
     const selected=parseCalendarDate(native.value);const today=calendarIsoDate(new Date());
     for(let dayIndex=0;dayIndex<42;dayIndex++){
       const date=new Date(firstVisibleDay);date.setDate(firstVisibleDay.getDate()+dayIndex);
       const value=calendarIsoDate(date);const button=document.createElement('button');button.type='button';button.className='date-picker-day';button.textContent=String(date.getDate());button.dataset.date=value;
       button.setAttribute('aria-label',new Intl.DateTimeFormat('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}).format(date));
       button.setAttribute('aria-pressed',selected&&calendarIsoDate(selected)===value?'true':'false');
       if(date.getMonth()!==month)button.classList.add('is-outside');
       if(value===today)button.classList.add('is-today');
       if(selected&&calendarIsoDate(selected)===value)button.classList.add('is-selected');
       button.disabled=native.disabled||native.readOnly||!isInRange(date);
       button.addEventListener('click',()=>selectDate(date));
       days.appendChild(button);
     }
     clear.disabled=native.disabled||native.readOnly||!native.value;
     todayButton.disabled=native.disabled||native.readOnly||!isInRange(new Date());
   };
   const closePicker=(restoreFocus=false)=>{popover.hidden=true;wrapper.classList.remove('is-open','align-right','align-above');input.setAttribute('aria-expanded','false');toggle.setAttribute('aria-expanded','false');if(restoreFocus)input.focus({preventScroll:true})};
   const openPicker=()=>{if(native.disabled||native.readOnly)return;renderCalendar();popover.hidden=false;wrapper.classList.add('is-open');input.setAttribute('aria-expanded','true');toggle.setAttribute('aria-expanded','true');const wrapperRect=wrapper.getBoundingClientRect();const popoverRect=popover.getBoundingClientRect();wrapper.classList.toggle('align-right',popoverRect.right>innerWidth-12);wrapper.classList.toggle('align-above',wrapperRect.bottom+popoverRect.height+7>innerHeight-12&&wrapperRect.top>popoverRect.height+7)};
   const updateDate=(date,notify=true)=>{
     const value=date?calendarIsoDate(date):'';
     if(date&&!isInRange(date))return;
     native.value=value;input.value=date?calendarDisplayDate(date):'';input.setCustomValidity('');viewDate=date||new Date();renderCalendar();
     const changed=value!==lastValue;lastValue=value;closePicker();
     if(notify&&changed)native.dispatchEvent(new Event('change',{bubbles:true}));
     input.focus({preventScroll:true});
   };
   const selectDate=date=>updateDate(date);
   const commitText=(notify=true)=>{
     const raw=input.value.trim();
     if(!raw){if(input.required){input.setCustomValidity('Pilih tanggal terlebih dahulu.');return false}updateDate(null,notify);return true}
     const date=parseCalendarDate(raw);
     if(!date||!isInRange(date)){input.setCustomValidity('Masukkan tanggal yang valid dan sesuai batas tanggal.');return false}
     updateDate(date,notify);return true;
   };
   const syncFromNative=()=>{const date=parseCalendarDate(native.value);input.value=date?calendarDisplayDate(date):'';input.setCustomValidity('');lastValue=native.value;viewDate=date||new Date();renderCalendar()};
   previous.addEventListener('click',()=>{viewDate=new Date(viewDate.getFullYear(),viewDate.getMonth()-1,1);renderCalendar()});
   next.addEventListener('click',()=>{viewDate=new Date(viewDate.getFullYear(),viewDate.getMonth()+1,1);renderCalendar()});
   clear.addEventListener('click',()=>updateDate(null));
   todayButton.addEventListener('click',()=>updateDate(new Date()));
   toggle.addEventListener('click',()=>popover.hidden?openPicker():closePicker());
   input.addEventListener('click',()=>{if(popover.hidden)openPicker()});
   input.addEventListener('input',()=>{
     const raw=input.value.trim();const date=parseCalendarDate(raw);
     input.setCustomValidity(raw&&(!date||!isInRange(date))?'Masukkan tanggal yang valid dan sesuai batas tanggal.':'');
     if(!raw){native.value='';renderCalendar()}else if(date&&isInRange(date)){native.value=calendarIsoDate(date);viewDate=date;renderCalendar()}
   });
   input.addEventListener('blur',()=>setTimeout(()=>{if(!wrapper.contains(document.activeElement)){commitText();closePicker()}},0));
   input.addEventListener('keydown',event=>{
     if(event.key==='Escape'&&!popover.hidden){event.preventDefault();closePicker(true)}
     else if(event.key==='ArrowDown'||event.key==='ArrowUp'){
       event.preventDefault();if(popover.hidden)openPicker();
       const target=days.querySelector('[aria-pressed="true"]:not(:disabled)')||days.querySelector('button:not(:disabled)');
       target?.focus();
     }else if(event.key==='PageUp'||event.key==='PageDown'){
       event.preventDefault();if(popover.hidden)openPicker();viewDate=new Date(viewDate.getFullYear(),viewDate.getMonth()+(event.key==='PageUp'?-1:1),1);renderCalendar();
     }else if(event.key==='Enter'&&!popover.hidden){event.preventDefault();const date=parseCalendarDate(input.value)||parseCalendarDate(native.value);if(date&&isInRange(date))updateDate(date);else{const dateToday=new Date();if(isInRange(dateToday))updateDate(dateToday)}}
   });
   days.addEventListener('keydown',event=>{
     const current=parseCalendarDate(event.target.dataset.date);if(!current)return;
     let offset=0;
     if(event.key==='ArrowLeft')offset=-1;else if(event.key==='ArrowRight')offset=1;else if(event.key==='ArrowUp')offset=-7;else if(event.key==='ArrowDown')offset=7;
     else if(event.key==='Home')offset=-((current.getDay()+6)%7);else if(event.key==='End')offset=6-((current.getDay()+6)%7);
     else if(event.key==='PageUp'||event.key==='PageDown'){event.preventDefault();viewDate=new Date(current.getFullYear(),current.getMonth()+(event.key==='PageUp'?-1:1),1);renderCalendar();days.querySelector('button:not(:disabled)')?.focus();return}
     else return;
     event.preventDefault();const targetDate=new Date(current);targetDate.setDate(current.getDate()+offset);
     if(!isInRange(targetDate))return;
     viewDate=targetDate;renderCalendar();days.querySelector('[data-date="'+calendarIsoDate(targetDate)+'"]')?.focus();
   });
   popover.addEventListener('keydown',event=>{if(event.key==='Escape'){event.preventDefault();closePicker(true)}});
   document.addEventListener('pointerdown',event=>{if(!wrapper.contains(event.target)&&!popover.hidden){commitText();closePicker()}});
   native.addEventListener('change',syncFromNative);
   native.form?.addEventListener('reset',()=>setTimeout(()=>{syncFromNative();closePicker()},0));
   syncFromNative();
 });
 // Live server-side filters: text search is debounced; select/date filters apply immediately.
 $$('form[data-live-filter]').forEach(form=>{
   let timer=null;
   const apply=()=>{
     clearTimeout(timer);
     const url=new URL(form.action||location.href,location.origin);
     const params=new URLSearchParams(new FormData(form));
     // A new filter starts from the first page; unrelated query parameters are not retained.
     url.search=params.toString();
     location.assign(url.toString());
   };
   form.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=date])').forEach(input=>{
     input.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(apply,350)});
   });
   form.querySelectorAll('input[type=date]').forEach(input=>input.addEventListener('change',apply));
   form.querySelectorAll('select').forEach(select=>select.addEventListener('change',apply));
   form.addEventListener('reset',()=>setTimeout(apply,0));
 });
 $$('[data-filter-table]').forEach(input=>{const table=$(input.dataset.filterTable);input.addEventListener('input',()=>{$$('tbody tr',table).forEach(row=>row.hidden=!row.innerText.toLowerCase().includes(input.value.toLowerCase()))})});
 $$('table:not([data-no-sort])').forEach(table=>{const body=$('tbody',table);if(!body)return;$$('thead th',table).forEach((th,index)=>{th.title=(th.title?th.title+' · ':'')+'Urutkan kolom ini';th.addEventListener('click',()=>{const rows=$$('tr',body);const ascending=th.dataset.sortDirection!=='asc';$$('thead th',table).forEach(h=>{h.dataset.sortDirection='';h.removeAttribute('aria-sort')});th.dataset.sortDirection=ascending?'asc':'desc';th.setAttribute('aria-sort',ascending?'ascending':'descending');rows.sort((a,b)=>{const av=a.children[index]?.innerText.trim()||'',bv=b.children[index]?.innerText.trim()||'';return av.localeCompare(bv,'id',{numeric:true,sensitivity:'base'})*(ascending?1:-1)}).forEach(row=>body.appendChild(row))})})});
 // Searchable selects keep the native select as the submitted form control.
 $$('select[data-searchable-select]').forEach((select,index)=>{
   const wrapper=document.createElement('div');wrapper.className='searchable-select-wrap';
   const input=document.createElement('input');input.type='text';input.className='searchable-select-input';input.placeholder=select.dataset.searchPlaceholder||'Ketik untuk mencari...';input.setAttribute('aria-label',select.getAttribute('aria-label')||'Cari pilihan dropdown');input.setAttribute('role','combobox');input.setAttribute('aria-autocomplete','list');input.setAttribute('aria-haspopup','listbox');input.setAttribute('aria-expanded','false');input.autocomplete='off';
   const menu=document.createElement('div');menu.className='searchable-select-menu';menu.hidden=true;
   const list=document.createElement('div');list.className='searchable-select-options';list.id='searchable-options-'+index;list.setAttribute('role','listbox');input.setAttribute('aria-controls',list.id);
   const empty=document.createElement('p');empty.className='searchable-select-empty';empty.setAttribute('role','status');empty.textContent='Tidak ada pilihan yang cocok.';empty.hidden=true;
   const options=[...select.options];let activeIndex=-1;
   const buttons=options.map((option,optionIndex)=>{
     const button=document.createElement('button');button.type='button';button.className='searchable-select-option';button.id=list.id+'-option-'+optionIndex;button.setAttribute('role','option');button.setAttribute('aria-selected',option.selected?'true':'false');button.textContent=option.textContent.trim();button.disabled=option.disabled;button.tabIndex=-1;
     button.addEventListener('mousedown',event=>event.preventDefault());
     button.addEventListener('click',()=>chooseOption(optionIndex));
     list.appendChild(button);return button;
   });
   menu.append(list,empty);
   select.parentNode.insertBefore(wrapper,select);wrapper.append(input,menu,select);select.classList.add('searchable-select-native');
   const syncSelection=()=>{const selected=select.options[select.selectedIndex];input.value=selected?.value?selected.textContent.trim():'';buttons.forEach((button,optionIndex)=>button.setAttribute('aria-selected',options[optionIndex].selected?'true':'false'))};
   const closeMenu=()=>{wrapper.classList.remove('is-open','align-right');menu.hidden=true;input.setAttribute('aria-expanded','false');input.removeAttribute('aria-activedescendant');activeIndex=-1;buttons.forEach(button=>button.classList.remove('active'))};
   const setActive=index=>{activeIndex=index;buttons.forEach((button,optionIndex)=>button.classList.toggle('active',optionIndex===index));if(index>=0){input.setAttribute('aria-activedescendant',buttons[index].id);buttons[index].scrollIntoView({block:'nearest'})}else{input.removeAttribute('aria-activedescendant')}};
   const openMenu=()=>{menu.hidden=false;wrapper.classList.add('is-open');input.setAttribute('aria-expanded','true');requestAnimationFrame(()=>wrapper.classList.toggle('align-right',menu.getBoundingClientRect().right>innerWidth-12))};
   const filterOptions=term=>{const query=term.trim().toLocaleLowerCase('id');let firstEnabled=-1;buttons.forEach((button,optionIndex)=>{const matches=options[optionIndex].textContent.trim().toLocaleLowerCase('id').includes(query);button.hidden=!matches;if(matches&&!button.disabled&&firstEnabled<0){firstEnabled=optionIndex}});empty.hidden=firstEnabled>=0;setActive(-1);openMenu()};
   const chooseOption=optionIndex=>{const option=options[optionIndex];if(!option||option.disabled)return;select.value=option.value;syncSelection();closeMenu();select.dispatchEvent(new Event('change',{bubbles:true}))};
   const moveActive=direction=>{const visible=buttons.map((button,optionIndex)=>({button,optionIndex})).filter(({button})=>!button.hidden&&!button.disabled);if(!visible.length)return;const current=visible.findIndex(({optionIndex})=>optionIndex===activeIndex);const next=current<0?(direction>0?0:visible.length-1):(current+direction+visible.length)%visible.length;setActive(visible[next].optionIndex)};
   input.addEventListener('focus',()=>{input.value='';filterOptions('')});
   input.addEventListener('click',()=>{if(menu.hidden){input.value='';filterOptions('')}});
   input.addEventListener('input',()=>filterOptions(input.value));
   input.addEventListener('keydown',event=>{if(event.key==='ArrowDown'||event.key==='ArrowUp'){event.preventDefault();if(menu.hidden)filterOptions(input.value);moveActive(event.key==='ArrowDown'?1:-1)}else if(event.key==='Enter'&&!menu.hidden){event.preventDefault();if(activeIndex>=0){chooseOption(activeIndex)}else{const query=input.value.trim().toLocaleLowerCase('id');const exactIndex=options.findIndex(option=>option.textContent.trim().toLocaleLowerCase('id')===query);if(exactIndex>=0)chooseOption(exactIndex)}}else if(event.key==='Escape'&&!menu.hidden){event.preventDefault();closeMenu();syncSelection()}});
   wrapper.addEventListener('focusout',()=>setTimeout(()=>{if(!wrapper.contains(document.activeElement)){closeMenu();syncSelection()}},0));
   document.addEventListener('pointerdown',event=>{if(!wrapper.contains(event.target)){closeMenu();if(!wrapper.contains(document.activeElement))syncSelection()}});
   select.addEventListener('change',()=>{syncSelection();closeMenu()});
   select.form?.addEventListener('submit',event=>{const query=input.value.trim();const selected=select.options[select.selectedIndex]?.textContent.trim()||'';if(!query||query===selected)return;const exactIndex=options.findIndex(option=>option.textContent.trim().toLocaleLowerCase('id')===query.toLocaleLowerCase('id'));if(exactIndex>=0){select.value=options[exactIndex].value;syncSelection();closeMenu();return}event.preventDefault();input.setCustomValidity('Pilih salah satu opsi dari daftar.');input.reportValidity();input.setCustomValidity('');input.focus();filterOptions(query)},{capture:true});
   select.form?.addEventListener('reset',()=>setTimeout(()=>{syncSelection();closeMenu()},0));
   syncSelection();
 });
 const floatingCart=$('.floating-cart'),footer=$('.footer');if(floatingCart&&footer){if('IntersectionObserver'in window){new IntersectionObserver(entries=>floatingCart.classList.toggle('is-obstructed',entries[0].isIntersecting),{threshold:0}).observe(footer)}else{const updateCartOverlap=()=>floatingCart.classList.toggle('is-obstructed',footer.getBoundingClientRect().top<innerHeight);window.addEventListener('scroll',updateCartOverlap,{passive:true});updateCartOverlap()}}
 window.updateFloatingCart=(count)=>{const badge=document.querySelector('.floating-cart-count');const small=document.querySelector('.floating-cart-label small');if(badge)badge.textContent=count;if(small)small.textContent=count+' unit';if(floatingCart){floatingCart.hidden=Number(count)<1;floatingCart.setAttribute('aria-label','Buka keranjang peminjaman, '+count+' unit')}};
 const updateBulkCount=(selector,countTarget)=>{const total=$$(selector+':checked').length;const count=$(countTarget);if(count)count.textContent=total;const button=$('#bulkDeactivateButton');if(button)button.disabled=total===0};
 $$('[data-select-all]').forEach(master=>master.addEventListener('change',()=>{$$(master.dataset.selectAll).forEach(box=>{if(!box.disabled)box.checked=master.checked});updateBulkCount(master.dataset.selectAll,master.dataset.countTarget)}));
 $$('[data-count-selection]').forEach(box=>box.addEventListener('change',()=>updateBulkCount(box.dataset.selector,box.dataset.countSelection)));
 document.querySelectorAll('button[title],a[title]').forEach(el=>{if(!el.getAttribute('aria-label')&&!el.textContent.trim())el.setAttribute('aria-label',el.title)});
})();
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body></html>
<?php /**PATH D:\Projects\Laravel\Inventory\resources\views/layouts/app.blade.php ENDPATH**/ ?>