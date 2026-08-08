<?php

class Category{

   public $id;
   public $category_name;

   public function __construct()
   {
   }

   public function set($id, $category_name)
   {
      $this->id = $id;
      $this->category_name = $category_name;
   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into categories (category_name)

      values(
         '$this->category_name'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update categories set

         category_name = '$this->category_name'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from categories");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from categories where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from categories where id=$id");

      return $stmt;
   }

}

?>