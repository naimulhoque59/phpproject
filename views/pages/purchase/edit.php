<?php
// print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url ?>/purchase/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="vendor_id" class="form-label">Supplier</label>

                <select class="form-select" name="vendor_id" id="vendor_id" required>

                    <?php foreach ($suppliers as $supplier) { ?>

                        <option value="<?= $supplier->id ?>"
                            <?= ($data->vendor_id == $supplier->id) ? "selected" : "" ?>>

                            <?= htmlspecialchars($supplier->name) ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">
                <label for="buying_date" class="form-label">Buying Date</label>
                <input value="<?php echo $data->buying_date ?? "" ?>"
                    type="date"
                    name="buying_date"
                    class="form-control"
                    id="buying_date"
                    required>
            </div>

            <div class="mb-3">
                <label for="delivery_date" class="form-label">Delivery Date</label>
                <input value="<?php echo $data->delivery_date ?? "" ?>"
                    type="date"
                    name="delivery_date"
                    class="form-control"
                    id="delivery_date"
                    required>
            </div>

            <div class="mb-3">
                <label for="delivery_address" class="form-label">Delivery Address</label>

                <textarea name="delivery_address"
                    class="form-control"
                    id="delivery_address"
                    rows="3"><?php echo $data->delivery_address ?? "" ?></textarea>

            </div>

            <div class="mb-3">
                <label for="status_id" class="form-label">Purchase Status</label>

                <select class="form-select" name="status_id" id="status_id" required>

                    <?php foreach ($statuses as $status) { ?>

                        <option value="<?= $status->id ?>"
                            <?= ($data->status_id == $status->id) ? "selected" : "" ?>>

                            <?= htmlspecialchars($status->status_key) ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">
                <label for="discount" class="form-label">Discount</label>
                <input value="<?php echo $data->discount ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="discount"
                    class="form-control"
                    id="discount">
            </div>

            <div class="mb-3">
                <label for="vat" class="form-label">VAT</label>
                <input value="<?php echo $data->vat ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="vat"
                    class="form-control"
                    id="vat">
            </div>

            <div class="mb-3">
                <label for="buying_total_amount" class="form-label">Total Amount</label>
                <input value="<?php echo $data->buying_total_amount ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="buying_total_amount"
                    class="form-control"
                    id="buying_total_amount"
                    readonly>
            </div>

            <div class="mb-3">
                <label for="paid_amount" class="form-label">Paid Amount</label>
                <input value="<?php echo $data->paid_amount ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="paid_amount"
                    class="form-control"
                    id="paid_amount">
            </div>
            <div class="card mt-4">

                <div class="card-header">

                    <h5>Purchase Details</h5>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                    <table class="table table-bordered" id="purchaseTable" style="min-width:700px;">

                        <thead>

                            <tr>

                                <th style="min-width:220px;">Product</th>

                                <th style="min-width:90px;">Qty</th>

                                <th style="min-width:120px;">Price</th>

                                <th style="min-width:120px;">Total</th>

                                <th style="min-width:110px;">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($details as $detail) { ?>

                                <tr>

                                    <td>

                                        <select
                                            name="product_id[]"
                                            class="form-control product">

                                            <?php foreach ($products as $product) { ?>

                                                <option

                                                    value="<?= $product->id ?>"

                                                    data-price="<?= $product->purchase_price ?>"

                                                    <?= $product->id == $detail->product_id ? "selected" : "" ?>>

                                                    <?= $product->name ?>

                                                </option>

                                            <?php } ?>

                                        </select>

                                    </td>

                                    <td>

                                        <input

                                            type="number"

                                            name="quantity[]"

                                            class="form-control quantity"

                                            value="<?= $detail->quantity ?>">

                                    </td>

                                    <td>

                                        <input

                                            type="number"

                                            name="product_price[]"

                                            class="form-control price"

                                            value="<?= $detail->product_price ?>">

                                    </td>

                                    <td>

                                        <input

                                            type="text"

                                            class="form-control total"

                                            value="<?= $detail->quantity * $detail->product_price ?>"

                                            readonly>

                                    </td>

                                    <td>

                                        <button

                                            type="button"

                                            class="btn btn-success addRow">

                                            +

                                        </button>

                                        <button

                                            type="button"

                                            class="btn btn-danger removeRow">

                                            -

                                        </button>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                    </div>

                </div>

            </div>

            <input type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Update">

        </form>
        <script>
            function calculateRow(row) {

                let qty = parseFloat(row.querySelector(".quantity").value) || 0;
                let price = parseFloat(row.querySelector(".price").value) || 0;

                let total = qty * price;

                row.querySelector(".total").value = total.toFixed(2);

                calculateGrandTotal();
            }

            function calculateGrandTotal() {

                let subtotal = 0;

                document.querySelectorAll(".total").forEach(function(item) {

                    subtotal += parseFloat(item.value) || 0;

                });

                let discount = parseFloat(document.getElementById("discount").value) || 0;
                let vat = parseFloat(document.getElementById("vat").value) || 0;
                let paid = parseFloat(document.getElementById("paid_amount").value) || 0;

                let afterDiscount = subtotal - discount;

                if (afterDiscount < 0) {
                    afterDiscount = 0;
                }

                let vatAmount = afterDiscount * vat / 100;

                let grandTotal = afterDiscount + vatAmount;

                document.getElementById("buying_total_amount").value =
                    grandTotal.toFixed(2);

            }

            document.addEventListener("input", function(e) {

                if (
                    e.target.classList.contains("quantity") ||
                    e.target.classList.contains("price")
                ) {

                    calculateRow(e.target.closest("tr"));

                }

            });

            document.addEventListener("change", function(e) {

                if (e.target.classList.contains("product")) {

                    let row = e.target.closest("tr");

                    let option = e.target.options[e.target.selectedIndex];

                    row.querySelector(".price").value =
                        option.getAttribute("data-price");

                    calculateRow(row);

                }

            });

            document.getElementById("discount")
                .addEventListener("input", calculateGrandTotal);

            document.getElementById("vat")
                .addEventListener("input", calculateGrandTotal);

            document.getElementById("paid_amount")
                .addEventListener("input", calculateGrandTotal);

            document.addEventListener("click", function(e) {

                if (e.target.classList.contains("addRow")) {

                    let tbody = document.querySelector("#purchaseTable tbody");

                    let clone = tbody.rows[0].cloneNode(true);

                    clone.querySelector(".product").selectedIndex = 0;
                    clone.querySelector(".quantity").value = 1;
                    clone.querySelector(".price").value = "";
                    clone.querySelector(".total").value = "";

                    tbody.appendChild(clone);

                }

            });

            document.addEventListener("click", function(e) {

                if (e.target.classList.contains("removeRow")) {

                    let tbody = document.querySelector("#purchaseTable tbody");

                    if (tbody.rows.length > 1) {

                        e.target.closest("tr").remove();

                        calculateGrandTotal();

                    }

                }

            });


            window.onload = function() {

                document.querySelectorAll("#purchaseTable tbody tr").forEach(function(row) {

                    calculateRow(row);

                });

            }
        </script>

    </div>
</div>