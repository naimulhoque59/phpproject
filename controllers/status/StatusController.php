<?php

class StatusController
{

    function index()
    {
        $data = Status::all();
        view("", compact("data"));
    }

    function create()
    {
        view("");
    }

    function save()
    {

        if (isset($_POST["btn_submit"])) {

            $status = new Status();

            $status->status_key = $_POST["status_key"];

            $status->create();

            redirect();
        }
    }

    function delete()
    {

        $id = $_GET["id"];

        Status::delete($id);

        redirect();
    }

    function edit()
    {

        $data = Status::find($_GET["id"]);

        view("", compact("data"));
    }

    function update()
    {

        if (isset($_POST["btn_submit"])) {

            $status = new Status();

            $status->id = $_POST["id"];
            $status->status_key = $_POST["status_key"];

            $status->update();

            redirect();
        }
    }

}
?>