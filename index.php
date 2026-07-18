<?php
require_once 'includes/config.php';
$page_title = 'SmartCard TZ - Kadi za Matukio Yako';
include 'includes/header.php';

// Get template stats
$cats = db()->query("SELECT category, COUNT(*) as cnt FROM card_templates WHERE is_active=1 GROUP BY category")->fetchAll();
$total_cards = db()->query("SELECT COUNT(*) FROM cards WHERE status='approved'")->fetchColumn();
?>

<!-- Custom Styles for Index Page -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Dancing+Script:wght@400;700&family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    .font-playfair { font-family: 'Playfair Display', serif; }
    .font-dancing { font-family: 'Dancing Script', cursive; }

    .brand-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
    }

    .hero-pattern {
        background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                          radial-gradient(circle at 80% 20%, rgba(255,255,255,0.03) 0%, transparent 50%);
    }

    .typewriter-cursor::after {
        content: '|';
        animation: blink 0.7s infinite;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    .hover-lift {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #1e3a8a, #7c3aed);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 0.75rem 2.5rem;
        font-weight: 600;
        box-shadow: 0 8px 25px rgba(124, 58, 237, 0.3);
        transition: all 0.3s ease;
    }
    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(124, 58, 237, 0.4);
        color: #fff;
    }

    .btn-outline-custom {
        border: 2px solid rgba(255,255,255,0.5);
        color: #fff;
        border-radius: 50px;
        padding: 0.75rem 2.5rem;
        font-weight: 600;
        background: transparent;
        transition: all 0.3s ease;
    }
    .btn-outline-custom:hover {
        background: rgba(255,255,255,0.1);
        border-color: #fff;
        color: #fff;
    }

    /* ===== RANGI ZA MAANDISHI – BLAU, HIVI SASA BILA SHADO ===== */
    .text-hero-title {
        color: #3b82f6; /* bluu kali */
        /* text-shadow imeondolewa */
    }
    .text-hero-sub {
        color: #93c5fd; /* bluu hafifu */
        /* text-shadow imeondolewa */
    }
    .text-hero-badge {
        color: #7dd3fc;
        text-shadow: 0 2px 12px rgba(0,0,0,0.5);
    }
    .badge-hero {
        background: rgba(125, 211, 252, 0.12);
        border: 1px solid rgba(125, 211, 252, 0.25);
        color: #7dd3fc;
        padding: 0.4rem 1.2rem;
        border-radius: 50px;
        font-weight: 500;
        text-shadow: 0 2px 10px rgba(0,0,0,0.4);
        transition: all 0.3s ease;
    }
    .badge-hero:hover {
        background: rgba(125, 211, 252, 0.2);
        border-color: rgba(125, 211, 252, 0.4);
        transform: translateY(-2px);
    }
    .badge-hero-welcome {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.15);
        color: #fcd34d;
        padding: 0.4rem 1.2rem;
        border-radius: 50px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
</style>

