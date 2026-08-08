<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/supplier/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Supplier Name</label>
                <input
                    value="<?php echo $data->name ?? "" ?>"
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    required>
            </div>

            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input
                    value="<?php echo $data->mobile ?? "" ?>"
                    type="text"
                    name="mobile"
                    class="form-control"
                    id="mobile"
                    required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input
                    value="<?php echo $data->email ?? "" ?>"
                    type="email"
                    name="email"
                    class="form-control"
                    id="email">
            </div>

            <div class="mb-3">
                <label for="bank_acc" class="form-label">Bank Account</label>
                <input
                    value="<?php echo $data->bank_acc ?? "" ?>"
                    type="text"
                    name="bank_acc"
                    class="form-control"
                    id="bank_acc">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea
                    name="address"
                    class="form-control"
                    id="address"
                    rows="3"><?php echo $data->address ?? "" ?></textarea>
            </div>

            <div class="mb-3">
                <label for="shopaddress" class="form-label">Shop Address</label>
                <textarea
                    name="shopaddress"
                    class="form-control"
                    id="shopaddress"
                    rows="3"><?php echo $data->shopaddress ?? "" ?></textarea>
            </div>

            <div class="mb-3">
                <label for="material_type" class="form-label">Material Type</label>

                <select class="form-select" name="material_type" id="material_type">

                    <option value="fabric" <?php echo (isset($data->material_type) && $data->material_type=="fabric") ? "selected" : "" ?>>Fabric</option>

                    <option value="thread" <?php echo (isset($data->material_type) && $data->material_type=="thread") ? "selected" : "" ?>>Thread</option>

                    <option value="dye" <?php echo (isset($data->material_type) && $data->material_type=="dye") ? "selected" : "" ?>>Dye</option>

                    <option value="padding" <?php echo (isset($data->material_type) && $data->material_type=="padding") ? "selected" : "" ?>>Padding</option>

                    <option value="leather" <?php echo (isset($data->material_type) && $data->material_type=="leather") ? "selected" : "" ?>>Leather</option>

                    <option value="rubber" <?php echo (isset($data->material_type) && $data->material_type=="rubber") ? "selected" : "" ?>>Rubber</option>

                    <option value="synthetic" <?php echo (isset($data->material_type) && $data->material_type=="synthetic") ? "selected" : "" ?>>Synthetic</option>

                    <option value="accessories" <?php echo (isset($data->material_type) && $data->material_type=="accessories") ? "selected" : "" ?>>Accessories</option>

                </select>

            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <input
                    value="<?php echo $data->rating ?? "" ?>"
                    type="number"
                    step="0.01"
                    min="0"
                    max="5"
                    name="rating"
                    class="form-control"
                    id="rating">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>

                <select class="form-select" name="status" id="status">

                    <option value="Active" <?php echo (isset($data->status) && $data->status=="Active") ? "selected" : "" ?>>Active</option>

                    <option value="Inactive" <?php echo (isset($data->status) && $data->status=="Inactive") ? "selected" : "" ?>>Inactive</option>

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