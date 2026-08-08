<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/garment/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="factory_name" class="form-label">Factory Name</label>
                <input
                    value="<?php echo $data->factory_name ?? "" ?>"
                    type="text"
                    name="factory_name"
                    class="form-control"
                    id="factory_name"
                    required>
            </div>

            <div class="mb-3">
                <label for="contact_person" class="form-label">Contact Person</label>
                <input
                    value="<?php echo $data->contact_person ?? "" ?>"
                    type="text"
                    name="contact_person"
                    class="form-control"
                    id="contact_person"
                    required>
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
                <label for="email" class="form-label">Email Address</label>
                <input
                    value="<?php echo $data->email ?? "" ?>"
                    type="email"
                    name="email"
                    class="form-control"
                    id="email">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Office Address</label>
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
                <label for="specialization" class="form-label">Specialization</label>
                <input
                    value="<?php echo $data->specialization ?? "" ?>"
                    type="text"
                    name="specialization"
                    class="form-control"
                    id="specialization">
            </div>

            <div class="mb-3">
                <label for="capacity_units" class="form-label">Production Capacity (Units)</label>
                <input
                    value="<?php echo $data->capacity_units ?? "" ?>"
                    type="number"
                    name="capacity_units"
                    class="form-control"
                    id="capacity_units">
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

                    <option value="Active"
                        <?php echo (isset($data->status) && $data->status=="Active") ? "selected" : "" ?>>
                        Active
                    </option>

                    <option value="Inactive"
                        <?php echo (isset($data->status) && $data->status=="Inactive") ? "selected" : "" ?>>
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