<!-- Hero Section -->
<section class="relative min-h-[750px] flex items-center overflow-hidden brand-gradient hero-pattern py-5">
    <div class="relative z-10 container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <!-- Welcome Badge - RANGI YA DHABU -->
                <div class="d-inline-flex align-items-center gap-2 badge-hero-welcome mb-4">
                    <span class="font-dancing" style="font-size:1.1rem;">Karibu SmartCard TZ</span>
                    <span class="d-inline-block w-2 h-2 rounded-circle bg-warning animate-pulse"></span>
                </div>
                
                <!-- Title - SASA BLAU BILA SHADO -->
                <h1 class="font-playfair display-4 fw-bold mb-3 typewriter-cursor text-hero-title" id="hero-title"></h1>
                
                <!-- Subtitle - SASA BLAU BILA SHADO -->
                <p class="font-dancing fs-4 mb-4 text-hero-sub">
                    Tengeneza kadi za kisasa na za kuvutia kwa ajili ya matukio yako yote muhimu kwa urahisi na haraka.
                </p>
                
                <!-- Badges -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge-hero">🎓 Graduation</span>
                    <span class="badge-hero">💍 Harusi</span>
                    <span class="badge-hero">🎂 Birthday</span>
                    <span class="badge-hero">💫 Anniversary</span>
                    <span class="badge-hero">🍼 Baby Shower</span>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex gap-3 flex-wrap">
                    <?php if (!isLoggedIn()): ?>
                        <a href="register.php" class="btn btn-primary-custom btn-lg">Anza Sasa — Bure</a>
                        <a href="login.php" class="btn btn-outline-custom btn-lg">Ingia</a>
                    <?php else: ?>
                        <a href="user/create-card.php" class="btn btn-primary-custom btn-lg">+ Tengeneza Kadi Mpya</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block mt-4 mt-lg-0">
                <div class="position-relative" style="min-height:450px;">
                    <!-- Decorative card 1 -->
                    <div class="position-absolute w-72 h-96 brand-gradient rounded-3xl shadow-2xl border-2 border-white/30" 
                         style="transform: rotate(-12deg) translateX(-20%); z-index:0; opacity:0.4; width:270px; height:360px;">
                    </div>
                    <!-- Main white card - TEXT VISIBILITY FIXED -->
                    <div class="position-absolute bg-white rounded-3xl shadow-2xl border-2 border-white/80 p-3" 
                         style="transform: rotate(6deg) translateX(10%); z-index:20; width:300px; height:400px; top:20px;">
                        <div class="w-100 h-48 bg-light rounded-2xl mb-3 overflow-hidden d-flex align-items-center justify-content-center">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAoCzo5gcatTrtgyNSwzqsFGfimTL3n8Q3ATa63YYDOdL0BSBWX9fpW2AKC1mitgZM5A9LyNB-RvxtrUqftkMseyCdzTelfNWeT34HppLGJ26Nx8HFYK71GjrsqppmWN6Jkk70QrIZcWeqYNebR67E6Z--4bxeACp55GgJYs6gfWa6ZTOSJHCcvlKtg21JGs99A59QqrKw4WTPfJkFQBkOGulwHFnPEOjdCRp7inmN4lztIIwtxGlEf" 
                                 alt="Kadi" class="w-100 h-100 object-fit-cover">
                        </div>
                        <h3 class="font-dancing fs-4 text-dark fw-bold">Hussein &amp; Summaiyah</h3>
                        <p class="font-playfair text-secondary small fw-semibold">SHEREHE YA HARUSI</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="material-symbols-outlined text-dark">calendar_today</span>
                            <span class="fw-bold text-dark">12 Oct 2027</span>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0" style="font-size:8rem; opacity:0.3; right:-20px; top:-30px;">🎴</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-white border-top border-bottom border-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3 text-center">
                <div class="font-playfair display-4 fw-bold text-primary">50k+</div>
                <p class="text-muted fw-bold">Kadi Zilizotengenezwa</p>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="font-playfair display-4 fw-bold text-primary">10k+</div>
                <p class="text-muted fw-bold">Watumiaji Furaha</p>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="font-playfair display-4 fw-bold text-primary">99%</div>
                <p class="text-muted fw-bold">Kuridhika</p>
            </div>
            <div class="col-6 col-md-3 text-center">
                <div class="font-playfair display-4 fw-bold text-primary">24/7</div>
                <p class="text-muted fw-bold">Huduma kwa Wateja</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="font-playfair display-5 text-primary">Chagua Kundi la Kadi</h2>
            <p class="font-dancing fs-5 text-muted">Tuna template kwa ajili ya kila tukio lako la kishindo</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            $categories = [
                ['graduation','🎓','Graduation'],
                ['wedding','💍','Wedding'],
                ['birthday','🎂','Birthday'],
                ['anniversary','💫','Anniversary'],
                ['baby_shower','🍼','Baby Shower'],
                ['other','🎴','Other'],
            ];
            foreach($categories as $cat):
            ?>
            <div class="col-6 col-md-2">
                <a href="templates.php?cat=<?= $cat[0] ?>" class="text-decoration-none">
                    <div class="card h-100 text-center p-3 border-0 shadow-sm hover-lift" style="border-radius:16px; background:white; border:1px solid #e2e8f0;">
                        <div style="font-size:3rem; margin-bottom:8px;"><?= $cat[1] ?></div>
                        <h6 class="fw-bold text-primary mb-0"><?= $cat[2] ?></h6>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-md-8">
                <h2 class="font-playfair display-5 text-primary">Jinsi Inavyofanya Kazi</h2>
                <p class="font-dancing fs-5 text-muted">Hatua 4 rahisi kuelekea kadi yako ya ndoto</p>
            </div>
            <div class="col-md-4 d-none d-md-block">
                <div class="w-100 bg-secondary" style="height:4px; border-radius:2px;"></div>
            </div>
        </div>
        <div class="row g-4">
            <?php $steps = [
                ['1','🎨','Chagua Template','Chagua muundo unaopenda kutoka kwenye maktaba yetu.'],
                ['2','✏️','Andika Ujumbe','Weka maelezo ya tukio lako na picha unazopenda.'],
                ['3','✅','Ipitiwe na Admin','Tunahakikisha kila kitu kipo sawa kabla ya kukamilisha.'],
                ['4','📤','Tuma kwa Wageni','Pakua au tuma moja kwa moja kwa wageni wako.'],
            ]; foreach($steps as [$n,$icon,$title,$desc]): ?>
            <div class="col-md-3">
                <div class="text-center p-3">
                    <div class="brand-gradient d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width:80px; height:80px; border-radius:20px; font-size:2rem; color:#fff; box-shadow:0 8px 25px rgba(124,58,237,0.25); transform:rotate(<?= $n%2==0?'3':' -3' ?>deg);">
                        <span><?= $icon ?></span>
                    </div>
                    <h5 class="fw-bold text-primary">Hatua <?= $n ?></h5>
                    <h6 class="fw-bold"><?= $title ?></h6>
                    <p class="text-muted small"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <h2 class="font-playfair display-5 text-primary">Maswali ya Mara kwa Mara</h2>
                    <p class="font-dancing fs-5 text-muted">Tunajibu kila kitu unachotaka kujua</p>
                </div>
                <div class="accordion" id="faqAccordion">
                    <?php $faqs = [
                        ['Inachukua muda gani kukamilisha kadi?', 'Mara tu utakapokamilisha kuandika ujumbe na kupakia picha, mfumo wetu na admin wataipitia. Kwa kawaida inachukua kati ya dakika 15 mpaka saa 1 kadi yako kuwa tayari kwa matumizi.'],
                        ['Naweza kuchapa kadi hizi mwenyewe?', 'Ndiyo! Baada ya kadi yako kukamilika, unaweza kuipakua (download) katika format ya picha (JPG/PNG) au PDF na kwenda kuichapa kwenye stationary yoyote unayopenda.'],
                        ['Je, kadi na taarifa zangu ni salama?', 'Kabisa. Tunatumia ulinzi wa hali ya juu (encryption) kuhakikisha picha na ujumbe wako vinabaki kuwa siri yako na wageni wako tu.'],
                        ['Gharama zake zikoje?', 'Tunayo matoleo ya bure (Free) na matoleo ya kulipia (Premium) yenye vipengele zaidi. Bei zetu ni nafuu sana na zinaanza kidogo kadiri ya mahitaji yako.'],
                    ]; $i=0; foreach($faqs as $faq): ?>
                    <div class="accordion-item border-0 mb-2" style="border-radius:12px; border:1px solid #e2e8f0;">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed px-4 py-3 fw-bold text-primary" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>" style="border-radius:12px; background:transparent;">
                                <?= $faq[0] ?>
                            </button>
                        </h2>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body px-4 pb-3 text-muted">
                                <?= $faq[1] ?>
                            </div>
                        </div>
                    </div>
                    <?php $i++; endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php if (!isLoggedIn()): ?>
