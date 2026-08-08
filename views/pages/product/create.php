<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/product/save">

            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="mb-3">
                <label for="purchase_price" class="form-label">Purchase Price</label>
                <input type="number" step="0.0001" name="purchase_price" class="form-control" id="purchase_price" required>
            </div>

            <div class="mb-3">
                <label for="sales_price" class="form-label">Sales Price</label>
                <input type="number" step="0.0001" name="sales_price" class="form-control" id="sales_price" required>
            </div>

            <div class="mb-3">
                <label for="uom" class="form-label">Unit of Measure (UOM)</label>
                <select class="form-select" name="uom" id="uom" required>
                    <option value="">Select UOM</option>
                    <option value="pcs">PCS</option>
                    <option value="kg">KG</option>
                    <option value="meters">Meters</option>
                    <option value="rolls">Rolls</option>
                    <option value="yards">Yards</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>

                <select class="form-select" name="category_id" id="category_id" required>

                    <option value="">Select Category</option>

                    <?php foreach($categories as $category){ ?>

                        <option value="<?= $category->id ?>">
                            <?= htmlspecialchars($category->category_name) ?>
                        </option>

                    <?php } ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="brand_id" class="form-label">Brand ID</label>
                <input type="number" name="brand_id" class="form-control" id="brand_id">
            </div>

            <div class="mb-3">
                <label for="moq" class="form-label">Minimum Order Quantity (MOQ)</label>
                <input type="number" name="moq" class="form-control" id="moq">
            </div>

            <div class="mb-3">
                <label for="product_photo" class="form-label">Product Photo</label>
                <input type="text" name="product_photo" class="form-control" id="product_photo">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea
                    name="description"
                    class="form-control"
                    id="description"
                    rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>

                <select class="form-select" name="status" id="status">
                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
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