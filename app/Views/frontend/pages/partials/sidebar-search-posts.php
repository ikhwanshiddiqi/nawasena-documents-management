<div class="sidebar-box">
    <form action="<?= route_to('search-posts') ?>" class="search-form" method="get">
        <div class="form-group">
            <span class="icon icon-search"></span>
            <input type="text" class="form-control" name="q" placeholder="Telusuri pencarian" value="<?= isset($_GET['q']) ? esc($_GET['q']) : '' ?>">
        </div>
    </form>
</div>