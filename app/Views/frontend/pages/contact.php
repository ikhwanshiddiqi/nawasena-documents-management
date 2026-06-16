<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Hubungi Kami</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Beranda <i class="ion-ios-arrow-forward"></i></a></span> <span>Kontak <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section contact-section">
    <div class="container">
        <div class="row d-flex mb-5 contact-info">
            <div class="col-md-12 mb-4">
                <h2 class="h3">Informasi Kontak</h2>
            </div>
            <div class="w-100"></div>
            <div class="col-md-3">
                <p><span>Alamat:</span><br>Tuah Karya,Kec. Tampan, Kota Pekanbaru, Riau 28293</p>
                <a href="https://maps.app.goo.gl/YhoYx8ijqygNEKfU9" target="_blank">Google Maps</a>
            </div>
            <div class="col-md-3">
                <p><span>No.Telp:</span><br> <a href="#">+62812345678</a></p>
            </div>
            <div class="col-md-3">
                <p><span>Email:</span><br><a href="mailto:info@nawasena.com">info@nawasena.com</a></p>
            </div>
            <div class="col-md-3">
                <p><span>Website</span><br><a href="#">nawasena.com</a></p>
            </div>
        </div>
        <div class="row block-9">
            <div class="col-lg-6 order-md-last d-flex">
                <form action="#" class="bg-light p-5 contact-form">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Your Name">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Your Email">
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Subject">
                    </div>
                    <div class="form-group">
                        <textarea name="" id="" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
                    </div>
                </form>

            </div>

            <div class="col-lg-6 d-flex">
                <div id="map" class="bg-white"></div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    var map = L.map('map').setView([0.4461575, 101.3841], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker = L.marker([0.4461575, 101.3841]).addTo(map)
        .bindPopup('LBH Nawasena')
        .openPopup();
</script>
<?= $this->endSection() ?>