<?php

class UserController
{

    function index()
    {
        $data = User::all();
        view("", compact("data"));
    }

    function create()
    {
        $roles = Role::all();
        view("", compact("roles"));
    }

    function save()
    {

        if(isset($_POST["btn_submit"])){

            $name = trim($_POST["name"]);

            if(User::findByUsername($name)){

                $roles = Role::all();
                $error = "Username \"$name\" is already taken. Please choose another.";
                $old = $_POST;

                $_GET["method"] = "create";
                view("", compact("roles", "error", "old"));
                return;
            }

            $user = new User();

            $user->role_id = $_POST["role_id"];
            $user->name = $name;
            $user->full_name = $_POST["full_name"];
            $user->email = $_POST["email"];
            $user->password = password_hash($_POST["password"], PASSWORD_DEFAULT);
            $user->photo = $_POST["photo"];
            $user->mobilenumber = $_POST["mobilenumber"];
            $user->inactive = $_POST["inactive"];
            $user->ip_address = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $user->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        User::delete($id);

        redirect();
    }

    function edit()
    {

        $data = User::find($_GET["id"]);
        $roles = Role::all();

        view("", compact("data","roles"));
    }

    function update()
    {

        if(isset($_POST["btn_submit"])){

            $id = $_POST["id"];
            $name = trim($_POST["name"]);

            if(User::findByUsername($name, $id)){

                $data = User::find($id);
                $roles = Role::all();
                $error = "Username \"$name\" is already taken. Please choose another.";

                $_GET["method"] = "edit";
                view("", compact("data", "roles", "error"));
                return;
            }

            $existing = User::find($id);

            $user = new User();

            $user->id = $id;
            $user->role_id = $_POST["role_id"];
            $user->name = $name;
            $user->full_name = $_POST["full_name"];
            $user->email = $_POST["email"];

            $new_password = trim($_POST["password"]);
            $user->password = ($new_password !== "")
                ? password_hash($new_password, PASSWORD_DEFAULT)
                : $existing->password;

            $user->photo = $_POST["photo"];
            $user->mobilenumber = $_POST["mobilenumber"];
            $user->inactive = $_POST["inactive"];
            $user->ip_address = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            $user->update();

            redirect();
        }
    }

}

?>