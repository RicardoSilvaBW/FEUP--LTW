<?php
declare(strict_types=1);

function drawClassFilters(
    array $classTypes,
    array $trainers,
    array $days,
    string $filterType,
    string $filterTrainer,
    string $filterDay,
    string $filterTime,
) {
    ?>
    <div class="filters-bar">
        <form method="GET" action="" class="filter-form">
            <div class="filter-group">
                <label for="class_type">Type:</label>
                <select name="class_type" id="class_type">
                    <option value="all">All Types</option>
                    <?php foreach ($classTypes as $type): ?>
                        <option value="<?= htmlspecialchars(
                            $type["abbreviation"],
                        ) ?>"
                            <?= $filterType === $type["abbreviation"]
                                ? "selected"
                                : "" ?>>
                            <?= htmlspecialchars($type["name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="trainer">Trainer:</label>
                <select name="trainer" id="trainer">
                    <option value="all">All Trainers</option>
                    <?php foreach ($trainers as $trainer): ?>
                        <option value="<?= $trainer["id"] ?>"
                            <?= $filterTrainer == $trainer["id"]
                                ? "selected"
                                : "" ?>>
                            <?= htmlspecialchars($trainer["full_name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="day">Day:</label>
                <select name="day" id="day">
                    <option value="all">All Days</option>
                    <?php foreach ($days as $day): ?>
                        <option value="<?= $day ?>" <?= $filterDay === $day
    ? "selected"
    : "" ?>>
                            <?= $day ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="time">Time:</label>
                <select name="time" id="time">
                    <option value="all">All Times</option>
                    <option value="morning" <?= $filterTime === "morning"
                        ? "selected"
                        : "" ?>>
                        Morning (before 12pm)
                    </option>
                    <option value="afternoon" <?= $filterTime === "afternoon"
                        ? "selected"
                        : "" ?>>
                        Afternoon (12pm-5pm)
                    </option>
                    <option value="evening" <?= $filterTime === "evening"
                        ? "selected"
                        : "" ?>>
                        Evening (after 5pm)
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-filter">
                <i class="fa-solid fa-filter"></i> Apply Filters
            </button>

            <?php if (
                $filterType !== "all" ||
                $filterTrainer !== "all" ||
                $filterDay !== "all" ||
                $filterTime !== "all"
            ): ?>
                <a href="my_classes.php" class="btn-clear">
                    <i class="fa-solid fa-xmark"></i> Clear
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (
        $filterType !== "all" ||
        $filterTrainer !== "all" ||
        $filterDay !== "all" ||
        $filterTime !== "all"
    ): ?>
        <div class="active-filters">
            <span class="filter-label">Active filters:</span>
            <?php if ($filterType !== "all"):

                $typeName = array_filter(
                    $classTypes,
                    fn($t) => $t["abbreviation"] === $filterType,
                );
                $typeName = reset($typeName);
                ?>
                <span class="filter-tag">
                    Type: <?= htmlspecialchars($typeName["name"]) ?>
                </span>
            <?php
            endif; ?>

            <?php if ($filterTrainer !== "all"):

                $trainerName = array_filter(
                    $trainers,
                    fn($t) => $t["id"] == $filterTrainer,
                );
                $trainerName = reset($trainerName);
                ?>
                <span class="filter-tag">
                    Trainer: <?= htmlspecialchars($trainerName["full_name"]) ?>
                </span>
            <?php
            endif; ?>

            <?php if ($filterDay !== "all"): ?>
                <span class="filter-tag">Day: <?= htmlspecialchars(
                    $filterDay,
                ) ?></span>
            <?php endif; ?>

            <?php if ($filterTime !== "all"): ?>
                <span class="filter-tag">Time: <?= ucfirst(
                    $filterTime,
                ) ?></span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php
}

// draw a star rating based on the given rating value 
function draw_stars(float $rating)
{
    for ($i = 1; $i <= 5; $i++) {
        $class = $i <= round($rating) ? "fa-solid" : "fa-regular";
        echo '<i class="' . $class . ' fa-star"></i>';
    }
}

function drawAvailableClasses(array $availableSessions, array $days, array $classRatings = [])
{
    ?>
    <?php if (empty($availableSessions)): ?>
        <div class="no-results">
            <i class="fa-solid fa-filter-circle-xmark" style="font-size: 3rem; color: #ccc;"></i>
            <h3>No classes found</h3>
            <p>Try adjusting your filters or check back later for new classes!</p>
        </div>
    <?php else: ?>
        <div class="available-classes-list">
            <?php
            $sessionsByDay = [];
            foreach ($availableSessions as $session) {
                $sessionsByDay[$session["day_of_week"]][] = $session;
            }
            foreach ($days as $day):
                if (!isset($sessionsByDay[$day])) {
                    continue;
                } ?>
                <div class="day-group">
                    <h3 class="day-header"><?= $day ?></h3>
                    <div class="sessions-grid">
                        <?php foreach ($sessionsByDay[$day] as $session): ?>
                            <article class="session-card">
                                <div class="session-badge"
                                     style="background-color: <?= htmlspecialchars(
                                         $session["color_code"],
                                     ) ?>">
                                    <?= htmlspecialchars(
                                        $session["abbreviation"],
                                    ) ?>
                                </div>
                                <div class="session-info">
                                    <h4><?= htmlspecialchars(
                                        $session["class_name"],
                                    ) ?></h4>
                                    <p class="trainer">
                                        <i class="fa-solid fa-user"></i>
                                        <a
                                            class="trainer-link"
                                            href="profile.php?id=<?= $session["trainer_id"] ?>"
                                        >
                                            <?= htmlspecialchars($session["trainer_name"]) ?>
                                        </a>
                                    </p>
                                    <p class="time">
                                        <i class="fa-solid fa-clock"></i>
                                        <?= htmlspecialchars(
                                            $session["start_time"],
                                        ) ?> - <?= htmlspecialchars(
     $session["end_time"],
 ) ?>
                                    </p>
                                    <p class="capacity">
                                        <i class="fa-solid fa-users"></i>
                                        <?= $session[
                                            "enrolled_count"
                                        ] ?> / <?= $session[
     "max_capacity"
 ] ?> enrolled
                                    </p>
                                    <?php if (isset($classRatings[$session["class_id"]])): ?>
                                        <p class="rating">
                                            <span class="stars"><?php draw_stars(
                                                (float) $classRatings[
                                                    $session["class_id"]
                                                ]["avg_rating"],
                                            ); ?></span>
                                            <?= $classRatings[
                                                $session["class_id"]
                                            ]["avg_rating"] ?>
                                            (<?= $classRatings[
                                                $session["class_id"]
                                            ]["review_count"] ?>)
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <?php $isFull =
                                    $session["enrolled_count"] >=
                                    $session["max_capacity"]; ?>
                                <form action="../actions/action_enroll.php" method="POST" class="enroll-form">
                                    <input type="hidden" name="session_id" value="<?= $session[
                                        "id"
                                    ] ?>">
                                    <button type="submit" class="btn-enroll<?= $isFull
                                        ? " btn-waitlist"
                                        : "" ?>">
                                        <?= $isFull
                                            ? "Join Waitlist"
                                            : "Enroll" ?>
                                    </button>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php
            endforeach;
            ?>
        </div>
    <?php endif; ?>
<?php
}

function drawWaitlistSection(array $waitlist)
{
    if (empty($waitlist)) {
        return;
    } ?>
    <section class="dashboard-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-hourglass-half"></i> Your Waitlist</h2>
            <p>You'll be enrolled automatically if a spot opens up</p>
        </header>
        <div class="available-classes-list">
            <div class="sessions-grid">
                <?php foreach ($waitlist as $item): ?>
                    <article class="session-card">
                        <div class="session-badge" style="background-color: <?= htmlspecialchars(
                            $item["color_code"],
                        ) ?>">
                            <?= htmlspecialchars($item["abbreviation"]) ?>
                        </div>
                        <div class="session-info">
                            <h4><?= htmlspecialchars($item["class_name"]) ?></h4>
                            <p class="time">
                                <i class="fa-solid fa-clock"></i>
                                <?= htmlspecialchars(
                                    $item["day_of_week"],
                                ) ?> <?= htmlspecialchars(
    $item["start_time"],
) ?> - <?= htmlspecialchars($item["end_time"]) ?>
                            </p>
                            <p class="waitlist-position">
                                <i class="fa-solid fa-list-ol"></i>
                                Position #<?= (int) $item["position"] ?> in queue
                            </p>
                        </div>
                        <form action="../actions/action_cancel.php" method="POST" class="enroll-form">
                            <input type="hidden" name="session_id" value="<?= $item[
                                "session_id"
                            ] ?>">
                            <button type="submit" class="btn-enroll btn-cancel">Leave Waitlist</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php
}

