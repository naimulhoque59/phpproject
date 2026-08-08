<?php

class CategoryController
{

    function index()
    {
        $data = Category::all();
        view("", compact("data"));
    }

    function create()
    {
        view("");
    }

    function save()
    {

        if (isset($_POST["btn_submit"])) {

            $category = new Category();

            $category->category_name = $_POST["category_name"];

            $category->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Category::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Category::find($_GET["id"]);

        view("", compact("data"));
    }

    function update()
    {

        if (isset($_POST["btn_submit"])) {

            $category = new Category();

            $category->id = $_POST["id"];
            $category->category_name = $_POST["category_name"];

            $category->update();

            redirect();
        }
    }

}
?>