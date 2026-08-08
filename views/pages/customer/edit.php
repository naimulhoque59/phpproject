<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/customer/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Customer Name</label>
                <input
                    value="<?php echo $data->name ?? "" ?>"
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    required>
            </div>

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input
                    value="<?php echo $data->full_name ?? "" ?>"
                    type="text"
                    name="full_name"
                    class="form-control"
                    id="full_name"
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
                <label for="phone" class="form-label">Phone Number</label>
                <input
                    value="<?php echo $data->phone ?? "" ?>"
                    type="text"
                    name="phone"
                    class="form-control"
                    id="phone"
                    required>
            </div>

            <div class="mb-3">
                <label for="company_name" class="form-label">Company Name</label>
                <input
                    value="<?php echo $data->company_name ?? "" ?>"
                    type="text"
                    name="company_name"
                    class="form-control"
                    id="company_name">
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
                <label for="city" class="form-label">City</label>
                <input
                    value="<?php echo $data->city ?? "" ?>"
                    type="text"
                    name="city"
                    class="form-control"
                    id="city">
            </div>

            <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input
                    value="<?php echo $data->country ?? "" ?>"
                    type="text"
                    name="country"
                    class="form-control"
                    id="country">
            </div>

            <div class="mb-3">
                <label for="inactive" class="form-label">Status</label>

                <select class="form-select" name="inactive" id="inactive">

                    <option value="0" <?php echo (isset($data->inactive) && $data->inactive == 0) ? "selected" : "" ?>>
                        Active
                    </option>

                    <option value="1" <?php echo (isset($data->inactive) && $data->inactive == 1) ? "selected" : "" ?>>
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