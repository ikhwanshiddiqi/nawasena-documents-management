<footer class="ftco-footer ftco-bg-dark ftco-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Tentang Nawasena</h2>
                    <p>Terinspirasi oleh semangat keadilan dan solidaritas, Nawasena berdiri untuk menjadi jembatan antara masyarakat dan hukum. <br>Kami percaya bahwa setiap individu berhak mendapatkan perlindungan hukum yang layak, tanpa terkecuali.</p>
                    <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                        <li class="ftco-animate"><a href="#"><span class="fab fa-tiktok"></span></a></li>
                        <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                        <li class="ftco-animate"><a href="<?= get_social_media()->instagram_url ?>" target="_blank"><span class="icon-instagram"></span></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4 ml-md-5">
                    <h2 class="ftco-heading-2">Bidang Layanan</h2>
                    <ul class="list-unstyled">
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Hukum Keluarga</a></li>
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Hukum Bisnis</a></li>
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Hukum Asuransi</a></li>
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Hukum Pidana</a></li>
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Kasus Narkotika</a></li>
                        <li><a href="#" class="py-1 d-block"><span class="ion-ios-arrow-forward mr-3"></span>Hukum Properti</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Jam Operasional</h2>
                    <div class="opening-hours">
                        <h4>Hari Kerja:</h4>
                        <p class="pl-3">
                            <span>Senin – Jumat: <br>09.00 hingga 16.30 WIB</span><br>
                        </p>
                        <h4>Hari Libur:</h4>
                        <p class="pl-3">
                            <span>Setiap Hari Minggu</span><br>
                            <span>Semua Hari Libur Resmi</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Have a Questions?</h2>
                    <div class="block-23 mb-3">
                        <ul>
                            <li><span class="icon icon-map-marker"></span><span class="text">Tuah Karya, Kec. Tampan, Kota Pekanbaru, Riau 28293</span></li>
                            <li><a href="https://api.whatsapp.com/send/?phone=<?= convert_phone(get_settings()->blog_phone) ?>&text&type=phone_number&app_absent=0" target="_blank"><span class="icon icon-phone"></span><span class="text"><?= get_settings()->blog_phone ?></span></a></li>
                            <li><a href="#"><span class="icon icon-envelope"></span><span class="text">nawasena@gmail.com</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">

                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>
                        document.write(new Date().getFullYear());
                    </script> All rights reserved | This template is made with <i class="icon-heart color-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
            </div>
        </div>
    </div>
</footer>