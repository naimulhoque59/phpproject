<?php
class HomeController{
    public function __construct(){

    }
    public function index(){
       global $db;

       // ---- KPI: totals ----
       $kpi = [
           "revenue"   => 0,
           "orders"    => 0,
           "customers" => 0,
           "products"  => 0,
       ];

       if($r = $db->query("SELECT COALESCE(SUM(buying_total_amount),0) AS total FROM orders")){
           $kpi["revenue"] = (float)$r->fetch_assoc()["total"];
       }
       if($r = $db->query("SELECT COUNT(*) AS c FROM orders")){
           $kpi["orders"] = (int)$r->fetch_assoc()["c"];
       }
       if($r = $db->query("SELECT COUNT(*) AS c FROM customers WHERE inactive=0")){
           $kpi["customers"] = (int)$r->fetch_assoc()["c"];
       }
       if($r = $db->query("SELECT COUNT(*) AS c FROM products WHERE status='active'")){
           $kpi["products"] = (int)$r->fetch_assoc()["c"];
       }

       // Previous-period comparison (last 30 days vs prior 30 days) for the revenue delta
       $rev_last30 = 0; $rev_prev30 = 0;
       if($r = $db->query("SELECT COALESCE(SUM(buying_total_amount),0) AS total FROM orders WHERE buying_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")){
           $rev_last30 = (float)$r->fetch_assoc()["total"];
       }
       if($r = $db->query("SELECT COALESCE(SUM(buying_total_amount),0) AS total FROM orders WHERE buying_date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) AND buying_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)")){
           $rev_prev30 = (float)$r->fetch_assoc()["total"];
       }
       $revenue_delta = $rev_prev30 > 0 ? round((($rev_last30 - $rev_prev30) / $rev_prev30) * 100, 1) : 0;

       // ---- Revenue trend: last 6 months ----
       $trend_labels = [];
       $trend_values = [];
       $months = [];
       for($i = 5; $i >= 0; $i--){
           $months[] = date("Y-m", strtotime("-$i months"));
       }
       $sql = "SELECT DATE_FORMAT(buying_date,'%Y-%m') ym, COALESCE(SUM(buying_total_amount),0) total
               FROM orders
               WHERE buying_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
               GROUP BY ym";
       $monthly = [];
       if($r = $db->query($sql)){
           while($row = $r->fetch_assoc()){
               $monthly[$row["ym"]] = (float)$row["total"];
           }
       }
       foreach($months as $ym){
           $trend_labels[] = date("M", strtotime($ym."-01"));
           $trend_values[] = isset($monthly[$ym]) ? $monthly[$ym] : 0;
       }

       // ---- Recent orders (activity feed) ----
       $recent_orders = [];
       $sql = "SELECT o.order_number, o.buying_date, o.buying_total_amount, o.status_id,
                      c.name AS customer_name, s.status_key
               FROM orders o
               LEFT JOIN customers c ON c.id = o.customer_id
               LEFT JOIN statuses s ON s.id = o.status_id
               ORDER BY o.id DESC
               LIMIT 5";
       if($r = $db->query($sql)){
           while($row = $r->fetch_assoc()){
               $recent_orders[] = $row;
           }
       }

       // ---- Recent purchases ----
       $recent_purchases = [];
       $sql = "SELECT p.buying_date, p.buying_total_amount, s.name AS vendor_name, st.status_key
               FROM purchase p
               LEFT JOIN suppliers s ON s.id = p.vendor_id
               LEFT JOIN statuses st ON st.id = p.status_id
               ORDER BY p.id DESC
               LIMIT 5";
       if($r = $db->query($sql)){
           while($row = $r->fetch_assoc()){
               $recent_purchases[] = $row;
           }
       }

       // ---- Top products by revenue (order details) ----
       $top_products = [];
       $sql = "SELECT pr.name, pr.product_photo,
                      SUM(od.quantity) AS units,
                      SUM(od.line_total) AS revenue
               FROM orders_details od
               LEFT JOIN products pr ON pr.id = od.product_id
               GROUP BY od.product_id
               ORDER BY revenue DESC
               LIMIT 5";
       if($r = $db->query($sql)){
           while($row = $r->fetch_assoc()){
               $top_products[] = $row;
           }
       }

       // ---- Invoice status snapshot ----
       $invoice_stats = ["Paid"=>0,"Pending"=>0,"Partial"=>0,"Draft"=>0,"Cancelled"=>0];
       if($r = $db->query("SELECT status, COUNT(*) c FROM invoices GROUP BY status")){
           while($row = $r->fetch_assoc()){
               $invoice_stats[$row["status"]] = (int)$row["c"];
           }
       }

       view("dashboard", compact(
           "kpi",
           "revenue_delta",
           "trend_labels",
           "trend_values",
           "recent_orders",
           "recent_purchases",
           "top_products",
           "invoice_stats"
       ));
    }
    public function manager(){
       $this->index();
    }


    public function test(){
      $this->index();
    }

    
}

?>