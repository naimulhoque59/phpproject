<div class="col-12">
    <section class="m-card" aria-labelledby="category-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="category-list-title">Category List</h2>
            </div>

            <a href="<?php echo $base_url; ?>/category/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create Category
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Category Name</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $category):

                $key++;
            ?>

                <tr>

                    <td><?= $key ?></td>

                    <td>
                        <span class="row-product">

                            <span class="row-product__icon">
                                <i class="fa-solid fa-layer-group"></i>
                            </span>

                            <?= htmlspecialchars($category->category_name) ?>

                        </span>
                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/category/edit/<?= $category->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/category/delete/<?= $category->id ?>"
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