<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/ProductsVerient/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="product_id" class="form-label">Product</label>

                <select class="form-select" name="product_id" id="product_id" required>

                    <?php foreach($products as $product){ ?>

                        <option
                            value="<?= $product->id ?>"
                            <?= ($data->product_id == $product->id) ? "selected" : "" ?>>

                            <?= htmlspecialchars($product->name) ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">
                <label for="size" class="form-label">Size</label>
                <input
                    value="<?php echo $data->size ?? "" ?>"
                    type="text"
                    name="size"
                    class="form-control"
                    id="size"
                    required>
            </div>

            <div class="mb-3">
                <label for="color" class="form-label">Color</label>
                <input
                    value="<?php echo $data->color ?? "" ?>"
                    type="text"
                    name="color"
                    class="form-control"
                    id="color"
                    required>
            </div>

            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input
                    value="<?php echo $data->sku ?? "" ?>"
                    type="text"
                    name="sku"
                    class="form-control"
                    id="sku"
                    required>
            </div>

            <div class="mb-3">
                <label for="additional_price" class="form-label">Additional Price</label>
                <input
                    value="<?php echo $data->additional_price ?? "" ?>"
                    type="number"
                    step="0.0001"
                    name="additional_price"
                    class="form-control"
                    id="additional_price">
            </div>

            <div class="mb-3">
                <label for="is_available" class="form-label">Availability</label>

                <select class="form-select" name="is_available" id="is_available">

                    <option value="1"
                        <?= ($data->is_available == 1) ? "selected" : "" ?>>
                        Available
                    </option>

                    <option value="0"
                        <?= ($data->is_available == 0) ? "selected" : "" ?>>
                        Unavailable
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