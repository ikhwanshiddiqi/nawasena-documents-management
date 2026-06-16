<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Cetak Laporan</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= route_to('admin.home'); ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Cetak Laporan
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4 mx-auto">
        <div class="card card-box">
            <div class="card-header">
                <div class="clearfix">
                    <div class="pull-left">
                        Pilih Kategori
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-4 text-center"><br>
                <button class="btn btn-primary" id="semua_perkara">Semua Perkara</button><br><br>
                <button class="btn btn-primary" id="perdata">Perdata</button><br><br>
                <button class="btn btn-primary" id="pidana">Pidana</button>
            </div>
        </div>
    </div>
</div>

<?php include('modals/laporan-perdata-modal.php') ?>
<?php include('modals/laporan-pidana-modal.php') ?>
<?php include('modals/laporan-perkara-modal.php') ?>

<?= $this->endSection(); ?>

<?= $this->section('stylesheets'); ?>
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.min.css">
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.structure.min.css">
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.theme.min.css">
<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script src="/extra-assets/jquery-ui-1.13.3/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).on('click', '#perdata', function(e) {
        e.preventDefault();
        var modal = $('body').find('div#laporan-perdata');
        var modal_title = 'Laporan Perdata';
        var modal_btn_text = 'Cetak';
        modal.find('.modal-title').html(modal_title);
        modal.find('.modal-footer > button.action').html(modal_btn_text);
        modal.find('input.error-text').html('');
        modal.find('input[type="text"]').val('');
        modal.modal('show');

    });

    $(document).on('click', '#pidana', function(e) {
        e.preventDefault();
        var modal = $('body').find('div#laporan-pidana');
        var modal_title = 'Laporan Pidana';
        var modal_btn_text = 'Cetak';
        modal.find('.modal-title').html(modal_title);
        modal.find('.modal-footer > button.action').html(modal_btn_text);
        modal.find('input.error-text').html('');
        modal.find('input[type="text"]').val('');
        modal.modal('show');

    });

    $(document).on('click', '#semua_perkara', function(e) {
        e.preventDefault();
        var modal = $('body').find('div#laporan-perkara');
        var modal_title = 'Laporan Perkara';
        var modal_btn_text = 'Cetak';
        modal.find('.modal-title').html(modal_title);
        modal.find('.modal-footer > button.action').html(modal_btn_text);
        modal.find('input.error-text').html('');
        modal.find('input[type="text"]').val('');
        modal.modal('show');

    });

    // Fungsi untuk mengaktifkan/menonaktifkan input tanggal Perdata
    function toggleDateInputsPerdata(enable) {
        document.getElementById('start_date_perdata').disabled = !enable;
        document.getElementById('end_date_perdata').disabled = !enable;
    }

    // Fungsi untuk mengaktifkan/menonaktifkan input tanggal Pidana
    function toggleDateInputsPidana(enable) {
        document.getElementById('start_date_pidana').disabled = !enable;
        document.getElementById('end_date_pidana').disabled = !enable;
    }

    // Fungsi untuk mengaktifkan/menonaktifkan input tanggal Perkara
    function toggleDateInputsPerkara(enable) {
        document.getElementById('start_date_perkara').disabled = !enable;
        document.getElementById('end_date_perkara').disabled = !enable;
    }

    // Menambahkan event listener saat halaman dimuat (DOMContentLoaded)
    window.addEventListener('DOMContentLoaded', (event) => {
        // Periksa apakah radio button "Tidak" pada Perdata dipilih
        const isNoCheckedPerdata = document.getElementById('radioNoPerdata').checked;
        toggleDateInputsPerdata(isNoCheckedPerdata);

        // Periksa apakah radio button "Tidak" pada Pidana dipilih
        const isNoCheckedPidana = document.getElementById('radioNoPidana').checked;
        toggleDateInputsPidana(isNoCheckedPidana);

        // Periksa apakah radio button "Tidak" pada Perkara dipilih
        const isNoCheckedPerkara = document.getElementById('radioNoPerkara').checked;
        toggleDateInputsPerkara(isNoCheckedPerkara);
    });

    // Menambahkan event listener untuk radio button Perdata
    $(document).on('change', '#radioYesPerdata, #radioNoPerdata', function() {
        const isNoChecked = document.getElementById('radioNoPerdata').checked;
        toggleDateInputsPerdata(isNoChecked);
    });

    // Menambahkan event listener untuk radio button Pidana
    $(document).on('change', '#radioYesPidana, #radioNoPidana', function() {
        const isNoChecked = document.getElementById('radioNoPidana').checked;
        toggleDateInputsPidana(isNoChecked);
    });

    // Menambahkan event listener untuk radio button Perkara
    $(document).on('change', '#radioYesPerkara, #radioNoPerkara', function() {
        const isNoChecked = document.getElementById('radioNoPerkara').checked;
        toggleDateInputsPerkara(isNoChecked);
    });

    // Fungsi untuk menangani submit form Laporan Perdata
    $(document).on('submit', '#form_laporan_perdata', function(e) {
        e.preventDefault(); // Cegah submit default untuk validasi

        var semuaPerdata = $('input[name="semua_perdata"]:checked').val();
        var startDate = $('#start_date_perdata').val();
        var endDate = $('#end_date_perdata').val();

        if (!semuaPerdata && startDate === '' && endDate === '') {
            toastr.error('Silakan isi opsi atau rentang tanggal sebelum mencetak laporan.');
            return;
        }

        if (semuaPerdata === 'tidak' && (startDate === '' || endDate === '')) {
            toastr.error('Silakan isi rentang tanggal jika tidak memilih opsi "cetak semua".');
            return;
        }

        var form = this;
        var formdata = new FormData(form);

        $.ajax({
            url: $(form).attr('action'),
            method: 'POST',
            data: formdata,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status == 1) {
                    // Form valid, submit ulang tanpa AJAX untuk membuka PDF
                    form.submit();
                    $(form)[0].reset();
                    $('#laporan-perdata').modal('hide');
                    toastr.success('Laporan berhasil dicetak.');
                } else {
                    toastr.error(response.error);
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Terjadi kesalahan saat memproses data.');
            }
        });
    });

    // Fungsi untuk menangani submit form Laporan Pidana
    $(document).on('submit', '#form_laporan_pidana', function(e) {
        e.preventDefault(); // Cegah submit default untuk validasi

        var semuaPidana = $('input[name="semua_pidana"]:checked').val();
        var startDate = $('#start_date_pidana').val();
        var endDate = $('#end_date_pidana').val();

        if (!semuaPidana && startDate === '' && endDate === '') {
            toastr.error('Silakan isi opsi atau rentang tanggal sebelum mencetak laporan.');
            return;
        }

        if (semuaPidana === 'tidak' && (startDate === '' || endDate === '')) {
            toastr.error('Silakan isi rentang tanggal jika tidak memilih opsi "cetak semua".');
            return;
        }

        var form = this;
        var formdata = new FormData(form);

        $.ajax({
            url: $(form).attr('action'),
            method: 'POST',
            data: formdata,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status == 1) {
                    // Form valid, submit ulang tanpa AJAX untuk membuka PDF
                    form.submit();
                    $(form)[0].reset();
                    $('#laporan-pidana').modal('hide');
                    toastr.success('Laporan berhasil dicetak.');
                } else {
                    toastr.error(response.error);
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Terjadi kesalahan saat memproses data.');
            }
        });
    });

    // Fungsi untuk menangani submit form Laporan Perkara
    $(document).on('submit', '#form_laporan_perkara', function(e) {
        e.preventDefault(); // Cegah submit default untuk validasi

        var semuaPerkara = $('input[name="semua_perkara"]:checked').val();
        var startDate = $('#start_date_perkara').val();
        var endDate = $('#end_date_perkara').val();

        if (!semuaPerkara && startDate === '' && endDate === '') {
            toastr.error('Silakan isi opsi atau rentang tanggal sebelum mencetak laporan.');
            return;
        }

        if (semuaPerkara === 'tidak' && (startDate === '' || endDate === '')) {
            toastr.error('Silakan isi rentang tanggal jika tidak memilih opsi "cetak semua".');
            return;
        }

        var form = this;
        var formdata = new FormData(form);

        $.ajax({
            url: $(form).attr('action'),
            method: 'POST',
            data: formdata,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status == 1) {
                    // Form valid, submit ulang tanpa AJAX untuk membuka PDF
                    form.submit();
                    $(form)[0].reset();
                    $('#laporan-perkara').modal('hide');
                    toastr.success('Laporan berhasil dicetak.');
                } else {
                    toastr.error(response.error);
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Terjadi kesalahan saat memproses data.');
            }
        });
    });
</script>
<?= $this->endSection() ?>