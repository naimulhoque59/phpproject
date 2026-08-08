<?php

class OrderController
{

    function index()
    {
        $data = Order::all();

        view("", compact("data"));
    }

    function create()
    {
        global $db;

        $result = $db->query("SELECT MAX(id) AS last_id FROM orders");
        $row = $result->fetch_assoc();

        $nextId = $row["last_id"] + 1;

        $order_number = "ORD-" . str_pad($nextId, 6, "0", STR_PAD_LEFT);
        $customers = Customer::all();
        $statuses = Status::all();

        $products = Product::all();
        $variants = ProductsVerient::all();

        view("", compact(
            "customers",
            "statuses",
            "products",
            "variants",
            "order_number"
        ));
    }

    function save()
    {
        if (isset($_POST["btn_submit"])) {

            $order = new Order();

            global $db;

            $result = $db->query("SELECT MAX(id) AS last_id FROM orders");
            $row = $result->fetch_assoc();

            $nextId = $row["last_id"] + 1;

            $order->order_number = "ORD-" . str_pad($nextId, 6, "0", STR_PAD_LEFT);
            $order->customer_id = $_POST["customer_id"];
            $order->buying_date = $_POST["buying_date"];
            $order->delivery_date = $_POST["delivery_date"];
            $order->delivery_address = $_POST["delivery_address"];
            $order->status_id = $_POST["status_id"];
            $order->incoterms = $_POST["incoterms"];
            $order->discount = $_POST["discount"];
            $order->vat = $_POST["vat"];
            $order->buying_total_amount = $_POST["buying_total_amount"];
            $order->paid_amount = $_POST["paid_amount"];

            // Save Order
            $order_id = $order->create();

            // Save Order Details
            foreach ($_POST["product_id"] as $key => $product_id) {
                if (empty($product_id)) {
                    continue;
                }

                $currentStock = StockLedger::currentStock($product_id);

                $orderQty = $_POST["quantity"][$key];

                if ($currentStock < $orderQty) {

?>
                    <script>
                        alert("Insufficient Stock!\n\nProduct ID: <?= $product_id ?>\nAvailable: <?= $currentStock ?>\nRequested: <?= $orderQty ?>");
                        window.history.back();
                    </script>
<?php
                    exit;
                }
                if (empty($product_id)) {
                    continue;
                }

                $detail = new OrderDetail();

                $detail->orders_id = $order_id;

                $detail->product_id = $_POST["product_id"][$key];

                // Variant
                if (!empty($_POST["variant_id"][$key])) {
                    $detail->variant_id = $_POST["variant_id"][$key];
                } else {
                    $detail->variant_id = NULL;
                }

                $detail->quantity = $_POST["quantity"][$key];

                $detail->product_price = $_POST["product_price"][$key];

                $detail->line_total =
                    $_POST["quantity"][$key] *
                    $_POST["product_price"][$key];

                $detail->client_specifications =
                    $_POST["client_specifications"][$key];

                $detail->vat = $_POST["vat"];
                $detail->discount = $_POST["discount"];

                $detail->design_file_path = "";

                $detail->create();
                $stock = new StockLedger();

                $stock->product_id = $_POST["product_id"][$key];

                $stock->quantity = $_POST["quantity"][$key];

                $stock->transaction_type = "outbound_sale";

                $stock->warehouse_id = 1;

                $stock->lot_id = "ORD-" . $order_id;

                $stock->create();
            }

            $invoice_id = Invoice::createFromOrder($order_id);

            global $base_url;
            echo "<script>window.location='$base_url/invoice/show/$invoice_id'</script>";
        }
    }

    function edit()
    {
        
        $id = $_GET["id"];

        $data = Order::find($id);

        $customers = Customer::all();
        $statuses = Status::all();

        $products = Product::all();
        $variants = ProductsVerient::all();

        $details = OrderDetail::getByOrder($id);

        view("", compact(
            "data",
            "customers",
            "statuses",
            "products",
            "variants",
            "details"
        ));
    }

    function update()
    {
        if (isset($_POST["btn_submit"])) {

            // =========================
            // Update Order Header
            // =========================

            $order = new Order();

            $order->id = $_POST["id"];
            $order->order_number = $_POST["order_number"];
            $order->customer_id = $_POST["customer_id"];
            $order->buying_date = $_POST["buying_date"];
            $order->delivery_date = $_POST["delivery_date"];
            $order->delivery_address = $_POST["delivery_address"];
            $order->status_id = $_POST["status_id"];
            $order->incoterms = $_POST["incoterms"];
            $order->discount = $_POST["discount"];
            $order->vat = $_POST["vat"];
            $order->buying_total_amount = $_POST["buying_total_amount"];
            $order->paid_amount = $_POST["paid_amount"];

            $order->update();


            // =========================
            // Delete Old Details
            // =========================

            OrderDetail::deleteByOrder($_POST["id"]);


            // =========================
            // Insert New Details
            // =========================

            foreach ($_POST["product_id"] as $key => $product_id) {

                if (empty($product_id)) {
                    continue;
                }

                $detail = new OrderDetail();

                $detail->orders_id = $_POST["id"];

                $detail->product_id = $_POST["product_id"][$key];

                if (!empty($_POST["variant_id"][$key])) {
                    $detail->variant_id = $_POST["variant_id"][$key];
                } else {
                    $detail->variant_id = NULL;
                }

                $detail->quantity = $_POST["quantity"][$key];

                $detail->product_price = $_POST["product_price"][$key];

                $detail->line_total =
                    $_POST["quantity"][$key] *
                    $_POST["product_price"][$key];

                $detail->client_specifications =
                    $_POST["client_specifications"][$key];

                $detail->design_file_path = "";

                $detail->vat = $_POST["vat"];

                $detail->discount = $_POST["discount"];

                $detail->create();
            }

            $invoice_id = Invoice::createFromOrder($_POST["id"]);

            global $base_url;
            echo "<script>window.location='$base_url/invoice/show/$invoice_id'</script>";
        }
    }
}
