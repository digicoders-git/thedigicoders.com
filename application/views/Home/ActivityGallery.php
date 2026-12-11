<!DOCTYPE html>
<html lang="en">

<head>
    <title>Activity Gallery - DigiCoders Technologies</title>
    <meta name="description" content="Explore branch-wise Activity Gallery across DigiCoders Lucknow, Kanpur, and Gorakhpur centers." />
    <meta property="og:title" content="Activity Gallery - DigiCoders Technologies" />
    <meta property="og:description" content="Explore branch-wise Activity Gallery across DigiCoders Lucknow, Kanpur, and Gorakhpur centers." />
    <?php include('include/headerlinks.php') ?>
    <style>
        .page-banner {
            height: 240px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 20px 16px !important;
            position: relative;
            background: linear-gradient(135deg, rgba(0, 109, 171, 0.9) 0%, rgba(231, 96, 40, 0.8) 100%),
                url('<?= base_url("public/assets/images/banner/dct_banner.jpg") ?>');
            background-size: cover;
            background-position: center;
        }
        .page-banner .container,
        .page-banner .page-banner-entry {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            position: static !important;
            transform: none !important;
            display: block !important;
        }
        .page-banner h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
            text-transform: uppercase;
        }
        .page-banner p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.1rem;
            margin-top: 10px;
        }
        .ag-sidebar {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
            position: sticky;
            top: 90px;
        }
        .ag-cat-list {
            list-style: none;
            padding: 0 4px 0 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: calc(100vh - 210px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .ag-cat-list::-webkit-scrollbar {
            width: 5px;
        }
        .ag-cat-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        @media (max-width: 991.98px) {
            .ag-sidebar {
                position: static;
            }
            .ag-cat-list {
                max-height: 240px;
            }
        }
        @media (max-width: 767.98px) {
            .page-banner {
                height: auto;
                min-height: 200px;
                padding: 36px 16px;
            }
            .page-banner h1 {
                font-size: 1.75rem;
            }
            .page-banner p {
                font-size: 0.95rem;
                margin-bottom: 0;
            }
        }
        .ag-sidebar-title {
            font-size: 15px;
            font-weight: 800;
            color: #0B2545;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #006DAB;
        }
        .ag-cat-list-unused {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .ag-cat-btn {
            width: 100%;
            text-align: left;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            padding: 9px 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .ag-cat-btn:hover,
        .ag-cat-btn.active {
            background: #006DAB;
            color: #ffffff;
            border-color: #006DAB;
        }
        .ag-cat-btn.active .ag-branch-tag {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }
        .ag-branch-tag {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50px;
            background: #eef4fb;
            color: #006DAB;
            text-transform: capitalize;
            white-space: nowrap;
        }
        .ag-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(11, 37, 69, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }
        .ag-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(0, 109, 171, 0.14);
        }
        .ag-img-wrap {
            width: 100%;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: #f1f5f9;
        }
        .ag-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .ag-caption {
            padding: 10px 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e293b;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }
        #agLightboxModal {
            z-index: 99999 !important;
        }
        .modal-backdrop {
            z-index: 99990 !important;
        }
        .ag-lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            font-size: 20px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 5;
            transition: background 0.2s ease;
        }
        .ag-lightbox-nav:hover {
            background: #006DAB;
        }
        .ag-lightbox-prev { left: 12px; }
        .ag-lightbox-next { right: 12px; }
    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <div class="page-content bg-white">
        <div class="page-banner">
            <div class="container">
                <h1>Activity Gallery</h1>
                <p>Campus Life, Labs, Workshops &amp; Placements across Lucknow, Kanpur &amp; Gorakhpur</p>
            </div>
        </div>

        <div class="container py-5">
            <div class="row">
                <!-- Left Category Sidebar (All 3 Branches) -->
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="ag-sidebar">
                        <div class="ag-sidebar-title">
                            <i class="fa fa-folder-open mr-1"></i> Categories
                        </div>
                        <ul class="ag-cat-list" id="agSidebarCats">
                            <li>
                                <button type="button" class="ag-cat-btn active" data-cat-id="all">
                                    <span>All Photos</span>
                                    <span class="ag-branch-tag"><?= !empty($activities) ? count($activities) : 0 ?></span>
                                </button>
                            </li>
                            <?php if (!empty($activity_categories)): ?>
                                <?php foreach ($activity_categories as $cat): ?>
                                    <li>
                                        <button type="button" class="ag-cat-btn" data-cat-id="<?= (int) $cat->id ?>">
                                            <span><?= htmlspecialchars($cat->category_name, ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="ag-branch-tag"><?= htmlspecialchars(ucfirst($cat->branch), ENT_QUOTES, 'UTF-8') ?></span>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- Right Image Grid -->
                <div class="col-lg-9 col-md-8">
                    <div class="row" id="agPhotoGrid">
                        <?php if (!empty($activities)): ?>
                            <?php foreach ($activities as $act): ?>
                                <div class="col-lg-4 col-sm-6 mb-4 ag-grid-item" data-cat-id="<?= (int) ($act->category_id ?? 0) ?>">
                                    <div class="ag-card js-ag-lightbox"
                                        data-src="<?= base_url(ltrim((string) $act->image_path, '/')) ?>"
                                        data-title="<?= htmlspecialchars($act->activity_name . ' (' . ucfirst($act->branch) . ')', ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="ag-img-wrap">
                                            <img loading="lazy"
                                                src="<?= base_url(ltrim((string) $act->image_path, '/')) ?>"
                                                alt="<?= htmlspecialchars($act->activity_name, ENT_QUOTES, 'UTF-8') ?>">
                                        </div>
                                        <div class="ag-caption">
                                            <?= htmlspecialchars($act->activity_name, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5 text-muted">No activity photos available.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div class="modal fade" id="agLightboxModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="agLightboxTitle">Activity Photo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-2 text-center bg-dark position-relative">
                    <button type="button" class="ag-lightbox-nav ag-lightbox-prev" id="agLightboxPrev" aria-label="Previous photo">&#10094;</button>
                    <img id="agLightboxImg" src="" alt="" style="max-width:100%; max-height:76vh; object-fit:contain;">
                    <button type="button" class="ag-lightbox-nav ag-lightbox-next" id="agLightboxNext" aria-label="Next photo">&#10095;</button>
                </div>
            </div>
        </div>
    </div>

    <?php include('include/footer.php') ?>
    <?php include('include/jslinks.php') ?>

    <script>
        (function () {
            var btns = document.querySelectorAll('#agSidebarCats .ag-cat-btn');
            var items = document.querySelectorAll('#agPhotoGrid .ag-grid-item');

            btns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    btns.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var targetCat = btn.getAttribute('data-cat-id');
                    items.forEach(function (item) {
                        if (targetCat === 'all' || item.getAttribute('data-cat-id') === targetCat) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            var currentCards = [];
            var currentIndex = 0;

            function getVisibleCards() {
                var list = [];
                items.forEach(function (item) {
                    if (item.style.display !== 'none') {
                        var card = item.querySelector('.js-ag-lightbox');
                        if (card) list.push(card);
                    }
                });
                return list;
            }

            function showLightboxAt(idx) {
                if (!currentCards.length || !window.jQuery) return;
                currentIndex = (idx + currentCards.length) % currentCards.length;
                var card = currentCards[currentIndex];
                jQuery('#agLightboxImg').attr('src', card.getAttribute('data-src'));
                jQuery('#agLightboxTitle').text(card.getAttribute('data-title') || 'Activity Photo');
            }

            document.querySelectorAll('.js-ag-lightbox').forEach(function (card) {
                card.addEventListener('click', function () {
                    if (!window.jQuery) return;
                    currentCards = getVisibleCards();
                    var idx = currentCards.indexOf(card);
                    showLightboxAt(idx >= 0 ? idx : 0);
                    jQuery('#agLightboxModal').modal('show');
                });
            });

            var prevBtn = document.getElementById('agLightboxPrev');
            var nextBtn = document.getElementById('agLightboxNext');
            if (prevBtn) prevBtn.addEventListener('click', function () { showLightboxAt(currentIndex - 1); });
            if (nextBtn) nextBtn.addEventListener('click', function () { showLightboxAt(currentIndex + 1); });

            document.addEventListener('keydown', function (e) {
                var modalEl = document.getElementById('agLightboxModal');
                if (!modalEl || !modalEl.classList.contains('show')) return;
                if (e.key === 'ArrowLeft') showLightboxAt(currentIndex - 1);
                if (e.key === 'ArrowRight') showLightboxAt(currentIndex + 1);
            });
        })();
    </script>
</body>

</html>
