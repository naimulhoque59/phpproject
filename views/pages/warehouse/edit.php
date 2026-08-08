<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/warehouse/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Warehouse Name</label>
                <input
                    value="<?php echo $data->name ?? "" ?>"
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    required>
            </div>

            <div class="mb-3">
                <label for="contact_number" class="form-label">Contact Number</label>
                <input
                    value="<?php echo $data->contact_number ?? "" ?>"
                    type="text"
                    name="contact_number"
                    class="form-control"
                    id="contact_number"
                    required>
            </div>

            <div class="mb-3">
                <label for="manager_name" class="form-label">Manager Name</label>
                <input
                    value="<?php echo $data->manager_name ?? "" ?>"
                    type="text"
                    name="manager_name"
                    class="form-control"
                    id="manager_name"
                    required>
            </div>

            <div class="mb-3">
                <label for="user_id" class="form-label">Assign User</label>

                <select class="form-select" name="user_id" id="user_id" required>

                    <?php foreach($users as $user){ ?>

                        <option
                            value="<?= $user->id ?>"
                            <?= ($data->user_id == $user->id) ? "selected" : "" ?>>

                            <?= htmlspecialchars($user->name) ?>

                        </option>

                    <?php } ?>

                </select>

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
                <label for="address" class="form-label">Address</label>

                <textarea
                    name="address"
                    class="form-control"
                    id="address"
                    rows="3"><?php echo $data->address ?? "" ?></textarea>

            </div>

            <input
                type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Update">

        </form>

    </div>
</div>