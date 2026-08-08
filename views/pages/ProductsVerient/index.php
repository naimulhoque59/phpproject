<div class="col-12">
    <section class="m-card" aria-labelledby="variant-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="variant-list-title">Product Variant List</h2>
                <p class="m-card__subtitle">Manage product sizes, colors, and SKUs.</p>
            </div>

            <a href="<?php echo $base_url; ?>/ProductsVerient/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Variant
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>SKU</th>
                    <th>Additional Price</th>
                    <th>Availability</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach($data as $key => $variant):

                $key++;

                $status = ($variant->is_available == 1) ? "Available" : "Unavailable";

                $statusClass = ($variant->is_available == 1)
                    ? "trend-mini--up"
                    : "trend-mini--down";
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">
                            <span class="row-product__icon">
                                <i class="fa-solid fa-box"></i>
                            </span>

                            <?= htmlspecialchars($variant->product_name) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($variant->size) ?></td>
                    <td><?= htmlspecialchars($variant->color) ?></td>
                    <td><?= htmlspecialchars($variant->sku) ?></td>
                    <td><?= number_format($variant->additional_price, 2) ?></td>

                    <td>
                        <span class="trend-mini <?= $statusClass ?>">
                            <?php if($variant->is_available == 1){ ?>
                                <i class="fa-solid fa-circle-check"></i>
                            <?php } else { ?>
                                <i class="fa-solid fa-circle-xmark"></i>
                            <?php } ?>

                            <?= $status ?>
                        </span>
                    </td>

                    <td class="num">
                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/ProductsVerient/edit/<?= $variant->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <a href="<?= $base_url ?>/ProductsVerient/delete/<?= $variant->id ?>"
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