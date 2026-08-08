<div class="col-12">
    <section class="m-card" aria-labelledby="factory-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="factory-list-title">Garments Factory List</h2>
                <p class="m-card__subtitle">Manage your garment factory partners.</p>
            </div>

            <a href="<?php echo $base_url; ?>/garment/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Factory
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Factory</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Capacity</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $factory):

                $key++;

                $statusClass = ($factory->status == "Active")
                    ? "trend-mini--up"
                    : "trend-mini--down";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-industry"></i>
                            </span>

                            <?= htmlspecialchars($factory->factory_name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($factory->contact_person) ?></td>

                    <td><?= htmlspecialchars($factory->phone) ?></td>

                    <td><?= htmlspecialchars($factory->city) ?></td>

                    <td><?= number_format($factory->capacity_units) ?></td>

                    <td><?= htmlspecialchars($factory->rating) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if($factory->status=="Active"){ ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php }else{ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } ?>

                            <?= htmlspecialchars($factory->status) ?>

                        </span>

                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/garment/edit/<?= $factory->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/garment/delete/<?= $factory->id ?>"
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