function draw_reviewable_classes(array $reviewableClasses)
{
    if (empty($reviewableClasses)) {
        return;
    } ?>
    <section class="dashboard-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-star"></i> Rate Your Classes</h2>
            <p>Leave a review for classes you've attended</p>
        </header>
        <div class="reviewable-list">
            <?php foreach ($reviewableClasses as $rc): ?>
                <article class="review-card">
                    <div class="review-card-header">
                        <span class="session-badge" style="background-color: <?= htmlspecialchars(
                            $rc["color_code"],
                        ) ?>">
                            <?= htmlspecialchars($rc["abbreviation"]) ?>
                        </span>
                        <h4><?= htmlspecialchars($rc["class_name"]) ?></h4>
                    </div>
                    <form action="../actions/action_submit_review.php" method="POST" class="review-form">
                        <input type="hidden" name="class_id" value="<?= $rc[
                            "class_id"
                        ] ?>">
                        <div class="star-input">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="star<?= $rc[
                                    "class_id"
                                ] ?>_<?= $i ?>" name="rating" value="<?= $i ?>" required>
                                <label for="star<?= $rc[
                                    "class_id"
                                ] ?>_<?= $i ?>"><i class="fa-solid fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                        <textarea name="comment" rows="2" maxlength="500"
                                  placeholder="Share your thoughts (optional)..."></textarea>
                        <button type="submit" class="btn-enroll">Submit Review</button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php
}

