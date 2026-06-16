<nav class="navbar px-md-0 navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container-fluid px-md-5">
        <a class="navbar-brand" href="<?= route_to('home') ?>">LBH <span>Nawasena</span></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="oi oi-menu"></span>
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <li class="<?= current_route_name() == 'home' ? 'nav-item active' : 'nav-item' ?>">
                    <a href="<?= route_to('home') ?>" class="nav-link">Beranda</a>
                </li>
                <li class="<?= current_route_name() == 'profil' ? 'nav-item active' : 'nav-item' ?>">
                    <a href="<?= route_to('profil') ?>" class="nav-link">Profil</a>
                </li>
                <li class="nav-item"><a href="" class="nav-link">Pengaduan</a></li>

                <li class="<?= current_route_name() == 'hal-berita' ? 'nav-item active' : 'nav-item' ?>">
                    <a href="<?= route_to('hal-berita') ?>" class="nav-link">Blog</a>
                </li>
                <li class="<?= current_route_name() == 'putusan' ? 'nav-item active' : 'nav-item' ?>">
                    <a href="<?= route_to('putusan') ?>" class="nav-link">Putusan</a>
                </li>
                <li class="<?= current_route_name() == 'contact' ? 'nav-item active' : 'nav-item' ?>">
                    <a href="<?= route_to('contact') ?>" class="nav-link">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>