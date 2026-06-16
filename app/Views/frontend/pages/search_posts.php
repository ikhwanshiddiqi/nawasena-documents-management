<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content') ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Hasil Pencarian "<?= $search ?>"</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Beranda <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="<?= route_to('hal-berita') ?>">Blog <i class="ion-ios-arrow-forward"></i></a></span> Pencarian<span> <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>
<br><br>
<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 ftco-animate">
                <?php if ($noResults): ?>
                    <p class="text-center text-muted">Tidak ada hasil pencarian untuk <strong><?= esc($search) ?></strong>.</p>
                <?php else: ?>
                    <div class="container">
                        <div class="row d-flex">
                            <?php foreach ($posts as $post) : ?>
                                <div class="col-md-4 d-flex ftco-animate"> <!-- Ukuran kolom tetap -->
                                    <div class="blog-entry justify-content-end">
                                        <a href="<?= route_to('read-post', $post->slug) ?>" class="block-20" style="background-image: url('/images/posts/resized_<?= $post->featured_image ?>');">
                                        </a>
                                        <div class="text p-3 float-right d-block" style="font-size: 0.9rem;"> <!-- Tambahkan style font-size -->
                                            <div class="topper d-flex align-items-center">
                                                <div class="one py-2 pl-3 pr-1 align-self-stretch">
                                                    <span class="day"><?= date('d', strtotime($post->created_at)) ?></span>
                                                </div>
                                                <div class="two pl-0 pr-3 py-2 align-self-stretch">
                                                    <span class="mos"><?= date('F', strtotime($post->created_at)) ?></span>
                                                    <span class="yr"><?= date('Y', strtotime($post->created_at)) ?></span>
                                                </div>
                                            </div>
                                            <h3 class="heading mt-2" style="font-size: 1rem;">
                                                <a href="<?= route_to('read-post', $post->slug) ?>"><?= $post->title; ?></a>
                                            </h3>
                                            <p style="font-size: 0.85rem;"><?= limit_words($post->content, 15) ?></p>
                                            <a class="read-more-btn" style="font-size: 0.85rem;" href="<?= route_to('read-post', $post->slug) ?>">Baca Selengkapnya..</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 sidebar ftco-animate">
                <?php include('partials/sidebar-search-posts.php') ?>
                <?php include('partials/sidebar-categories.php') ?>
                <?php include('partials/sidebar-tags.php') ?>
            </div>
            <div class="col-lg-8 ftco-animate">
                <div class="container">
                    <div class="row d-flex justify-content-center">
                        <?php if ($pager && $pager->getPageCount() > 1) : ?>
                            <?= $pager->makeLinks($page, $perPage, $total, 'custom_pagination_view') ?>
                            <div class="fw-light fs-italic text-muted mt-2">
                                <p style="margin-top: -15px;">Halaman <?= $page ?> dari <?= $pager->getPageCount() ?></p>
                            </div>
                        <?php elseif ($pager->getPageCount() === 1) : ?>
                            <div class="fw-light fs-italic text-muted mt-2">
                                <!-- <p style="margin-top: -15px;">Halaman 1 dari 1</p> -->
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>