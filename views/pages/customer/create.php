<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/customer/save">

            <div class="mb-3">
                <label for="name" class="form-label">Customer Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
            </div>

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" id="full_name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" id="email">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" id="phone" required>
            </div>

            <div class="mb-3">
                <label for="company_name" class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" id="company_name">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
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
                <label for="inactive" class="form-label">Status</label>

                <select class="form-select" name="inactive" id="inactive">
                    <option value="0" selected>Active</option>
                    <option value="1">Inactive</option>
                </select>

            </div>

            <input type="submit" name="btn_submit" class="btn btn-primary" value="Submit">

        </form>

    </div>
</div>