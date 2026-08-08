<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/role/save">

            <div class="mb-3">
                <label for="name" class="form-label">Role Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    placeholder="Enter Role Name"
                    required>
            </div>

            <input
                type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Submit">

        </form>

    </div>
</div>