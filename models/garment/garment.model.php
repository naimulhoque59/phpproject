<?php

class Garment{
   public $id;
   public $factory_name;
   public $contact_person;
   public $phone;
   public $email;
   public $address;
   public $city;
   public $country;
   public $specialization;
   public $capacity_units;
   public $rating;
   public $status;

   public function __construct()
   {
   }

   public function set(
      $id,
      $factory_name,
      $contact_person,
      $phone,
      $email,
      $address,
      $city,
      $country,
      $specialization,
      $capacity_units,
      $rating,
      $status
   ){

      $this->id = $id;
      $this->factory_name = $factory_name;
      $this->contact_person = $contact_person;
      $this->phone = $phone;
      $this->email = $email;
      $this->address = $address;
      $this->city = $city;
      $this->country = $country;
      $this->specialization = $specialization;
      $this->capacity_units = $capacity_units;
      $this->rating = $rating;
      $this->status = $status;

   }

   public function create(){

      global $db;

      // rating is a nullable decimal column; an empty submission must
      // become SQL NULL, not the empty string '' (which MySQL rejects
      // as an "Incorrect decimal value").
      $rating_sql = ($this->rating === null || $this->rating === '')
         ? 'NULL'
         : "'" . $db->real_escape_string($this->rating) . "'";

      $stmt = $db->query("insert into garments_factories
      (
         factory_name,
         contact_person,
         phone,
         email,
         address,
         city,
         country,
         specialization,
         capacity_units,
         rating,
         status
      )

      values
      (
         '$this->factory_name',
         '$this->contact_person',
         '$this->phone',
         '$this->email',
         '$this->address',
         '$this->city',
         '$this->country',
         '$this->specialization',
         '$this->capacity_units',
         $rating_sql,
         '$this->status'
      )");

      return $db->insert_id;
   }

   public function update(){

      global $db;

      $rating_sql = ($this->rating === null || $this->rating === '')
         ? 'NULL'
         : "'" . $db->real_escape_string($this->rating) . "'";

      $stmt = $db->query("update garments_factories set

         factory_name = '$this->factory_name',
         contact_person = '$this->contact_person',
         phone = '$this->phone',
         email = '$this->email',
         address = '$this->address',
         city = '$this->city',
         country = '$this->country',
         specialization = '$this->specialization',
         capacity_units = '$this->capacity_units',
         rating = $rating_sql,
         status = '$this->status'

         where id = $this->id
      ");

      return $stmt;
   }

   public static function all(){

      global $db;

      $stmt = $db->query("select * from garments_factories");

      return array_map(fn($d)=>(object)$d, $stmt->fetch_all(MYSQLI_ASSOC));
   }

   public static function find($id){

      global $db;

      $stmt = $db->query("select * from garments_factories where id=$id");

      return $stmt->fetch_object();
   }

   public static function delete($id){

      global $db;

      $stmt = $db->query("delete from garments_factories where id=$id");

      return $stmt;
   }

}

?>