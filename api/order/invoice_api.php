<?php

class InvoiceApi
{
    function find($data)
    {
        header("Content-Type: application/json");

        $id = isset($data["id"]) ? (int) $data["id"] : 0;
        $payload = Invoice::printable($id);

        if (!$payload) {
            http_response_code(404);
            echo json_encode(["error" => "Invoice not found"]);
            return;
        }

        echo json_encode($payload);
    }
}

?>
