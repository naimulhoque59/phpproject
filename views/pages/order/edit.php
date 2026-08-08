<?php
global $base_url;
?>

<form action="<?php echo $base_url ?>/order/update" method="post" enctype="multipart/form-data">
    <input
        type="hidden"
        name="id"
        value="<?= $data->id ?>">
    <div class="card">

        <div class="card-header">
            <h3>Create New Order</h3>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 mb-3">
                    <label>Order Number</label>

                    <input
                        type="text"
                        name="order_number"
                        class="form-control"
                        value="<?= $data->order_number ?>"
                        readonly>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Customer</label>

                    <select name="customer_id" class="form-control">

                        <?php foreach ($customers as $customer) { ?>

                            <option
                                value="<?= $customer->id ?>"
                                <?= ($customer->id == $data->customer_id) ? "selected" : "" ?>>

                                <?= $customer->company_name ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="col-md-3 mb-3">

                    <label>Buying Date</label>

                    <input
                        type="date"
                        name="buying_date"
                        class="form-control"
                        value="<?= $data->buying_date ?>"
                        required>

                </div>

                <div class="col-md-3 mb-3">

                    <label>Delivery Date</label>

                    <input
                        type="date"
                        name="delivery_date"
                        class="form-control"
                        value="<?= $data->delivery_date ?>"
                        required>

                </div>

            </div>



            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Status</label>

                    <select
                        name="status_id"
                        class="form-control">

                        <?php foreach ($statuses as $status) { ?>

                            <option
                                value="<?= $status->id ?>"
                                <?= ($status->id == $data->status_id) ? "selected" : "" ?>>

                                <?= $status->status_key ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Incoterms</label>

                    <select
                        name="incoterms"
                        class="form-control">

                        <option
                            value="FOB"
                            <?= ($data->incoterms == "FOB") ? "selected" : "" ?>>

                            FOB

                        </option>

                        <option
                            value="CIF"
                            <?= ($data->incoterms == "CIF") ? "selected" : "" ?>>

                            CIF

                        </option>

                    </select>

                </div>

            </div>


            <div class="mb-3">

                <label>Delivery Address</label>

                <textarea
                    name="delivery_address"
                    class="form-control"
                    rows="3"><?= $data->delivery_address ?></textarea>

            </div>

        </div>

    </div>


    <br>


    <div class="card">

        <div class="card-header d-flex justify-content-between">

            <h4>Order Details</h4>

            <button
                type="button"
                class="btn btn-success"
                id="addRow">

                + Add Product

            </button>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered" id="orderTable" style="min-width:1000px;">

                <thead>

                    <tr>

                        <th style="min-width:180px;">Product</th>

                        <th style="min-width:150px;">Variant</th>

                        <th style="min-width:100px;">Qty</th>

                        <th style="min-width:100px;">Price</th>

                        <th style="min-width:100px;">Line Total</th>

                        <th style="min-width:160px;">Specification</th>

                        <th style="min-width:140px;">Design</th>

                        <th style="min-width:90px;">Action</th>

                    </tr>

                </thead>
               
                <tbody>

                    <?php foreach ($details as $detail) { ?>

                        <tr>

                            <td>

                                <select
                                    name="product_id[]"
                                    class="form-control product">

                                    <option value="">Select Product</option>

                                    <?php foreach ($products as $product) { ?>

                                        <option
                                            value="<?= $product->id ?>"
                                            data-price="<?= $product->purchase_price ?>"
                                            <?= ($product->id == $detail->product_id) ? "selected" : "" ?>>

                                            <?= $product->name ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </td>

                            <td>

                                <select
                                    name="variant_id[]"
                                    class="form-control variant">

                                    <option value="">Select Variant</option>

                                    <?php foreach ($variants as $variant) { ?>

                                        <option
                                            value="<?= $variant->id ?>"
                                            data-product="<?= $variant->product_id ?>"
                                            <?= ($variant->id == $detail->variant_id) ? "selected" : "" ?>>

                                            <?= $variant->size ?>

                                            |

                                            <?= $variant->color ?>

                                            |

                                            <?= $variant->sku ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </td>

                            <td>

                                <input
                                    type="number"
                                    name="quantity[]"
                                    class="form-control qty"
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
                                    type="number"
                                    class="form-control total"
                                    value="<?= $detail->quantity * $detail->product_price ?>"
                                    readonly>

                            </td>

                            <td>

                                <textarea
                                    name="client_specifications[]"
                                    class="form-control"><?= htmlspecialchars($detail->client_specifications) ?></textarea>

                            </td>

                            <td>

                                <input
                                    type="file"
                                    name="design_file[]"
                                    class="form-control">

                                <?php if (!empty($detail->design_file_path)) { ?>

                                    <small class="text-success">

                                        Current File:
                                        <?= basename($detail->design_file_path) ?>

                                    </small>

                                <?php } ?>

                            </td>

                            <td>

                                <button
                                    type="button"
                                    class="btn btn-danger removeRow">

                                    X

                                </button>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>


    <br>


    <div class="card">

        <div class="card-body">

            <div class="row">

                <div class="col-md-12">

                    <table class="table">

                        <tr>

                            <th>Subtotal</th>

                            <td>

                                <input
                                    type="number"
                                    id="subtotal"
                                    class="form-control"
                                    readonly>

                            </td>

                        </tr>

                        <tr>

                            <th>Discount</th>

                            <td>

                                <input
                                    type="number"
                                    id="discount"
                                    name="discount"
                                    class="form-control"
                                    value="<?= $data->discount ?>">

                            </td>

                        </tr>

                        <tr>

                            <th>VAT (%)</th>

                            <td>

                                <input
                                    type="number"
                                    id="vat"
                                    name="vat"
                                    class="form-control"
                                    value="<?= $data->vat ?>">

                            </td>

                        </tr>

                        <tr>

                            <th>Grand Total</th>

                            <td>

                                <input
                                    type="number"
                                    id="grand_total"
                                    name="buying_total_amount"
                                    class="form-control"
                                    readonly>

                            </td>

                        </tr>

                        <tr>

                            <th>Paid Amount</th>

                            <td>

                                <input
                                    type="number"
                                    id="paid"
                                    name="paid_amount"
                                    class="form-control"
                                    value="<?= $data->paid_amount ?>">

                            </td>

                        </tr>

                        <tr>

                            <th>Due Amount</th>

                            <td>

                                <input
                                    type="number"
                                    id="due"
                                    class="form-control"
                                    readonly>

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <div class="mt-3">

        <button
            type="submit"
            name="btn_submit"
            class="btn btn-primary">

            Update Order

        </button>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll("#orderTable tbody tr").forEach(function(row) {
                filterVariants(row, true);
                calculateRow(row);
            });

        });

        document.addEventListener("change", function(e) {

            if (e.target.classList.contains("product")) {

                let option = e.target.options[e.target.selectedIndex];

                let price = option.dataset.price || 0;

                let row = e.target.closest("tr");

                row.querySelector(".price").value = price;

                filterVariants(row);

                calculateRow(row);

            }

        });

        function filterVariants(row, keepCurrent) {

            let productId = row.querySelector(".product").value;
            let variantSelect = row.querySelector(".variant");
            let currentValue = variantSelect.value;

            Array.from(variantSelect.options).forEach(function(opt) {

                if (!opt.value) {
                    opt.hidden = false;
                    opt.disabled = false;
                    return;
                }

                let matches = productId && opt.dataset.product === productId;

                opt.hidden = !matches;
                opt.disabled = !matches;

            });

            if (keepCurrent) {
                // Preserve the variant already saved for this order line
                variantSelect.value = currentValue;
            }

            let selected = variantSelect.options[variantSelect.selectedIndex];

            if (!productId || !selected || !selected.value || selected.dataset.product !== productId) {
                variantSelect.value = "";
            }

        }

        document.addEventListener("keyup", function(e) {

            if (e.target.classList.contains("qty")) {

                let row = e.target.closest("tr");

                calculateRow(row);

            }

        });

        function calculateRow(row) {

            let qty = parseFloat(row.querySelector(".qty").value) || 0;

            let price = parseFloat(row.querySelector(".price").value) || 0;

            let total = qty * price;

            row.querySelector(".total").value = total.toFixed(2);

            calculate();

        }

        function calculate() {

            let subtotal = 0;

            document.querySelectorAll(".total").forEach(function(item) {

                subtotal += parseFloat(item.value) || 0;

            });

            document.getElementById("subtotal").value = subtotal.toFixed(2);

            let discount = parseFloat(document.getElementById("discount").value) || 0;

            let vat = parseFloat(document.getElementById("vat").value) || 0;

            let afterDiscount = subtotal - discount;

            if (afterDiscount < 0) {
                afterDiscount = 0;
            }

            let vatAmount = (afterDiscount * vat) / 100;

            let grandTotal = afterDiscount + vatAmount;

            document.getElementById("grand_total").value = grandTotal.toFixed(2);

            let paid = parseFloat(document.getElementById("paid").value) || 0;

            let due = grandTotal - paid;

            if (due < 0) {
                due = 0;
            }

            document.getElementById("due").value = due.toFixed(2);

        }
        document.getElementById("addRow").onclick = function() {

            let tbody = document.querySelector("#orderTable tbody");

            let row = tbody.rows[0].cloneNode(true);

            row.querySelectorAll("input").forEach(function(input) {

                if (input.type != "file") {

                    input.value = "";

                }

            });

            row.querySelectorAll("textarea").forEach(function(t) {

                t.value = "";

            });

            row.querySelectorAll("select").forEach(function(s) {

                s.selectedIndex = 0;

            });

            filterVariants(row);

            tbody.appendChild(row);

        }
        document.addEventListener("click", function(e) {

            if (e.target.classList.contains("removeRow")) {

                let tbody = document.querySelector("#orderTable tbody");

                if (tbody.rows.length > 1) {

                    e.target.closest("tr").remove();

                    calculate();

                }

            }

        });

        document.getElementById("discount").addEventListener("keyup", calculate);
        document.getElementById("vat").addEventListener("keyup", calculate);
        document.getElementById("paid").addEventListener("keyup", calculate);

        document.getElementById("discount").addEventListener("change", calculate);
        document.getElementById("vat").addEventListener("change", calculate);
        document.getElementById("paid").addEventListener("change", calculate);
    </script>
</form>