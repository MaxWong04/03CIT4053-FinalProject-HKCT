<?php 
require_once __DIR__ . '/includes/header.php'; 
?>

<!-- ========================================
     輪播橫幅區 (全螢幕寬度版本) | Hero Carousel (Full-width Version)
     ======================================== -->
<section class="hero-carousel-fullwidth">
    <div class="carousel-main-container">
        <?php if (!empty($carouselBanners)): ?>
            <?php foreach ($carouselBanners as $index => $banner): ?>
                <?php
                /* 每張橫幅的備用圖：優先取資料中的 fallback，沒有就用 logo，避免 undefined key */
                $bannerFallback = $banner['fallback'] ?? 'assets/img/hkcs-logo.png';
                $bannerAlt      = $banner['alt'] ?? 'HKCS banner';
                ?>
                <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($banner['image'], ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($bannerAlt, ENT_QUOTES, 'UTF-8'); ?>"
                         class="carousel-image"
                         onerror="this.onerror=null;this.src=<?php echo htmlspecialchars(json_encode($bannerFallback), ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <!-- 左右箭頭 | Left/Right Arrows -->
        <button class="carousel-arrow prev" aria-label="Previous slide">‹</button>
        <button class="carousel-arrow next" aria-label="Next slide">›</button>
        
        <!-- 圓點指示器 | Dot Indicators -->
        <div class="carousel-dots">
            <?php if (!empty($carouselBanners)): ?>
                <?php foreach ($carouselBanners as $index => $banner): ?>
                    <button class="carousel-dot <?php echo $index === 0 ? 'active' : ''; ?>" 
                            data-slide="<?php echo $index; ?>"
                            aria-label="Go to slide <?php echo $index + 1; ?>"></button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- 縮略圖導航條 | Thumbnail Navigation Strip -->
    <div class="carousel-thumbnail-strip">
        <div class="thumbnail-container">
            <?php if (!empty($carouselBanners)): ?>
                <?php foreach ($carouselBanners as $index => $banner): ?>
                    <?php $bannerFallback = $banner['fallback'] ?? 'assets/img/hkcs-logo.png'; ?>
                    <div class="thumbnail-item <?php echo $index === 0 ? 'active' : ''; ?>" 
                         data-slide="<?php echo $index; ?>">
                        <img src="<?php echo htmlspecialchars($banner['image'], ENT_QUOTES, 'UTF-8'); ?>" 
                             alt="Thumbnail <?php echo $index + 1; ?>"
                             onerror="this.onerror=null;this.src=<?php echo htmlspecialchars(json_encode($bannerFallback), ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="hkcs-intro">
    <div class="container">
        <h2 class="hkcs-intro__title">Introduction</h2>
        <p class="hkcs-intro__text">
            Founded in 1970, the Hong Kong Computer Society (HKCS) is the first well-recognised
            non-profit organisation focused on developing Hong Kong's Information Technology (IT)
            profession and industry. Members hail from a broad spectrum of Hong Kong's IT community,
            from corporations to like-minded individuals, all coming together to raise the profile
            and standards of our profession and industry.
        </p>
        <p class="hkcs-intro__action">
            <a href="faq.php" class="hkcs-intro__btn">ABOUT US</a>
        </p>
    </div>
</section>

<!-- 即將舉行活動區塊 | Upcoming Events Section -->
<section class="events-section">
    <div class="container">
        <div class="section-title-wrap">
            <h2>Upcoming Events</h2>
            <p>Find out more about our upcoming events and supporting initiatives</p>
        </div>
        <?php if (!empty($upcomingEvents)): ?>
            <div class="events-grid">
                <?php foreach ($upcomingEvents as $event): ?>
                    <?php
                    /* 詳情頁連結：資料若未指定 link，就用 id 產生，避免 undefined key */
                    $eventLink = $event['link'] ?? ('event-detail.php?id=' . (int)($event['id'] ?? 0));
                    ?>
                    <article class="event-card">
                        <span class="event-badge"><?php echo htmlspecialchars($event['badge'] ?? 'Event', ENT_QUOTES, 'UTF-8'); ?></span>
                        <h3><?php echo htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($event['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a href="<?php echo htmlspecialchars($eventLink, ENT_QUOTES, 'UTF-8'); ?>" class="btn-event-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 功能單位區塊 | Functional Units Section -->
<section class="units-section">
    <div class="container">
        <div class="section-title-wrap">
            <h2>Functional Units</h2>
            <p>Empowerment through key governance boards and specialist groups</p>
        </div>
        
        <?php if (!empty($functionalUnits)): ?>
            <div class="unit-grid">
                <?php foreach ($functionalUnits as $unit): ?>
                    <article class="unit-card">
                        <h3><?php echo htmlspecialchars($unit['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        <p><?php echo htmlspecialchars($unit['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a href="<?php echo htmlspecialchars($unit['link'], ENT_QUOTES, 'UTF-8'); ?>" 
                           class="btn btn-more">More Details <i class="fas fa-arrow-right"></i></a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php 
require_once __DIR__ . '/includes/footer.php'; 
?>