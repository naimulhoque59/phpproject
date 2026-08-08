<?php

class Invoice
{
    public static function all()
    {
        global $db;

        $result = $db->query("
            SELECT
                i.*,
                o.order_number,
                o.paid_amount,
                o.buying_date,
                c.name AS customer_name,
                c.company_name
            FROM invoices i
            INNER JOIN orders o ON i.order_id = o.id
            LEFT JOIN customers c ON o.customer_id = c.id
            ORDER BY i.id DESC
        ");

        return $result
            ? array_map(fn($d) => (object) $d, $result->fetch_all(MYSQLI_ASSOC))
            : [];
    }

    public static function createFromOrder($order_id)
    {
        global $db;

        $order_id = (int) $order_id;
        $existing = self::findByOrder($order_id);

        $summary = self::calculateOrderTotals($order_id);
        $invoice_date = date("Y-m-d");
        $due_date = $summary["due_date"];
        $subtotal = $summary["subtotal"];
        $vat_amount = $summary["vat_amount"];
        $discount_amount = $summary["discount_amount"];
        $total_payable = $summary["total_payable"];
        $status = self::paymentStatus($summary["total_payable"], $summary["paid_amount"]);

        if ($existing) {
            $invoice_id = (int) $existing->id;
            $db->query("
                UPDATE invoices SET
                    due_date = '$due_date',
                    subtotal = '$subtotal',
                    vat_amount = '$vat_amount',
                    discount_amount = '$discount_amount',
                    total_payable = '$total_payable',
                    status = '$status'
                WHERE id = $invoice_id
            ");

            return $invoice_id;
        }

        $invoice_number = self::nextInvoiceNumber();

        $db->query("
            INSERT INTO invoices
            (
                invoice_number,
                order_id,
                invoice_date,
                due_date,
                subtotal,
                vat_amount,
                discount_amount,
                total_payable,
                status
            )
            VALUES
            (
                '$invoice_number',
                '$order_id',
                '$invoice_date',
                '$due_date',
                '$subtotal',
                '$vat_amount',
                '$discount_amount',
                '$total_payable',
                '$status'
            )
        ");

        return $db->insert_id;
    }

    public static function find($id)
    {
        global $db;

        $id = (int) $id;
        $result = $db->query("
            SELECT
                i.*,
                o.order_number,
                o.buying_date,
                o.delivery_date,
                o.delivery_address,
                o.incoterms,
                o.paid_amount,
                c.id AS customer_id,
                c.name AS customer_name,
                c.full_name,
                c.company_name,
                c.email,
                c.phone,
                c.address,
                c.city,
                c.country,
                sl.tracking_number,
                sl.courier_carrier,
                sl.shipping_method
            FROM invoices i
            INNER JOIN orders o ON i.order_id = o.id
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN shipping_logs sl ON sl.order_id = o.id
            WHERE i.id = $id
            ORDER BY sl.id DESC
            LIMIT 1
        ");

        return $result ? $result->fetch_object() : null;
    }

    public static function findByOrder($order_id)
    {
        global $db;

        $order_id = (int) $order_id;
        $result = $db->query("SELECT * FROM invoices WHERE order_id = $order_id LIMIT 1");

        return $result ? $result->fetch_object() : null;
    }

    public static function details($invoice_id)
    {
        $invoice = self::find($invoice_id);

        if (!$invoice) {
            return [];
        }

        return OrderDetail::getByOrder($invoice->order_id);
    }

  public static function printable($invoice_id)
{
    $invoice = self::find($invoice_id);

    if (!$invoice) {
        return null;
    }

    $items = self::details($invoice_id);

    return [
       "company" => [
    "name" => COMPANY_NAME,
    "address1" => COMPANY_ADDRESS_LINE1,
    "address2" => COMPANY_ADDRESS_LINE2,
    "phone" => COMPANY_PHONE,
    "email" => COMPANY_EMAIL
],
        "invoice_number" => $invoice->invoice_number,
        "invoice_date"   => $invoice->invoice_date,
        "due_date"       => $invoice->due_date,
        "status"         => $invoice->status,

        "order_number"   => $invoice->order_number,
        "buying_date"    => $invoice->buying_date,
        "delivery_date"  => $invoice->delivery_date,
        "delivery_address" => $invoice->delivery_address,
        "incoterms"      => $invoice->incoterms,

        "customer" => [
            "id"       => $invoice->customer_id,
            "name"     => $invoice->customer_name,
            "full_name"=> $invoice->full_name,
            "company"  => $invoice->company_name,
            "email"    => $invoice->email,
            "phone"    => $invoice->phone,
            "address"  => $invoice->address,
            "city"     => $invoice->city,
            "country"  => $invoice->country
        ],

        "items" => $items,

        "subtotal" => (float)$invoice->subtotal,
        "discount" => (float)$invoice->discount_amount,
        "vat"      => (float)$invoice->vat_amount,
        "total"    => (float)$invoice->total_payable,
        "paid"     => (float)$invoice->paid_amount,
        "due"      => max(0, (float)$invoice->total_payable - (float)$invoice->paid_amount),

        "shipping" => [
            "tracking" => $invoice->tracking_number,
            "courier"  => $invoice->courier_carrier,
            "method"   => $invoice->shipping_method
        ]
    ];
}

    private static function calculateOrderTotals($order_id)
    {
        global $db;

        $order = Order::find($order_id);
        $subtotal = 0;

        $result = $db->query("
            SELECT COALESCE(SUM(line_total), 0) AS subtotal
            FROM orders_details
            WHERE orders_id = $order_id
        ");

        if ($result) {
            $row = $result->fetch_assoc();
            $subtotal = (float) $row["subtotal"];
        }

        if ($subtotal <= 0 && $order) {
            $subtotal = (float) $order->buying_total_amount;
        }

        $discount_amount = $order ? (float) $order->discount : 0;
        $vat_percent = $order ? (float) $order->vat : 0;
        $taxable_amount = max(0, $subtotal - $discount_amount);
        $vat_amount = ($taxable_amount * $vat_percent) / 100;
        $total_payable = $taxable_amount + $vat_amount;

        return [
            "subtotal" => number_format($subtotal, 4, ".", ""),
            "discount_amount" => number_format($discount_amount, 4, ".", ""),
            "vat_amount" => number_format($vat_amount, 4, ".", ""),
            "total_payable" => number_format($total_payable, 4, ".", ""),
            "paid_amount" => $order ? (float) $order->paid_amount : 0,
            "due_date" => $order && !empty($order->delivery_date) ? $order->delivery_date : date("Y-m-d", strtotime("+7 days"))
        ];
    }

    private static function nextInvoiceNumber()
    {
        global $db;

        $result = $db->query("SELECT MAX(id) AS last_id FROM invoices");
        $row = $result ? $result->fetch_assoc() : ["last_id" => 0];
        $next_id = ((int) $row["last_id"]) + 1;

        return "INV-" . date("Ymd") . "-" . str_pad($next_id, 5, "0", STR_PAD_LEFT);
    }

    private static function paymentStatus($total_payable, $paid_amount)
    {
        $total_payable = (float) $total_payable;
        $paid_amount = (float) $paid_amount;

        if ($paid_amount >= $total_payable && $total_payable > 0) {
            return "Paid";
        }

        if ($paid_amount > 0) {
            return "Partial";
        }

        return "Pending";
    }
}

?>
