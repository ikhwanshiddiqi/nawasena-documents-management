<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Putusan Perdata</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= route_to('admin.home'); ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Putusan
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <div class="dropdown">
                <a href="" class="btn btn-primary" role="button" id="add_dokumen_btn">Tambah Dokumen</a>
            </div>
        </div>
    </div>
</div>

<div class="col-md-12 col-sm-12 text-center">
    <div class="dropdown">
        <a href="<?= route_to('dokumen-perkara') ?>" class="btn btn-primary" style="background:royalblue;">Perdata</a>
        <a href="<?= route_to('dokumen-pidana') ?>" class="btn btn-primary">Pidana</a>
    </div>
</div><br>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-box">
            <div class="card-header">
                <div class="clearfix">
                    <div class="pull-left">
                        Dokumen
                    </div>
                    <div class="pull-right">
                        <input type="text" id="dokumen-perkara-search" class="form-control" placeholder="Cari data...">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless table-hover table-striped" id="dokumen-perkara-table" style="text-align: center;">
                    <thead>
                        <tr>
                            <th scope="col">Nama Bersangkutan</th>
                            <th scope="col">No. Perkara</th>
                            <th scope="col">Tgl Diarsipkan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('modals/dokumen-perkara-modal-form.php') ?>
<?php include('modals/dokumen-edit-modal-form.php') ?>

<?= $this->endSection() ?>

