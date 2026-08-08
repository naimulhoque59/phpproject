<?php

class Product{

   public $id;
   public $name;
   public $purchase_price;
   public $sales_price;
   public $uom;
   public $description;
   public $product_photo;
   public $brand_id;
   public $category_id;
   public $moq;
   public $status;
   public $created_at;
   public $updated_at;

   public function __construct()
   {
   }

   public function set(
      $id,
      $name,
      $purchase_price,
      $sales_price,
      $uom,
      $description,
      $product_photo,
      $brand_id,
      $category_id,
      $moq,
      $status
   ){

      $this->id = $id;
      $this->name = $name;
      $this->purchase_price = $purchase_price;
      $this->sales_price = $sales_price;
      $this->uom = $uom;
      $this->description = $description;
      $this->product_photo = $product_photo;
      $this->brand_id = $brand_id;
      $this->category_id = $category_id;
      $this->moq = $moq;
      $this->status = $status;

   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into products
      (
         name,
         purchase_price,
         sales_price,
         uom,
         description,
         product_photo,
         brand_id,
         category_id,
         moq,
         status
      )

      values
      (
         '$this->name',
         '$this->purchase_price',
         '$this->sales_price',
         '$this->uom',
         '$this->description',
         '$this->product_photo',
         '$this->brand_id',
         '$this->category_id',
         '$this->moq',
         '$this->status'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update products set

         name = '$this->name',
         purchase_price = '$this->purchase_price',
         sales_price = '$this->sales_price',
         uom = '$this->uom',
         description = '$this->description',
         product_photo = '$this->product_photo',
         brand_id = '$this->brand_id',
         category_id = '$this->category_id',
         moq = '$this->moq',
         status = '$this->status'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("
         SELECT
            p.*,
            c.category_name
         FROM products p
         LEFT JOIN categories c
         ON p.category_id = c.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from products where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from products where id=$id");

      return $stmt;
   }

}

?>