function drawClassReviews(array $classTypes, array $classReviews)
{
    $hasAny = false;
    foreach ($classReviews as $reviews) {
        if (!empty($reviews)) {
            $hasAny = true;
            break;
        }
    }
    if (!$hasAny) {
        return;
    } ?>
    <section class="dashboard-section">
        <header class="section-header">
            <h2><i class="fa-solid fa-comments"></i> What Members Are Saying</h2>
            <p>Reviews from members who attended these classes</p>
        </header>
        <div class="reviews-list">
            <?php foreach ($classTypes as $type): ?>
                <?php $reviews = $classReviews[$type["id"]] ?? [];
                if (empty($reviews)) {
                    continue;
                } ?>
                <div class="review-class-group">
                    <h3>
                        <span class="session-badge" style="background-color: <?= htmlspecialchars(
                            $type["color_code"],
                        ) ?>">
                            <?= htmlspecialchars($type["abbreviation"]) ?>
                        </span>
                        <?= htmlspecialchars($type["name"]) ?>
                    </h3>
                    <?php foreach ($reviews as $review): ?>
                        <article class="review-item">
                            <div class="review-item-header">
                                <strong><?= htmlspecialchars(
                                    $review["full_name"],
                                ) ?></strong>
                                <span class="stars"><?php draw_stars(
                                    (float) $review["rating"],
                                ); ?></span>
                            </div>
                            <?php if (!empty($review["comment"])): ?>
                                <p><?= htmlspecialchars($review["comment"]) ?></p>
                            <?php endif; ?>
                            <small class="review-date"><?= date(
                                "M j, Y",
                                strtotime($review["created_at"]),
                            ) ?></small>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php
}

function drawClassLegend(array $classTypes)
{
    ?>
    <section class="legend-section">
        <h3>Class Types</h3>
        <div class="legend-items">
            <?php foreach ($classTypes as $type): ?>
                <div class="legend-item">
                    <span class="legend-color" style="background-color: <?= htmlspecialchars(
                        $type["color_code"],
                    ) ?>"></span>
                    <span class="legend-text">
                        <strong><?= htmlspecialchars(
                            $type["abbreviation"],
                        ) ?></strong> -
                        <?= htmlspecialchars($type["name"]) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php
} ?>
