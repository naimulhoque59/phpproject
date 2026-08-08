<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/garment/save">

            <div class="mb-3">
                <label for="factory_name" class="form-label">Factory Name</label>
                <input type="text" name="factory_name" class="form-control" id="factory_name" required>
            </div>

            <div class="mb-3">
                <label for="contact_person" class="form-label">Contact Person</label>
                <input type="text" name="contact_person" class="form-control" id="contact_person" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" id="phone" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" id="email">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Office Address</label>
                <textarea name="address" class="form-control" id="address" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" name="city" class="form-control" id="city">
            </div>

            <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input type="text" name="country" class="form-control" id="country">
            </div>

            <div class="mb-3">
                <label for="specialization" class="form-label">Specialization</label>
                <input type="text" name="specialization" class="form-control" id="specialization">
            </div>

            <div class="mb-3">
                <label for="capacity_units" class="form-label">Production Capacity (Units)</label>
                <input type="number" name="capacity_units" class="form-control" id="capacity_units">
            </div>

            <div class="mb-3">
                <label for="rating" class="form-label">Rating</label>
                <input type="number"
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