<?php

class GarmentController
{

    function index()
    {
        $data = Garment::all();
        view("", compact("data"));
    }

    function create()
    {
        view("");
    }

    function save()
    {

        if(isset($_POST["btn_submit"])){

            $factory = new Garment();

            $factory->factory_name = $_POST["factory_name"];
            $factory->contact_person = $_POST["contact_person"];
            $factory->phone = $_POST["phone"];
            $factory->email = $_POST["email"];
            $factory->address = $_POST["address"];
            $factory->city = $_POST["city"];
            $factory->country = $_POST["country"];
            $factory->specialization = $_POST["specialization"];
            $factory->capacity_units = $_POST["capacity_units"];
            $factory->rating = $_POST["rating"];
            $factory->status = $_POST["status"];

            $factory->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Garment::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Garment::find($_GET["id"]);

        view("", compact("data"));
    }

    function update()
    {

        if(isset($_POST["btn_submit"])){

            $factory = new Garment();

            $factory->id = $_POST["id"];
            $factory->factory_name = $_POST["factory_name"];
            $factory->contact_person = $_POST["contact_person"];
            $factory->phone = $_POST["phone"];
            $factory->email = $_POST["email"];
            $factory->address = $_POST["address"];
            $factory->city = $_POST["city"];
            $factory->country = $_POST["country"];
            $factory->specialization = $_POST["specialization"];
            $factory->capacity_units = $_POST["capacity_units"];
            $factory->rating = $_POST["rating"];
            $factory->status = $_POST["status"];

            $factory->update();

            redirect();
        }
    }

}
?>