    <div class="left-side-bar">
        <div class="brand-logo1" style="width:120px;height:80px;margin-top:10px;margin-left:60px">
            <a href="<?= route_to('/') ?>">
                <img src="/images/blog/<?= get_settings()->blog_logo ?>" alt="" class="dark-logo" />
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>
        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">
                    <li>
                        <a href="<?= route_to('admin.home'); ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'admin.home' ? 'active' : '' ?>">
                            <span class="micon dw dw-home"></span><span class="mtext">Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <div class="sidebar-small-cap">Data</div>
                    </li>

                    <!-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle <?= current_route_name() == 'data-perkara' || current_route_name() == 'data-pidana' ? 'active' : '' ?>">
                            <span class="micon dw dw-file-57"></span><span class="mtext">Data</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="<?= route_to('data-perkara') ?>" class="<?= current_route_name() == 'data-perkara' || current_route_name() == 'data-pidana' ? 'active' : '' ?>">List Data</a></li>
                            <li><a href="<?= route_to('dokumen-perkara') ?>" class="<?= current_route_name() == 'dokumen-perkara' || current_route_name() == 'dokumen-pidana' ? 'active' : '' ?>">Putusan</a></li>
                        </ul>
                    </li> -->

                    <li>
                        <a href="<?= route_to('data-perkara') ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'data-perkara' || current_route_name() == 'data-pidana' ? 'active' : '' ?>">
                            <span class="micon dw dw-file-57"></span>
                            <span class="mtext">Data Perkara</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= route_to('dokumen-perkara') ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'dokumen-perkara' || current_route_name() == 'dokumen-pidana' ? 'active' : '' ?>">
                            <span class="micon dw dw-hammer-1"></span>
                            <span class="mtext">Putusan</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= route_to('cetak-pdf-perkara') ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'cetak-pdf-perkara' ? 'active' : '' ?>">
                            <span class="micon dw dw-file"></span>
                            <span class="mtext">Laporan</span>
                        </a>
                    </li>

                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <div class="sidebar-small-cap">Berita</div>
                    </li>
                    <li>
                        <a href="<?= route_to('categories') ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'categories' ? 'active' : '' ?>">
                            <span class="micon dw dw-list"></span><span class="mtext">Kategori</span>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle <?= current_route_name() == 'all-posts' || current_route_name() == 'new-post' ? 'active' : '' ?>">
                            <span class="micon dw dw-presentation-1"></span><span class="mtext">Postingan</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="<?= route_to('all-posts') ?>" class="<?= current_route_name() == 'all-posts' ? 'active' : '' ?>">Semua Postingan</a></li>
                            <li><a href="<?= route_to('new-post') ?>" class="<?= current_route_name() == 'new-post' ? 'active' : '' ?>">Tambah Postingan</a></li>
                        </ul>
                    </li>

                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <div class="sidebar-small-cap">Pengaturan</div>
                    </li>

                    <li>
                        <a href="<?= route_to('admin.profile'); ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'admin.profile' ? 'active' : '' ?>">
                            <span class="micon dw dw-user"></span>
                            <span class="mtext">Profil</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= route_to('settings') ?>" class="dropdown-toggle no-arrow <?= current_route_name() == 'settings' ? 'active' : '' ?>">
                            <span class="micon dw dw-settings"></span>
                            <span class="mtext">Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="3"></div>