<?php
/**
 * GILT EDGE ARCHITECTS — HOME PAGE FAQ SECTION
 * Dynamic FAQ accordion component with Schema.org JSON-LD structured data.
 */
$faqList = isset($faqs) ? $faqs : (isset($repository) ? $repository->getFaqs() : []);
?>

<!-- Home Page FAQ Section -->
<section class="home-faq-section py-5 position-relative" id="faqs" style="background-color: #F8F6F0; border-top: 1px solid rgba(26, 25, 24, 0.08); border-bottom: 1px solid rgba(26, 25, 24, 0.08);">
    <div class="container py-4">
        <!-- Section Header -->
        <div class="row align-items-end mb-5 reveal-on-scroll">
            <div class="col-lg-8 mx-auto text-center">
                <div class="section-label text-uppercase mb-2" style="color: #C26D47; font-size: 0.85rem; letter-spacing: 2.5px; font-weight: 700;">
                    FREQUENTLY ASKED QUESTIONS • CONSULTATION &amp; PROCESS
                </div>
                <h2 class="editorial-heading section-title mb-3" style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.75rem; font-weight: 600; color: #1A1918;">
                    Frequently Asked Questions
                </h2>
                <p class="section-desc mb-0 mx-auto" style="max-width: 680px; color: #5A5854; font-size: 1.05rem; line-height: 1.6;">
                    Explore details regarding our architectural consultation lifecycle, turnkey project management, PAN-India project capabilities, and design philosophies.
                </p>
            </div>
        </div>

        <!-- FAQ Accordion List -->
        <div class="row justify-content-center reveal-on-scroll">
            <div class="col-lg-10">
                <div class="accordion arch-accordion shadow-sm rounded-3 overflow-hidden" id="homeFaqAccordion" style="background: #FFFFFF; border: 1px solid rgba(26, 25, 24, 0.1);">
                    <?php if (!empty($faqList)): ?>
                        <?php foreach ($faqList as $index => $faq): ?>
                            <?php 
                                $isFirst = ($index === 0);
                                $collapseId = 'homeFaqCollapse' . ($faq['id'] ?? ($index + 1));
                                $headingId  = 'homeFaqHeading' . ($faq['id'] ?? ($index + 1));
                            ?>
                            <div class="accordion-item" style="border: none; border-bottom: 1px solid rgba(26, 25, 24, 0.08);">
                                <h3 class="accordion-header mb-0" id="<?= htmlspecialchars($headingId); ?>">
                                    <button class="accordion-button <?= !$isFirst ? 'collapsed' : ''; ?> py-4 px-4 font-serif text-dark fw-bold" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#<?= htmlspecialchars($collapseId); ?>" 
                                            aria-expanded="<?= $isFirst ? 'true' : 'false'; ?>" 
                                            aria-controls="<?= htmlspecialchars($collapseId); ?>"
                                            style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.1rem; line-height: 1.4; background-color: transparent;">
                                        <i class="fa-solid fa-circle-question me-3" style="color: #C26D47; font-size: 1.15rem;"></i>
                                        <span><?= htmlspecialchars($faq['question']); ?></span>
                                    </button>
                                </h3>
                                <div id="<?= htmlspecialchars($collapseId); ?>" 
                                     class="accordion-collapse collapse <?= $isFirst ? 'show' : ''; ?>" 
                                     aria-labelledby="<?= htmlspecialchars($headingId); ?>" 
                                     data-bs-parent="#homeFaqAccordion">
                                    <div class="accordion-body px-4 pb-4 pt-1" style="color: #4A4844; font-size: 0.98rem; line-height: 1.7; padding-left: 3.25rem !important;">
                                        <?= nl2br(htmlspecialchars($faq['answer'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            No FAQ items currently available.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Bottom Inquiry Prompt CTA -->
                <div class="faq-cta-box mt-5 p-4 rounded-3 text-center d-flex flex-column flex-md-row align-items-center justify-content-between" style="background-color: #141413; color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.1);">
                    <div class="text-start mb-3 mb-md-0 me-md-4">
                        <div class="fw-bold font-serif h5 text-white mb-1" style="font-family: 'Cormorant Garamond', serif; font-size: 1.35rem;">
                            Have a specific question about your plot or project site?
                        </div>
                        <p class="mb-0 text-white-50 small">
                            Our founding principal architects are available for direct project briefing and site assessment consultations.
                        </p>
                    </div>
                    <a href="contact#contact-form" class="btn btn-sm px-4 py-2 text-nowrap fw-semibold" style="background-color: #C26D47; color: #FFFFFF; border-radius: 4px; transition: all 0.3s ease;">
                        SUBMIT INQUIRY <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Schema.org FAQPage Structured Data (SEO Rich Snippets) -->
<?php if (!empty($faqList)): ?>
    <?php
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => []
    ];
    foreach ($faqList as $faqItem) {
        $faqSchema['mainEntity'][] = [
            '@type' => 'Question',
            'name' => $faqItem['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faqItem['answer']
            ]
        ];
    }
    ?>
    <script type="application/ld+json">
    <?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
    </script>
<?php endif; ?>
