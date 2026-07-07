<?php
declare(strict_types=1);

function drawWeeklySchedule(
    array $classes,
    array $days,
    string $title,
    string $subtitle,
    string $emptyMessage,
) {
    ?>
    <section class="dashboard-section">
        <header class="section-header">
            <h1><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars(
                $title,
            ) ?></h1>
            <p><?= htmlspecialchars($subtitle) ?></p>
        </header>

        <?php if (empty($classes)): ?>
            <article class="empty-state">
                <i class="fa-regular fa-calendar-xmark" style="font-size: 3rem; color: #ccc;"></i>
                <h3><?= htmlspecialchars($emptyMessage) ?></h3>
            </article>
        <?php
            else: ?>
            <?php
            $grid = [];
            $allStartTimes = [];

            foreach ($classes as $class) {
                $startTime = substr($class["start_time"], 0, 5);
                $endTime = substr($class["end_time"], 0, 5);
                $day = $class["day_of_week"];

                $allStartTimes[$startTime] = true;

                if (!isset($grid[$startTime])) {
                    $grid[$startTime] = [];
                }

                $grid[$startTime][$day] = [
                    "class" => $class,
                    "duration" => calculateDurationInSlots(
                        $startTime,
                        $endTime,
                    ),
                ];
            }

            ksort($grid);
            $sortedTimes = array_keys($grid);

            $occupied = [];
            ?>

            <div class="schedule-container">
                <table class="schedule-table compact">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <?php foreach ($days as $day): ?>
                                <th class="<?= $day === date("l")
                                    ? "current-day"
                                    : "" ?>">
                                    <?= substr($day, 0, 3) ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (
                            $sortedTimes
                            as $timeIndex => $startTime
                        ): ?>
                            <tr>
                                <td class="time-cell">
                                    <?php
                                    $firstClass = null;
                                    foreach ($grid[$startTime] as $dayData) {
                                        $firstClass = $dayData["class"];
                                        break;
                                    }
                                    if ($firstClass) {
                                        echo htmlspecialchars(
                                            substr(
                                                $firstClass["start_time"],
                                                0,
                                                5,
                                            ) .
                                                "-" .
                                                substr(
                                                    $firstClass["end_time"],
                                                    0,
                                                    5,
                                                ),
                                        );
                                    } else {
                                        echo htmlspecialchars($startTime);
                                    }
                                    ?>
                                </td>

                                <?php foreach ($days as $day): ?>
                                    <?php if (
                                        isset($occupied[$timeIndex][$day])
                                    ) {
                                        continue;
                                    } ?>

                                    <?php if (isset($grid[$startTime][$day])):

                                        $dayData = $grid[$startTime][$day];
                                        $classItem = $dayData["class"];
                                        $rowspan = $dayData["duration"];

                                        for ($i = 1; $i < $rowspan; $i++) {
                                            if (
                                                !isset(
                                                    $occupied[$timeIndex + $i],
                                                )
                                            ) {
                                                $occupied[$timeIndex + $i] = [];
                                            }
                                            $occupied[$timeIndex + $i][
                                                $day
                                            ] = true;
                                        }
                                        ?>
                                        <td <?= $rowspan > 1
                                            ? 'rowspan="' . $rowspan . '"'
                                            : "" ?>>
                                            <div class="class-pill small <?= $rowspan >
                                            1
                                                ? "tall"
                                                : "" ?>"
                                                 style="background-color: <?= htmlspecialchars(
                                                     $classItem["color_code"],
                                                 ) ?>">
                                                <strong><?= htmlspecialchars(
                                                    $classItem["abbreviation"],
                                                ) ?></strong>
                                                <small>
                                                    <?php if (
                                                        isset(
                                                            $classItem[
                                                                "trainer_name"
                                                            ],
                                                        )
                                                    ) {
                                                        echo htmlspecialchars(
                                                            explode(
                                                                " ",
                                                                $classItem[
                                                                    "trainer_name"
                                                                ],
                                                            )[0],
                                                        );
                                                    } elseif (
                                                        isset(
                                                            $classItem[
                                                                "enrolled_count"
                                                            ],
                                                        )
                                                    ) {
                                                        echo $classItem[
                                                            "enrolled_count"
                                                        ] . " enrolled";
                                                    } ?>
                                                </small>
                                                <?php if ($rowspan > 1): ?>
                                                    <small class="duration">
                                                        <?= calculateDuration(
                                                            $classItem[
                                                                "start_time"
                                                            ],
                                                            $classItem[
                                                                "end_time"
                                                            ],
                                                        ) ?> min
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    <?php
                                    else:
                                         ?>
                                        <td></td>
                                    <?php
                                    endif; ?>
                                <?php endforeach; ?>
                           </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php
}