<section class="py-5" style="background:linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);">
    <div class="container text-center text-white position-relative">
        <div class="position-absolute top-0 end-0 w-50 h-100 bg-white/5 rounded-circle blur-3xl" style="transform:translateX(30%);"></div>
        <div class="position-relative" style="z-index:1;">
            <h2 class="font-playfair display-5 mb-3">Tayari Kuanza Safari ya Ubunifu?</h2>
            <p class="font-dancing fs-4 opacity-75 mb-4">Jiunge na maelfu ya watumiaji wanaofanya matukio yao kuwa ya kukumbukwa zaidi.</p>
            <a href="register.php" class="btn btn-lg" style="background:#FFD700; color:#0f172a; border-radius:50px; padding:0.75rem 2.5rem; font-weight:600; box-shadow:0 8px 30px rgba(255,215,0,0.3);">
                Anza Leo Bila Malipo
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Newsletter -->
<section class="py-4 bg-white">
    <div class="container">
        <div class="row align-items-center g-4 p-4 bg-light rounded-4 shadow-sm border border-light">
            <div class="col-md-7">
                <h5 class="font-playfair text-primary mb-1">Pata Template Mpya</h5>
                <p class="text-muted small mb-0">Jiandikishe kupata habari za template mpya na ofa motomoto.</p>
            </div>
            <div class="col-md-5">
                <form class="d-flex gap-2" method="POST" action="#">
                    <input type="email" class="form-control rounded-pill" placeholder="Barua pepe yako" style="border-color:#e2e8f0;">
                    <button type="submit" class="btn btn-primary-custom" style="padding:0.5rem 1.5rem;">Jiunge</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript for Typewriter -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleElement = document.getElementById('hero-title');
    if (titleElement) {
        const text = "Tengeneza Kadi za Matukio yako kwa Ubunifu";
        let index = 0;
        titleElement.innerHTML = '';
        function typeWriter() {
            if (index < text.length) {
                titleElement.innerHTML += text.charAt(index);
                index++;
                setTimeout(typeWriter, 80);
            }
        }
        typeWriter();
    }

    // Add hover-lift animation for cards
    document.querySelectorAll('.hover-lift').forEach(el => {
        el.classList.add('opacity-0', 'translate-y-10');
        setTimeout(() => {
            el.classList.remove('opacity-0', 'translate-y-10');
        }, 300);
    });
});
</script>

<?php include 'includes/footer.php'; ?>