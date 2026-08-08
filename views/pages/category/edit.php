<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/category/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="category_name" class="form-label">Category Name</label>

                <input
                    value="<?php echo $data->category_name ?? "" ?>"
                    type="text"
                    name="category_name"
                    class="form-control"
                    id="category_name"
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