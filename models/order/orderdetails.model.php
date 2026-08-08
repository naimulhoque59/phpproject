<?php

class OrderDetail
{

    public $id;
    public $orders_id;
    public $product_id;
    public $variant_id;
    public $quantity;
    public $product_price;
    public $line_total;
    public $client_specifications;
    public $design_file_path;
    public $vat;
    public $discount;

    function __construct()
    {
    }

    function set(
        $id,
        $orders_id,
        $product_id,
        $variant_id,
        $quantity,
        $product_price,
        $line_total,
        $client_specifications,
        $design_file_path,
        $vat,
        $discount
    ) {

        $this->id = $id;
        $this->orders_id = $orders_id;
        $this->product_id = $product_id;
        $this->variant_id = $variant_id;
        $this->quantity = $quantity;
        $this->product_price = $product_price;
        $this->line_total = $line_total;
        $this->client_specifications = $client_specifications;
        $this->design_file_path = $design_file_path;
        $this->vat = $vat;
        $this->discount = $discount;
    }
    function create()
    {

        global $db;

        // variant_id is an optional (nullable) integer column. When no
        // variant is chosen the controller sets it to PHP NULL, but
        // wrapping it in quotes below would send SQL the string '' instead
        // of NULL, which MySQL rejects for an integer column. Build the
        // value separately so NULL stays unquoted.
        $variant_id_sql = ($this->variant_id === null || $this->variant_id === '')
            ? 'NULL'
            : "'" . $db->real_escape_string($this->variant_id) . "'";

        $sql = "
        INSERT INTO orders_details
        (
            orders_id,
            product_id,
            variant_id,
            quantity,
            product_price,
            line_total,
            client_specifications,
            design_file_path,
            vat,
            discount
        )
        VALUES
        (
            '" . $db->real_escape_string($this->orders_id) . "',
            '" . $db->real_escape_string($this->product_id) . "',
            $variant_id_sql,
            '" . $db->real_escape_string($this->quantity) . "',
            '" . $db->real_escape_string($this->product_price) . "',
            '" . $db->real_escape_string($this->line_total) . "',
            '" . $db->real_escape_string($this->client_specifications) . "',
            '" . $db->real_escape_string($this->design_file_path) . "',
            '" . $db->real_escape_string($this->vat) . "',
            '" . $db->real_escape_string($this->discount) . "'
        )";

        return $db->query($sql);
    }


    static function all()
    {

        global $db;

        $result = $db->query("SELECT * FROM orders_details");

        return $result->fetch_all(MYSQLI_ASSOC);
    }


    static function find($id)
    {

        global $db;

        $result = $db->query("SELECT * FROM orders_details WHERE id='$id'");

        return $result->fetch_object();
    }



static function getByOrder($orders_id)
{
    global $db;

    $sql = "
        SELECT
            od.*,
            p.name AS product_name,
            pv.size,
            pv.color,
            pv.sku
        FROM orders_details od
        LEFT JOIN products p
            ON od.product_id = p.id
        LEFT JOIN product_variants pv
            ON od.variant_id = pv.id
        WHERE od.orders_id='$orders_id'
    ";

    $result = $db->query($sql);

    $data = [];

    while ($row = $result->fetch_object()) {
        $data[] = $row;
    }

    return $data;
}
  

    static function deleteByOrder($orders_id)
    {

        global $db;

        return $db->query("
            DELETE FROM orders_details
            WHERE orders_id='$orders_id'
        ");
    }

}