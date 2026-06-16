<?= $this->extend('frontend/layout/pages-layout') ?>

<?= $this->section('page_meta') ?>

<meta name="description" content="<?= $post->meta_description ?? 'Berita oleh LBH Nawasena' ?>" />
<meta name="keywords" content="<?= $post->keywords ?? 'Berita' ?>" />
<link rel="canonical" href="<?= current_url() ?>" />
<meta itemprop="name" content="<?= $post->title ?>" />
<meta itemprop="description" content="<?= $post->meta_description ?? 'Berita oleh LBH Nawasena' ?>" />
<meta itemprop="image" content="<?= base_url('images/posts/' . $post->featured_image) ?>" />
<meta property="og:title" content="<?= $post->title ?>" />
<meta property="og:type" content="website" />
<meta property="og:description" content="<?= $post->meta_description ?? 'Berita oleh LBH Nawasena' ?>" />
<meta property="og:url" content="<?= current_url() ?>" />
<meta property="og:image" content="<?= base_url('images/posts/' . $post->featured_image) ?>" />
<meta name="twitter:domain" content="<?= base_url() ?>" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" property="og:title" itemprop="name" content="<?= $post->title ?>" />
<meta name="twitter:description" property="og:description" itemprop="description" content="<?= $post->meta_description ?? 'Berita oleh LBH Nawasena' ?>" />
<meta name="twitter:image" content="<?= base_url('images/posts/' . $post->featured_image) ?>" />

<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread"><?= $post->title ?></h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Beranda <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="<?= route_to('hal-berita') ?>">Blog <i class="ion-ios-arrow-forward"></i></a></span> Berita<span> <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 ftco-animate">
                <p>
                    <img loading="lazy" decoding="async" src="/images/posts/resized_<?= $post->featured_image ?>" alt="Post Thumbnail" class="w-100">
                </p>
                <h2 class="mb-3"><?= $post->title; ?></h2>
                <p><?= $post->content; ?></p><br><br>

                <h3>Ditulis oleh</h3>
                <div class="about-author d-flex p-4 bg-light">
                    <div class="bio mr-5">
                        <img src="<?= $author->picture == null ? '/images/users/default-avatar.jpg' : '/images/users/' . $author->picture ?>" alt="Image placeholder" class="img-fluid mb-4" style="max-width: 100px;">
                    </div>
                    <div class="desc">
                        <h3><?= $author->name ?></h3>
                        <p><?= $author->bio ?></p>
                    </div>
                </div>

                <div class="pt-5 mt-5">
                    <h3 class="mb-5">Komentar</h3>
                    <div class="mb-5">
                        <div id="disqus_thread"></div>
                        <script>
                            /**
                             *  RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
                             *  LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables    */

                            var disqus_config = function() {
                                this.page.url = "<?= current_url(); ?>"; // Replace PAGE_URL with your page's canonical URL variable
                                this.page.identifier = <?= $post->id; ?>; // Replace PAGE_IDENTIFIER with your page's unique identifier variable
                            };

                            (function() { // DON'T EDIT BELOW THIS LINE
                                var d = document,
                                    s = d.createElement('script');
                                s.src = 'https://nawasena-1.disqus.com/embed.js';
                                s.setAttribute('data-timestamp', +new Date());
                                (d.head || d.body).appendChild(s);
                            })();
                        </script>
                        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>
                    </div>
                </div>

            </div>
            <div class="col-lg-4 sidebar ftco-animate">

                <?php include('partials/sidebar-search-posts.php') ?>
                <?php include('partials/sidebar-categories.php') ?>
                <?php include('partials/sidebar-latest-posts.php') ?>
                <?php include('partials/sidebar-tags.php') ?>
                <?php include('partials/sidebar-random-posts.php') ?>

            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('stylesheets') ?>
<link rel="stylesheet" href="/extra-assets/share_buttons/jquery.floating-social-share.min.css">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/extra-assets/share_buttons/jquery.floating-social-share.min.js"></script>
<script>
    $('body').floatingSocialShare({
        buttons: [
            "facebook", "linkedin", "pinterest", "reddit", "telegram", "twitter", "whatsapp"
        ],
        text: "Bagikan dengan: ",
        url: "<?= current_url() ?>"
    });
</script>
<?= $this->endSection() ?>