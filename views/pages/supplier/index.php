<div class="col-12">
    <section class="m-card" aria-labelledby="supplier-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="supplier-list-title">Supplier List</h2>
                <p class="m-card__subtitle">Manage your supplier and vendor information.</p>
            </div>

            <a href="<?php echo $base_url; ?>/supplier/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Supplier
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Supplier</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Material</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $supplier):

                $key++;

                $statusClass = ($supplier->status == "Active")
                    ? "trend-mini--up"
                    : "trend-mini--down";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-truck"></i>
                            </span>

                            <?= htmlspecialchars($supplier->name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($supplier->mobile) ?></td>

                    <td><?= htmlspecialchars($supplier->email) ?></td>

                    <td><?= htmlspecialchars($supplier->material_type) ?></td>

                    <td><?= htmlspecialchars($supplier->rating) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if($supplier->status=="Active"){ ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php }else{ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } ?>

                            <?= htmlspecialchars($supplier->status) ?>

                        </span>

                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/supplier/edit/<?= $supplier->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/supplier/delete/<?= $supplier->id ?>"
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