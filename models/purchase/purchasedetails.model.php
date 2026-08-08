<?php

class PurchaseDetail
{

    public $id;
    public $purchase_id;
    public $product_id;
    public $quantity;
    public $product_price;
    public $vat;
    public $discount;

    public function __construct()
    {
    }

    public function set(
        $id,
        $purchase_id,
        $product_id,
        $quantity,
        $product_price,
        $vat,
        $discount
    ) {

        $this->id = $id;
        $this->purchase_id = $purchase_id;
        $this->product_id = $product_id;
        $this->quantity = $quantity;
        $this->product_price = $product_price;
        $this->vat = $vat;
        $this->discount = $discount;
    }

    public function create()
    {
        global $db;

        $db->query("
            INSERT INTO purchase_details
            (
                purchase_id,
                product_id,
                quantity,
                product_price,
                vat,
                discount
            )

            VALUES
            (
                '$this->purchase_id',
                '$this->product_id',
                '$this->quantity',
                '$this->product_price',
                '$this->vat',
                '$this->discount'
            )
        ");

        return $db->insert_id;
    }

    public function update()
    {
        global $db;

        return $db->query("
            UPDATE purchase_details
            SET
                purchase_id = '$this->purchase_id',
                product_id = '$this->product_id',
                quantity = '$this->quantity',
                product_price = '$this->product_price',
                vat = '$this->vat',
                discount = '$this->discount'
            WHERE id = '$this->id'
        ");
    }

    public static function getByPurchase($purchase_id)
    {
        global $db;

        $stmt = $db->query("
            SELECT
                pd.*,
                p.name AS product_name
            FROM purchase_details pd

            LEFT JOIN products p
                ON pd.product_id = p.id

            WHERE pd.purchase_id = '$purchase_id'
        ");

        return array_map(fn($d) => (object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
    }

    public static function deleteByPurchase($purchase_id)
    {
        global $db;

        return $db->query("
            DELETE FROM purchase_details
            WHERE purchase_id = '$purchase_id'
        ");
    }

    public static function find($id)
    {
        global $db;

        $stmt = $db->query("
            SELECT *
            FROM purchase_details
            WHERE id = '$id'
        ");

        return (object)$stmt->fetch_assoc();
    }

    public static function all()
    {
        global $db;

        $stmt = $db->query("
            SELECT
                pd.*,
                p.name AS product_name
            FROM purchase_details pd

            LEFT JOIN products p
                ON pd.product_id = p.id
        ");

        return array_map(fn($d) => (object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
    }
}
?>