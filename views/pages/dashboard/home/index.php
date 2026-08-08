<?php
  // Safe fallbacks in case a stat is not passed in
  $kpi              = isset($kpi) ? $kpi : ["revenue"=>0,"orders"=>0,"customers"=>0,"products"=>0];
  $revenue_delta    = isset($revenue_delta) ? $revenue_delta : 0;
  $trend_labels     = isset($trend_labels) ? $trend_labels : [];
  $trend_values     = isset($trend_values) ? $trend_values : [];
  $recent_orders    = isset($recent_orders) ? $recent_orders : [];
  $recent_purchases = isset($recent_purchases) ? $recent_purchases : [];
  $top_products     = isset($top_products) ? $top_products : [];
  $invoice_stats    = isset($invoice_stats) ? $invoice_stats : ["Paid"=>0,"Pending"=>0,"Partial"=>0,"Draft"=>0,"Cancelled"=>0];

  function ns_money($v){ return "৳ " . number_format((float)$v, 2); }
  function ns_time_ago($date){
      if(!$date) return "";
      $diff = time() - strtotime($date);
      if($diff < 60) return "just now";
      if($diff < 3600) return floor($diff/60)." min ago";
      if($diff < 86400) return floor($diff/3600)." hr ago";
      if($diff < 172800) return "Yesterday";
      return floor($diff/86400)." days ago";
  }
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

