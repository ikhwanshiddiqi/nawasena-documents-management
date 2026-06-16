<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Putusan Perdata</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Putusan <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 ftco-animate">
                <?php if (!empty($perkaraList)) : ?>
                    <?php foreach ($perkaraList as $putusan) : ?>
                        <div class="spost clearfix">
                            <div class="entry-c">
                                <div class="small">
                                    <strong>Upload :</strong> <?= date_baru($putusan->updated_at) ?>
                                </div>
                                <strong><a href="javascript:void(0)"
                                        data-container="body" data-toggle="tooltip" data-html="true"
                                        data-placement="right"
                                        title="
       <p><strong>No. Perkara :<br></strong> <?= $putusan->no_perkara ?></p>
       <p><strong>Tanggal :<br></strong> <?= date_formatter($putusan->updated_at) ?></p>
       <p><strong>Pemohon :<br></strong> <?= $putusan->nama ?></p>
       <p><strong>Jenis Perkara :<br></strong> <?= $putusan->jenis_perkara ?></p>
       <p><strong>Deskripsi :<br></strong> <?= $putusan->desc ?></p>
   "><?= $putusan->no_perkara ?></a></strong> <br>
                                <div>Tanggal <?= date_formatter($putusan->updated_at) ?> <br>Pemohon : <?= $putusan->nama ?><br>
                                    <?php
                                    // Tentukan path file berdasarkan jenis perkara
                                    if ($putusan->jenis_perkara === 'Pidana') {
                                        $filePath = '/uploads/dokumenpidana/' . $putusan->dokumen;
                                    } elseif ($putusan->jenis_perkara === 'Perdata') {
                                        $filePath = '/uploads/dokumenperdata/' . $putusan->dokumen;
                                    } else {
                                        $filePath = '#'; // Default jika tidak ada jenis perkara
                                    }
                                    ?>
                                    <a class="icon-download icon-lg mr-1" href="<?= $filePath ?>" target="_blank"> Download</a>
                                </div>
                            </div>
                        </div><br>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="text-center text-muted">Data belum ada untuk saat ini.</p>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 sidebar ftco-animate">
                <?php include('partials/sidebar-search-putusan.php') ?>
                <?php include('partials/sidebar-categories-putusan.php') ?>
                <?php include('partials/sidebar-pengadilan-pekanbaru.php') ?>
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
                                <p style="margin-top: -15px;">Halaman 1 dari 1</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>