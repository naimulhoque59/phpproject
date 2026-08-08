<?php

class Warehouse{

   public $id;
   public $name;
   public $contact_number;
   public $address;
   public $manager_name;
   public $user_id;
   public $email;

   public function __construct()
   {
   }

   public function set(
      $id,
      $name,
      $contact_number,
      $address,
      $manager_name,
      $user_id,
      $email
   ){

      $this->id = $id;
      $this->name = $name;
      $this->contact_number = $contact_number;
      $this->address = $address;
      $this->manager_name = $manager_name;
      $this->user_id = $user_id;
      $this->email = $email;

   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into warehouses
      (
         name,
         contact_number,
         address,
         manager_name,
         user_id,
         email
      )

      values
      (
         '$this->name',
         '$this->contact_number',
         '$this->address',
         '$this->manager_name',
         '$this->user_id',
         '$this->email'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update warehouses set

         name = '$this->name',
         contact_number = '$this->contact_number',
         address = '$this->address',
         manager_name = '$this->manager_name',
         user_id = '$this->user_id',
         email = '$this->email'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("
         SELECT
            w.*,
            u.name AS user_name
         FROM warehouses w
         LEFT JOIN user u
         ON w.user_id = u.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from warehouses where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from warehouses where id=$id");

      return $stmt;
   }

}

?>