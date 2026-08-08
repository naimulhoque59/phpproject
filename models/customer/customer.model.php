<?php

class Customer{

   public $id;
   public $name;
   public $full_name;
   public $email;
   public $phone;
   public $address;
   public $company_name;
   public $city;
   public $country;
   public $inactive;

   public function __construct()
   {
   }

   public function set(
      $id,
      $name,
      $full_name,
      $email,
      $phone,
      $address,
      $company_name,
      $city,
      $country,
      $inactive
   ){

      $this->id = $id;
      $this->name = $name;
      $this->full_name = $full_name;
      $this->email = $email;
      $this->phone = $phone;
      $this->address = $address;
      $this->company_name = $company_name;
      $this->city = $city;
      $this->country = $country;
      $this->inactive = $inactive;

   }

   public function create(){

      global $db;

      // inactive is a tinyint; coerce blanks to 0 so an empty/unset value
      // never becomes the string '' (which MySQL rejects as an
      // "Incorrect integer value" for an int column).
      $inactive_val = ($this->inactive === null || $this->inactive === '') ? 0 : (int) $this->inactive;

      $stmt = $db->query("insert into customers
      (
         name,
         full_name,
         email,
         phone,
         address,
         company_name,
         city,
         country,
         inactive
      )

      values
      (
         '$this->name',
         '$this->full_name',
         '$this->email',
         '$this->phone',
         '$this->address',
         '$this->company_name',
         '$this->city',
         '$this->country',
         $inactive_val
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $inactive_val = ($this->inactive === null || $this->inactive === '') ? 0 : (int) $this->inactive;

      $stmt = $db->query("update customers set

         name = '$this->name',
         full_name = '$this->full_name',
         email = '$this->email',
         phone = '$this->phone',
         address = '$this->address',
         company_name = '$this->company_name',
         city = '$this->city',
         country = '$this->country',
         inactive = $inactive_val

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from customers");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from customers where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from customers where id=$id");

      return $stmt;
   }

   public static function pagination($page, $perpage){

      global $db;

      $page = max(1, (int) $page);
      $perpage = max(1, (int) $perpage);
      $offset = ($page - 1) * $perpage;

      $stmt = $db->query("select * from customers limit $offset, $perpage");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function count(){

      global $db;

      $stmt = $db->query("select count(*) as total from customers");

      return (int) $stmt->fetch_object()->total;
   }

}

?>