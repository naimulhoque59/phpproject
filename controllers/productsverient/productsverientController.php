<?php

class ProductsVerientController
{

    function index()
    {
        $data = ProductsVerient::all();
        view("", compact("data"));
    }

    function create()
    {
        $products = Product::all();

        view("", compact("products"));
    }

    function save()
    {

        if(isset($_POST["btn_submit"])){

            $variant = new ProductsVerient();

            $variant->product_id = $_POST["product_id"];
            $variant->size = $_POST["size"];
            $variant->color = $_POST["color"];
            $variant->sku = $_POST["sku"];
            $variant->additional_price = $_POST["additional_price"];
            $variant->is_available = $_POST["is_available"];

            $variant->create();
// print_r($variant);
            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        ProductsVerient::delete($id);

        redirect();
    }

    function edit()
    {

        $data = ProductsVerient::find($_GET["id"]);
        $products = Product::all();

        view("", compact("data","products"));
    }

    function update()
    {

        if(isset($_POST["btn_submit"])){

            $variant = new ProductsVerient();

            $variant->id = $_POST["id"];
            $variant->product_id = $_POST["product_id"];
            $variant->size = $_POST["size"];
            $variant->color = $_POST["color"];
            $variant->sku = $_POST["sku"];
            $variant->additional_price = $_POST["additional_price"];
            $variant->is_available = $_POST["is_available"];

            $variant->update();

            redirect();
        }
    }

}


?>