<?php
$sisa   = max(0, (int) $event['quota'] - (int) $event['sold']);
$tone   = 'tone-' . (($event['id'] % 4) + 1);
$poster = poster_url($event['poster'] ?? null);
?>
<div class="col-md-6 col-lg-4">
    <div class="card event-card h-100">
        <?php if ($poster): ?>
            <div class="event-poster has-img" style="background-image:url('<?= esc($poster, 'attr') ?>')">
                <span class="badge badge-category"><?= esc($event['category_name']) ?></span>
            </div>
        <?php else: ?>
            <div class="event-poster <?= $tone ?>">
                <i class="bi <?= esc($event['icon'], 'attr') ?>"></i>
                <span class="badge badge-category"><?= esc($event['category_name']) ?></span>
            </div>
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold"><?= esc($event['event_name']) ?></h5>
            <p class="text-muted small mb-1"><i class="bi bi-calendar-event me-2"></i><?= tgl($event['event_date']) ?>, <?= esc(substr($event['start_time'], 0, 5)) ?> WIB</p>
            <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-2"></i><?= esc($event['venue']) ?></p>

            <div class="mt-auto d-flex justify-content-between align-items-end">
                <div>
                    <small class="text-muted d-block">Mulai dari</small>
                    <span class="price"><?= $event['price'] > 0 ? rupiah($event['price']) : 'Gratis' ?></span>
                    <small class="d-block <?= $sisa > 0 ? 'text-muted' : 'text-danger fw-semibold' ?>">
                        <?= $sisa > 0 ? 'Sisa ' . $sisa . ' tiket' : 'Habis' ?>
                    </small>
                </div>
                <a href="<?= base_url('events/' . $event['slug']) ?>" class="btn btn-primary-tiketin btn-sm px-3">Detail</a>
            </div>
        </div>
    </div>
</div>