<?= $this->section('stylesheets'); ?>
<link rel="stylesheet" href="/backend/src/plugins/datatables/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="/backend/src/plugins/datatables/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.min.css">
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.structure.min.css">
<link rel="stylesheet" href="/extra-assets/jquery-ui-1.13.3/jquery-ui.theme.min.css">
<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script src="/backend/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
<script src="/backend/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
<script src="/backend/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
<script src="/backend/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
<script src="/extra-assets/jquery-ui-1.13.3/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmSubmit() {
        return confirm("Apakah Anda yakin?");
    }

    $(document).on('click', '#add_dokumen_btn', function(e) {
        e.preventDefault();
        var modal = $('body').find('div#dokumen-modal');
        var modal_title = 'Tambah data';
        var modal_btn_text = 'Tambah';
        var select = modal.find('select[name="nama_bersangkutan"]');
        var url = "<?= route_to('get-nama-perkara') ?>";
        $.getJSON(url, {
            perkara_id: null
        }, function(response) {
            select.find('option').remove();
            select.html(response.data);
        });
        modal.find('.modal-title').html(modal_title);
        modal.find('.modal-footer > button.action').html(modal_btn_text);
        modal.find('input.error-text').html('');
        modal.find('input[type="text"]').val('');
        modal.modal('show');

    });

    // Cek kondisi saat load, jika "Tidak" sudah terpilih, maka enable rentang tanggal
    function toggleDateInputs(enable) {
        // Enable/Disable Deskripsi dan Dokumen berdasarkan status
        document.getElementById('deskripsi').disabled = !enable;
        document.getElementById('dokumen').disabled = !enable;

        // Opsional: Kosongkan nilai jika dinonaktifkan
        if (!enable) {
            document.getElementById('deskripsi').value = '';
            document.getElementById('dokumen').value = '';
        }
    }

    // Pastikan pada saat modal dibuka, status default memengaruhi input lain
    document.addEventListener('DOMContentLoaded', function() {
        const statusRadioDamai = document.getElementById('radioYesDamai');
        const statusRadioBerlanjut = document.getElementById('radioNoDamai');

        // Tetapkan status default ketika halaman dimuat
        if (statusRadioDamai.checked) {
            toggleDateInputs(false);
        } else if (statusRadioBerlanjut.checked) {
            toggleDateInputs(true);
        }

        // Tambahkan event listener jika ada perubahan status
        statusRadioDamai.addEventListener('click', () => toggleDateInputs(false));
        statusRadioBerlanjut.addEventListener('click', () => toggleDateInputs(true));
    });

    $(document).on('submit', '#add_dokumen_form', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var modal = $('body').find('div#dokumen-modal')
        var formdata = new FormData(form);
        formdata.append(csrfName, csrfHash);

        $.ajax({
            url: $(form).attr('action'),
            method: $(form).attr('method'),
            data: formdata,
            processData: false,
            dataType: 'json',
            contentType: false,
            cache: false,
            beforeSend: function() {
                toastr.remove();
                $(form).find('span.error-text').text('');
            },
            success: function(response) {
                // Update CSRF hash
                $('.ci_csrf_data').val(response.token);

                if ($.isEmptyObject(response.error)) {
                    if (response.status == 1) {
                        $(form)[0].reset();
                        modal.modal('hide');
                        toastr.success(response.msg);
                        dokumen_DT.ajax.reload(null, false); //update datatable
                    } else {
                        toastr.error(response.msg);
                    }
                } else {
                    $.each(response.error, function(prefix, val) {
                        $(form).find('span.' + prefix + '_error').text(val);
                    });
                }
            }
        });
    });

    var dokumen_DT = $('#dokumen-perkara-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?= route_to('get-dokumen-perkara') ?>",
            type: 'GET',
            error: function(xhr, error, thrown) {
                console.error("Error: " + error + ", Details: " + thrown);
            }
        },
        dom: "Brtip",
        info: true,
        fnCreatedRow: function(row, data, index) {
            $('td', row).eq(0).html(data[0]);
            $('td', row).eq(1).html(data[1]);
            $('td', row).eq(2).html(data[2]);
            $('td', row).eq(3).html(data[3]);
            $('td', row).eq(4).html(data[4]);
        },
        columnDefs: [{
                orderable: true,
                targets: [2]
            },
            {
                orderable: false,
                targets: [0, 1, 3, 4]
            }
        ],
        order: [
            [2, 'desc']
        ],
    });

    // Event untuk menangkap input pencarian
    $('#dokumen-perkara-search').on('keyup', function() {
        dokumen_DT.search(this.value).draw(); // Gunakan metode search() bawaan DataTables
    });


    $(document).on('click', '.editDokumenBtn', function(e) {
        e.preventDefault();

        var perkara_id = $(this).data('id');
        console.log("Perkara ID yang dikirim ke server:", perkara_id);

        var get_perkara_url = "<?= route_to('get-perkaras') ?>";
        var modal = $('body').find('div#edit-dokumen-modal');
        var select = modal.find('select[name="nama_bersangkutan"]');
        var url = "<?= route_to('get-nama-perkara') ?>";

        // Mengambil data perkara dari server menggunakan ID
        $.getJSON(get_perkara_url, {
            perkara_id: perkara_id
        }, function(response) {
            if (response.data) {
                console.log("Data perkara dari server:", response.data);

                // Set nilai ke dalam form modal
                modal.find('form').find('input[type="hidden"][name="perkara_id"]').val(response.data.id);
                modal.find('input[type="text"][name="no_perkara"]').val(response.data.no_perkara); // No. Perkara
                modal.find('textarea[name="pasal"]').val(response.data.pasal); // Pasal
                modal.find('textarea[name="deskripsi"]').val(response.data.desc); // Deskripsi

                // Set status
                modal.find('.btn-group-toggle .btn').removeClass('active');
                modal.find('input[name="status"][value="' + response.data.status + '"]').closest('label').addClass('active').prop('checked', true); // Set nilai status dari response

                // Aktifkan/desaktifkan kolom deskripsi dan dokumen sesuai status
                function toggleDeskripsiDanDokumen(status) {
                    if (status == "1") {
                        modal.find('textarea[name="deskripsi"]').prop('disabled', false);
                        modal.find('input[name="dokumen"]').prop('disabled', false);
                    } else {
                        modal.find('textarea[name="deskripsi"]').prop('disabled', true);
                        modal.find('input[name="dokumen"]').prop('disabled', true);
                    }
                    // Status input tidak boleh di-disable
                    modal.find('input[name="status"]').prop('disabled', false);
                }

                // Panggil fungsi untuk mengatur awal kondisi form berdasarkan response data
                toggleDeskripsiDanDokumen(response.data.status);

                // Tambahkan event listener untuk memantau perubahan status
                modal.find('input[name="status"]').off('change').on('change', function() {
                    const selectedStatus = modal.find('input[name="status"]:checked').val();
                    console.log("Status yang dipilih:", selectedStatus);
                    toggleDeskripsiDanDokumen(selectedStatus);
                });

                // Menampilkan dokumen yang sudah ada (jika ada)
                var dokumenContainer = modal.find('#existing-dokumen-container');
                var dokumenLink = modal.find('#existing-dokumen-link');

                if (response.data.dokumen) {
                    dokumenLink.text(response.data.dokumen); // Nama file
                    dokumenLink.attr('href', '/uploads/dokumenperdata/' + response.data.dokumen); // Path ke dokumen
                    dokumenContainer.show(); // Tampilkan div yang menyimpan dokumen yang sudah ada
                } else {
                    dokumenContainer.hide(); // Sembunyikan jika tidak ada dokumen
                }

                // Mendapatkan nama dari server untuk dropdown
                $.getJSON(url, function(result) {
                    if (result.status === 1) {
                        // Kosongkan pilihan dropdown
                        select.empty();

                        // Tambahkan opsi dari server
                        select.append(result.data);

                        // Jika nama yang sedang diedit tidak ada di list, tambahkan secara manual
                        if (select.find('option[value="' + response.data.id + '"]').length === 0) {
                            select.append('<option value="' + response.data.id + '" selected>' + response.data.nama + '</option>');
                        } else {
                            // Pilih nama yang sudah diisi dari response
                            select.val(response.data.id);
                        }
                    } else {
                        toastr.error("Gagal mengambil data nama bersangkutan.");
                    }
                });

                // Tampilkan modal setelah data terisi
                modal.modal('show');
            } else {
                toastr.error("Gagal mengambil data perkara.");
            }
        });
    });


    $('#edit_dokumen_form').on('submit', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var formdata = new FormData(form);

        // Debug: cek apakah formData berisi data yang benar
        console.log('FormData:');
        for (var pair of formdata.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }

        formdata.append(csrfName, csrfHash);

        $.ajax({
            url: $(form).attr('action'),
            method: $(form).attr('method'),
            data: formdata,
            processData: false,
            dataType: 'json',
            contentType: false,
            cache: false,
            beforeSend: function() {
                toastr.remove();
                $(form).find('span.error-text').text('');
            },
            success: function(response) {
                // Update CSRF hash
                $('.ci_csrf_data').val(response.token);

                if ($.isEmptyObject(response.error)) {
                    if (response.status == 1) {
                        // Reload datatables
                        dokumen_DT.ajax.reload(null, false);

                        // Menutup modal
                        $('#edit-dokumen-modal').modal('hide');

                        // Tampilkan pesan sukses
                        toastr.success(response.msg);
                    } else {
                        toastr.error(response.msg);
                    }
                } else {
                    $.each(response.error, function(prefix, val) {
                        $(form).find('span.' + prefix + '_error').text(val);
                    });
                }
            }
        });
    });


    $(document).on('click', '.deleteDokumenBtn', function(e) {
        e.preventDefault();
        var perkara_id = $(this).data('id');
        var url = "<?= route_to('delete-dokumen') ?>"; // pastikan rute POST

        swal.fire({
            title: 'Apakah anda yakin?',
            html: 'Ingin menghapus dokumen ini?',
            showCloseButton: true,
            showCancelButton: true,
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, hapus',
            cancelButtonColor: '#d33',
            confirmButtonColor: '#3085d6',
            width: 300,
            allowOutsideClick: false
        }).then(function(result) {
            if (result.value) {
                // Gunakan POST di sini
                $.post(url, {
                    perkara_id: perkara_id // kirim ID dokumen via POST
                }, function(response) {
                    if (response.status == 1) {
                        dokumen_DT.ajax.reload(null, false);
                        toastr.success(response.msg);
                    } else {
                        toastr.error(response.msg);
                    }
                }, 'json');
            }
        });
    });
</script>

<?= $this->endSection() ?>