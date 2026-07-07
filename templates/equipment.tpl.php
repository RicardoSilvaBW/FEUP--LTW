<?php
declare(strict_types=1);

function drawEquipmentAvailability($equipment) { ?>
    <section class="equipment-section">
        <section class="section-header">
            <h2><i class="fa-solid fa-dumbbell"></i>Equipment Availability</h2>
            <p>Check the availability of our equipment.</p>
        </section>

        <?php if (empty($equipment)): ?>
            <p class="muted">No equipment available.</p>
        <?php else: ?>
            <section class="equipment-grid">
                <?php foreach ($equipment as $item): ?>
                    <article class="equipment-card">
                        <div class="equipment-icon">
                            <?php
                            $icons = [
                                'Cardio' => 'fa-heart-pulse',
                                'Strength' => 'fa-dumbbell',
                                'Flexibility' => 'fa-mattress-pillow'
                            ];
                            $icon = $icons[$item['type']] ?? 'fa-dumbbell';
                            ?>
                            <i class="fa-solid <?= $icon?>"></i>
                        </div>

                        <div class="equipment-details">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <span><?= htmlspecialchars($item['type']) ?></span>
                        </div>

                        <div class="equipment-status">
                            <?php 
                            $percentage = $item['quantity'] > 0 ? ($item['available'] / $item['quantity']) * 100 : 0;
                            $statusClass = $percentage > 50 ? 'high' : ($percentage > 20 ? 'medium' : 'low');
                            ?>
                            <?php if ($item['status'] === 'available'): ?>
                            <div class="availability-indicator <?= $statusClass?>">
                                <strong><?= $item['available'] ?></strong>
                                <span><?= $item['quantity'] ?></span>
                            </div>
                            <?php elseif ($item['status'] === 'maintenance'): ?>
                            <span class="status-lable-maintenance">
                                <i class="fa-solid fa-wrench"></i>
                            </span>
                            <?php else: ?>
                            <span class="status-lable-unavailable">
                                <i class="fa-solid fa-ban"></i>
                            </span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </section>
<?php } ?>