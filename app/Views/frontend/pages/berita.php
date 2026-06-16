<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('page_meta') ?>
<meta name="robots" content="index,follow" />
<meta name="title" content="<?= get_settings()->blog_title ?>" />
<meta name="description" content="<?= get_settings()->blog_meta_description ?>" />
<meta name="author" content="<?= get_settings()->blog_title ?>" />
<link rel="canonical" href="<?= base_url() ?>" />
<meta property="og:title" content="<?= get_settings()->blog_title ?>" />
<meta property="og:type" content="website" />
<meta property="og:description" content="<?= get_settings()->blog_meta_description ?>" />
<meta property="og:url" content="<?= base_url() ?>" />
<meta property="og:image" content="<?= base_url('image/blog/' . get_settings()->blog_logo) ?>" />
<meta name="twitter:domain" content="<?= base_url() ?>" />
<meta name="twitter:card" content="summary" />
<meta name="twitter:title" property="og:title" itemprop="name" content="<?= get_settings()->blog_title ?>" />
<meta name="twitter:description" property="og:description" itemprop="description" content="<?= get_settings()->blog_meta_description ?>" />
<meta name="twitter:image" content="<?= base_url('image/blog/' . get_settings()->blog_logo) ?>" />

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Berita Nawasena</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Beranda <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row d-flex">
            <?php if (count(get_6_home_latest_posts()) > 0) : ?>
                <?php foreach (get_6_home_latest_posts() as $post) : ?>
                    <div class="col-md-4 d-flex ftco-animate">
                        <div class="blog-entry justify-content-end">
                            <a href="<?= route_to('read-post', get_home_main_latest_post()->slug) ?>" class="block-20" style="background-image: url('/images/posts/resized_<?= $post->featured_image ?>');">
                            </a>
                            <div class="text p-4 float-right d-block">
                                <div class="topper d-flex align-items-center">
                                    <div class="one py-2 pl-3 pr-1 align-self-stretch">
                                        <span class="day"><?= date('d', strtotime($post->created_at)) ?></span>
                                    </div>
                                    <div class="two pl-0 pr-3 py-2 align-self-stretch">
                                        <span class="mos"><?= date('F', strtotime($post->created_at)) ?></span>
                                        <span class="yr"><?= date('Y', strtotime($post->created_at)) ?></span>
                                    </div>

                                </div>
                                <h3 class="heading mt-2"><a href="<?= route_to('read-post', $post->slug) ?>"><?= $post->title; ?></a></h3>
                                <p><?= limit_words($post->content, 15) ?></p><a class="read-more-btn" href="<?= route_to('read-post', $post->slug) ?>">Baca Selengkapnya..</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>