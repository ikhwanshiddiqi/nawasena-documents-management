<?= $this->extend('frontend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<section class="hero-wrap hero-wrap-2" style="background-image: url('/frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-center">
            <div class="col-md-9 ftco-animate pb-5 text-center">
                <h1 class="mb-3 bread">Profil</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="<?= route_to('home') ?>">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>LBH Nawasena <i class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <span class="subheading">Nawasena</span>
                <h2 class="mb-4">Sejarah</h2>
                <p class="text-justify">Lembaga Bantuan Hukum (LBH) Nawasena didirikan sebagai respons atas kebutuhan masyarakat terhadap akses keadilan, terutama bagi mereka yang kurang mampu dan rentan terhadap pelanggaran hak asasi. Berawal dari inisiatif sekelompok advokat, aktivis hukum, dan pemerhati sosial, LBH Nawasena resmi berdiri dengan misi utama memberikan layanan bantuan hukum secara cuma-cuma kepada masyarakat yang membutuhkan.</p>
                <p class="text-justify">Nama "Nawasena" yang berarti harapan atau masa depan yang cerah, mencerminkan visi lembaga ini untuk menciptakan keadilan yang inklusif dan merata bagi seluruh lapisan masyarakat. Sejak berdirinya, LBH Nawasena fokus pada berbagai bidang hukum, termasuk perkara perdata, pidana, dan administrasi negara. Selain memberikan pendampingan hukum, lembaga ini juga aktif melakukan advokasi dan edukasi hukum kepada masyarakat sebagai upaya preventif terhadap pelanggaran hak. LBH Nawasena terus berkembang dan memperluas jangkauannya, bekerja sama dengan berbagai pihak, termasuk pemerintah, lembaga swadaya masyarakat, dan institusi hukum lainnya. Hingga kini, LBH Nawasena tetap berkomitmen menjadi garda terdepan dalam memperjuangkan keadilan dan hak-hak masyarakat.</p>
            </div>
        </div>
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h2 class="mb-4">Visi & Misi</h2>
            </div>
        </div>
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h4 class="mb-4">Visi</h2>
                    <p class="text-justify">“Menjadi lembaga hukum terpercaya yang berperan aktif dalam menciptakan keadilan, kepastian hukum, dan pemberdayaan masyarakat menuju Indonesia yang adil dan sejahtera.”</p>
            </div>
            <div class="col-md-7 text-center heading-section ftco-animate">
                <h4 class="mb-4">Misi</h2>
                    <p class="text-justify">
                        1. Memberikan Layanan Hukum Berkualitas <br>
                        Menyediakan bantuan hukum profesional yang transparan, akuntabel, dan berorientasi pada keadilan untuk semua lapisan masyarakat. <br><br>
                        2. Meningkatkan Kesadaran Hukum Masyarakat <br>
                        Mengedukasi masyarakat tentang hak dan kewajibannya dalam kerangka hukum melalui program sosialisasi, pelatihan, dan kampanye kesadaran hukum. <br><br>
                        3. Mendukung Pemberdayaan Hukum yang Berkeadilan <br>
                        Memberdayakan kelompok rentan dan marginal untuk mendapatkan akses terhadap keadilan hukum dengan layanan pro bono dan dukungan litigasi strategis. <br><br>
                        4. Berkolaborasi dengan Pemangku Kepentingan <br>
                        Menjalin kemitraan dengan institusi hukum, pemerintah, organisasi masyarakat sipil, dan sektor swasta untuk memperkuat sistem hukum yang efektif dan berintegritas. <br><br>
                        5. Mengadvokasi Kebijakan yang Berbasis Keadilan <br>
                        Aktif mendorong reformasi kebijakan yang berpihak pada kepentingan masyarakat luas dengan menjunjung tinggi nilai-nilai hak asasi manusia dan prinsip negara hukum.
                    </p>
            </div>
        </div>
    </div>
</section>

<!-- <section class="ftco-section testimony-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center heading-section ftco-animate">
                <span class="subheading">Testimonial</span>
                <h2 class="mb-4">Happy Clients</h2>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel ftco-owl">
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(/frontend/images/person_1.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name">Roger Scott</p>
                                        <span class="position">Marketing Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(/frontend/images/person_2.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name">Roger Scott</p>
                                        <span class="position">Marketing Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(/frontend/images/person_3.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name">Roger Scott</p>
                                        <span class="position">Marketing Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(/frontend/images/person_1.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name">Roger Scott</p>
                                        <span class="position">Marketing Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="testimony-wrap py-4">
                            <div class="text">
                                <p class="mb-4">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                                <div class="d-flex align-items-center">
                                    <div class="user-img" style="background-image: url(/frontend/images/person_2.jpg)"></div>
                                    <div class="pl-3">
                                        <p class="name">Roger Scott</p>
                                        <span class="position">Marketing Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->


<section class="ftco-gallery">
    <div class="container-wrap">
        <div class="row no-gutters">
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_1.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_1.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_2.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_2.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_3.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_3.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_4.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_4.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_4.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_5.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
            <div class="col-md-2 ftco-animate">
                <a href="/frontend/images/image_4.jpg" class="gallery image-popup img d-flex align-items-center" style="background-image: url(/frontend/images/image_6.jpg);">
                    <div class="icon mb-4 d-flex align-items-center justify-content-center">
                        <span class="icon-instagram"></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section><br><br>
<?= $this->endSection() ?>