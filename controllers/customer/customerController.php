<?php

class CustomerController
{

    function index()
    {
        $data = Customer::all();
        view("", compact("data"));
    }

    function create()
    {
        view("");
    }

    function save()
    {

        if (isset($_POST["btn_submit"])) {

            $customer = new Customer();

            $customer->name = $_POST["name"];
            $customer->full_name = $_POST["full_name"];
            $customer->email = $_POST["email"];
            $customer->phone = $_POST["phone"];
            $customer->address = $_POST["address"];
            $customer->company_name = $_POST["company_name"];
            $customer->city = $_POST["city"];
            $customer->country = $_POST["country"];
            $customer->inactive = $_POST["inactive"];

            $customer->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Customer::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Customer::find($_GET["id"]);

        view("", compact("data"));
    }

    function update()
    {

        if (isset($_POST["btn_submit"])) {

            $customer = new Customer();

            $customer->id = $_POST["id"];
            $customer->name = $_POST["name"];
            $customer->full_name = $_POST["full_name"];
            $customer->email = $_POST["email"];
            $customer->phone = $_POST["phone"];
            $customer->address = $_POST["address"];
            $customer->company_name = $_POST["company_name"];
            $customer->city = $_POST["city"];
            $customer->country = $_POST["country"];
            $customer->inactive = $_POST["inactive"];

            $customer->update();

            redirect();
        }
    }

}

?>