<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG
   Date: 2026-11-16
   Assignment Title: Final Project Part II - HKCS Dynamic Website (PHP + XML)
   File Description: Page 7 of 8 - Frequently Asked Questions Page (faq.php) using Bootstrap 5 Accordion
   ========================================================================= */

$pageTitle = "Frequently Asked Questions (FAQ) | Hong Kong Computer Society (HKCS)";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Start of Sub-Page Grey Title Banner: Matches official HKCS light-grey inner page header -->
<section class="py-4" style="background-color: #e2e2e2;">
    <div class="container">
        <h1 class="h3 fw-normal mb-0 text-dark">Frequently Asked Questions (FAQ)</h1>
    </div>
</section>
<!-- End of Sub-Page Grey Title Banner -->

<!-- Start of FAQ Accordion Section: Structured Q&A for Membership, iAM Smart, Events, and Account Support -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="mb-4">
                    <h2 class="h5 fw-bold text-dark mb-2">Membership, Events &amp; Portal Support</h2>
                    <p class="text-secondary small">Find quick answers to common questions regarding HKCS membership grades, student privileges, iAM Smart digital cards, and event registration.</p>
                </div>

                <!-- Official Bootstrap 5 Accordion Component: items loaded from data/faqs.xml -->
                <div class="accordion" id="hkcsFaqAccordion">
                    <?php foreach ($faqs as $faq): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading<?php echo (int)$faq['id']; ?>">
                                <button class="accordion-button <?php echo $faq === $faqs[0] ? '' : 'collapsed'; ?> fw-bold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faqCollapse<?php echo (int)$faq['id']; ?>"
                                        aria-expanded="<?php echo $faq === $faqs[0] ? 'true' : 'false'; ?>"
                                        aria-controls="faqCollapse<?php echo (int)$faq['id']; ?>">
                                    <?php echo (int)$faq['id']; ?>. <?php echo htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8'); ?>
                                </button>
                            </h2>
                            <div id="faqCollapse<?php echo (int)$faq['id']; ?>"
                                 class="accordion-collapse collapse <?php echo $faq === $faqs[0] ? 'show' : ''; ?>"
                                 aria-labelledby="faqHeading<?php echo (int)$faq['id']; ?>" data-bs-parent="#hkcsFaqAccordion">
                                <div class="accordion-body small text-secondary" style="line-height: 1.7;">
                                    <?php echo $faq['answer']; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Support Callout Box linking to Contact Page -->
                <div class="mt-5 p-4 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="h6 fw-bold text-dark mb-1">Still have questions?</h5>
                        <p class="small text-muted mb-0">Our Secretariat team in Tsim Sha Tsui East is happy to assist with your membership or event inquiries.</p>
                    </div>
                    <a href="contact.php" class="btn btn-hkcs-primary rounded-0 px-4">Contact Secretariat</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End of FAQ Accordion Section -->

<?php
require_once __DIR__ . '/includes/footer.php';
?>