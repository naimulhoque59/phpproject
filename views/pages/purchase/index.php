<div class="col-12">
    <section class="m-card" aria-labelledby="purchase-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="purchase-list-title">Purchase List</h2>
                <p class="m-card__subtitle">Manage supplier purchase records.</p>
            </div>

            <a href="<?php echo $base_url; ?>/purchase/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Purchase
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Supplier</th>
                    <th>Buying Date</th>
                    <th>Delivery Date</th>
                    <th>Total Amount</th>
                    <th>Paid Amount</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach($data as $key => $purchase):

                $key++;

                $statusClass = (strtolower($purchase->status_key) == "cancelled")
                    ? "trend-mini--down"
                    : "trend-mini--up";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-truck"></i>
                            </span>

                            <?= htmlspecialchars($purchase->supplier_name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($purchase->buying_date) ?></td>

                    <td><?= htmlspecialchars($purchase->delivery_date) ?></td>

                    <td><?= number_format($purchase->buying_total_amount, 2) ?></td>

                    <td><?= number_format($purchase->paid_amount, 2) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if(strtolower($purchase->status_key) == "cancelled"){ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } else { ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php } ?>

                            <?= htmlspecialchars($purchase->status_key) ?>

                        </span>

                    </td>

                    <td class="num">

                        <a href="<?= $base_url ?>/purchase/edit/<?= $purchase->id ?>"
                           class="m-btn m-btn--ghost"
                           style="height:30px;padding:0 10px;font-size:12px;">

                            <i class="fa-solid fa-pen-to-square"></i>

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>
</div>