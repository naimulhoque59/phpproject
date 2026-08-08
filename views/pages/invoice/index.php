<div class="col-12">
    <section class="m-card" aria-labelledby="invoice-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="invoice-list-title">Invoices</h2>
                <p class="m-card__subtitle">All invoices generated from customer orders.</p>
            </div>

            <a href="<?php echo $base_url; ?>/order"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Go to Orders
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice No</th>
                    <th>Order No</th>
                    <th>Customer</th>
                    <th>Invoice Date</th>
                    <th>Due Date</th>
                    <th class="num">Total Payable</th>
                    <th class="num">Paid</th>
                    <th class="num">Balance Due</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($data)): ?>

                <tr>
                    <td colspan="11">No invoices have been generated yet.</td>
                </tr>

            <?php else: foreach ($data as $key => $invoice):

                $key++;

                $balance_due = max(0, (float) $invoice->total_payable - (float) $invoice->paid_amount);

                $status = strtolower($invoice->status);

                $statusClass = "trend-mini--up";
                $statusIcon  = "fa-circle-check";

                if ($status == "pending" || $status == "partial") {
                    $statusClass = "trend-mini--down";
                    $statusIcon  = "fa-circle-exclamation";
                } elseif ($status == "cancelled") {
                    $statusClass = "trend-mini--down";
                    $statusIcon  = "fa-circle-xmark";
                } elseif ($status == "draft") {
                    $statusClass = "trend-mini--down";
                    $statusIcon  = "fa-file-pen";
                }
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">
                            <span class="row-product__icon">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </span>

                            <?= htmlspecialchars($invoice->invoice_number) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($invoice->order_number) ?></td>

                    <td><?= htmlspecialchars($invoice->company_name ?: $invoice->customer_name) ?></td>

                    <td><?= htmlspecialchars($invoice->invoice_date) ?></td>

                    <td><?= htmlspecialchars($invoice->due_date) ?></td>

                    <td class="num"><?= number_format((float) $invoice->total_payable, 2) ?></td>

                    <td class="num"><?= number_format((float) $invoice->paid_amount, 2) ?></td>

                    <td class="num"><?= number_format($balance_due, 2) ?></td>

                    <td>
                        <span class="trend-mini <?= $statusClass ?>">
                            <i class="fa-solid <?= $statusIcon ?>"></i>
                            <?= htmlspecialchars($invoice->status) ?>
                        </span>
                    </td>

                    <td class="num">
                        <a href="<?= $base_url ?>/invoice/show/<?= $invoice->id ?>"
                           class="m-btn m-btn--ghost"
                           style="height:30px;padding:0 10px;font-size:12px;">

                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>

                </tr>

            <?php endforeach; endif; ?>

            </tbody>

        </table>

    </section>
</div>
