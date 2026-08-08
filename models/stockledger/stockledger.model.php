<?php

class StockLedger
{

    public $id;
    public $product_id;
    public $quantity;
    public $transaction_type;
    public $warehouse_id;
    public $lot_id;

    public function __construct() {}

    public function create()
    {
        global $db;

        $db->query("INSERT INTO stock_ledger
        (
            product_id,
            quantity,
            transaction_type,
            warehouse_id,
            lot_id
        )

        VALUES
        (
            '$this->product_id',
            '$this->quantity',
            '$this->transaction_type',
            '$this->warehouse_id',
            '$this->lot_id'
        )");

        return $db->insert_id;
    }
    public static function currentStock($product_id)
    {

        global $db;

        $sql = "
        SELECT
            SUM(
                CASE

                    WHEN transaction_type='inbound_purchase'
                        THEN quantity

                    WHEN transaction_type='production_entry'
                        THEN quantity

                    WHEN transaction_type='outbound_sale'
                        THEN -quantity

                    WHEN transaction_type='adjustment_loss'
                        THEN -quantity

                END
            ) AS stock

        FROM stock_ledger

        WHERE product_id=$product_id
    ";

        $result = $db->query($sql);

        $row = $result->fetch_assoc();

        return $row["stock"] ?? 0;
    }
    public static function hasEnoughStock($product_id, $required_qty)
{
    $current = self::currentStock($product_id);

    return $current >= $required_qty;
}
}
