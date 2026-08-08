<div class="col-12">
    <section class="m-card" aria-labelledby="warehouse-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="warehouse-list-title">Warehouse List</h2>
                <p class="m-card__subtitle">Manage warehouse locations and assign responsible users.</p>
            </div>

            <a href="<?php echo $base_url; ?>/warehouse/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Warehouse
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Warehouse</th>
                    <th>Manager</th>
                    <th>Assigned User</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($data as $key => $warehouse): ?>

                <tr>

                    <td><?= ++$key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </span>

                            <?= htmlspecialchars($warehouse->name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($warehouse->manager_name) ?></td>

                    <td><?= htmlspecialchars($warehouse->user_name) ?></td>

                    <td><?= htmlspecialchars($warehouse->contact_number) ?></td>

                    <td><?= htmlspecialchars($warehouse->email) ?></td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/warehouse/edit/<?= $warehouse->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/warehouse/delete/<?= $warehouse->id ?>"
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