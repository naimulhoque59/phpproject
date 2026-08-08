<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/ProductsVerient/save">

            <div class="mb-3">
                <label for="product_id" class="form-label">Product</label>

                <select class="form-select" name="product_id" id="product_id" required>

                    <option value="">Select Product</option>

                    <?php foreach($products as $product){ ?>

                        <option value="<?= $product->id ?>">
                            <?= htmlspecialchars($product->name) ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="size" class="form-label">Size</label>
                <input
                    type="text"
                    name="size"
                    class="form-control"
                    id="size"
                    placeholder="e.g. S, M, L, XL"
                    required>
            </div>

            <div class="mb-3">
                <label for="color" class="form-label">Color</label>
                <input
                    type="text"
                    name="color"
                    class="form-control"
                    id="color"
                    placeholder="e.g. Red, Blue, Black"
                    required>
            </div>

            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input
                    type="text"
                    name="sku"
                    class="form-control"
                    id="sku"
                    required>
            </div>

            <div class="mb-3">
                <label for="additional_price" class="form-label">Additional Price</label>
                <input
                    type="number"
                    step="0.0001"
                    name="additional_price"
                    class="form-control"
                    id="additional_price"
                    value="0.0000">
            </div>

            <div class="mb-3">
                <label for="is_available" class="form-label">Availability</label>

                <select class="form-select" name="is_available" id="is_available">
                    <option value="1" selected>Available</option>
                    <option value="0">Unavailable</option>
                </select>
            </div>

            <input
                type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Submit">

        </form>

    </div>
</div>