<!-- Marquee Ticker Section -->
<section class="marquee-section" aria-label="Brand Ticker">
    <div class="marquee-track">
        <?php 
        // Render items twice for seamless seamless infinite loop
        for ($loop = 0; $loop < 2; $loop++): 
            foreach ($marqueeItems as $item): 
        ?>
            <div class="marquee-item">
                <span><?= htmlspecialchars($item); ?></span>
                <i class="fa-solid fa-star-of-life marquee-symbol"></i>
            </div>
        <?php 
            endforeach; 
        endfor; 
        ?>
    </div>
</section>
