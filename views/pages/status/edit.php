<?php
 // print_r($data);
?>

<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/status/update">

            <input type="hidden" name="id" value="<?php echo $data->id ?? "" ?>">

            <div class="mb-3">
                <label for="status_key" class="form-label">Status Key</label>
                <input
                    value="<?php echo $data->status_key ?? "" ?>"
                    type="text"
                    name="status_key"
                    class="form-control"
                    id="status_key"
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