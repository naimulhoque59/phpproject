<?php

class Status{

   public $id;
   public $status_key;

   public function __construct()
   {
   }

   public function set($id, $status_key)
   {
      $this->id = $id;
      $this->status_key = $status_key;
   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into statuses (status_key)

      values(
         '$this->status_key'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update statuses set

         status_key = '$this->status_key'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from statuses");
   return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }
   public static function find($id){

      global $db;

      $stmt = $db->query("select * from statuses where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from statuses where id=$id");

      return $stmt;
   }

}
?>