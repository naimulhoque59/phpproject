<?php

class Supplier{

   public $id;
   public $name;
   public $mobile;
   public $email;
   public $bank_acc;
   public $address;
   public $shopaddress;
   public $material_type;
   public $rating;
   public $status;

   public function __construct()
   {
   }

   public function set(
      $id,
      $name,
      $mobile,
      $email,
      $bank_acc,
      $address,
      $shopaddress,
      $material_type,
      $rating,
      $status
   ){

      $this->id = $id;
      $this->name = $name;
      $this->mobile = $mobile;
      $this->email = $email;
      $this->bank_acc = $bank_acc;
      $this->address = $address;
      $this->shopaddress = $shopaddress;
      $this->material_type = $material_type;
      $this->rating = $rating;
      $this->status = $status;

   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into suppliers
      (
         name,
         mobile,
         email,
         bank_acc,
         address,
         shopaddress,
         material_type,
         rating,
         status
      )

      values
      (
         '$this->name',
         '$this->mobile',
         '$this->email',
         '$this->bank_acc',
         '$this->address',
         '$this->shopaddress',
         '$this->material_type',
         '$this->rating',
         '$this->status'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update suppliers set

         name = '$this->name',
         mobile = '$this->mobile',
         email = '$this->email',
         bank_acc = '$this->bank_acc',
         address = '$this->address',
         shopaddress = '$this->shopaddress',
         material_type = '$this->material_type',
         rating = '$this->rating',
         status = '$this->status'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from suppliers");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from suppliers where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from suppliers where id=$id");

      return $stmt;
   }

}

?>