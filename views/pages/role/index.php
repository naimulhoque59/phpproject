<div class="col-12">
    <section class="m-card" aria-labelledby="role-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="role-list-title">Role List</h2>
                <p class="m-card__subtitle">Set up your user access groups.</p>
            </div>

            <a href="<?php echo $base_url; ?>/role/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Role
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Role Name</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $role):

                $key++;
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </span>

                            <?= htmlspecialchars($role->name) ?>

                        </span>
                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/role/edit/<?= $role->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/role/delete/<?= $role->id ?>"
                               class="m-btn"
                               style="height:30px;padding:0 10px;font-size:12px;background:#ef4444;color:#fff;"
                               onclick="return confirm('Are you sure?')">

                                <i class="fa-solid fa-trash"></i>

                            </a>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>
</div>