<div class="col-12">
    <section class="m-card" aria-labelledby="order-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="order-list-title">Order List</h2>
                <p class="m-card__subtitle">Manage customer purchase orders.</p>
            </div>

            <a href="<?php echo $base_url; ?>/order/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Order
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Order No</th>
                    <th>Customer</th>
                    <th>Buying Date</th>
                    <th>Delivery Date</th>
                    <th>Incoterms</th>
                    <th>Total Amount</th>
                    <th>Paid</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach($data as $key => $order):

                $key++;

                $statusClass = (strtolower($order->status_key) == "cancelled")
                    ? "trend-mini--down"
                    : "trend-mini--up";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-file-invoice"></i>
                            </span>

                            <?= htmlspecialchars($order->order_number) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($order->customer_name) ?></td>

                    <td><?= htmlspecialchars($order->buying_date) ?></td>

                    <td><?= htmlspecialchars($order->delivery_date) ?></td>

                    <td><?= htmlspecialchars($order->incoterms) ?></td>

                    <td><?= number_format($order->buying_total_amount,2) ?></td>

                    <td><?= number_format($order->paid_amount,2) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if(strtolower($order->status_key)=="cancelled"){ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } else { ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php } ?>

                            <?= htmlspecialchars($order->status_key) ?>

                        </span>

                    </td>

                    <td class="num">

                        <a href="<?= $base_url ?>/order/edit/<?= $order->id ?>"
                           class="m-btn m-btn--ghost"
                           style="height:30px;padding:0 10px;font-size:12px;">

                            <i class="fa-solid fa-pen-to-square"></i>

                        </a>

                        <?php if (!empty($order->invoice_id)) { ?>
                            <a href="<?= $base_url ?>/invoice/show/<?= $order->invoice_id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-file-invoice-dollar"></i>

                            </a>
                        <?php } ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </section>
</div>
