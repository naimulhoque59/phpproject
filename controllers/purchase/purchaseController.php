<?php

class PurchaseController
{

    function index()
    {
        $data = Purchase::all();

        view("", compact("data"));
    }

    function create()
    {
        $suppliers = Supplier::all();
        $statuses = Status::all();
        $products = Product::all();

        view("", compact(
            "suppliers",
            "statuses",
            "products"
        ));
    }

    function save()
    {
        if (isset($_POST["btn_submit"])) {

            $purchase = new Purchase();

            $purchase->vendor_id = $_POST["vendor_id"];
            $purchase->buying_date = $_POST["buying_date"];
            $purchase->delivery_date = $_POST["delivery_date"];
            $purchase->delivery_address = $_POST["delivery_address"];
            $purchase->status_id = $_POST["status_id"];
            $purchase->discount = $_POST["discount"];
            $purchase->vat = $_POST["vat"];
            $purchase->buying_total_amount = $_POST["buying_total_amount"];
            $purchase->paid_amount = $_POST["paid_amount"];

            // Purchase Header Save
            $purchase_id = $purchase->create();

            // Purchase Details Save
            foreach ($_POST["product_id"] as $key => $product_id) {

                if (empty($product_id)) {
                    continue;
                }

                $detail = new PurchaseDetail();

                $detail->purchase_id = $purchase_id;
                $detail->product_id = $_POST["product_id"][$key];
                $detail->quantity = $_POST["quantity"][$key];
                $detail->product_price = $_POST["product_price"][$key];

                // Header VAT/Discount ব্যবহার করছ
                $detail->vat = $_POST["vat"];
                $detail->discount = $_POST["discount"];

                $detail->create();
                $stock = new StockLedger();

                $stock->product_id = $_POST["product_id"][$key];

                $stock->quantity = $_POST["quantity"][$key];

                $stock->transaction_type = "inbound_purchase";

                $stock->warehouse_id = 1;

                $stock->lot_id = "PUR-" . $purchase_id;

                $stock->create();
            }

            redirect();
        }
    }

    function edit()
    {
        $data = Purchase::find($_GET["id"]);

        $suppliers = Supplier::all();
        $statuses = Status::all();
        $products = Product::all();

        $details = PurchaseDetail::getByPurchase($_GET["id"]);

        view("", compact(
            "data",
            "suppliers",
            "statuses",
            "products",
            "details"
        ));
    }
    function update()
    {
        if (isset($_POST["btn_submit"])) {

            $purchase = new Purchase();

            $purchase->id = $_POST["id"];
            $purchase->vendor_id = $_POST["vendor_id"];
            $purchase->buying_date = $_POST["buying_date"];
            $purchase->delivery_date = $_POST["delivery_date"];
            $purchase->delivery_address = $_POST["delivery_address"];
            $purchase->status_id = $_POST["status_id"];
            $purchase->discount = $_POST["discount"];
            $purchase->vat = $_POST["vat"];
            $purchase->buying_total_amount = $_POST["buying_total_amount"];
            $purchase->paid_amount = $_POST["paid_amount"];

            $purchase->update();

            // পুরোনো Details Delete
            PurchaseDetail::deleteByPurchase($_POST["id"]);

            // নতুন Details Save
            foreach ($_POST["product_id"] as $key => $product_id) {

                if (empty($product_id)) {
                    continue;
                }

                $detail = new PurchaseDetail();

                $detail->purchase_id = $_POST["id"];
                $detail->product_id = $_POST["product_id"][$key];
                $detail->quantity = $_POST["quantity"][$key];
                $detail->product_price = $_POST["product_price"][$key];

                $detail->vat = $_POST["vat"];
                $detail->discount = $_POST["discount"];

                $detail->create();
            }

            redirect();
        }
    }
}
