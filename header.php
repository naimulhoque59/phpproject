<?php 
  session_start();
  require_once("configs/config.php");
  require_once("helpers/helper.php");
  require_once("libraries/library.php");
  require_once("models/model.php");
  require_once("controllers/controller.php");

  if (!isset($_SESSION["uid"])) {
      header("location:$base_url");
      exit;
  }

  $uid = $_SESSION["uid"];

  // -----------------------------------------------------------------------
  // Dynamic navbar data — logged-in user profile + live activity feeds.
  // Every query is defensive (checked with if($r = ...)) so a missing
  // table/column never breaks the page; the navbar just shows nothing
  // for that widget.
  // -----------------------------------------------------------------------

  // ---- Current user (fresh from DB, not just the session snapshot) ----
  $nav_user = [
      "name"  => isset($_SESSION["uname"]) ? $_SESSION["uname"] : "User",
      "email" => isset($_SESSION["email"]) ? $_SESSION["email"] : "",
      "photo" => isset($_SESSION["uphoto"]) ? $_SESSION["uphoto"] : "",
      "role"  => isset($_SESSION["urole"]) ? $_SESSION["urole"] : "",
  ];
  if($r = $db->query("
      SELECT u.full_name, u.email, u.photo, r.name AS role_name
      FROM user u
      INNER JOIN roles r ON r.id = u.role_id
      WHERE u.id = " . (int) $uid . "
      LIMIT 1
  ")){
      if($row = $r->fetch_assoc()){
          $nav_user["name"]  = $row["full_name"] ?: $nav_user["name"];
          $nav_user["email"] = $row["email"] ?: $nav_user["email"];
          $nav_user["photo"] = $row["photo"] ?: $nav_user["photo"];
          $nav_user["role"]  = $row["role_name"] ?: $nav_user["role"];
      }
  }
  $nav_user_avatar = $nav_user["photo"] !== ""
      ? $nav_user["photo"]
      : "https://ui-avatars.com/api/?background=0b3d91&color=fff&bold=true&name=" . urlencode($nav_user["name"]);

  // ---- Recent orders ----
  $nav_recent_orders = [];
  if($r = $db->query("
      SELECT o.order_number, o.buying_date, o.buying_total_amount, c.name AS customer_name
      FROM orders o
      LEFT JOIN customers c ON c.id = o.customer_id
      ORDER BY o.id DESC
      LIMIT 5
  ")){
      while($row = $r->fetch_assoc()){
          $nav_recent_orders[] = $row;
      }
  }
  $nav_orders_today = 0;
  if($r = $db->query("SELECT COUNT(*) c FROM orders WHERE buying_date >= CURDATE()")){
      $nav_orders_today = (int) $r->fetch_assoc()["c"];
  }

  // ---- Pending invoices ----
  $nav_pending_invoices = [];
  if($r = $db->query("
      SELECT i.status, i.due_date, o.order_number, o.buying_total_amount, c.name AS customer_name
      FROM invoices i
      INNER JOIN orders o ON o.id = i.order_id
      LEFT JOIN customers c ON c.id = o.customer_id
      WHERE i.status IN ('Pending','Partial','Draft')
      ORDER BY i.id DESC
      LIMIT 5
  ")){
      while($row = $r->fetch_assoc()){
          $nav_pending_invoices[] = $row;
      }
  }
  $nav_pending_invoices_count = 0;
  if($r = $db->query("SELECT COUNT(*) c FROM invoices WHERE status IN ('Pending','Partial','Draft')")){
      $nav_pending_invoices_count = (int) $r->fetch_assoc()["c"];
  }

  // ---- New customers ----
  $nav_new_customers = [];
  if($r = $db->query("
      SELECT id, name, full_name, company_name
      FROM customers
      WHERE inactive = 0
      ORDER BY id DESC
      LIMIT 5
  ")){
      while($row = $r->fetch_assoc()){
          $nav_new_customers[] = $row;
      }
  }
  $nav_new_customers_count = count($nav_new_customers);

?>
<!DOCTYPE html>
<html lang="en">
  <head><meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
<link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="generator" content="NS Sports International ERP">
    <meta name="description" content="NS Sports International — Admin Dashboard for inventory, orders, purchase and sales management.">
    <title>Dashboard | NS Sports International</title>
    <meta property="og:type" content="website">
    <meta property="og:title" content="Dashboard | NS Sports International">
    <meta property="og:description" content="NS Sports International — Admin Dashboard for inventory, orders, purchase and sales management.">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Dashboard | NS Sports International">
    <meta name="twitter:description" content="NS Sports International — Admin Dashboard for inventory, orders, purchase and sales management.">
    <meta name="theme-color" content="#123C69">
    <link href="<?php echo $base_url?>/assets/css/font-face.css" rel="stylesheet" media="all" fetchpriority="high">
    <link rel="preconnect" href="https://rsms.me/">
    <link rel="stylesheet" href="../../inter/inter.css" fetchpriority="high">
    <link href="<?php echo $base_url?>/assets/vendor/fontawesome-7.2.0/css/all.min.css" rel="stylesheet" media="all">
    <link href="<?php echo $base_url?>/assets/vendor/bootstrap-5.3.8.min.css" rel="stylesheet" media="all">
    <link href="<?php echo $base_url?>/assets/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?php echo $base_url?>/assets/css/theme.css" rel="stylesheet" media="all">
    <link href="<?php echo $base_url?>/assets/css/theme-2026.css" rel="stylesheet" media="all">
    <link href="<?php echo $base_url?>/assets/css/theme-nsports.css" rel="stylesheet" media="all">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
      /* ---------------------------------------------------------------
         Manifest / export theme override
         Matches the cargo-manifest identity used on the dashboard:
         navy + teal + amber, condensed stencil headings, mono data.
         Layered on top of theme-nsports.css — no markup was changed.
      --------------------------------------------------------------- */
      :root{
        --ns-ink:       #101826;
        --ns-canvas:    #EEF1ED;
        --ns-navy:      #123C69;
        --ns-navy-dark: #0C2A49;
        --ns-teal:      #0E7C7B;
        --ns-amber:     #C98A1F;
        --ns-red:       #B23A2E;
        --ns-line:      #D8DCD5;
        --font-display: 'Oswald', sans-serif;
        --font-mono:    'IBM Plex Mono', monospace;
      }

      body.theme-2026{ background: var(--ns-canvas); }
      *{ scrollbar-color: rgba(255,255,255,.25) transparent; }

      /* Sidebar */
      .menu-sidebar{ background: var(--ns-navy-dark); border-right: 1px solid var(--ns-navy); }
      .menu-sidebar .logo{
        border-bottom: 1px dashed rgba(255,255,255,.15);
        padding: 18px 20px;
      }
      .menu-sidebar .logo-mark{
        display:inline-flex; align-items:center; justify-content:center;
        width:30px; height:30px; border-radius:2px; background: var(--ns-amber);
        color:#101826; font-family: var(--font-display); font-weight:700; font-size:13px;
        margin-right:10px; transition: transform .18s ease;
      }
      .logo-link:hover .logo-mark{ transform: rotate(-4deg) scale(1.05); }
      .menu-sidebar .logo-text{
        font-family: var(--font-display); font-weight:600; letter-spacing:.5px;
        text-transform:uppercase; color:#fff; font-size:14px;
      }
      .sidebar-close{ color: rgba(255,255,255,.6); transition: color .15s ease, transform .15s ease; }
      .sidebar-close:hover{ color:#fff; transform: rotate(90deg); }

      .navbar-sidebar .navbar__list{ padding: 14px 10px; }
      .navbar-sidebar .navbar__list > li{ margin-bottom: 3px; }
      .navbar-sidebar .navbar__list > li > a{
        color: rgba(255,255,255,.72); font-size:13.5px; font-weight:500;
        padding: 10px 14px; border-radius:3px; border-left: 3px solid transparent;
        display:flex; align-items:center;
        transition: background .16s ease, color .12s ease, padding-left .16s ease, border-color .16s ease;
      }
      .navbar-sidebar .navbar__list > li > a i{
        color: var(--ns-teal); width:20px; margin-right:2px;
        transition: color .16s ease, transform .16s ease;
      }
      .navbar-sidebar .navbar__list > li.active > a,
      .navbar-sidebar .navbar__list > li > a:hover{
        color:#fff; background: rgba(255,255,255,.07); padding-left:18px;
      }
      .navbar-sidebar .navbar__list > li > a:hover i{ color: var(--ns-amber); transform: translateX(1px); }
      .navbar-sidebar .navbar__list > li.active > a{ border-left-color: var(--ns-amber); background: rgba(255,255,255,.09); }
      .navbar-sidebar .navbar__list > li.active > a i{ color: var(--ns-amber); }

      .navbar__sub-list{ padding: 4px 0 8px 14px; }
      .navbar__sub-list li a{
        color: rgba(255,255,255,.55); font-size:12.5px; padding: 7px 14px;
        display:block; border-radius:3px; position:relative;
        transition: color .15s ease, background .15s ease, padding-left .15s ease;
      }
      .navbar__sub-list li a::before{
        content:"·"; margin-right:6px; color: var(--ns-teal); font-weight:700;
      }
      .navbar__sub-list li a:hover{
        color:#fff; background: rgba(255,255,255,.05); padding-left:18px;
      }

      /* Desktop header */
      .header-desktop{ background:#fff; border-bottom: 1px solid var(--ns-line); }
      .header-wrap{ padding: 6px 0; }
      .form-header{
        background: var(--ns-canvas); border:1px solid var(--ns-line); border-radius:3px;
        transition: border-color .16s ease, background .16s ease;
      }
      .form-header:focus-within{ border-color: var(--ns-teal); background:#fff; }
      .form-header__icon{ color:#8a94a3; }
      .form-header__hint{
        font-family: var(--font-mono); font-size:10.5px; color:#667085;
        border:1px solid var(--ns-line); background:#fff;
      }
      .sidebar-toggle{ color: var(--ns-ink); transition: background .15s ease; border-radius:3px; }
      .sidebar-toggle:hover{ background: var(--ns-canvas); }

      /* Notification / message dropdowns */
      .noti__item{ position:relative; transition: background .15s ease; border-radius:3px; }
      .noti__item i{ color: var(--ns-navy); transition: color .15s ease, transform .15s ease; }
      .noti__item:hover i{ color: var(--ns-teal); transform: translateY(-1px); }
      .noti__item .quantity{
        background: var(--ns-amber); color:#101826; font-family: var(--font-mono);
        font-weight:600; transition: transform .15s ease;
      }
      .noti__item:hover .quantity{ transform: scale(1.12); }
      .mess__title p, .email__title p, .notifi__title p{
        font-family: var(--font-display); text-transform:uppercase; letter-spacing:.4px;
        font-size:13px; color: var(--ns-ink); padding-bottom:4px; border-bottom: 1px dashed var(--ns-line);
      }
      .mess-dropdown, .email-dropdown, .notifi-dropdown, .account-dropdown{
        border:1px solid var(--ns-line); border-radius:4px; box-shadow:0 10px 28px rgba(16,24,38,.1);
      }
      .mess__item, .email__item, .notifi__item{
        padding: 10px 4px; border-radius:3px; transition: background .14s ease;
      }
      .mess__item:hover, .email__item:hover, .notifi__item:hover{ background: var(--ns-canvas); }
      .mess__item .time, .mess__item p, .email__item span, .notifi__item .date{
        font-family: var(--font-mono); font-size:11px;
      }
      .bg-c1{ background: var(--ns-navy) !important; }
      .bg-c2{ background: var(--ns-teal) !important; }
      .bg-c3{ background: var(--ns-amber) !important; }
      .mess__footer, .email__footer, .notifi__footer{ border-top: 1px dashed var(--ns-line); padding-top:8px; }
      .mess__footer a, .email__footer a, .notifi__footer a{
        color: var(--ns-navy); font-weight:600; font-size:12.5px;
        transition: color .14s ease;
      }
      .mess__footer a:hover, .email__footer a:hover, .notifi__footer a:hover{ color: var(--ns-teal); }

      /* Account menu */
      .account-item{ border-radius:4px; padding:4px 8px; transition: background .15s ease; }
      .account-item:hover{ background: var(--ns-canvas); }
      .account-item .image img{
        border-radius:50%; border:2px solid transparent; transition: border-color .15s ease;
      }
      .account-item:hover .image img{ border-color: var(--ns-amber); }
      .account-item .content a{ font-weight:600; color: var(--ns-ink); font-size:13.5px; }
      .account-dropdown__item{ border-radius:3px; transition: background .14s ease, padding-left .14s ease; }
      .account-dropdown__item a{ color: var(--ns-ink); font-size:13px; display:flex; align-items:center; gap:8px; padding:8px 6px; }
      .account-dropdown__item a i{ color: var(--ns-teal); width:16px; transition: color .14s ease; }
      .account-dropdown__item:hover{ background: var(--ns-canvas); }
      .account-dropdown__item:hover a i{ color: var(--ns-amber); }
      .account-dropdown__footer{ border-top: 1px dashed var(--ns-line); padding-top:8px; }
      .account-dropdown__footer a{ color: var(--ns-red); font-weight:600; transition: opacity .14s ease; }
      .account-dropdown__footer a:hover{ opacity:.75; }
      .info{ padding-bottom:10px; border-bottom: 1px dashed var(--ns-line); margin-bottom:6px; }
      .info .name a{ font-family: var(--font-display); font-size:14px; color: var(--ns-ink); }
      .info .email{ font-family: var(--font-mono); font-size:11px; color:#667085; }
    </style>
  </head>
  <body class="theme-2026"><a class="visually-hidden-focusable skip-link" href="#main-content">Skip to main content</a>
    <div class="page-wrapper">
      <header class="header-mobile d-block d-lg-none">
        <div class="header-mobile__bar">
          <div class="container-fluid">
            <div class="header-mobile-inner"><a class="logo" href="index-1.html"><img src="<?php echo $base_url?>/assets/images/icon/logo.png" alt="CoolAdmin" fetchpriority="high" decoding="sync"></a>
              <button class="hamburger hamburger--slider" type="button" aria-label="Toggle navigation"><span class="hamburger-box"><span class="hamburger-inner"></span></span></button>
            </div>
          </div>
        </div>
        <nav class="navbar-mobile">
          <div class="container-fluid">
            <ul class="navbar-mobile__list list-unstyled">
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-tachometer-alt"></i>Dashboard</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="index-1.html">Dashboard 1</a></li>
                  <li><a href="index2.html">Dashboard 2</a></li>
                  <li><a href="index3.html">Dashboard 3</a></li>
                  <li><a href="index4.html">Dashboard 4</a></li>
                </ul>
              </li>
              <li><a href="chart.html"><i class="fa-solid fa-chart-bar"></i>Charts</a></li>
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-table"></i>Tables</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="table.html">Tables</a></li>
                  <li><a href="data-table.html">Data table</a></li>
                </ul>
              </li>
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-regular fa-square-check"></i>Forms</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="form.html">Forms</a></li>
                  <li><a href="wizard.html">Setup wizard</a></li>
                </ul>
              </li>
              <li><a href="calendar.html"><i class="fa-solid fa-calendar-alt"></i>Calendar</a></li>
              <li><a href="map.html"><i class="fa-solid fa-map-marker-alt"></i>Maps</a></li>
              <li><a href="inbox.html"><i class="fa-solid fa-inbox"></i>Inbox</a></li>
              <li><a href="kanban.html"><i class="fa-solid fa-columns"></i>Kanban</a></li>
              <li><a href="notifications.html"><i class="fa-regular fa-bell"></i>Notifications</a></li>
              <li><a href="docs.html"><i class="fa-regular fa-file-lines"></i>Documentation</a></li>
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-user-gear"></i>Account</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="profile.html">Profile &amp; settings</a></li>
                  <li><a href="pricing.html">Pricing</a></li>
                  <li><a href="invoice.html">Invoice</a></li>
                </ul>
              </li>
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-copy"></i>Pages</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="login.html">Login</a></li>
                  <li><a href="register.html">Register</a></li>
                  <li><a href="forget-pass.html">Forgot password</a></li>
                  <li><a href="404.html">404 not found</a></li>
                  <li><a href="500.html">500 server error</a></li>
                  <li><a href="maintenance.html">Maintenance</a></li>
                </ul>
              </li>
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-desktop"></i>UI Elements</a>
                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                  <li><a href="button.html">Buttons</a></li>
                  <li><a href="badge.html">Badges</a></li>
                  <li><a href="tab.html">Tabs</a></li>
                  <li><a href="card.html">Cards</a></li>
                  <li><a href="alert.html">Alerts</a></li>
                  <li><a href="progress-bar.html">Progress bars</a></li>
                  <li><a href="modal.html">Modals</a></li>
                  <li><a href="switch.html">Switches</a></li>
                  <li><a href="grid.html">Grid system</a></li>
                  <li><a href="fontawesome.html">Font Awesome</a></li>
                  <li><a href="typo.html">Typography</a></li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <aside class="menu-sidebar" id="main-sidebar">
        <div class="logo"><a class="logo-link" href="<?php echo $base_url?>/home" aria-label="NS Sports International home"><span class="logo-mark" aria-hidden="true">NS</span><span class="logo-text">NS SPORTS INTL</span></a>
          <button class="sidebar-close js-sidebar-toggle" type="button" aria-label="Close navigation"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div class="menu-sidebar__content js-scrollbar1">
          <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">

              <!-- Dashboard -->
              <li class="active"><a href="<?php echo $base_url?>/home"><i class="fa-solid fa-tachometer-alt"></i>Dashboard</a></li>

              <!-- Inventory dropdown -->
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-boxes-stacked"></i>Inventory</a>
                <ul class="list-unstyled navbar__sub-list js-sub-list">
                  <li><a href="<?php echo $base_url?>/category">Category</a></li>
                  <li><a href="<?php echo $base_url?>/product">Product</a></li>
                  <li><a href="<?php echo $base_url?>/ProductsVerient">Product Variant</a></li>
                  <li><a href="<?php echo $base_url?>/garment">Garment</a></li>
                  <li><a href="<?php echo $base_url?>/warehouse">Warehouse</a></li>
                </ul>
              </li>

              <!-- Purchase & Supply dropdown -->
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-truck-fast"></i>Purchase &amp; Supply</a>
                <ul class="list-unstyled navbar__sub-list js-sub-list">
                  <li><a href="<?php echo $base_url?>/purchase">Purchase</a></li>
                  <li><a href="<?php echo $base_url?>/purchase/create">New Purchase</a></li>
                  <li><a href="<?php echo $base_url?>/supplier">Supplier</a></li>
                </ul>
              </li>

              <!-- Sales dropdown -->
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-cart-shopping"></i>Sales</a>
                <ul class="list-unstyled navbar__sub-list js-sub-list">
                  <li><a href="<?php echo $base_url?>/order">Order</a></li>
                  <li><a href="<?php echo $base_url?>/order/create">New Order</a></li>
                  <li><a href="<?php echo $base_url?>/invoice">Invoice</a></li>
                  <li><a href="<?php echo $base_url?>/customer">Customer</a></li>
                </ul>
              </li>

              <!-- Administration dropdown -->
              <li class="has-sub"><a class="js-arrow" href="#"><i class="fa-solid fa-user-gear"></i>Administration</a>
                <ul class="list-unstyled navbar__sub-list js-sub-list">
                  <li><a href="<?php echo $base_url?>/user">Users</a></li>
                  <li><a href="<?php echo $base_url?>/role">Roles</a></li>
                  <li><a href="<?php echo $base_url?>/status">Status</a></li>
                  <li><a href="<?php echo $base_url?>/company">Company</a></li>
                </ul>
              </li>

              <li><a href="<?php echo $base_url?>/logout.php"><i class="fa-solid fa-right-from-bracket"></i>Logout</a></li>
            </ul>
          </nav>
        </div>
      </aside>
      <div class="page-container">
        <header class="header-desktop">
          <div class="section__content section__content--p30">
            <div class="container-fluid">
              <div class="header-wrap">
                <button class="sidebar-toggle js-sidebar-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
                <form class="form-header" role="search" onsubmit="return false"><i class="fa-solid fa-magnifying-glass form-header__icon" aria-hidden="true"></i>
                  <input class="au-input au-input--xl" type="search" name="search" placeholder="Search anything…" aria-label="Search"><kbd class="form-header__hint" aria-hidden="true">⌘K</kbd>
                </form>
                <div class="header-button">
                  <div class="noti-wrap">

                    <!-- Recent Orders (live) -->
                    <div class="noti__item js-item-menu" role="button" tabindex="0" aria-haspopup="true" aria-label="Recent orders"><i class="fa-solid fa-comment-dots"></i><?php if($nav_orders_today > 0): ?><span class="quantity"><?php echo $nav_orders_today; ?></span><?php endif; ?>
                      <div class="mess-dropdown js-dropdown">
                        <div class="mess__title">
                          <p><?php echo $nav_orders_today > 0 ? "$nav_orders_today new order" . ($nav_orders_today > 1 ? "s" : "") . " today" : "Recent orders"; ?></p>
                        </div>
                        <?php if(empty($nav_recent_orders)): ?>
                        <div class="mess__item"><div class="content"><p>No orders yet</p></div></div>
                        <?php else: foreach($nav_recent_orders as $o): ?>
                        <div class="mess__item">
                          <div class="bg-c1 img-cir img-40" style="display:flex;align-items:center;justify-content:center;color:#fff;"><i class="fa-solid fa-cart-shopping"></i></div>
                          <div class="content">
                            <h6><?php echo htmlspecialchars($o["customer_name"] ?: "Walk-in customer"); ?></h6>
                            <p>Order <?php echo htmlspecialchars($o["order_number"]); ?> &middot; ৳<?php echo number_format((float)$o["buying_total_amount"], 2); ?></p>
                            <span class="time"><?php echo ns_nav_time_ago($o["buying_date"]); ?></span>
                          </div>
                        </div>
                        <?php endforeach; endif; ?>
                        <div class="mess__footer"><a href="<?php echo $base_url?>/order">View all orders</a></div>
                      </div>
                    </div>

                    <!-- Pending Invoices (live) -->
                    <div class="noti__item js-item-menu" role="button" tabindex="0" aria-haspopup="true" aria-label="Pending invoices"><i class="fa-solid fa-envelope"></i><?php if($nav_pending_invoices_count > 0): ?><span class="quantity"><?php echo $nav_pending_invoices_count; ?></span><?php endif; ?>
                      <div class="email-dropdown js-dropdown">
                        <div class="email__title">
                          <p><?php echo $nav_pending_invoices_count > 0 ? "$nav_pending_invoices_count pending invoice" . ($nav_pending_invoices_count > 1 ? "s" : "") : "Pending invoices"; ?></p>
                        </div>
                        <?php if(empty($nav_pending_invoices)): ?>
                        <div class="email__item"><div class="content"><p>Nothing pending &mdash; all caught up</p></div></div>
                        <?php else: foreach($nav_pending_invoices as $inv): ?>
                        <div class="email__item">
                          <div class="bg-c3 img-cir img-40" style="display:flex;align-items:center;justify-content:center;color:#fff;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                          <div class="content">
                            <p>Order <?php echo htmlspecialchars($inv["order_number"]); ?> &mdash; ৳<?php echo number_format((float)$inv["buying_total_amount"], 2); ?></p>
                            <span><?php echo htmlspecialchars($inv["customer_name"] ?: "Walk-in customer"); ?>, <?php echo htmlspecialchars($inv["status"]); ?></span>
                          </div>
                        </div>
                        <?php endforeach; endif; ?>
                        <div class="email__footer"><a href="<?php echo $base_url?>/invoice">See all invoices</a></div>
                      </div>
                    </div>

                    <!-- New Customers (live) -->
                    <div class="noti__item js-item-menu" role="button" tabindex="0" aria-haspopup="true" aria-label="New customers"><i class="fa-solid fa-bell"></i><?php if($nav_new_customers_count > 0): ?><span class="quantity"><?php echo $nav_new_customers_count; ?></span><?php endif; ?>
                      <div class="notifi-dropdown js-dropdown">
                        <div class="notifi__title">
                          <p><?php echo $nav_new_customers_count > 0 ? "$nav_new_customers_count recent customer" . ($nav_new_customers_count > 1 ? "s" : "") : "Notifications"; ?></p>
                        </div>
                        <?php if(empty($nav_new_customers)): ?>
                        <div class="notifi__item"><div class="content"><p>No customers yet</p></div></div>
                        <?php else: foreach($nav_new_customers as $c): ?>
                        <div class="notifi__item">
                          <div class="bg-c2 img-cir img-40"><i class="fa-solid fa-user-plus"></i></div>
                          <div class="content">
                            <p><?php echo htmlspecialchars($c["full_name"] ?: $c["name"]); ?> was added</p><span class="date"><?php echo htmlspecialchars($c["company_name"] ?: "Individual customer"); ?></span>
                          </div>
                        </div>
                        <?php endforeach; endif; ?>
                        <div class="notifi__footer"><a href="<?php echo $base_url?>/customer">All customers</a></div>
                      </div>
                    </div>
                  </div>
                  <div class="account-wrap">
                    <div class="account-item clearfix js-item-menu" role="button" tabindex="0" aria-haspopup="true" aria-label="Account menu">
                      <div class="image"><img src="<?php echo htmlspecialchars($nav_user_avatar); ?>" alt="<?php echo htmlspecialchars($nav_user["name"]); ?>" loading="lazy" decoding="async"></div>
                      <div class="content"><a class="js-acc-btn" href="#"><?php echo htmlspecialchars($nav_user["name"]); ?></a></div>
                      <div class="account-dropdown js-dropdown">
                        <div class="info clearfix">
                          <div class="image"><a href="<?php echo $base_url?>/user/edit/<?php echo (int) $uid; ?>"><img src="<?php echo htmlspecialchars($nav_user_avatar); ?>" alt="<?php echo htmlspecialchars($nav_user["name"]); ?>" loading="lazy" decoding="async"></a></div>
                          <div class="content">
                            <h5 class="name"><a href="<?php echo $base_url?>/user/edit/<?php echo (int) $uid; ?>"><?php echo htmlspecialchars($nav_user["name"]); ?></a></h5><span class="email"><?php echo htmlspecialchars($nav_user["email"]); ?></span>
                            <?php if($nav_user["role"]): ?><span class="email" style="display:block;text-transform:capitalize;"><?php echo htmlspecialchars($nav_user["role"]); ?></span><?php endif; ?>
                          </div>
                        </div>
                        <div class="account-dropdown__body">
                          <div class="account-dropdown__item"><a href="<?php echo $base_url?>/user/edit/<?php echo (int) $uid; ?>"><i class="fa-solid fa-user"></i>Account</a></div>
                          <div class="account-dropdown__item"><a href="<?php echo $base_url?>/company"><i class="fa-solid fa-gear"></i>Setting</a></div>
                          <div class="account-dropdown__item"><a href="<?php echo $base_url?>/invoice"><i class="fa-solid fa-sack-dollar"></i>Billing</a></div>
                        </div>
                        <div class="account-dropdown__footer"><a href="<?php echo $base_url?>/logout.php"><i class="fa-solid fa-power-off"></i>Logout</a></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </header>
        <main class="main-content" id="main-content">