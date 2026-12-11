<!DOCTYPE html>
<html lang="en">

<head>
    <title>Gallery - DigiCoders Technologies | Software Training & Development</title>
    <meta name="description"
        content="Explore the DigiCoders gallery featuring seminars, workshops, MOU signings, and farewell events. See our journey through photos.">

    <meta property="og:title" content="Gallery - DigiCoders Technologies" />
    <meta property="og:description"
        content="Explore the DigiCoders gallery featuring seminars, workshops, MOU signings, and farewell events. See our journey through photos." />

    <?php include('include/headerlinks.php') ?>
    <style>
        .page-banner {
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            border-radius: 0;
        }

        .page-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0, 109, 171, 0.92) 0%, rgba(231, 96, 40, 0.85) 100%);
            z-index: 1;
        }

        .page-banner-entry {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
            padding: 0 15px;
        }

        .page-banner h1 {
            font-size: 2.5rem;
            font-weight: 600;
            color: #fff !important;
            margin: 0;
            letter-spacing: -1.5px;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            line-height: 1.1;
            text-transform: uppercase;
        }

        .page-banner p {
            color: #fff !important;
            font-size: 1.3rem;
            font-weight: 500;
            margin-top: 15px;
            letter-spacing: 0.5px;
            opacity: 0.95;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .page-banner {
                height: 250px;
            }

            .page-banner h1 {
                font-size: 2.2rem;
                letter-spacing: -0.5px;
            }

            .page-banner p {
                font-size: 1.1rem;
            }
        }

        /* STACKED PHOTO EFFECT GALLERY CARDS */
        .gallery-card-container {
            margin-bottom: 50px;
            perspective: 1000px;
        }

        .gallery-stack {
            position: relative;
            z-index: 1;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-stack::before,
        .gallery-stack::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            z-index: -1;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* The Stack Layers */
        .gallery-stack::before {
            transform: rotate(-3deg);
            background: #f8fafc;
        }

        .gallery-stack::after {
            transform: rotate(3deg);
            background: #f1f5f9;
        }

        /* Hover effect - fan out the stack */
        .gallery-card-container:hover .gallery-stack::before {
            transform: rotate(-6deg) translate(-5px, -5px);
        }

        .gallery-card-container:hover .gallery-stack::after {
            transform: rotate(6deg) translate(5px, -5px);
        }

        .gallery-card {
            background: #ffffff;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .gallery-img-top {
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: #f8fafc;
            position: relative;
        }

        .gallery-img-top img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease;
        }

        .gallery-card-container:hover .gallery-img-top img {
            transform: scale(1.1);
        }

        /* Photo Count Badge */
        .photo-count-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 109, 171, 0.9);
            color: #fff;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 50px;
            backdrop-filter: blur(4px);
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .gallery-content {
            padding: 20px;
            text-align: center;
        }

        .gallery-name-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-view-gallery {
            display: inline-block;
            width: 100%;
            padding: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: var(--blue);
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none !important;
            transition: all 0.3s ease;
        }

        .gallery-card-container:hover .btn-view-gallery {
            background: var(--blue);
            color: #fff;
            border-color: var(--blue);
            box-shadow: 0 5px 15px rgba(0, 109, 171, 0.2);
        }

        /* Responsive adjustments */
        .gallery-grid-row {
            margin-top: 30px;
        }

    </style>
</head>

<body>
    <?php include('include/header.php') ?>

    <div class="page-content bg-white">
        <!-- Banner -->
        <div class="page-banner" title="digicoders-gallery"
            style="background-image:url(<?= base_url('public') ?>/assets/images/banner/dct_banner.jpg);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Our Memories</h1>
                    <p class="text-white">Relive the moments of growth, celebration, and innovation</p>
                </div>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="content-block py-5">
            <div class="container py-4">
                <div class="row gallery-grid-row">
                    <!-- Activity Gallery Card (All Branches) -->
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="gallery-card-container">
                            <a href="<?= base_url('gallery/activity-gallery') ?>" class="gallery-stack">
                                <div class="gallery-card">
                                    <div class="gallery-img-top">
                                        <div class="photo-count-badge">
                                            <i class="fa fa-camera mr-1"></i> <?= isset($activity_count) ? (int) $activity_count : 0 ?> PHOTOS
                                        </div>
                                        <img loading="lazy" class="lazy" src="<?= base_url('public') ?>/assets/images/Loader1.jpg"
                                            data-src="<?= base_url('public/assets/images/campus/it-training-company-software-development-lab-digicoders-lucknow.jpeg') ?>"
                                            alt="Activity Gallery" />
                                    </div>
                                    <div class="gallery-content">
                                        <h3 class="gallery-name-text">Activity Gallery</h3>
                                        <div class="btn-view-gallery">
                                            View All Photos <i class="fa fa-arrow-right ml-2"></i>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <?php if(!empty($categories)): foreach($categories as $cat): ?>
                        <?php 
                            // Get Photo Count
                            $photo_count = $this->db->where('category_id', $cat->id)->where('status', 1)->count_all_results('tbl_gallery_items');
                        ?>
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="gallery-card-container">
                                <a href="<?= base_url('home/gallery/'.$cat->slug) ?>" class="gallery-stack">
                                    <div class="gallery-card">
                                        <div class="gallery-img-top">
                                            <div class="photo-count-badge">
                                                <i class="fa fa-camera mr-1"></i> <?= $photo_count ?> PHOTOS
                                            </div>
                                            <?php 
                                                $thumb = $cat->thumbnail ? 'uploads/category_thumbnails/'.$cat->thumbnail : 'assets/images/banner/dct_banner.jpg';
                                            ?>
                                            <img loading="lazy" class="lazy" src="<?= base_url('public') ?>/assets/images/Loader1.jpg"
                                                data-src="<?= base_url('public/'.$thumb) ?>"
                                                alt="<?= $cat->category_name ?>" />
                                        </div>
                                        <div class="gallery-content">
                                            <h3 class="gallery-name-text"><?= $cat->category_name ?></h3>
                                            <div class="btn-view-gallery">
                                                View All Photos <i class="fa fa-arrow-right ml-2"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>

                    <?php if(empty($categories) && empty($activity_count)): ?>
                        <div class="col-12 text-center py-5">
                            <h4 class="text-muted">No gallery categories found.</h4>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include('include/footer.php') ?>
    <?php include('include/jslinks.php') ?>
</body>

</html>