function calculateDuration(string $startTime, string $endTime): int
{
    $start = strtotime($startTime);
    $end = strtotime($endTime);
    return ($end - $start) / 60;
}

function calculateDurationInSlots(string $startTime, string $endTime): int
{
    $minutes = calculateDuration($startTime, $endTime);
    return (int) ceil($minutes / 60);
}

function drawMemberUpcomingClasses(array $enrollments)
{
    ?>
    <section class="dashboard-section">
        <article class="section-header">
            <h2><i class="fa-solid fa-list-check"></i> My Enrolled Classes</h2>
            <p><?= count(
                $enrollments,
            ) ?> class<?= count($enrollments) !== 1 ? "es" : "" ?> enrolled</p>
        </article>

        <?php if (empty($enrollments)): ?>
            <p class="muted">No enrolled classes yet. Browse available classes below!</p>
        <?php else: ?>
            <div class="upcoming-grid">
                <?php foreach ($enrollments as $enrollment): ?>
                    <article class="upcoming-card">
                        <div class="card-color-bar" style="background-color: <?= htmlspecialchars(
                            $enrollment["color_code"],
                        ) ?>"></div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars(
                                $enrollment["class_name"],
                            ) ?></h3>
                            <div class="class-details">
                                <span><i class="fa-solid fa-calendar-day"></i> <?= htmlspecialchars(
                                    $enrollment["day_of_week"],
                                ) ?></span>
                                <span><i class="fa-solid fa-clock"></i> <?= htmlspecialchars(
                                    $enrollment["start_time"],
                                ) ?> - <?= htmlspecialchars(
     $enrollment["end_time"],
 ) ?></span>
                                <span><i class="fa-solid fa-user"></i> <?= htmlspecialchars(
                                    $enrollment["trainer_name"],
                                ) ?></span>
                            </div>
                        </div>
                        <form action="../actions/action_cancel.php" method="POST" class="cancel-form">
                            <input type="hidden" name="session_id" value="<?= $enrollment[
                                "session_id"
                            ] ?>">
                            <button type="submit" class="btn-cancel-small"
                                    onclick="return confirm('Cancel this class?')"
                                    title="Cancel enrollment">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php
}

function drawTrainerUpcomingSessions(array $sessions)
{
    ?>
    <section class="dashboard-section">
        <article class="section-header">
            <h2><i class="fa-solid fa-chalkboard-user"></i> My Assigned Classes</h2>
            <p><?= count(
                $sessions,
            ) ?> session<?= count($sessions) !== 1 ? "s" : "" ?> to teach</p>
        </article>

        <?php if (empty($sessions)): ?>
            <p class="muted">No assigned classes.</p>
        <?php else: ?>
            <div class="upcoming-grid">
                <?php foreach ($sessions as $session): ?>
                    <article class="upcoming-card">
                        <div class="card-color-bar" style="background-color: <?= htmlspecialchars(
                            $session["color_code"],
                        ) ?>"></div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars(
                                $session["class_name"],
                            ) ?></h3>
                            <div class="class-details">
                                <span><i class="fa-solid fa-calendar-day"></i> <?= htmlspecialchars(
                                    $session["day_of_week"],
                                ) ?></span>
                                <span><i class="fa-solid fa-clock"></i> <?= htmlspecialchars(
                                    $session["start_time"],
                                ) ?> - <?= htmlspecialchars(
                                    $session["end_time"],
                                ) ?></span>
                                <span><i class="fa-solid fa-users"></i> <?= $session[
                                    "enrolled_count"
                                ] ?? 0 ?> enrolled</span>
                                <?php if (isset($session["room"])): ?>
                                    <span><i class="fa-solid fa-door-open"></i> <?= htmlspecialchars(
                                        $session["room"],
                                    ) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="roster.php?session_id=<?= $session[
                            "session_id"
                        ] ?? $session["id"] ?>" class="btn-view-roster">
                            View Roster
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php
}
?>
