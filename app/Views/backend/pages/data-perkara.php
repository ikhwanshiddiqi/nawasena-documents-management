<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>
<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Data Perdata</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= route_to('admin.home'); ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Data Perdata
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <div class="dropdown">
                <a href="" class="btn btn-primary" role="button" id="add_perkara_btn">Tambah Data</a>
            </div>
        </div>
    </div>
</div>

<div class="col-md-12 col-sm-12 text-center">
    <div class="dropdown">
        <a href="<?= route_to('data-perkara') ?>" class="btn btn-primary" style="background:royalblue;">Perdata</a>
        <a href="<?= route_to('data-pidana') ?>" class="btn btn-primary">Pidana</a>
    </div>
</div><br>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card card-box">
            <div class="card-header">
                <div class="clearfix">
                    <div class="pull-left">
                        Perdata
                    </div>
                    <div class="pull-right">
                        <input type="text" id="perkara-search" class="form-control" placeholder="Cari data...">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless table-hover table-striped" id="perkara-table" style="text-align: center;">
                    <thead>
                        <tr>
                            <th scope="col">Nama Bersangkutan</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Jenis Perkara</th>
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

<?php include('modals/perkara-modal-form.php') ?>
<?php include('modals/perkara-edit-form.php') ?>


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

    $(document).on('click', '#add_perkara_btn', function(e) {
        e.preventDefault();
        var modal = $('body').find('div#perkara-modal');
        var modal_title = 'Tambah data';
        var modal_btn_text = 'Tambah';
        modal.find('.modal-title').html(modal_title);
        modal.find('.modal-footer > button.action').html(modal_btn_text);
        modal.find('input.error-text').html('');
        modal.find('input[type="text"]').val('');
        modal.modal('show');

    });

    $('#add_perkara_form').on('submit', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var modal = $('body').find('div#perkara-modal')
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
                        perkara_DT.ajax.reload(null, false); //update datatable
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

    var perkara_DT = $('#perkara-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "<?= route_to('get-perkara') ?>",
            type: 'GET',
            error: function(xhr, error, thrown) {
                console.error("Error: " + error + ", Details: " + thrown);
            }
        },
        dom: "Brtip",
        info: true,
        fnCreatedRow: function(row, data, index) {
            $('td', row).eq(0).html(data[0]); // Nama Bersangkutan
            $('td', row).eq(1).html(data[1]); // Jenis Kelamin
            $('td', row).eq(2).html(data[2]); // Alamat
            $('td', row).eq(3).html(data[3]); // Jenis Perkara
            $('td', row).eq(4).html(data[4]); // Dokumen
            $('td', row).eq(5).html(data[5]); // Action buttons (edit/hapus)
        },
        columnDefs: [{
                orderable: true,
                targets: [4]
            }, // Urutkan berdasarkan kolom Dokumen
            {
                orderable: false,
                targets: [0, 1, 2, 3, 5]
            } // Non-urut pada kolom lain
        ],
        order: [
            [4, 'asc']
        ], // Default: urutkan berdasarkan Dokumen secara ascending
    });

    // Event untuk menangkap input pencarian
    $('#perkara-search').on('keyup', function() {
        perkara_DT.search(this.value).draw(); // Gunakan search() bawaan DataTables
    });


    $(document).on('click', '.editPerkaraBtn', function(e) {
        e.preventDefault();

        var perkara_id = $(this).data('id');
        console.log("Perkara ID yang dikirim ke server:", perkara_id);

        var get_perkara_url = "<?= route_to('get-perkaras') ?>";
        var modal = $('body').find('div#perkara-edit');

        // Mengambil data perkara dari server menggunakan ID
        $.getJSON(get_perkara_url, {
            perkara_id: perkara_id
        }, function(response) {
            if (response.data) {
                console.log("Data perkara dari server:", response.data);

                // Set nilai ke dalam form modal
                modal.find('form').find('input[type="hidden"][name="perkara_id"]').val(response.data.id);
                modal.find('input[type="text"][name="nama"]').val(response.data.nama);
                modal.find('select[name="jenis_kelamin"]').val(response.data.jenis_kelamin);
                modal.find('input[type="text"][name="alamat"]').val(response.data.alamat);
                modal.find('select[name="jenis_perkara"]').val(response.data.jenis_perkara);

                // Tampilkan modal setelah data terisi
                modal.modal('show');
            } else {
                toastr.error("Gagal mengambil data perkara.");
            }
        });
    });

    $('#edit_perkara_form').on('submit', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var formdata = new FormData(form);

        // Debug: cek apakah ID subkategori disertakan dalam formdata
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
                        perkara_DT.ajax.reload(null, false);

                        // Menutup modal
                        $('#perkara-edit').modal('hide');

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

    $(document).on('click', '.deletePerkaraBtn', function(e) {
        e.preventDefault();
        var perkara_id = $(this).data('id');
        var url = "<?= route_to('delete-perdata') ?>";
        swal.fire({
            title: 'Apakah anda yakin?',
            html: 'Ingin menghapus data ini?',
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
                $.get(url, {
                    perkara_id: perkara_id
                }, function(response) {
                    if (response.status == 1) {
                        perkara_DT.ajax.reload(null, false);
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