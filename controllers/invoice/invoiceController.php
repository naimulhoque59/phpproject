<?php

class InvoiceController
{
    function index()
    {
        $data = Invoice::all();

        view("", compact("data"));
    }

    function show()
    {
        $id = $_GET["id"];
        $data = Invoice::find($id);

        view("", compact("data"));
    }
}

?>
