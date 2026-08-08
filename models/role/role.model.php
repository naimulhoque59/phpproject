<?php

class Role{

   public $id;
   public $name;

   public function __construct()
   {
   }

   public function set($id, $name)
   {
      $this->id = $id;
      $this->name = $name;
   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into roles (name)

      values(
         '$this->name'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update roles set

         name = '$this->name'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from roles");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from roles where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from roles where id=$id");

      return $stmt;
   }

}

?>