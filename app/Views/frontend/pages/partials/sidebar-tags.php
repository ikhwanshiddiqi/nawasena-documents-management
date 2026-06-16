<div class="sidebar-box ftco-animate">
    <h3>Kata Kunci</h3>
    <div class="tagcloud">
        <?php foreach (get_tags() as $tag) : ?>
            <a href="<?= route_to('tag-posts', urlencode($tag)) ?>">
                <?= $tag ?>
            </a>
        <?php endforeach; ?>

    </div>
</div>