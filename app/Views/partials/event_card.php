<div class="col-md-6 col-lg-4">
    <div class="card event-card h-100">
        <div class="event-poster <?= esc($event['tone']) ?>">
            <i class="bi <?= esc($event['icon']) ?>"></i>
            <span class="badge badge-category"><?= esc($event['category']) ?></span>
        </div>
        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold"><?= esc($event['name']) ?></h5>
            <p class="text-muted small mb-1"><i class="bi bi-calendar-event me-2"></i><?= esc($event['date']) ?></p>
            <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-2"></i><?= esc($event['venue']) ?></p>

            <div class="mt-auto d-flex justify-content-between align-items-end">
                <div>
                    <small class="text-muted d-block">Mulai dari</small>
                    <span class="price">
                        <?= $event['price'] > 0 ? 'Rp' . number_format($event['price'], 0, ',', '.') : 'Gratis' ?>
                    </span>
                    <small class="text-muted d-block">Sisa <?= esc($event['left']) ?> tiket</small>
                </div>
                <a href="<?= base_url('events/' . $event['slug']) ?>" class="btn btn-primary-tiketin btn-sm px-3">
                    Pesan
                </a>
            </div>
        </div>
    </div>
</div>