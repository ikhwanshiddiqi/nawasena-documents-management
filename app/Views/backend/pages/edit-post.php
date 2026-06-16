<?= $this->extend('backend/layout/pages-layout') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="row">
        <div class="col-md-6 col-sm-12">
            <div class="title">
                <h4>Edit Postingan</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= route_to('admin.home'); ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Edit Postingan
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 col-sm-12 text-right">
            <a href="<?= route_to('all-posts') ?>" class="btn btn-primary">Lihat Semua Postingan</a>
        </div>
    </div>
</div>

<form action="<?= route_to('update-post') ?>" method="post" autocomplete="off" enctype="multipart/form-data" id="updatePostForm">
    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
    <input type="hidden" name="post_id" value="<?= $post->id ?>">
    <div class="row">
        <div class="col-md-9">
            <div class="card card-box mb-2">
                <div class="card-body">
                    <div class="form-group">
                        <label for=""><b>Judul Postingan</b></label>
                        <input type="text" name="title" placeholder="Masukkan judul" class="form-control" value="<?= $post->title ?>">
                        <span class="text-danger error-text title_error"></span>
                    </div>
                    <div class="form-group">
                        <label for=""><b>Konten</b></label>
                        <textarea name="content" id="content" cols="30" rows="10" class="form-control" placeholder="Tulis..."><?= $post->content ?></textarea>
                        <span class="text-danger error-text content_error"></span>
                    </div>
                </div>
            </div>
            <div class="card card-box mb-2">
                <h5 class="card-header weight-500">SEO</h5>
                <div class="card-body">
                    <div class="form-group">
                        <label for=""><b>Kata kunci postingan</b><small> (Pisah dengan koma)</small></label>
                        <input type="text" name="meta_keywords" placeholder="Masukkan kata kunci" class="form-control" value="<?= $post->meta_keywords ?>">
                    </div>
                    <div class="form-group">
                        <label for=""><b>Deskripsi postingan</b></label>
                        <textarea name="meta_description" id="" cols="30" rows="10" placeholder="Masukkan deskripsi" class="form-control"><?= $post->meta_description ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-box mb-2">
                <div class="card-body">
                    <div class="form-group">
                        <label for=""><b>Kategori Postingan</b></label>
                        <select name="category" id="" class="custom-select form-control">
                            <?php

                            use App\Libraries\CIAuth;

                            foreach ($categories as $category) : ?>
                                <option value="<?= $category->id ?>" <?= $category->id == $post->category_id ? 'selected' : '' ?>><?= $category->name ?></option>
                            <?php endforeach ?>
                        </select>
                        <span class="text-danger error-text category_error"></span>
                    </div>
                    <div class="form-group">
                        <label for=""><b>Gambar</b></label>
                        <input type="file" name="featured_image" class="form-control-file form-control" height="auto">
                        <span class="text-danger error-text featured_image_error"></span>
                    </div>
                    <div class="d-block mb-3" style="max-width: 250px;">
                        <img src="/images/posts/resized_<?= $post->featured_image ?>" alt="" class="img-thumbnail" id="image-previewer" data-ijabo-default-img="/images/posts/resized_<?= $post->featured_image ?>">
                    </div>
                    <div class="form-group">
                        <label for=""><b>Tag</b></label>
                        <input type="text" name="tags" class="form-control" placeholder="Masukkan tag" data-role='tagsinput' value="<?= $post->tags ?>">
                        <span class="text-danger error-text tags_error"></span>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for=""><b>Visibilitas</b></label>
                        <div class="custom-control custom-radio mb-5">
                            <input type="radio" name="visibility" id="customRadio1" class="custom-control-input" value="1" <?= $post->visibility == 1 ? 'checked' : '' ?>>
                            <label for="customRadio1" class="custom-control-label">Public</label>
                        </div>
                        <div class="custom-control custom-radio mb-5">
                            <input type="radio" name="visibility" id="customRadio2" class="custom-control-input" value="0" <?= $post->visibility == 0 ? 'checked' : '' ?>>
                            <label for="customRadio2" class="custom-control-label">Privat</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary" onclick="return confirmSubmit()">Simpan</button>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('stylesheets') ?>

<link rel="stylesheet" href="/backend/src/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="/backend/src/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="//cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    function confirmSubmit() {
        return confirm("Apakah Anda yakin?");
    }

    $(function() {
        var elfinderPath = '/extra-assets/elFinder/elfinder.src.php?integration=ckeditor&uid=<?= CIAuth::id() ?>';
        CKEDITOR.replace('content', {
            language: 'id',
            filebrowserBrowseUrl: elfinderPath,
            filebrowserImageBrowseUrl: elfinderPath + '&type=image',
            removeDialogTabs: 'link:upload;image:upload'
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen input dan gambar pratinjau
        const fileInput = document.querySelector('input[type="file"][name="featured_image"]');
        const previewImage = document.getElementById('image-previewer');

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

    $('#updatePostForm').on('submit', function(e) {
        e.preventDefault();
        // CSRF Hash
        var csrfName = $('.ci_csrf_data').attr('name');
        var csrfHash = $('.ci_csrf_data').val();
        var form = this;
        var content = CKEDITOR.instances.content.getData();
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
                        // $('img#image-previewer').attr('src', '');
                        // $('input[name="tags"]').tagsinput('removeAll');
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
</script>
<?= $this->endSection() ?>