<?php require_once 'admin/endpoints/api/scholars-data.php'; ?>

<!-- ========== SCHOLARS SECTION STYLES ========== -->
<style>
    /* ---- Section spacing ---- */
    .scholars-section {
        padding-top: 0;
    }

    .scholars-section .mission-content-section {
        padding-top: 50px;
        padding-bottom: 90px;
    }

    /* ---- Header block ---- */
    .scholars-header {
        text-align: center;
        margin-bottom: 5px;
    }

    .scholars-eyebrow {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--clr-gold);
        background: rgba(251, 176, 64, 0.10);
        border: 1px solid rgba(251, 176, 64, 0.25);
        border-radius: 999px;
        padding: 4px 16px;
        margin-bottom: 14px;
    }

    .scholars-header .scholars-title-service {
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        color: var(--clr-green-primary) !important;
        letter-spacing: -0.02em;
        margin-bottom: 14px;
    }

    .scholars-subtitle {
        font-size: var(--standard-desc);
        color: var(--clr-text-muted);
        max-width: 600px;
        margin: 0 auto 24px;
        line-height: var(--standard-spacing);
    }

    .scholars-title-line {
        width: 48px;
        height: 3px;
        background: var(--clr-gold);
        border-radius: 99px;
        margin: 0 auto;
    }

    /* ---- Items row ---- */
    .scholars-items-row {
        position: relative;
    }

    /* ---- Single item ---- */
    .scholars-item {
        position: relative;
        display: flex;
        align-items: stretch;
    }

    .scholars-item-inner {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px 36px 48px;
        width: 100%;
        transition: transform 0.3s ease;
    }

    .scholars-item:hover .scholars-item-inner {
        transform: translateY(-6px);
    }

    /* Vertical divider between columns (desktop) */
    .scholars-item-divider {
        display: none;
    }

    @media (min-width: 992px) {
        .scholars-item-divider {
            display: block;
            position: absolute;
            right: 0;
            top: 10%;
            height: 80%;
            width: 1px;
            background: linear-gradient(to bottom,
                    transparent 0%,
                    rgba(1, 64, 60, 0.15) 30%,
                    rgba(1, 64, 60, 0.15) 70%,
                    transparent 100%);
        }
    }

    /* Horizontal rule on small screens */
    @media (max-width: 991px) {
        .scholars-item {
            border-bottom: 1px solid rgba(1, 64, 60, 0.10);
            padding-bottom: 16px;
            margin-bottom: 8px;
        }

        .scholars-item:last-child {
            border-bottom: none;
        }

        .scholars-item-inner {
            padding: 28px 20px 36px;
        }
    }

    /* ---- Image wrap (circle) ---- */
    .scholars-img-wrap {
        width: 220px;
        height: 220px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        position: relative;
        border: 4px solid rgba(1, 64, 60, 0.12);
        box-shadow: 0 8px 32px rgba(1, 64, 60, 0.12);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }

    .scholars-item:hover .scholars-img-wrap {
        border-color: rgba(251, 176, 64, 0.5);
        box-shadow: 0 12px 40px rgba(251, 176, 64, 0.18);
    }

    .scholars-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .scholars-item:hover .scholars-img {
        transform: scale(1.08);
    }

    /* ---- Title ---- */
    .scholars-item-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--clr-green-dark);
        margin-bottom: 12px;
        line-height: 1.3;
    }

    /* ---- Description (quote) ---- */
    .scholars-item-desc {
        font-size: var(--standard-desc);
        text-align: center;
        font-style: italic;
        color: var(--clr-text-muted);
        line-height: var(--standard-spacing);
        margin-bottom: 22px;
        flex: 1;
    }

    /* ==============================================
       SCHOLARS MODAL
    ============================================== */

    .sch-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(0, 20, 18, 0.60);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    .sch-modal-overlay.active {
        opacity: 1;
        pointer-events: all;
    }

    /* Modal container — split layout */
    .sch-modal {
        display: flex;
        width: 100%;
        max-width: 860px;
        max-height: 88vh;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 32px 90px rgba(0, 0, 0, 0.35);
        transform: translateY(28px) scale(0.97);
        opacity: 0;
        transition: transform 0.38s cubic-bezier(0.34, 1.35, 0.64, 1), opacity 0.3s ease;
        position: relative;
    }

    .sch-modal-overlay.active .sch-modal {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    /* ---- LEFT PANEL ---- */
    .sch-modal-left {
        width: 38%;
        flex-shrink: 0;
        background: var(--clr-green-dark, #01403c);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .sch-modal-photo {
        flex: 1;
        overflow: hidden;
        position: relative;
    }

    .sch-modal-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }

    /* Quote strip at bottom of left panel */
    .sch-modal-quote {
        padding: 20px 22px 24px;
        background: var(--clr-green-dark, #01403c);
        flex-shrink: 0;
    }

    .sch-modal-quote-mark {
        font-size: 2.4rem;
        line-height: 0.8;
        color: var(--clr-gold, #fbb040);
        font-family: Georgia, serif;
        margin-bottom: 8px;
        display: block;
    }

    .sch-modal-quote-text {
        font-size: 16px;
        font-style: italic;
        color: rgba(255, 255, 255, 0.88);
        line-height: 1.65;
        margin: 0;
    }

    /* ---- RIGHT PANEL ---- */
    .sch-modal-right {
        flex: 1;
        background: #f5f7f6;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .sch-modal-right-body {
        flex: 1;
        overflow-y: auto;
        padding: 44px 36px 36px;
    }

    .sch-modal-right-body::-webkit-scrollbar {
        width: 5px;
    }

    .sch-modal-right-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .sch-modal-right-body::-webkit-scrollbar-thumb {
        background: rgba(1, 64, 60, 0.2);
        border-radius: 99px;
    }

    .sch-modal-name {
        font-size: clamp(1.35rem, 3vw, 1.75rem);
        font-weight: 800;
        color: #0d1f1e;
        line-height: 1.2;
        margin-bottom: 8px;
        letter-spacing: -0.01em;
    }

    .sch-modal-role {
        display: inline-block;
        font-size: var(--standard-desc);
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--clr-gold, #fbb040);
        margin-bottom: 28px;
    }

    .sch-modal-divider {
        width: 40px;
        height: 3px;
        background: var(--clr-gold, #fbb040);
        border-radius: 99px;
        margin-bottom: 24px;
    }

    .sch-modal-bio {
        font-size: var(--standard-desc);
        color: #3a4a48;
        line-height: 1.85;
        text-align: justify;
        margin: 0;
    }

    /* ---- CLOSE BUTTON ---- */
    .sch-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(180, 190, 188, 0.85);
        border: none;
        color: #2a3a38;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease;
        z-index: 10;
        line-height: 1;
    }

    .sch-modal-close:hover {
        background: rgba(140, 155, 152, 0.95);
        transform: rotate(90deg);
    }


    /* ==============================================
       RESPONSIVE — tablet & mobile
    ============================================== */

    /* ---- MOBILE MODAL REDESIGN ---- */
    @media (max-width: 767px) {
        .sch-modal-overlay {
            padding: 16px;
            align-items: flex-end;
        }

        .sch-modal {
            flex-direction: column;
            max-height: 91vh;
            border-radius: 20px 20px 16px 16px;
            width: 100%;
        }

        /* Left panel becomes a stacked hero block */
        .sch-modal-left {
            width: 100%;
            flex-direction: column;
            align-items: center;
            max-height: none;
            flex-shrink: 0;
            padding-top: 28px;
            padding-bottom: 0;
        }

        /* Circular portrait — centered, prominent */
        .sch-modal-photo {
            width: 108px;
            height: 108px;
            flex: none;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid rgba(251, 176, 64, 0.55);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.35);
            margin: 0 auto;
            min-height: unset;
        }

        .sch-modal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        /* Quote sits below the portrait with proper breathing room */
        .sch-modal-quote {
            width: 100%;
            padding: 16px 24px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .sch-modal-quote-mark {
            font-size: 1.8rem;
            margin-bottom: 4px;
        }

        .sch-modal-quote-text {
            font-size: 16px;
            max-width: 320px;
            line-height: 1.6;
        }

        /* Right panel scrolls the bio */
        .sch-modal-right {
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .sch-modal-right-body {
            padding: 24px 22px 28px;
            overflow-y: auto;
            height: 100%;
            -webkit-overflow-scrolling: touch;
        }

        .sch-modal-name {
            font-size: 1.2rem;
        }

        .sch-modal-role {
            margin-bottom: 18px;
        }
    }

    /* Small mobile */
    @media (max-width: 480px) {
        .sch-modal-overlay {
            padding: 10px;
        }

        .sch-modal {
            border-radius: 18px 18px 12px 12px;
            max-height: 93vh;
        }

        .sch-modal-left {
            padding-top: 22px;
        }

        .sch-modal-photo {
            width: 92px;
            height: 92px;
        }

        .sch-modal-quote {
            padding: 14px 18px 18px;
        }

        .sch-modal-right-body {
            padding: 20px 18px 24px;
        }
    }
</style>


<!-- ========== OUR STORY SECTION ========== -->
<div class="profile-banner"></div>

<!-- ========== SCHOLARS SECTION ========== -->
<section class="scholars-section">
    <div class="mission-content-section">
        <div class="container-xl">

            <!-- Section Header -->
            <div class="scholars-header reveal reveal-delay-1 visible">
                <h2 class="scholars-title-service"><?php echo $scholars_header['title']; ?></h2>
                <p class="scholars-subtitle">
                    <?php echo $scholars_header['subtitle']; ?>
                </p>
                <div class="scholars-title-line"></div>
            </div>

            <!-- Items Row -->
            <div class="row g-0 scholars-items-row">

                <?php foreach ($scholars as $index => $scholar): ?>
                    <!-- Scholar Item -->
                    <div class="col-12 col-sm-6 col-lg-4 scholars-item reveal reveal-delay-<?php echo ($index + 1); ?>">
                        <div class="scholars-item-inner">
                            <div class="scholars-img-wrap" onclick="openScholarModal('<?php echo $scholar['key']; ?>')">
                                <img src="<?php echo $scholar['photo']; ?>" class="scholars-img" alt="<?php echo $scholar['name']; ?>">
                            </div>
                            <h5 class="scholars-item-title"><?php echo $scholar['name']; ?></h5>
                            <p class="scholars-item-desc">"<?php echo $scholar['quote']; ?>"</p>
                        </div>
                        <div class="scholars-item-divider"></div>
                    </div>
                <?php endforeach; ?>

            </div>
            <!-- /Items Row -->

        </div>
    </div>
</section>


<!-- ========== SCHOLARS MODAL ========== -->
<div class="sch-modal-overlay" id="schModalOverlay" onclick="closeScholarModal()">
    <div class="sch-modal" id="schModal" onclick="event.stopPropagation()">

        <!-- Close button -->
        <button class="sch-modal-close" onclick="closeScholarModal()" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>

        <!-- LEFT: photo + quote -->
        <div class="sch-modal-left">
            <div class="sch-modal-photo">
                <img src="" alt="" id="schModalPhoto">
            </div>
            <div class="sch-modal-quote text-center">
                <span class="sch-modal-quote-mark d-block">
                    <img src="assets/images/quote.png" alt="quote" style="width: 60px; display: block; margin: 0 auto;">
                </span>
                <p class="sch-modal-quote-text" id="schModalQuote"></p>
            </div>
        </div>

        <!-- RIGHT: name + role + bio -->
        <div class="sch-modal-right">
            <div class="sch-modal-right-body">
                <h2 class="sch-modal-name" id="schModalName"></h2>
                <span class="sch-modal-role" id="schModalRole"></span>
                <div class="sch-modal-divider"></div>
                <p class="sch-modal-bio" id="schModalBio"></p>
            </div>
        </div>

    </div>
</div>


<!-- ========== SCHOLARS MODAL SCRIPT ========== -->
<script>
    const scholarsData = {
        <?php foreach ($scholars as $scholar): ?>
        <?php echo $scholar['key']; ?>: {
            name: <?php echo json_encode($scholar['name']); ?>,
            role: <?php echo json_encode($scholar['role']); ?>,
            photo: <?php echo json_encode($scholar['photo']); ?>,
            quote: <?php echo json_encode($scholar['quote']); ?>,
            bio: <?php echo json_encode($scholar['bio']); ?>
        },
        <?php endforeach; ?>
    };

    function openScholarModal(key) {
        const data = scholarsData[key];
        if (!data) return;

        document.getElementById('schModalPhoto').src = data.photo;
        document.getElementById('schModalPhoto').alt = data.name;
        document.getElementById('schModalQuote').textContent = data.quote;
        document.getElementById('schModalName').textContent = data.name;
        document.getElementById('schModalRole').textContent = data.role;
        document.getElementById('schModalBio').textContent = data.bio;

        const overlay = document.getElementById('schModalOverlay');
        overlay.classList.add('active');

        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = 'hidden';
        document.body.style.paddingRight = scrollbarWidth + 'px';
        document.documentElement.style.overflow = 'hidden';
    }

    function closeScholarModal() {
        const overlay = document.getElementById('schModalOverlay');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.documentElement.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeScholarModal();
    });
</script>
