<?php
global $base_url;

?>

<form action="<?php echo $base_url ?>/order/save" method="post" enctype="multipart/form-data">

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
                        value="<?= $order_number ?>"
                        readonly>
                </div>

                <div class="col-md-3 mb-3">
                    <label>Customer</label>

                    <select name="customer_id" class="form-control" required>

                        <option value="">Select Customer</option>

                        <?php foreach ($customers as $customer) { ?>

                            <option value="<?= $customer->id ?>">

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
                        required>

                </div>

                <div class="col-md-3 mb-3">

                    <label>Delivery Date</label>

                    <input
                        type="date"
                        name="delivery_date"
                        class="form-control">

                </div>

            </div>



            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Status</label>

                    <select
                        name="status_id"
                        class="form-control">

                        <?php foreach ($statuses as $status) { ?>

                            <option value="<?= $status->id ?>">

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

                        <option value="FOB">FOB</option>

                        <option value="CIF">CIF</option>

                    </select>

                </div>

            </div>


            <div class="mb-3">

                <label>Delivery Address</label>

                <textarea
                    name="delivery_address"
                    class="form-control"
                    rows="3"></textarea>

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

                    <tr>

                        <td>

                            <select
    name="product_id[]"
    class="form-control product">

    <option value="">Select Product</option>

    <?php foreach($products as $product){ ?>

        <option
            value="<?= $product->id ?>"
            data-price="<?= $product->sales_price ?>"
            data-stock="<?= StockLedger::currentStock($product->id) ?>">

            <?= $product->name ?>

        </option>

    <?php } ?>

</select>

                        </td>

                        <td>

                            <select
                                name="variant_id[]"
                                class="form-control variant">

                                <option value="">Select Product First</option>

                                <?php foreach ($variants as $variant) { ?>

                                    <option
                                        value="<?= $variant->id ?>"
                                        data-product="<?= $variant->product_id ?>"
                                        hidden
                                        disabled>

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
                                min="1">

                                <small class="stockInfo text-success">

    Available Stock : 0

</small>

<br>

<small class="stockError text-danger"></small>

                        </td>

                        <td>

                            <input
                                type="number"
                                name="product_price[]"
                                class="form-control price"
                                readonly>

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control total"
                                readonly>

                        </td>

                        <td>

                            <textarea
                                name="client_specifications[]"
                                class="form-control"
                                rows="1"></textarea>

                        </td>

                        <td>

                            <input
                                type="file"
                                name="design_file[]"
                                class="form-control">

                        </td>

                        <td>

                            <button
                                type="button"
                                class="btn btn-danger removeRow">

                                X

                            </button>

                        </td>

                    </tr>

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
                                    value="0">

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
                                    value="0">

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
                                    value="0">

                                <small id="paidError" class="text-danger"></small>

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
            id="btnSaveOrder"
            class="btn btn-primary"
            name="btn_submit">

            Save Order

        </button>

    </div>
    <script>
       document.addEventListener("change", function(e) {

    if (e.target.classList.contains("product")) {

        let option = e.target.options[e.target.selectedIndex];

        let row = e.target.closest("tr");

        // Auto Price
        row.querySelector(".price").value = option.dataset.price || 0;

        // Available Stock
        row.querySelector(".stockInfo").innerHTML =
            "Available Stock : " + (option.dataset.stock || 0);

        filterVariants(row);

        calculateRow(row);

        checkStock(row);

        mergeDuplicateRow(row);

    }

    if (e.target.classList.contains("variant")) {

        let row = e.target.closest("tr");

        checkStock(row);

        mergeDuplicateRow(row);

    }

});

function filterVariants(row) {

    let productId = row.querySelector(".product").value;
    let variantSelect = row.querySelector(".variant");

    Array.from(variantSelect.options).forEach(function(opt) {

        if (!opt.value) {
            // placeholder option
            opt.hidden = false;
            opt.disabled = false;
            return;
        }

        let matches = productId && opt.dataset.product === productId;

        opt.hidden = !matches;
        opt.disabled = !matches;

    });

    let selected = variantSelect.options[variantSelect.selectedIndex];

    if (!productId || !selected || !selected.value || selected.dataset.product !== productId) {
        variantSelect.value = "";
    }

    variantSelect.options[0].textContent = productId ? "Select Variant" : "Select Product First";

}

     document.addEventListener("input", function(e) {

    if (
        e.target.classList.contains("qty") ||
        e.target.classList.contains("price")
    ) {

        let row = e.target.closest("tr");

        calculateRow(row);

        checkStock(row);

    }

});

        function calculateRow(row) {

            let qty = parseFloat(row.querySelector(".qty").value) || 0;

            let price = parseFloat(row.querySelector(".price").value) || 0;

            let total = qty * price;

            row.querySelector(".total").value = total.toFixed(2);

            calculate();

        }

        function checkStock(row) {

            let productSelect = row.querySelector(".product");
            let option = productSelect.options[productSelect.selectedIndex];
            let stock = parseFloat((option && option.dataset.stock) || 0);
            let qty = parseFloat(row.querySelector(".qty").value) || 0;
            let errorBox = row.querySelector(".stockError");
            let qtyInput = row.querySelector(".qty");

            let outOfStock = !!productSelect.value && qty > stock;

            if (outOfStock) {
                errorBox.textContent = "Out of stock";
                qtyInput.classList.add("is-invalid");
            } else {
                errorBox.textContent = "";
                qtyInput.classList.remove("is-invalid");
            }

            updateSaveButtonState();

            return !outOfStock;
        }

        function getRowKey(row) {

            let productSelect = row.querySelector(".product");
            let productId = productSelect.value;

            if (!productId) {
                return null;
            }

            let variantSelect = row.querySelector(".variant");

            let hasVariantOptions = Array.from(variantSelect.options).some(function (opt) {
                return opt.value && !opt.hidden;
            });

            let variantId = variantSelect.value;

            if (hasVariantOptions && !variantId) {
                // Product has variants but none picked yet - wait before merging
                return null;
            }

            return productId + "::" + variantId;
        }

        function mergeDuplicateRow(row) {

            let key = getRowKey(row);

            if (!key) {
                return;
            }

            let rows = Array.from(document.querySelectorAll("#orderTable tbody tr"));
            let currentIndex = rows.indexOf(row);

            for (let i = 0; i < rows.length; i++) {

                if (i === currentIndex) {
                    continue;
                }

                if (getRowKey(rows[i]) !== key) {
                    continue;
                }

                let targetRow = rows[i];

                let currentQty = parseFloat(row.querySelector(".qty").value) || 0;
                let targetQty = parseFloat(targetRow.querySelector(".qty").value) || 0;

                targetRow.querySelector(".qty").value = currentQty + targetQty;

                row.remove();

                calculateRow(targetRow);
                checkStock(targetRow);
                calculate();
                updateSaveButtonState();

                alert("This product/variant was already added. Quantities have been combined.");

                return;
            }
        }

        function updateSaveButtonState() {

            let hasOutOfStock = Array.from(
                document.querySelectorAll("#orderTable .stockError")
            ).some(function (el) {
                return el.textContent.trim() !== "";
            });

            let paidError = document.getElementById("paidError");
            let hasPaidError = !!(paidError && paidError.textContent.trim() !== "");

            document.getElementById("btnSaveOrder").disabled = hasOutOfStock || hasPaidError;
        }

        function calculate() {

            let subtotal = 0;

            document.querySelectorAll(".total").forEach(function(item) {

                subtotal += parseFloat(item.value) || 0;

            });

            document.getElementById("subtotal").value = subtotal.toFixed(2);

            let discount = parseFloat(document.getElementById("discount").value) || 0;

            let vatPercent = parseFloat(document.getElementById("vat").value) || 0;

            // Discount Apply
            let afterDiscount = subtotal - discount;

            if (afterDiscount < 0) {
                afterDiscount = 0;
            }

            // VAT Calculation
            let vatAmount = (afterDiscount * vatPercent) / 100;

            // Grand Total
            let grandTotal = afterDiscount + vatAmount;

            document.getElementById("grand_total").value = grandTotal.toFixed(2);

            // Paid Amount
            let paid = parseFloat(document.getElementById("paid").value) || 0;

            let paidInput = document.getElementById("paid");
            let paidError = document.getElementById("paidError");

            if (paid > grandTotal) {
                paidError.textContent = "Paid amount can't be higher than Grand Total";
                paidInput.classList.add("is-invalid");
            } else {
                paidError.textContent = "";
                paidInput.classList.remove("is-invalid");
            }

            let due = grandTotal - paid;

            if (due < 0) {
                due = 0;
            }

            document.getElementById("due").value = due.toFixed(2);

            updateSaveButtonState();

        }
        document.getElementById("addRow").onclick = function() {

            let tbody = document.querySelector("#orderTable tbody");

            let row = tbody.rows[0].cloneNode(true);

            row.querySelectorAll("input").forEach(function(input) {

                if (input.type != "file") {

                    input.value = "";

                }

            });
            row.querySelector(".qty").value = 1;
row.querySelector(".price").value = "";
row.querySelector(".total").value = "";

            row.querySelectorAll("textarea").forEach(function(t) {

                t.value = "";

            });

            row.querySelectorAll("select").forEach(function(s) {

                s.selectedIndex = 0;

            });

            filterVariants(row);

            row.querySelector(".stockError").textContent = "";
            row.querySelector(".qty").classList.remove("is-invalid");
            row.querySelector(".stockInfo").innerHTML = "Available Stock : 0";

            tbody.appendChild(row);

            updateSaveButtonState();

        }
      document.addEventListener("click", function(e) {

    const btn = e.target.closest(".removeRow");

    if (!btn) return;

    alert("Delete button clicked");

    let tbody = document.querySelector("#orderTable tbody");

    console.log("Rows:", tbody.rows.length);

    if (tbody.rows.length > 1) {

        btn.closest("tr").remove();

        calculate();

        updateSaveButtonState();

    } else {

        alert("At least one row is required.");

    }

});

        document.getElementById("discount").addEventListener("keyup", calculate);

        document.getElementById("vat").addEventListener("keyup", calculate);

        document.getElementById("paid").addEventListener("keyup", calculate);
        document.getElementById("discount").addEventListener("change", calculate);

        document.getElementById("vat").addEventListener("change", calculate);

        document.getElementById("paid").addEventListener("change", calculate);
        document.addEventListener("DOMContentLoaded", function() {

            calculate();

            document.querySelectorAll("#orderTable tbody tr").forEach(function (row) {
                checkStock(row);
            });

        });

        document.querySelector("form").addEventListener("submit", function (e) {

            let allOk = true;

            document.querySelectorAll("#orderTable tbody tr").forEach(function (row) {
                if (!checkStock(row)) {
                    allOk = false;
                }
            });

            calculate();

            let paid = parseFloat(document.getElementById("paid").value) || 0;
            let grandTotal = parseFloat(document.getElementById("grand_total").value) || 0;

            if (paid > grandTotal) {
                allOk = false;
            }

            if (!allOk) {
                e.preventDefault();

                if (paid > grandTotal) {
                    alert("Paid amount can't be higher than Grand Total.");
                } else {
                    alert("One or more items are out of stock. Please adjust the quantity before saving.");
                }
            }

        });

    </script>
</form>
