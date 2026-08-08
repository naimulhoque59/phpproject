<?php

class Purchase{

   public $id;
   public $vendor_id;
   public $buying_date;
   public $delivery_date;
   public $delivery_address;
   public $status_id;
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
      $vendor_id,
      $buying_date,
      $delivery_date,
      $delivery_address,
      $status_id,
      $discount,
      $vat,
      $buying_total_amount,
      $paid_amount
   ){

      $this->id = $id;
      $this->vendor_id = $vendor_id;
      $this->buying_date = $buying_date;
      $this->delivery_date = $delivery_date;
      $this->delivery_address = $delivery_address;
      $this->status_id = $status_id;
      $this->discount = $discount;
      $this->vat = $vat;
      $this->buying_total_amount = $buying_total_amount;
      $this->paid_amount = $paid_amount;

   }

   public function create(){

      global $db;

      // delivery_date is NOT NULL in the DB. The form's "required"
      // attribute can be bypassed (JS disabled, direct POST, etc.), so
      // fall back to buying_date if it arrives empty, rather than letting
      // the insert fail with an "Incorrect date value" fatal error.
      $delivery_date = ($this->delivery_date === null || $this->delivery_date === '')
         ? $this->buying_date
         : $this->delivery_date;

      $stmt = $db->query("insert into purchase
      (
         vendor_id,
         buying_date,
         delivery_date,
         delivery_address,
         status_id,
         discount,
         vat,
         buying_total_amount,
         paid_amount
      )

      values
      (
         '$this->vendor_id',
         '$this->buying_date',
         '$delivery_date',
         '$this->delivery_address',
         '$this->status_id',
         '$this->discount',
         '$this->vat',
         '$this->buying_total_amount',
         '$this->paid_amount'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $delivery_date = ($this->delivery_date === null || $this->delivery_date === '')
         ? $this->buying_date
         : $this->delivery_date;

      $stmt = $db->query("update purchase set

         vendor_id = '$this->vendor_id',
         buying_date = '$this->buying_date',
         delivery_date = '$delivery_date',
         delivery_address = '$this->delivery_address',
         status_id = '$this->status_id',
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
            p.*,
            s.name AS supplier_name,
            st.status_key
         FROM purchase p
         LEFT JOIN suppliers s
            ON p.vendor_id = s.id
         LEFT JOIN statuses st
            ON p.status_id = st.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from purchase where id=$id");

      return $stmt->fetch_object();
   }

}
?>