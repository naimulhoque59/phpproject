<div class="col-12">
    <section class="m-card" aria-labelledby="product-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="product-list-title">Product List</h2>
                <p class="m-card__subtitle">Manage your product catalog.</p>
            </div>

            <a href="<?php echo $base_url; ?>/product/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Product
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Purchase Price</th>
                    <th>Sales Price</th>
                    <th>UOM</th>
                    <th>MOQ</th>
                    <th>Status</th>
                    <th>Current Stock</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $product):

                $key++;

                $statusClass = ($product->status == "Active")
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

                            <?= htmlspecialchars($product->name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($product->category_name) ?></td>

                    <td><?= number_format($product->purchase_price, 2) ?></td>

                    <td><?= number_format($product->sales_price, 2) ?></td>

                    <td><?= htmlspecialchars($product->uom) ?></td>

                    <td><?= htmlspecialchars($product->moq) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if($product->status == "Active"){ ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php } else { ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } ?>

                            <?= htmlspecialchars($product->status) ?>

                        </span>

                    </td>
<td>

    <?= StockLedger::currentStock($product->id); ?>

</td>
                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/product/edit/<?= $product->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/product/delete/<?= $product->id ?>"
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