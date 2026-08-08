<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/supplier/save">

            <div class="mb-3">
                <label for="name" class="form-label">Supplier Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="mb-3">
                <label for="mobile" class="form-label">Mobile Number</label>
                <input type="text" name="mobile" class="form-control" id="mobile" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" id="email">
            </div>

            <div class="mb-3">
                <label for="bank_acc" class="form-label">Bank Account</label>
                <input type="text" name="bank_acc" class="form-control" id="bank_acc">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" class="form-control" id="address" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="shopaddress" class="form-label">Shop Address</label>
                <textarea name="shopaddress" class="form-control" id="shopaddress" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="material_type" class="form-label">Material Type</label>

                <select class="form-select" name="material_type" id="material_type">
                    <option value="fabric">Fabric</option>
                    <option value="thread">Thread</option>
                    <option value="dye">Dye</option>
                    <option value="padding">Padding</option>
                    <option value="leather">Leather</option>
                    <option value="rubber">Rubber</option>
                    <option value="synthetic">Synthetic</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <input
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