<?php

class SupplierController
{

    function index()
    {
        $data = Supplier::all();
        view("", compact("data"));
    }

    function create()
    {
        view("");
    }

    function save()
    {

        if (isset($_POST["btn_submit"])) {

            $supplier = new Supplier();

            $supplier->name = $_POST["name"];
            $supplier->mobile = $_POST["mobile"];
            $supplier->email = $_POST["email"];
            $supplier->bank_acc = $_POST["bank_acc"];
            $supplier->address = $_POST["address"];
            $supplier->shopaddress = $_POST["shopaddress"];
            $supplier->material_type = $_POST["material_type"];
            $supplier->rating = $_POST["rating"];
            $supplier->status = $_POST["status"];

            $supplier->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Supplier::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Supplier::find($_GET["id"]);

        view("", compact("data"));
    }

    function update()
    {

        if (isset($_POST["btn_submit"])) {

            $supplier = new Supplier();

            $supplier->id = $_POST["id"];
            $supplier->name = $_POST["name"];
            $supplier->mobile = $_POST["mobile"];
            $supplier->email = $_POST["email"];
            $supplier->bank_acc = $_POST["bank_acc"];
            $supplier->address = $_POST["address"];
            $supplier->shopaddress = $_POST["shopaddress"];
            $supplier->material_type = $_POST["material_type"];
            $supplier->rating = $_POST["rating"];
            $supplier->status = $_POST["status"];

            $supplier->update();

            redirect();
        }
    }

}

?>