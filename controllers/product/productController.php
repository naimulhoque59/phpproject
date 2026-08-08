<?php

class ProductController
{

    function index()
    {
        $data = Product::all();
        view("", compact("data"));
    }

    function create()
    {
        $categories = Category::all();

        view("", compact("categories"));
    }

    function save()
    {

        if(isset($_POST["btn_submit"])){

            $product = new Product();

            $product->name = $_POST["name"];
            $product->purchase_price = $_POST["purchase_price"];
            $product->sales_price = $_POST["sales_price"];
            $product->uom = $_POST["uom"];
            $product->description = $_POST["description"];
            $product->product_photo = $_POST["product_photo"];
            $product->brand_id = $_POST["brand_id"];
            $product->category_id = $_POST["category_id"];
            $product->moq = $_POST["moq"];
            $product->status = $_POST["status"];

            $product->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Product::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Product::find($_GET["id"]);
        $categories = Category::all();

        view("", compact("data","categories"));
    }

    function update()
    {

        if(isset($_POST["btn_submit"])){

            $product = new Product();

            $product->id = $_POST["id"];
            $product->name = $_POST["name"];
            $product->purchase_price = $_POST["purchase_price"];
            $product->sales_price = $_POST["sales_price"];
            $product->uom = $_POST["uom"];
            $product->description = $_POST["description"];
            $product->product_photo = $_POST["product_photo"];
            $product->brand_id = $_POST["brand_id"];
            $product->category_id = $_POST["category_id"];
            $product->moq = $_POST["moq"];
            $product->status = $_POST["status"];

            $product->update();

            redirect();
        }
    }

}

?>