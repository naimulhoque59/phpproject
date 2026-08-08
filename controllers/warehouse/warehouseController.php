<?php

class WarehouseController
{

    function index()
    {
        $data = Warehouse::all();
        view("", compact("data"));
    }

    function create()
    {
        $users = User::all();

        view("", compact("users"));
    }

    function save()
    {

        if(isset($_POST["btn_submit"])){

            $warehouse = new Warehouse();

            $warehouse->name = $_POST["name"];
            $warehouse->contact_number = $_POST["contact_number"];
            $warehouse->address = $_POST["address"];
            $warehouse->manager_name = $_POST["manager_name"];
            $warehouse->user_id = $_POST["user_id"];
            $warehouse->email = $_POST["email"];

            $warehouse->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Warehouse::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Warehouse::find($_GET["id"]);
        $users = User::all();

        view("", compact("data","users"));
    }

    function update()
    {

        if(isset($_POST["btn_submit"])){

            $warehouse = new Warehouse();

            $warehouse->id = $_POST["id"];
            $warehouse->name = $_POST["name"];
            $warehouse->contact_number = $_POST["contact_number"];
            $warehouse->address = $_POST["address"];
            $warehouse->manager_name = $_POST["manager_name"];
            $warehouse->user_id = $_POST["user_id"];
            $warehouse->email = $_POST["email"];

            $warehouse->update();

            redirect();
        }
    }

}

?>