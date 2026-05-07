<div class="col-lg-4 col-md-6 mb-4">
    <div class="card card-business h-100 border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-up">
        <!-- Banner Area -->
        <div class="position-relative">
            <?php if ($biz['plan_id'] > 2 || $biz['is_featured']): ?>
                <div class="position-absolute top-0 start-0 z-2">
                    <div class="premium-ribbon">Featured</div>
                </div>
            <?php endif; ?>

            <button class="btn btn-light rounded-circle shadow-sm position-absolute top-0 end-0 m-2 z-2 bookmark-btn border-0" data-id="<?php echo $biz['id']; ?>" style="width: 35px; height: 35px; padding: 0;" onclick="toggleBookmark(this, <?php echo $biz['id']; ?>)">
                <i class="bi bi-heart<?php echo (isset($saved_businesses) && in_array($biz['id'], $saved_businesses)) ? '-fill text-danger' : ' text-secondary'; ?>"></i>
            </button>

            <img src="<?php echo $biz['banner'] ? APP_URL . '/uploads/banners/' . $biz['banner'] : getUnsplashImage('corporate-' . $biz['id'], 800, 400); ?>"
                class="card-img-top" alt="<?php echo $biz['name']; ?> Banner" style="height: 160px; object-fit: cover;"
                width="400" height="160" loading="lazy">

            <!-- Logo Overlay -->
            <div class="position-absolute start-0 bottom-0 ms-4 mb-n3 z-2">
                <div class="bg-black rounded-circle shadow-sm p-1 border border-2 border-white"
                    style="width: 50px; height: 50px;">
                    <img src="<?php echo $biz['logo'] ? APP_URL . '/uploads/logos/' . $biz['logo'] : 'https://placehold.co/100x100?text=' . substr($biz['name'], 0, 1); ?>"
                        class="rounded-circle w-100 h-100 object-fit-contain bg-white"
                        alt="<?php echo $biz['name']; ?> Logo" width="50" height="50" loading="lazy">
                </div>
            </div>
        </div>

        <div class="card-body p-3 pt-4 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-center mb-2 mt-1">
                <span class="badge bg-primary-subtle text-primary border-0 rounded-pill px-2 py-1 fw-bold"
                    style="font-size: 0.65rem;"><?php echo $biz['category_name']; ?></span>
                <div class="text-warning fw-bold d-flex align-items-center" style="font-size: 0.75rem;">
                    <?php echo getAverageRating($biz['id'], $pdo); ?> <i class="bi bi-star-fill ms-1"></i>
                </div>
            </div>

            <h6 class="fw-bold mb-1 text-dark" style="font-size: 1rem;">
                <?php echo $biz['name']; ?>
                <?php if(!empty($biz['is_verified'])): ?>
                    <i class="bi bi-patch-check-fill text-primary ms-1" data-bs-toggle="tooltip" title="Verified Business"></i>
                <?php endif; ?>
            </h6>
            <?php if (!empty($biz['tagline'])): ?>
                <p class="text-primary fw-bold mb-2 text-truncate" style="font-size: 0.7rem;">
                    <?php echo htmlspecialchars(htmlspecialchars_decode($biz['tagline'])); ?></p>
            <?php endif; ?>

            <p class="text-muted mb-3 d-flex align-items-center" style="font-size: 0.75rem;">
                <i class="bi bi-geo-alt me-1 text-primary"></i> 
                <?php echo $biz['city']; ?>, <?php echo getCountryFlag($biz['country']); ?><?php echo $biz['country']; ?>
                <?php if (isset($biz['distance']) && $biz['distance']): ?>
                    <span class="ms-2 badge bg-light text-dark border"><i class="bi bi-cursor me-1"></i>
                        <?php echo round($biz['distance'], 1); ?> km away</span>
                <?php endif; ?>
            </p>

            <div class="d-flex gap-2 align-items-center mt-auto pt-2 border-top border-light">
                <a href="<?php echo getBizUrl($biz, $pdo); ?>"
                    class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 fw-bold"
                    style="font-size: 0.75rem; padding-top: 6px; padding-bottom: 6px;">View Profile</a>

                <div class="form-check ms-2 mb-0 d-flex align-items-center gap-1">
                    <input class="form-check-input compare-checkbox mt-0" type="checkbox"
                        value="<?php echo $biz['id']; ?>" data-name="<?php echo $biz['name']; ?>"
                        id="comp-<?php echo $biz['id']; ?>" style="cursor: pointer;">
                    <label class="form-check-label fw-bold text-dark" for="comp-<?php echo $biz['id']; ?>"
                        style="font-size: 0.75rem; cursor: pointer; padding-top: 2px;">Compare</label>
                </div>
            </div>
        </div>
    </div>
</div>