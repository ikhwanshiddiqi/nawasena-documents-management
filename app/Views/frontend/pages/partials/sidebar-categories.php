<div class="sidebar-box ftco-animate">
    <div class="categories">
        <h3>Kategori</h3>
        <?php foreach (get_sidebar_categories() as $category) : ?>
            <li>
                <a href="<?= route_to('category-posts', $category->slug) ?>">
                    <?= $category->name ?>
                    <span class="ml-auto">( <?= posts_by_category_id($category->id) ?> )</span>
                </a>
            </li>
        <?php endforeach; ?>
    </div>
</div>