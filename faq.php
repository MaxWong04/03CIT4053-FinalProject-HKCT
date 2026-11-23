<?php
/* =========================================================================
   Group Number: Group 7
   Group Members: S24810493 WONG Lai Man (Max), YULIN LIAO, JIEYI WANG (s2553127)
   Date: 2026-11-20
   Assignment Title: Final Project Part I - HKCS Website Rebuild
   File Description: Page 7 of 8 - Cyberpunk Geek Theme FAQ Page (faq.php)
   Theme Design & Style Contributor: JIEYI WANG (s2553127)
   ========================================================================= */

$pageTitle = "Frequently Asked Questions (FAQ) | Hong Kong Computer Society (HKCS)";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Neon Glow Custom Styling -->
<style>
    .faq-container {
        background-color: #0A0F1D;
        color: #F8FAFC;
        border-radius: 16px;
        border: 1px solid rgba(0, 210, 255, 0.2);
    }
    .accordion-item {
        background: rgba(16, 24, 48, 0.75) !important;
        border: 1px solid rgba(0, 210, 255, 0.15) !important;
        margin-bottom: 12px;
        border-radius: 8px !important;
    }
    .accordion-button {
        background: transparent !important;
        color: #F8FAFC !important;
        font-weight: bold;
    }
    .accordion-button:not(.collapsed) {
        color: #FF6B00 !important; /* Neon Orange active state */
        text-shadow: 0 0 10px rgba(255, 107, 0, 0.4);
    }
    .accordion-body {
        background-color: rgba(6, 10, 23, 0.5);
        color: #94A3B8;
    }
    .text-neon-cyan {
        color: #00D2FF;
        text-shadow: 0 0 8px rgba(0, 210, 255, 0.4);
    }
    .text-neon-orange {
        color: #FF6B00;
        text-shadow: 0 0 8px rgba(255, 107, 0, 0.4);
    }
</style>

<!-- Start of FAQ Section -->
<section class="py-5" style="background-image: radial-gradient(circle at 50% 30%, #131E3D 0%, #0A0F1D 70%); min-height: 80vh;">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9 faq-container p-5 shadow-lg">
                
                <div class="mb-5 text-center">
                    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,107,0,0.15); color: #FF6B00; border: 1px solid #FF6B00;">SYSTEM FAQ</span>
                    <h2 class="h1 fw-bold text-white mb-2">Frequently Asked Questions</h2>
                    <p class="text-muted">Explore the database for student privileges, GitHub collaboration, and event info. <span class="text-neon-cyan">(Optimized by JIEYI WANG)</span></p>
                </div>

                <!-- Custom Styled Accordion -->
                <div class="accordion" id="hkcsFaqAccordion">
                    
                    <!-- FAQ 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingOne">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne">
                                <i class="bi bi-shield-check text-neon-orange me-2"></i> 1. Who is eligible for FREE HKCS Student Membership?
                            </button>
                        </h2>
                        <div id="faqCollapseOne" class="accordion-collapse collapse show" data-bs-parent="#hkcsFaqAccordion">
                            <div class="accordion-body" style="line-height: 1.8;">
                                All full-time students enrolled in IT, Web Development, or Computer Science courses are welcome to register as student members. You can apply directly on our registration channel.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingTwo">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo">
                                <i class="bi bi-git text-neon-cyan me-2"></i> 2. How do we collaborate on projects using GitHub?
                            </button>
                        </h2>
                        <div id="faqCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#hkcsFaqAccordion">
                            <div class="accordion-body" style="line-height: 1.8;">
                                We use GitHub for collaborative programming. Each student modifies their assigned pages (like FAQ & Contact) and pushes code directly to show individual commit history.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingThree">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree">
                                <i class="bi bi-clock text-neon-orange me-2"></i> 3. How are Continuing Professional Development (CPD) hours recorded?
                            </button>
                        </h2>
                        <div id="faqCollapseThree" class="accordion-collapse collapse" data-bs-parent="#hkcsFaqAccordion">
                            <div class="accordion-body" style="line-height: 1.8;">
                                Attendances are automatically logged into your annual CPD transcript when you check in at any official IT seminars or workshops.
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Callout support box -->
                <div class="mt-5 p-4 rounded d-flex flex-wrap justify-content-between align-items-center gap-3" style="background: rgba(0, 210, 255, 0.05); border: 1px solid rgba(0, 210, 255, 0.15);">
                    <div>
                        <h5 class="h6 fw-bold text-white mb-1">Encountering system errors?</h5>
                        <p class="small text-muted mb-0">Our support team is online 24/7 to resolve portal account and registration problems.</p>
                    </div>
                    <a href="contact.php" class="btn btn-outline-info px-4">Contact Admin</a>
                </div>

            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
