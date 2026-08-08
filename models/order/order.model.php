<?php

class Order{

   public $id;
   public $order_number;
   public $customer_id;
   public $buying_date;
   public $delivery_date;
   public $delivery_address;
   public $status_id;
   public $incoterms;
   public $discount;
   public $vat;
   public $buying_total_amount;
   public $paid_amount;
   public $created_at;
   public $updated_at;

   public function __construct()
   {
   }

   public function set(
      $id,
      $order_number,
      $customer_id,
      $buying_date,
      $delivery_date,
      $delivery_address,
      $status_id,
      $incoterms,
      $discount,
      $vat,
      $buying_total_amount,
      $paid_amount
   ){

      $this->id = $id;
      $this->order_number = $order_number;
      $this->customer_id = $customer_id;
      $this->buying_date = $buying_date;
      $this->delivery_date = $delivery_date;
      $this->delivery_address = $delivery_address;
      $this->status_id = $status_id;
      $this->incoterms = $incoterms;
      $this->discount = $discount;
      $this->vat = $vat;
      $this->buying_total_amount = $buying_total_amount;
      $this->paid_amount = $paid_amount;

   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into orders
      (
         order_number,
         customer_id,
         buying_date,
         delivery_date,
         delivery_address,
         status_id,
         incoterms,
         discount,
         vat,
         buying_total_amount,
         paid_amount
      )

      values
      (
         '$this->order_number',
         '$this->customer_id',
         '$this->buying_date',
         '$this->delivery_date',
         '$this->delivery_address',
         '$this->status_id',
         '$this->incoterms',
         '$this->discount',
         '$this->vat',
         '$this->buying_total_amount',
         '$this->paid_amount'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update orders set

         order_number = '$this->order_number',
         customer_id = '$this->customer_id',
         buying_date = '$this->buying_date',
         delivery_date = '$this->delivery_date',
         delivery_address = '$this->delivery_address',
         status_id = '$this->status_id',
         incoterms = '$this->incoterms',
         discount = '$this->discount',
         vat = '$this->vat',
         buying_total_amount = '$this->buying_total_amount',
         paid_amount = '$this->paid_amount'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("
         SELECT
            o.*,
            i.id AS invoice_id,
            i.invoice_number,
            c.name AS customer_name,
            s.status_key
         FROM orders o
         LEFT JOIN invoices i
            ON i.order_id = o.id
         LEFT JOIN customers c
            ON o.customer_id = c.id
         LEFT JOIN statuses s
            ON o.status_id = s.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from orders where id=$id");

      return $stmt->fetch_object();
   }

}
?>
