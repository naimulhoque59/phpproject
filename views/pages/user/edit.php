<?php
global $base_url;
?>

<div class="col-12">
    <section class="m-card" aria-labelledby="user-edit-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="user-edit-title">Edit User</h2>
                <p class="m-card__subtitle">Update user details, role, or status.</p>
            </div>

            <a href="<?= $base_url ?>/user"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                <i class="fa-solid fa-arrow-left"></i>
                Back to List
            </a>
        </header>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="margin:16px 24px 0;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $base_url ?>/user/update" style="padding:20px 24px;" id="userForm">

            <input type="hidden" name="id" value="<?= $data->id ?? "" ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Username</label>
                    <input
                        value="<?= htmlspecialchars($data->name ?? "") ?>"
                        type="text"
                        name="name"
                        class="form-control"
                        id="name"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input
                        value="<?= htmlspecialchars($data->full_name ?? "") ?>"
                        type="text"
                        name="full_name"
                        class="form-control"
                        id="full_name"
                        required>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        value="<?= htmlspecialchars($data->email ?? "") ?>"
                        type="email"
                        name="email"
                        class="form-control"
                        id="email"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="mobilenumber" class="form-label">Mobile Number</label>
                    <input
                        value="<?= htmlspecialchars($data->mobilenumber ?? "") ?>"
                        type="text"
                        name="mobilenumber"
                        class="form-control"
                        id="mobilenumber"
                        required>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        New Password
                    </label>
                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            id="password"
                            minlength="6"
                            placeholder="Leave blank to keep current password">
                        <button type="button" class="btn btn-outline-secondary togglePassword" data-target="password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <small class="text-muted">Only fill this in if you want to change the password.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            id="confirm_password"
                            minlength="6"
                            placeholder="Repeat new password">
                        <button type="button" class="btn btn-outline-secondary togglePassword" data-target="confirm_password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <small id="passwordMatchError" class="text-danger"></small>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label for="role_id" class="form-label">Role</label>

                    <select class="form-select" name="role_id" id="role_id" required>

                        <?php foreach ($roles as $role) { ?>

                            <option
                                value="<?= $role->id ?>"
                                <?= ($data->role_id == $role->id) ? "selected" : "" ?>>

                                <?= htmlspecialchars(ucfirst($role->name)) ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="col-md-6 mb-3">
                    <label for="inactive" class="form-label">Status</label>

                    <select class="form-select" name="inactive" id="inactive">

                        <option
                            value="0"
                            <?= ($data->inactive == 0) ? "selected" : "" ?>>
                            Active
                        </option>

                        <option
                            value="1"
                            <?= ($data->inactive == 1) ? "selected" : "" ?>>
                            Inactive
                        </option>

                    </select>

                </div>

            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo Path / URL</label>
                <input
                    value="<?= htmlspecialchars($data->photo ?? "") ?>"
                    type="text"
                    name="photo"
                    class="form-control"
                    id="photo"
                    placeholder="e.g. assets/images/users/john.png">
            </div>

            <button
                type="submit"
                name="btn_submit"
                class="m-btn m-btn--primary"
                id="btnSaveUser">
                <i class="fa-solid fa-floppy-disk"></i>
                Update User
            </button>

        </form>

    </section>
</div>

<script>
    (function () {

        document.querySelectorAll(".togglePassword").forEach(function (btn) {
            btn.addEventListener("click", function () {
                var input = document.getElementById(btn.dataset.target);
                var icon = btn.querySelector("i");

                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                } else {
                    input.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            });
        });

        var form = document.getElementById("userForm");

        form.addEventListener("submit", function (e) {

            var password = document.getElementById("password").value;
            var confirm = document.getElementById("confirm_password").value;
            var errorBox = document.getElementById("passwordMatchError");

            if (password !== "" && password !== confirm) {
                e.preventDefault();
                errorBox.textContent = "Passwords do not match.";
                document.getElementById("confirm_password").classList.add("is-invalid");
            } else {
                errorBox.textContent = "";
                document.getElementById("confirm_password").classList.remove("is-invalid");
            }

        });

    })();
</script>
