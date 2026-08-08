<?php
 // print_r($data);

?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/product/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input
                    value="<?php echo $data->name ?? "" ?>"
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    required>
            </div>

            <div class="mb-3">
                <label for="purchase_price" class="form-label">Purchase Price</label>
                <input
                    value="<?php echo $data->purchase_price ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="purchase_price"
                    class="form-control"
                    id="purchase_price"
                    required>
            </div>

            <div class="mb-3">
                <label for="sales_price" class="form-label">Sales Price</label>
                <input
                    value="<?php echo $data->sales_price ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="sales_price"
                    class="form-control"
                    id="sales_price"
                    required>
            </div>

            <div class="mb-3">
                <label for="uom" class="form-label">Unit of Measure (UOM)</label>

                <select class="form-select" name="uom" id="uom">

                    <option value="pcs" <?= ($data->uom=="pcs") ? "selected" : "" ?>>PCS</option>

                    <option value="kg" <?= ($data->uom=="kg") ? "selected" : "" ?>>KG</option>

                    <option value="meters" <?= ($data->uom=="meters") ? "selected" : "" ?>>Meters</option>

                    <option value="rolls" <?= ($data->uom=="rolls") ? "selected" : "" ?>>Rolls</option>

                    <option value="yards" <?= ($data->uom=="yards") ? "selected" : "" ?>>Yards</option>

                </select>

            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>

                <select class="form-select" name="category_id" id="category_id">

                    <?php foreach($categories as $category){ ?>

                        <option
                            value="<?= $category->id ?>"
                            <?= ($data->category_id == $category->id) ? "selected" : "" ?>>

                            <?= htmlspecialchars($category->category_name) ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">
                <label for="brand_id" class="form-label">Brand ID</label>
                <input
                    value="<?php echo $data->brand_id ?? "" ?>"
                    type="number"
                    name="brand_id"
                    class="form-control"
                    id="brand_id">
            </div>

            <div class="mb-3">
                <label for="moq" class="form-label">Minimum Order Quantity (MOQ)</label>
                <input
                    value="<?php echo $data->moq ?? "" ?>"
                    type="number"
                    name="moq"
                    class="form-control"
                    id="moq">
            </div>

            <div class="mb-3">
                <label for="product_photo" class="form-label">Product Photo</label>
                <input
                    value="<?php echo $data->product_photo ?? "" ?>"
                    type="text"
                    name="product_photo"
                    class="form-control"
                    id="product_photo">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    id="description"
                    rows="4"><?php echo $data->description ?? "" ?></textarea>

            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>

                <select class="form-select" name="status" id="status">

                    <option value="Active"
                        <?= ($data->status=="Active") ? "selected" : "" ?>>
                        Active
                    </option>

                    <option value="Inactive"
                        <?= ($data->status=="Inactive") ? "selected" : "" ?>>
                        Inactive
                    </option>

                </select>

            </div>

            <input
                type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Update">

        </form>

    </div>
</div>