<style>
  :root{
    --ns-ink:        #101826;
    --ns-canvas:     #EEF1ED;
    --ns-panel:      #FFFFFF;
    --ns-navy:       #123C69;
    --ns-navy-dark:  #0C2A49;
    --ns-teal:       #0E7C7B;
    --ns-amber:      #C98A1F;
    --ns-red:        #B23A2E;
    --ns-line:       #D8DCD5;
    --ns-muted:      #667085;
    --font-display:  'Oswald', sans-serif;
    --font-body:     'IBM Plex Sans', sans-serif;
    --font-mono:     'IBM Plex Mono', monospace;
  }

  .ns-dash{ background: var(--ns-canvas); font-family: var(--font-body); color: var(--ns-ink); }
  .ns-dash *{ box-sizing: border-box; }

  /* ---------- Header ---------- */
  .ns-dash .page-header{
    display:flex; align-items:flex-end; justify-content:space-between;
    flex-wrap:wrap; gap:16px;
    padding-bottom:18px; margin-bottom:22px;
    border-bottom:2px solid var(--ns-ink);
  }
  .ns-dash .page-header h1{
    font-family:var(--font-display); font-weight:700; letter-spacing:.5px;
    text-transform:uppercase; font-size:28px; color:var(--ns-ink); margin:0;
  }
  .ns-dash .page-header .subtitle{
    font-family:var(--font-mono); font-size:12.5px; color:var(--ns-muted);
    margin:4px 0 0; letter-spacing:.2px;
  }
  .ns-dash .page-header__actions{ display:flex; gap:10px; }
  .ns-dash .m-btn{
    display:inline-flex; align-items:center; gap:8px; height:38px; padding:0 16px;
    font-family:var(--font-body); font-weight:600; font-size:13px;
    border-radius:2px; border:1px solid var(--ns-ink); text-decoration:none;
    cursor:pointer; transition:transform .12s ease, background .12s ease;
  }
  .ns-dash .m-btn--ghost{ background:transparent; color:var(--ns-ink); }
  .ns-dash .m-btn--ghost:hover{ background:var(--ns-ink); color:#fff; }
  .ns-dash .m-btn--primary{ background:var(--ns-navy); color:#fff; border-color:var(--ns-navy); }
  .ns-dash .m-btn--primary:hover{ background:var(--ns-navy-dark); transform:translateY(-1px); }

  /* ---------- Manifest kicker (signature label device) ---------- */
  .ns-tag{
    display:inline-block; font-family:var(--font-mono); font-size:10.5px;
    letter-spacing:1px; text-transform:uppercase; color:var(--ns-teal);
    border:1px dashed var(--ns-teal); padding:2px 7px; border-radius:2px;
    margin-bottom:8px; background:rgba(14,124,123,.06);
  }

  /* ---------- KPI manifest cards ---------- */
  .row-tight{ display:flex; flex-wrap:wrap; margin:0 -8px; }
  .row-tight > [class*="col-"]{ padding:0 8px; margin-bottom:16px; }
  .col-sm-6{ flex:0 0 50%; max-width:50%; }
  .col-lg-3{ flex:0 0 25%; max-width:25%; }
  .col-lg-4{ flex:0 0 33.3333%; max-width:33.3333%; }
  .col-lg-6{ flex:0 0 50%; max-width:50%; }
  .col-lg-8{ flex:0 0 66.6666%; max-width:66.6666%; }
  .col-lg-12{ flex:0 0 100%; max-width:100%; }
  .col-6{ flex:0 0 50%; max-width:50%; }
  .col-md-2{ flex:0 0 16.6666%; max-width:16.6666%; }
  @media (max-width: 992px){
    .col-lg-3,.col-lg-4,.col-lg-6,.col-lg-8{ flex:0 0 100%; max-width:100%; }
    .col-md-2{ flex:0 0 33.3333%; max-width:33.3333%; }
  }
  @media (max-width: 576px){
    .col-sm-6{ flex:0 0 100%; max-width:100%; }
  }

  .stat-card{
    position:relative; background:var(--ns-panel);
    border:1px solid var(--ns-line); border-left:3px solid var(--ns-navy);
    border-radius:2px; padding:16px 18px 14px; height:100%;
  }
  .stat-card__head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:6px; }
  .stat-card__label{
    font-family:var(--font-mono); font-size:11px; letter-spacing:.8px;
    text-transform:uppercase; color:var(--ns-muted); margin:0;
  }
  .stat-card__icon{
    width:30px; height:30px; border-radius:2px; display:flex; align-items:center;
    justify-content:center; font-size:13px; color:#fff; flex-shrink:0;
  }
  .stat-card__icon--c1{ background:var(--ns-navy); }
  .stat-card__icon--c2{ background:var(--ns-teal); }
  .stat-card__icon--c3{ background:var(--ns-amber); }
  .stat-card__icon--c4{ background:var(--ns-ink); }
  .stat-card__value{
    font-family:var(--font-display); font-weight:600; font-size:26px;
    color:var(--ns-ink); margin:2px 0 6px;
  }
  .stat-card__delta{
    display:flex; align-items:center; gap:6px; font-size:12px; font-weight:600;
    margin:0 0 10px; font-family:var(--font-body);
  }
  .stat-card__delta--up{ color:var(--ns-teal); }
  .stat-card__delta--down{ color:var(--ns-red); }
  .stat-card__delta-period{ font-weight:400; color:var(--ns-muted); }
  .stat-card__sparkline{ height:36px; opacity:.85; }
  .stat-card__sparkline canvas{ width:100%!important; height:100%!important; }

  /* corner stamp accent, referencing export/customs stamps */
  .stat-card::after{
    content:"";
    position:absolute; top:10px; right:10px; width:8px; height:8px;
    border-radius:50%; background:var(--ns-line);
  }

  /* ---------- Cards / sections ---------- */
  .m-card{
    background:var(--ns-panel); border:1px solid var(--ns-line);
    border-radius:2px; padding:20px 22px; height:100%;
  }
  .m-card__header{ display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:14px; }
  .m-card__title{
    font-family:var(--font-display); font-weight:600; font-size:17px;
    text-transform:uppercase; letter-spacing:.4px; color:var(--ns-ink); margin:0 0 2px;
  }
  .m-card__subtitle{ font-size:12.5px; color:var(--ns-muted); margin:0; }

  /* ---------- Activity / task lists ---------- */
  .activity-list, .task-list{ list-style:none; margin:0; padding:0; }
  .activity-item{
    display:flex; gap:12px; align-items:flex-start; padding:11px 0;
    border-top:1px dashed var(--ns-line);
  }
  .activity-item:first-child{ border-top:none; padding-top:0; }
  .activity-item__avatar{
    background:var(--ns-canvas)!important; color:var(--ns-navy)!important;
    border:1px solid var(--ns-line); font-size:13px;
  }
  .activity-item__text{ font-size:13.5px; margin:0; line-height:1.45; }
  .activity-item__text b{ color:var(--ns-ink); }
  .activity-item__time{
    font-family:var(--font-mono); font-size:11px; color:var(--ns-muted);
    text-transform:uppercase; letter-spacing:.3px;
  }

  .task-item{ padding:11px 0; border-top:1px dashed var(--ns-line); }
  .task-item:first-child{ border-top:none; padding-top:0; }
  .task-item__title{ font-size:13.5px; font-weight:600; color:var(--ns-ink); display:block; margin-bottom:5px; }
  .task-item__meta{ display:flex; align-items:center; gap:10px; font-size:12px; color:var(--ns-muted); }

  .priority-chip{
    font-family:var(--font-mono); font-size:10.5px; text-transform:uppercase;
    letter-spacing:.5px; padding:2px 8px; border-radius:2px;
    border:1px solid var(--ns-amber); color:var(--ns-amber); background:rgba(201,138,31,.08);
  }

  /* ---------- Table ---------- */
  .m-table{ width:100%; border-collapse:collapse; }
  .m-table thead th{
    font-family:var(--font-mono); font-size:10.5px; text-transform:uppercase;
    letter-spacing:.6px; color:var(--ns-muted); text-align:left;
    padding:0 0 8px; border-bottom:2px solid var(--ns-ink);
  }
  .m-table thead th.num, .m-table td.num{ text-align:right; }
  .m-table td{ padding:10px 0; border-bottom:1px dashed var(--ns-line); font-size:13.5px; }
  .m-table tr:last-child td{ border-bottom:none; }
  .row-product{ display:flex; align-items:center; gap:10px; }
  .row-product__icon{
    width:26px; height:26px; border-radius:2px; background:var(--ns-canvas);
    border:1px solid var(--ns-line); display:flex; align-items:center; justify-content:center;
    font-size:11px; color:var(--ns-navy); flex-shrink:0;
  }

  /* ---------- Invoice status stamps ---------- */
  .invoice-stamp{
    border-radius:2px; padding:14px 10px; text-align:center;
    border:1px dashed currentColor; background:var(--ns-panel);
  }
  .invoice-stamp__count{ font-family:var(--font-display); font-size:24px; font-weight:600; }
  .invoice-stamp__label{
    font-family:var(--font-mono); font-size:10.5px; letter-spacing:.6px;
    text-transform:uppercase; color:var(--ns-muted); margin-top:3px;
  }
</style>

<div class="ns-dash section__content section__content--p30">
            <div class="container-fluid">
                        <!-- Page header -->
                        <div class="page-header">
                            <div>
                                <span class="ns-tag">MANIFEST · TODAY</span>
                                <h1>Dashboard</h1>
                                <p class="subtitle">NS SPORTS INTERNATIONAL — live snapshot of orders, stock &amp; invoices</p>
                            </div>
                            <div class="page-header__actions">
                                <button type="button" class="m-btn m-btn--ghost" id="dash-refresh-btn" aria-label="Refresh dashboard data" onclick="location.reload()">
                                    <i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i>
                                    Refresh
                                </button>
                                <a href="<?php echo $base_url?>/order/create" class="m-btn m-btn--primary">
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                    New order
                                </a>
                            </div>
                        </div>

                        <!-- KPI strip -->
                        <div class="row row-tight">
                            <div class="col-sm-6 col-lg-3">
                                <article class="stat-card">
                                    <div class="stat-card__head">
                                        <p class="stat-card__label">Total Sales</p>
                                        <span class="stat-card__icon stat-card__icon--c1"><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i></span>
                                    </div>
                                    <p class="stat-card__value"><?php echo ns_money($kpi["revenue"]); ?></p>
                                    <p class="stat-card__delta <?php echo $revenue_delta >= 0 ? 'stat-card__delta--up' : 'stat-card__delta--down'; ?>">
                                        <i class="fa-solid fa-arrow-<?php echo $revenue_delta >= 0 ? 'up' : 'down'; ?>" aria-hidden="true"></i>
                                        <?php echo abs($revenue_delta); ?>%
                                        <span class="stat-card__delta-period">vs previous 30d</span>
                                    </p>
                                    <div class="stat-card__sparkline">
                                        <canvas id="kpi-revenue"></canvas>
                                    </div>
                                </article>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <article class="stat-card">
                                    <div class="stat-card__head">
                                        <p class="stat-card__label">Orders</p>
                                        <span class="stat-card__icon stat-card__icon--c2"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i></span>
                                    </div>
                                    <p class="stat-card__value"><?php echo number_format($kpi["orders"]); ?></p>
                                    <p class="stat-card__delta stat-card__delta--up">
                                        <i class="fa-solid fa-boxes-packing" aria-hidden="true"></i>
                                        <span class="stat-card__delta-period">all-time orders placed</span>
                                    </p>
                                    <div class="stat-card__sparkline">
                                        <canvas id="kpi-orders"></canvas>
                                    </div>
                                </article>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <article class="stat-card">
                                    <div class="stat-card__head">
                                        <p class="stat-card__label">Active Customers</p>
                                        <span class="stat-card__icon stat-card__icon--c3"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                                    </div>
                                    <p class="stat-card__value"><?php echo number_format($kpi["customers"]); ?></p>
                                    <p class="stat-card__delta stat-card__delta--up">
                                        <i class="fa-solid fa-handshake" aria-hidden="true"></i>
                                        <span class="stat-card__delta-period">buyers on record</span>
                                    </p>
                                    <div class="stat-card__sparkline">
                                        <canvas id="kpi-users"></canvas>
                                    </div>
                                </article>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <article class="stat-card">
                                    <div class="stat-card__head">
                                        <p class="stat-card__label">Active Products</p>
                                        <span class="stat-card__icon stat-card__icon--c4"><i class="fa-solid fa-shirt" aria-hidden="true"></i></span>
                                    </div>
                                    <p class="stat-card__value"><?php echo number_format($kpi["products"]); ?></p>
                                    <p class="stat-card__delta stat-card__delta--up">
                                        <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                                        <span class="stat-card__delta-period">in current catalog</span>
                                    </p>
                                    <div class="stat-card__sparkline">
                                        <canvas id="kpi-conversion"></canvas>
                                    </div>
                                </article>
                            </div>
                        </div>

                        <!-- Primary chart + activity feed -->
                        <div class="row row-tight" style="margin-top: 16px;">
                            <div class="col-lg-8">
                                <section class="m-card" aria-labelledby="rev-trend-title">
                                    <header class="m-card__header">
                                        <div>
                                            <span class="ns-tag">TREND · 6MO</span>
                                            <h2 class="m-card__title" id="rev-trend-title">Sales trend</h2>
                                            <p class="m-card__subtitle">Order value by month, last 6 months.</p>
                                        </div>
                                    </header>
                                    <div style="height: 280px; position: relative;">
                                        <canvas id="ns-primary-chart"></canvas>
                                    </div>
                                </section>
                            </div>
                            <div class="col-lg-4">
                                <section class="m-card" aria-labelledby="activity-title">
                                    <header class="m-card__header">
                                        <div>
                                            <h2 class="m-card__title" id="activity-title">Recent orders</h2>
                                            <p class="m-card__subtitle">Latest orders placed by customers.</p>
                                        </div>
                                        <a href="<?php echo $base_url?>/order" class="m-btn m-btn--ghost" style="height:30px; padding:0 10px; font-size:12.5px;">View all</a>
                                    </header>
                                    <ul class="activity-list">
                                        <?php if(empty($recent_orders)): ?>
                                        <li class="activity-item">
                                            <div class="activity-item__body">
                                                <p class="activity-item__text">No orders yet.</p>
                                            </div>
                                        </li>
                                        <?php else: foreach($recent_orders as $o): ?>
                                        <li class="activity-item">
                                            <span class="activity-item__avatar" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;font-weight:700;"><i class="fa-solid fa-file-invoice"></i></span>
                                            <div class="activity-item__body">
                                                <p class="activity-item__text"><b><?php echo htmlspecialchars($o["customer_name"] ?: "Unknown customer"); ?></b> placed order <b>#<?php echo htmlspecialchars($o["order_number"]); ?></b> — <?php echo ns_money($o["buying_total_amount"]); ?></p>
                                                <span class="activity-item__time"><?php echo htmlspecialchars($o["status_key"] ?: "Pending"); ?> · <?php echo date("M j, Y", strtotime($o["buying_date"])); ?></span>
                                            </div>
                                        </li>
                                        <?php endforeach; endif; ?>
                                    </ul>
                                </section>
                            </div>
                        </div>

                        <!-- Recent purchases + top products -->
                        <div class="row row-tight" style="margin-top: 16px;">
                            <div class="col-lg-6">
                                <section class="m-card" aria-labelledby="purchases-title">
                                    <header class="m-card__header">
                                        <div>
                                            <h2 class="m-card__title" id="purchases-title">Recent purchases</h2>
                                            <p class="m-card__subtitle">Latest stock purchased from suppliers.</p>
                                        </div>
                                        <a href="<?php echo $base_url?>/purchase" class="m-btn m-btn--ghost" style="height:30px; padding:0 10px; font-size:12.5px;">
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i> All purchases
                                        </a>
                                    </header>
                                    <ul class="task-list">
                                        <?php if(empty($recent_purchases)): ?>
                                        <li class="task-item"><label class="task-item__title">No purchases yet.</label></li>
                                        <?php else: foreach($recent_purchases as $p): ?>
                                        <li class="task-item">
                                            <label class="task-item__title"><?php echo htmlspecialchars($p["vendor_name"] ?: "Unknown vendor"); ?> — <?php echo ns_money($p["buying_total_amount"]); ?></label>
                                            <div class="task-item__meta">
                                                <span class="priority-chip"><?php echo htmlspecialchars($p["status_key"] ?: "Pending"); ?></span>
                                                <span><?php echo date("M j, Y", strtotime($p["buying_date"])); ?></span>
                                            </div>
                                        </li>
                                        <?php endforeach; endif; ?>
                                    </ul>
                                </section>
                            </div>
                            <div class="col-lg-6">
                                <section class="m-card" aria-labelledby="top-products-title">
                                    <header class="m-card__header">
                                        <div>
                                            <h2 class="m-card__title" id="top-products-title">Top products</h2>
                                            <p class="m-card__subtitle">Best sellers by order revenue.</p>
                                        </div>
                                        <a href="<?php echo $base_url?>/product" class="m-btn m-btn--ghost" style="height:30px; padding:0 10px; font-size:12.5px;">All products</a>
                                    </header>
                                    <table class="m-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Product</th>
                                                <th scope="col" class="num">Units</th>
                                                <th scope="col" class="num">Revenue</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if(empty($top_products)): ?>
                                            <tr><td colspan="3">No sales data yet.</td></tr>
                                            <?php else: foreach($top_products as $tp): ?>
                                            <tr>
                                                <td>
                                                    <span class="row-product">
                                                        <span class="row-product__icon"><i class="fa-solid fa-shirt" aria-hidden="true"></i></span>
                                                        <?php echo htmlspecialchars($tp["name"] ?: "Unnamed product"); ?>
                                                    </span>
                                                </td>
                                                <td class="num"><?php echo number_format((float)$tp["units"]); ?></td>
                                                <td class="num"><?php echo ns_money($tp["revenue"]); ?></td>
                                            </tr>
                                            <?php endforeach; endif; ?>
                                        </tbody>
                                    </table>
                                </section>
                            </div>
                        </div>

                        <!-- Invoice status snapshot -->
                        <div class="row row-tight" style="margin-top: 16px;">
                            <div class="col-lg-12">
                                <section class="m-card" aria-labelledby="invoice-status-title">
                                    <header class="m-card__header">
                                        <div>
                                            <span class="ns-tag">STATUS · ALL TIME</span>
                                            <h2 class="m-card__title" id="invoice-status-title">Invoice status</h2>
                                            <p class="m-card__subtitle">Current breakdown of all invoices.</p>
                                        </div>
                                        <a href="<?php echo $base_url?>/invoice" class="m-btn m-btn--ghost" style="height:30px; padding:0 10px; font-size:12.5px;">All invoices</a>
                                    </header>
                                    <div class="row row-tight" style="padding: 0 4px 4px;">
                                        <?php
                                          $badge_colors = [
                                            "Paid"      => "#0E7C7B",
                                            "Pending"   => "#C98A1F",
                                            "Partial"   => "#123C69",
                                            "Draft"     => "#667085",
                                            "Cancelled" => "#B23A2E",
                                          ];
                                          foreach($invoice_stats as $label => $count):
                                            $fg = isset($badge_colors[$label]) ? $badge_colors[$label] : "#667085";
                                        ?>
                                        <div class="col-6 col-md-2" style="margin-top:12px;">
                                            <div class="invoice-stamp" style="color:<?php echo $fg; ?>;">
                                                <div class="invoice-stamp__count" style="color:<?php echo $fg; ?>;"><?php echo (int)$count; ?></div>
                                                <div class="invoice-stamp__label"><?php echo htmlspecialchars($label); ?></div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </section>
                            </div>
                        </div>

            </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var el = document.getElementById('ns-primary-chart');
  if (!el || typeof Chart === 'undefined') return;

  var ctx = el.getContext('2d');
  var fill = ctx.createLinearGradient(0, 0, 0, 280);
  fill.addColorStop(0, 'rgba(18, 60, 105, 0.22)');
  fill.addColorStop(1, 'rgba(18, 60, 105, 0)');

  new Chart(el, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($trend_labels); ?>,
      datasets: [{
        label: 'Sales',
        data: <?php echo json_encode($trend_values); ?>,
        borderColor: '#123C69',
        backgroundColor: fill,
        borderWidth: 2,
        fill: true,
        tension: 0.3,
        pointRadius: 3,
        pointBackgroundColor: '#123C69',
        pointHoverRadius: 5,
      }]
    },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      interaction: { intersect: false, mode: 'index' },
      plugins: { legend: { display: false } },
      scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(16,24,38,0.06)' }, ticks: { font: { family: 'IBM Plex Mono', size: 10.5 } } },
        x: { grid: { display: false }, ticks: { font: { family: 'IBM Plex Mono', size: 10.5 } } }
      }
    }
  });

  // small sparkline helper for the KPI cards
  function sparkline(id, color, seedShift){
    var c = document.getElementById(id);
    if(!c) return;
    var data = (window.__ns_trend_values || []).map(function(v, i){ return Math.max(0, v * (0.6 + 0.1*((i+seedShift)%4))); });
    if(data.length < 2) return;
    new Chart(c, {
      type:'line',
      data:{ labels: data.map(function(_,i){return i;}), datasets:[{ data: data, borderColor: color, borderWidth: 1.5, pointRadius: 0, fill:false, tension:.35 }]},
      options:{ maintainAspectRatio:false, responsive:true, plugins:{legend:{display:false}}, scales:{x:{display:false},y:{display:false}} }
    });
  }
  window.__ns_trend_values = <?php echo json_encode($trend_values); ?>;
  sparkline('kpi-revenue', '#123C69', 0);
  sparkline('kpi-orders', '#0E7C7B', 1);
  sparkline('kpi-users', '#C98A1F', 2);
  sparkline('kpi-conversion', '#101826', 3);
});
</script>