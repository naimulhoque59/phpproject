<?php
class CustomerApi{
	public function __construct(){
	}

	function index(){
		echo json_encode(["customers"=>Customer::all()]);
	}
	
	function pagination($data){
		$page=$data["page"];
		$perpage=$data["perpage"];
		echo json_encode(["customers"=>Customer::pagination($page,$perpage),"total_records"=>Customer::count()]);
	}
	function find($data){
		echo json_encode(["customer"=>Customer::find($data["id"])]);
	}
	function delete($data){
		Customer::delete($data["id"]);
		echo json_encode(["success" => "yes"]);
	}
	function save($data,$file=[]){
		$customer=new Customer();
		$customer->name=$data["name"];
		$customer->full_name=isset($data["full_name"]) ? $data["full_name"] : $data["name"];
		$customer->email=$data["email"];
		$customer->phone=isset($data["phone"]) ? $data["phone"] : (isset($data["mobile"]) ? $data["mobile"] : "");
		$customer->address=isset($data["address"]) ? $data["address"] : "";
		$customer->company_name=isset($data["company_name"]) ? $data["company_name"] : "";
		$customer->city=isset($data["city"]) ? $data["city"] : "";
		$customer->country=isset($data["country"]) ? $data["country"] : "";
		$customer->inactive=isset($data["inactive"]) ? $data["inactive"] : 0;

		$customer->create();
		echo json_encode(["success" => "yes"]);
	}
	function update($data,$file=[]){
		$customer=new Customer();
		$customer->id=$data["id"];
		$customer->name=$data["name"];
		$customer->full_name=isset($data["full_name"]) ? $data["full_name"] : $data["name"];
		$customer->email=$data["email"];
		$customer->phone=isset($data["phone"]) ? $data["phone"] : (isset($data["mobile"]) ? $data["mobile"] : "");
		$customer->address=isset($data["address"]) ? $data["address"] : "";
		$customer->company_name=isset($data["company_name"]) ? $data["company_name"] : "";
		$customer->city=isset($data["city"]) ? $data["city"] : "";
		$customer->country=isset($data["country"]) ? $data["country"] : "";
		$customer->inactive=isset($data["inactive"]) ? $data["inactive"] : 0;

		$customer->update();
		echo json_encode(["success" => "yes"]);
	}
}
?>
