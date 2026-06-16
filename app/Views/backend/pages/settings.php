<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="title">
                <h4>Pengaturan</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= route_to('admin.home'); ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Pengaturan
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="pd-20 card-box mb-4">
    <div class="tab">
        <ul class="nav nav-tabs customtab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#general_settings" role="tab" aria-selected="true">General</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#logo_favicon" role="tab" aria-selected="false">Logo & Favicon</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#social_media" role="tab" aria-selected="false">Social Media</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="general_settings" role="tabpanel">
                <div class="pd-20">
                    <form action="<?= route_to('update-general-settings') ?>" method="post" id="general_settings_form">
                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Judul Blog</label>
                                    <input type="text" class="form-control" name="blog_title" placeholder="Masukkan judul blog" value="<?= get_settings()->blog_title ?>">
                                    <span class="text-danger error-text blog_title_error"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Email Blog</label>
                                    <input type="text" class="form-control" name="blog_email" placeholder="Masukkan email blog" value="<?= get_settings()->blog_email ?>">
                                    <span class=" text-danger error-text blog_email_error"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">No Telp</label>
                                    <input type="text" class="form-control" name="blog_phone" placeholder="Masukkan no telp" value="<?= get_settings()->blog_phone ?>">
                                    <span class="text-danger error-text blog_phone_error"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Meta Keyword Blog</label>
                                    <input type="text" class="form-control" name="blog_meta_keywords" placeholder="Masukkan meta keyword" value="<?= get_settings()->blog_meta_keywords ?>">
                                    <span class="text-danger error-text blog_meta_keywords_error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Meta Deskripsi Blog</label>
                            <textarea name="blog_meta_description" id="" cols="4" rows="3" class="form-control" placeholder="Tulis meta deskripsi blog anda"><?= get_settings()->blog_meta_description ?></textarea>
                            <span class="text-danger error-text blog_meta_description_error"></span>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" onclick="return confirmSubmit()">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="tab-pane fade" id="logo_favicon" role="tabpanel">
                <div class="pd-20">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Logo</h5>
                            <div class="mb-2 mt-1" style="max-width: 200px;">
                                <img src="/images/blog/<?= get_settings()->blog_logo ?>" alt="" class="img-thumbnail" id="logo-image-preview" data-ijabo-default-img="/images/blog/<?= get_settings()->blog_logo ?>">
                            </div>
                            <form action="<?= route_to('update-blog-logo') ?>" method="post" enctype="multipart/form-data" id="changeBlogLogoForm">
                                <!-- CSRF token untuk keamanan -->
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data" style="display: none;">
                                <div class="mb-2">
                                    <input type="file" name="blog_logo" id="blog-logo-input" class="form-control" accept="image/*">
                                    <span class="text-danger error-text"></span>
                                </div>
                                <button type="submit" class="btn btn-primary" onclick="return confirmSubmit()">Ganti Logo</button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <h5>Favicon</h5>
                            <div style="margin-top:40px;">
                                <div class="mb-2 mt-1" style="max-width: 100px;">
                                    <img src="/images/blog/<?= get_settings()->blog_favicon ?>" alt="" class="img-thumbnail" id="favicon-image-preview" data-ijabo-default="/images/blog/<?= get_settings()->blog_favicon ?>">
                                </div>
                            </div>
                            <form action="<?= route_to('update-favicon-logo') ?>" method="post" enctype="multipart/form-data" id="changeBlogFaviconForm">
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data" style="display: none;">
                                <div style="margin-top:50px;">
                                    <div class="mb-2">
                                        <input type="file" name="blog_favicon" id="blog-favicon-input" class="form-control" accept="image/*">
                                        <span class="text-danger error-text"></span>
                                    </div>
                                    <button type="submit" class="btn btn-primary" onclick="return confirmSubmit()">Ganti Favicon</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="social_media" role="tabpanel">
                <div class="pd-20">
                    <form action="<?= route_to('update-social-media') ?>" method="post" id="social_media_form">
                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Instagram URL</label>
                                    <input type="text" name="instagram_url" class="form-control" placeholder="Masukkan Instagram URL" value="<?= get_social_media()->instagram_url ?>">
                                    <span class="text-danger error-text instagram_url_error"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">TikTok URL</label>
                                    <input type="text" name="tiktok_url" class="form-control" placeholder="Masukkan URL TikTok" value="<?= get_social_media()->tiktok_url ?>">
                                    <span class="text-danger error-text tiktok_url_error"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Youtube URL</label>
                                    <input type="text" name="youtube_url" class="form-control" placeholder="Masukkan URL Youtube" value="<?= get_social_media()->youtube_url ?>">
                                    <span class="text-danger error-text youtube_url_error"></span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary" onclick="return confirmSubmit()">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    function confirmSubmit() {
        return confirm("Apakah Anda yakin ingin mengubah?");
    }

    $('#general_settings_form').on('submit', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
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
                        // $(form)[0].reset();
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

    // $('input[type="file"][name="blog_logo"]').ijaboViewer({
    //     preview: '#logo-image-preview',
    //     imageShape: 'rectangular', //or square if is avatar
    //     allowedExtensions: ['jpg', 'jpeg', 'png'],
    //     onErrorShape: function(message, element) {
    //         alert(message);
    //     },
    //     onInvalidType: function(message, element) {
    //         alert(message);
    //     },
    //     onSuccess: function(message, element) {

    //     }
    // });

    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen input dan gambar pratinjau
        const fileInput = document.querySelector('input[type="file"][name="blog_logo"]');
        const previewImage = document.getElementById('logo-image-preview');

        // Fungsi untuk menampilkan pratinjau gambar baru
        function updateImagePreview(event) {
            const file = event.target.files[0];
            if (file) {
                // Baca file sebagai URL data
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Setel sumber gambar pratinjau ke URL data file
                    previewImage.src = e.target.result;
                }
                reader.readAsDataURL(file);
            } else {
                // Setel kembali ke gambar default jika tidak ada file yang dipilih
                previewImage.src = previewImage.getAttribute('data-ijabo-default-img');
            }
        }

        // Tambahkan event listener untuk input file
        fileInput.addEventListener('change', updateImagePreview);

        // Set gambar pratinjau ke gambar default saat halaman dimuat
        previewImage.src = previewImage.getAttribute('data-ijabo-default-img');
    });



    $('#changeBlogLogoForm').on('submit', function(e) {
        e.preventDefault();
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var formdata = new FormData(form);
        formdata.append(csrfName, csrfHash);

        // Memperbaiki penulisan selector
        var inputFileVal = $(form).find('input[type="file"][name="blog_logo"]').val();

        // Cek apakah file telah dipilih
        if (inputFileVal.length > 0) {
            // Jika file dipilih, lakukan sesuatu
            // console.log('File telah dipilih: ' + inputFileVal);
            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: formdata,
                processData: false,
                dataType: 'json',
                contentType: false,
                beforeSend: function() {
                    toastr.remove();
                    $(form).find('span.error-text').text('');
                },
                success: function(response) {
                    $('.ci-csrf-data').val(response.token);
                    if (response.status == 1) {
                        toastr.success(response.msg);
                        $(form)[0].reset();
                    } else {
                        toastr.error(response.msg);
                    }

                },
                error: function(xhr, status, error) {
                    console.error('Error:', status, error);
                    toastr.error('Terjadi kesalahan dalam proses permintaan anda.');
                }
            });

        } else {
            // Tampilkan pesan error jika file tidak dipilih
            $(form).find('span.error-text').text('Pilih file logo anda! File PNG direkomendasikan');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen input dan gambar pratinjau
        const fileInput = document.querySelector('input[type="file"][name="blog_favicon"]');
        const previewImage = document.getElementById('favicon-image-preview');

        // Fungsi untuk menampilkan pratinjau gambar baru
        function updateImagePreview(event) {
            const file = event.target.files[0];
            if (file) {
                // Baca file sebagai URL data
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Setel sumber gambar pratinjau ke URL data file
                    previewImage.src = e.target.result;
                }
                reader.readAsDataURL(file);
            } else {
                // Setel kembali ke gambar default jika tidak ada file yang dipilih
                previewImage.src = previewImage.getAttribute('data-ijabo-default-img');
            }
        }

        // Tambahkan event listener untuk input file
        fileInput.addEventListener('change', updateImagePreview);

        // Set gambar pratinjau ke gambar default saat halaman dimuat
        previewImage.src = previewImage.getAttribute('data-ijabo-default');
    });

    $('#changeBlogFaviconForm').on('submit', function(e) {
        e.preventDefault();
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var formdata = new FormData(form);
        formdata.append(csrfName, csrfHash);

        // Memperbaiki penulisan selector
        var inputFileVal = $(form).find('input[type="file"][name="blog_favicon"]').val();

        // Cek apakah file telah dipilih
        if (inputFileVal.length > 0) {
            // Jika file dipilih, lakukan sesuatu
            // console.log('File telah dipilih: ' + inputFileVal);
            $.ajax({
                url: $(form).attr('action'),
                method: $(form).attr('method'),
                data: formdata,
                processData: false,
                dataType: 'json',
                contentType: false,
                beforeSend: function() {
                    toastr.remove();
                    $(form).find('span.error-text').text('');
                },
                success: function(response) {
                    $('.ci-csrf-data').val(response.token);
                    if (response.status == 1) {
                        toastr.success(response.msg);
                        $(form)[0].reset();
                    } else {
                        toastr.error(response.msg);
                    }

                },
                error: function(xhr, status, error) {
                    console.error('Error:', status, error);
                    toastr.error('Terjadi kesalahan dalam proses permintaan anda.');
                }
            });

        } else {
            // Tampilkan pesan error jika file tidak dipilih
            $(form).find('span.error-text').text('Pilih file favicon anda! File PNG direkomendasikan');
        }
    });

    $(document).ready(function() {
        $('#social_media_form').on('submit', function(e) {
            e.preventDefault();

            // CSRF Hash
            var csrfName = $('.ci_csrf_data').attr('name');
            var csrfHash = $('.ci_csrf_data').val();
            var form = this;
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
                            // $(form)[0].reset();
                            toastr.success(response.msg);
                        } else {
                            toastr.error(response.msg);
                        }
                    } else {
                        $.each(response.error, function(prefix, val) {
                            $(form).find('span.' + prefix + '_error').text(val);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', status, error);
                    toastr.error('Terjadi kesalahan dalam proses permintaan anda.');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>