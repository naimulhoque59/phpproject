<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/category/save">

            <div class="mb-3">
                <label for="category_name" class="form-label">Category Name</label>

                <input
                    type="text"
                    name="category_name"
                    class="form-control"
                    id="category_name"
                    placeholder="Enter Category Name"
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