<div class="col-12">
    <section class="m-card" aria-labelledby="customer-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="customer-list-title">Customer List</h2>
                <p class="m-card__subtitle">Create your client database.</p>
            </div>

            <a href="<?php echo $base_url; ?>/customer/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Customer
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>City</th>
                    <th>Country</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $customer):

                $key++;

                $status = ($customer->inactive == 1) ? "Inactive" : "Active";
                $statusClass = ($customer->inactive == 1)
                    ? "trend-mini--down"
                    : "trend-mini--up";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-user"></i>
                            </span>

                            <?= htmlspecialchars($customer->name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($customer->company_name) ?></td>

                    <td><?= htmlspecialchars($customer->email) ?></td>

                    <td><?= htmlspecialchars($customer->phone) ?></td>

                    <td><?= htmlspecialchars($customer->city) ?></td>

                    <td><?= htmlspecialchars($customer->country) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if($customer->inactive == 1){ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } else { ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php } ?>

                            <?= $status ?>

                        </span>

                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/customer/edit/<?= $customer->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/customer/delete/<?= $customer->id ?>"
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