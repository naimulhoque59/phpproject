<div class="col-12">
    <section class="m-card" aria-labelledby="user-list-title">

        <header class="m-card__header">
            <div>
                <h2 class="m-card__title" id="user-list-title">User List</h2>
                <p class="m-card__subtitle">Manage all registered users.</p>
            </div>

            <a href="<?php echo $base_url; ?>/user/create"
               class="m-btn m-btn--ghost"
               style="height:30px; padding:0 10px; font-size:12.5px;">
                Create User
            </a>
        </header>

        <table class="m-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="num">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            foreach ($data as $key => $user):

                $key++;

                $status = ($user->inactive == 1) ? "Inactive" : "Active";

                $statusClass = ($user->inactive == 1)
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

                            <?= htmlspecialchars($user->name) ?>

                        </span>
                    </td>

                    <td><?= htmlspecialchars($user->full_name) ?></td>

                    <td><?= htmlspecialchars($user->email) ?></td>

                    <td><?= htmlspecialchars($user->mobilenumber) ?></td>

                    <td><?= htmlspecialchars($user->role_name) ?></td>

                    <td>

                        <span class="trend-mini <?= $statusClass ?>">

                            <?php if($user->inactive == 1){ ?>

                                <i class="fa-solid fa-circle-xmark"></i>

                            <?php } else { ?>

                                <i class="fa-solid fa-circle-check"></i>

                            <?php } ?>

                            <?= $status ?>

                        </span>

                    </td>

                    <td class="num">

                        <div style="display:flex; gap:6px; justify-content:flex-end;">

                            <a href="<?= $base_url ?>/user/edit/<?= $user->id ?>"
                               class="m-btn m-btn--ghost"
                               style="height:30px;padding:0 10px;font-size:12px;">

                                <i class="fa-solid fa-pen-to-square"></i>

                            </a>

                            <a href="<?= $base_url ?>/user/delete/<?= $user->id ?>"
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