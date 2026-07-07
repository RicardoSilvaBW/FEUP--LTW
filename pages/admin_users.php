<?php
declare(strict_types=1);

require_once __DIR__ . "/../utils/session.php";
$session = new Session();

if (!$session->logged_in() || !$session->is_admin()) {
    $session->add_message("error", "Access denied. Admins only.");
    header("Location: index.php");
    exit();
}

require_once __DIR__ . "/../database/connection.db.php";
require_once __DIR__ . "/../database/usermanager.class.php";

$db = getDatabaseConnection();

$roleFilter = $_GET["role"] ?? "all";
$statusFilter = $_GET["status"] ?? "all";

$users = UserManager::getFilteredUsers($db, $roleFilter, $statusFilter);
$stats = UserManager::getStats($db);

require_once __DIR__ . "/../templates/common.tpl.php";
drawHeader($session);
?>

<link rel="stylesheet" href="../css/admin_users.css">

<main class="admin-users">

    <section class="page-header">
        <div class="header-content">
            <a href="admin_dash.php" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
            <h1><i class="fa-solid fa-user-gear"></i> Manage Users</h1>
            <p>View, edit, and manage user accounts</p>
        </div>
        <div class="header-actions">
            <a href="admin_user_create.php" class="btn-secondary">
                <i class="fa-solid fa-plus"></i> Add New User
            </a>
        </div>
    </section>

    <section class="user-stats">
        <div class="stat-item">
            <span class="stat-number"><?= $stats["total_users"] ?></span>
            <span class="stat-label">Total Users</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $stats["active_users"] ?></span>
            <span class="stat-label">Active</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $stats["members"] ?></span>
            <span class="stat-label">Members</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $stats["trainers"] ?></span>
            <span class="stat-label">Trainers</span>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $stats["admins"] ?></span>
            <span class="stat-label">Admins</span>
        </div>
    </section>

    <section class="filters-section">
        <form method="GET" class="filters-form">
            <div class="filter-group">
                <label for="role">Role:</label>
                <select name="role" id="role" onchange="this.form.submit()">
                    <option value="all" <?= $roleFilter === "all"
                        ? "selected"
                        : "" ?>>All Roles</option>
                    <option value="member" <?= $roleFilter === "member"
                        ? "selected"
                        : "" ?>>Members</option>
                    <option value="trainer" <?= $roleFilter === "trainer"
                        ? "selected"
                        : "" ?>>Trainers</option>
                    <option value="admin" <?= $roleFilter === "admin"
                        ? "selected"
                        : "" ?>>Admins</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Status:</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="all" <?= $statusFilter === "all"
                        ? "selected"
                        : "" ?>>All</option>
                    <option value="active" <?= $statusFilter === "active"
                        ? "selected"
                        : "" ?>>Active Only</option>
                    <option value="inactive" <?= $statusFilter === "inactive"
                        ? "selected"
                        : "" ?>>Inactive Only</option>
                </select>
            </div>

            <?php if ($roleFilter !== "all" || $statusFilter !== "active"): ?>
                <a href="admin_users.php" class="btn-clear-filters">
                    <i class="fa-solid fa-xmark"></i> Clear Filters
                </a>
            <?php endif; ?>
        </form>
    </section>

    <section class="users-table-section">
        <div class="table-container">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                No users found matching the filters.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr class="<?= $user["is_active"]
                                ? ""
                                : "inactive-row" ?>">
                                <td class="user-cell">
                                    <div class="user-info">
                                        <strong><?= htmlspecialchars(
                                            $user["full_name"],
                                        ) ?></strong>
                                        <small>@<?= htmlspecialchars(
                                            $user["username"],
                                        ) ?></small>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($user["email"]) ?></td>
                                <td>
                                    <span class="role-badge <?= $user[
                                        "role"
                                    ] ?>">
                                        <?= ucfirst($user["role"]) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge <?= $user[
                                        "is_active"
                                    ]
                                        ? "active"
                                        : "inactive" ?>">
                                        <?= $user["is_active"]
                                            ? "Active"
                                            : "Inactive" ?>
                                    </span>
                                </td>
                                <td class="date-cell">
                                    <?= date(
                                        "M j, Y",
                                        strtotime($user["created_at"]),
                                    ) ?>
                                </td>
                                <td class="actions-cell">
                                    <div class="action-buttons">
                                        <a href="admin_user_edit.php?id=<?= $user[
                                            "id"
                                        ] ?>"
                                           class="btn-icon"
                                           title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <?php if ($user["is_active"]): ?>
                                            <form action="../actions/action_deactivate_user.php" method="POST"
                                                  class="inline-form"
                                                  onsubmit="return confirm('Deactivate this user?')">
                                                <input type="hidden" name="user_id" value="<?= $user[
                                                    "id"
                                                ] ?>">
                                                <button type="submit" class="btn-icon btn-danger" title="Deactivate">
                                                    <i class="fa-solid fa-ban"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form action="../actions/action_activate_user.php" method="POST"
                                                  class="inline-form">
                                                <input type="hidden" name="user_id" value="<?= $user[
                                                    "id"
                                                ] ?>">
                                                <button type="submit" class="btn-icon btn-success" title="Activate">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($user["role"] !== "admin"): ?>
                                            <form action="../actions/action_elevate_user.php" method="POST"
                                                  class="inline-form"
                                                  onsubmit="return confirm('Elevate <?= htmlspecialchars(
                                                      $user["full_name"],
                                                  ) ?> to admin?')">
                                                <input type="hidden" name="user_id" value="<?= $user[
                                                    "id"
                                                ] ?>">
                                                <button type="submit" class="btn-icon btn-warning" title="Make Admin">
                                                    <i class="fa-solid fa-crown"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php drawFooter(); ?>
