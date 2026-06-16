<div class="sidebar-box ftco-animate">
    <h3>Berita Lainnya</h3>
    <?php foreach (get_sidebar_random_posts() as $post) : ?>
        <div class="block-21 mb-4 d-flex">
            <a class="blog-img mr-4" style="background-image: url(/images/posts/thumb_<?= $post->featured_image ?>);" href="<?= route_to('read-post', $post->slug) ?>"></a>
            <div class="text">
                <h3 class="heading"><a href="<?= route_to('read-post', $post->slug) ?>"><?= mb_strlen($post->title) > 20 ? mb_substr($post->title, 0, 30) . '...' : $post->title ?></a></h3>
                <div class="meta">
                    <div><span class="icon-calendar"></span> <?= date_formatter($post->created_at) ?></div>
                    <div><span class="icon-person"></span> <?= $author->name ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>