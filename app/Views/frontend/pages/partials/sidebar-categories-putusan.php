<div class="sidebar-box ftco-animate">
    <div class="categories">
        <h3>Jenis Perkara</h3>
        <?php foreach (get_sidebar_perkara() as $jenisPerkara) : ?>
            <li>
                <a href="<?= route_to('putusan-perkara', $jenisPerkara) ?>">
                    <?= $jenisPerkara ?>
                </a>
            </li>
        <?php endforeach; ?>
    </div>
</div>