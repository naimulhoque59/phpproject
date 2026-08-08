<div class="card">
    <div class="card-body">

        <form method="post" action="<?php echo $base_url?>/status/save">

            <div class="mb-3">
                <label for="status_key" class="form-label">Status Key</label>
                <input type="text"
                       name="status_key"
                       class="form-control"
                       id="status_key"
                       placeholder="Enter Status Key"
                       required>
            </div>

            <input type="submit"
                   name="btn_submit"
                   class="btn btn-primary"
                   value="Submit">

        </form>

    </div>
</div>