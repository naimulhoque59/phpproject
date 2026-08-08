
<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/role/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="name" class="form-label">Role Name</label>

                <input
                    value="<?php echo $data->name ?? "" ?>"
                    type="text"
                    name="name"
                    class="form-control"
                    id="name"
                    required>
            </div>

            <input
                type="submit"
                name="btn_submit"
                class="btn btn-primary"
                value="Update">

        </form>

    </div>
</div>