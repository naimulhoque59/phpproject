<?php

class ProductsVerient{

   public $id;
   public $product_id;
   public $size;
   public $color;
   public $sku;
   public $additional_price;
   public $is_available;

   public function __construct()
   {
   }

   public function set(
      $id,
      $product_id,
      $size,
      $color,
      $sku,
      $additional_price,
      $is_available
   ){

      $this->id = $id;
      $this->product_id = $product_id;
      $this->size = $size;
      $this->color = $color;
      $this->sku = $sku;
      $this->additional_price = $additional_price;
      $this->is_available = $is_available;

   }

   public function create(){

      global $db;

      try {
         $stmt = $db->query("insert into product_variants
         (
            product_id,
            size,
            color,
            sku,
            additional_price,
            is_available
         )

         values
         (
            '$this->product_id',
            '$this->size',
            '$this->color',
            '$this->sku',
            '$this->additional_price',
            '$this->is_available'
         )");
      } catch (mysqli_sql_exception $e) {
         if ($e->getCode() == 1062) {
            // Duplicate SKU: show a friendly message instead of a fatal error.
            echo "<script>alert('This SKU already exists. Please use a different SKU.'); window.history.back();</script>";
            exit;
         }
         throw $e;
      }

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update product_variants set

         product_id = '$this->product_id',
         size = '$this->size',
         color = '$this->color',
         sku = '$this->sku',
         additional_price = '$this->additional_price',
         is_available = '$this->is_available'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("
         SELECT
            pv.*,
            p.name AS product_name
         FROM product_variants pv
         LEFT JOIN products p
         ON pv.product_id = p.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from product_variants where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from product_variants where id=$id");

      return $stmt;
   }

}

?>