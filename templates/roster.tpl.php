<?php
declare(strict_types=1);

function drawSessionInfo(array $sessionDetails, int $enrolledCount)
{
    ?>
    <section class="roster-header">
        <a href="trainer.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>

        <div class="session-info-card">
            <div class="session-badge" style="background-color: <?= htmlspecialchars(
                $sessionDetails["color_code"],
            ) ?>">
                <?= htmlspecialchars($sessionDetails["abbreviation"]) ?>
            </div>
            <div class="session-details">
                <h1><?= htmlspecialchars($sessionDetails["class_name"]) ?></h1>
                <div class="session-meta">
                    <span><i class="fa-solid fa-calendar-day"></i> <?= htmlspecialchars(
                        $sessionDetails["day_of_week"],
                    ) ?></span>
                    <span><i class="fa-solid fa-clock"></i> <?= htmlspecialchars(
                        $sessionDetails["start_time"],
                    ) ?> - <?= htmlspecialchars($sessionDetails["end_time"]) ?></span>
                    <?php if (!empty($sessionDetails["room"])): ?>
                        <span><i class="fa-solid fa-door-open"></i> <?= htmlspecialchars(
                            $sessionDetails["room"],
                        ) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php
        $availableSpots = $sessionDetails["max_capacity"] - $enrolledCount;
        $fillPercentage =
            ($enrolledCount / $sessionDetails["max_capacity"]) * 100;
        ?>

        <div class="capacity-info">
            <div class="capacity-bar">
                <div class="capacity-fill" style="width: <?= $fillPercentage ?>%"></div>
            </div>
            <p class="capacity-text">
                <strong><?= $enrolledCount ?> / <?= $sessionDetails["max_capacity"] ?></strong> enrolled
                <?php if ($availableSpots > 0): ?>
                    <span class="available">(<?= $availableSpots ?> spot<?= $availableSpots !==
 1
     ? "s"
     : "" ?> available)</span>
                <?php else: ?>
                    <span class="full">(Class Full)</span>
                <?php endif; ?>
            </p>
        </div>
    </section>
<?php
}

function drawMemberRoster(array $enrolledMembers)
{
    ?>
    <section class="roster-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-users"></i> Enrolled Members</h2>
        </header>

        <?php if (empty($enrolledMembers)): ?>
            <div class="empty-roster">
                <i class="fa-regular fa-user-slash" style="font-size: 3rem; color: #ccc;"></i>
                <h3>No members enrolled yet</h3>
                <p>This class doesn't have any enrollments.</p>
            </div>
        <?php else: ?>
            <div class="roster-table-container">
                <table class="roster-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Email</th>
                            <th>Enrolled</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enrolledMembers as $member): ?>
                            <tr>
                                <td class="member-cell">
                                    <img src="../assets/<?= htmlspecialchars(
                                        $member["profile_photo"],
                                    ) ?>"
                                         alt="<?= htmlspecialchars(
                                             $member["full_name"],
                                         ) ?>"
                                         class="member-photo"
                                         onerror="this.src='../assets/default.png'">
                                    <span class="member-name"><?= htmlspecialchars(
                                        $member["full_name"],
                                    ) ?></span>
                                </td>
                                <td class="email-cell">
                                    <a href="mailto:<?= htmlspecialchars(
                                        $member["email"],
                                    ) ?>">
                                        <?= htmlspecialchars(
                                            $member["email"],
                                        ) ?>
                                    </a>
                                </td>
                                <td class="date-cell">
                                    <?= date(
                                        "M j, Y",
                                        strtotime($member["enrolled_at"]),
                                    ) ?>
                                </td>
                                <td class="status-cell">
                                    <span class="status-badge <?= $member[
                                        "status"
                                    ] ?>">
                                        <?= ucfirst($member["status"]) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php
}
?>
