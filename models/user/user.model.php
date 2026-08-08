<?php

class User{

   public $id;
   public $role_id;
   public $name;
   public $full_name;
   public $email;
   public $password;
   public $photo;
   public $mobilenumber;
   public $inactive;
   public $ip_address;
   public $created_at;
   public $updated_at;

   public function __construct()
   {
   }

   public function set(
      $id,
      $role_id,
      $name,
      $full_name,
      $email,
      $password,
      $photo,
      $mobilenumber,
      $inactive,
      $ip_address
   ){

      $this->id = $id;
      $this->role_id = $role_id;
      $this->name = $name;
      $this->full_name = $full_name;
      $this->email = $email;
      $this->password = $password;
      $this->photo = $photo;
      $this->mobilenumber = $mobilenumber;
      $this->inactive = $inactive;
      $this->ip_address = $ip_address;

   }

   public function create(){

      global $db;

      $stmt = $db->query("insert into user
      (
         role_id,
         name,
         full_name,
         email,
         password,
         photo,
         mobilenumber,
         inactive,
         ip_address
      )

      values
      (
         '$this->role_id',
         '$this->name',
         '$this->full_name',
         '$this->email',
         '$this->password',
         '$this->photo',
         '$this->mobilenumber',
         '$this->inactive',
         '$this->ip_address'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $stmt = $db->query("update user set

         role_id = '$this->role_id',
         name = '$this->name',
         full_name = '$this->full_name',
         email = '$this->email',
         password = '$this->password',
         photo = '$this->photo',
         mobilenumber = '$this->mobilenumber',
         inactive = '$this->inactive',
         ip_address = '$this->ip_address'

         where id = $this->id
      ");
      

      return $stmt;
      
   }

   public static function all(){

      global $db;

      $stmt = $db->query("
         SELECT
            u.*,
            r.name AS role_name
         FROM user u
         LEFT JOIN roles r
         ON u.role_id = r.id
      ");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function findByUsername($name, $exclude_id = null){

      global $db;

      $name_safe = $db->real_escape_string($name);

      $sql = "select * from user where name='$name_safe'";

      if($exclude_id !== null){
         $sql .= " and id != " . (int) $exclude_id;
      }

      $stmt = $db->query($sql);

      return $stmt ? $stmt->fetch_object() : null;
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from user where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from user where id=$id");

      return $stmt;
   }

}