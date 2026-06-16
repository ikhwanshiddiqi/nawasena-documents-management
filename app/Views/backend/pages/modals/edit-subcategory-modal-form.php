<div class="modal fade" id="edit-sub-category-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="<?= route_to('update-subcategory') ?>" method="post" id="update_subcategory_form">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Edit Subkategori
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                <input type="hidden" name="subcategory_id" value="">
                <div class="form-group">
                    <label for=""><b>Kategori Induk</b></label>
                    <select name="parent_cat" id="" class="form-control">
                        <option value="">Belum dikategorikan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for=""><b>Nama sub kategori</b></label>
                    <input type="text" name="subcategory_name" class="form-control" placeholder="Masukkan nama sub kategori">
                    <span class="text-danger error-text subcategory_name_error"></span>
                </div>
                <div class="form-group">
                    <label for=""><b>Deskripsi</b></label>
                    <textarea name="description" cols="30" rows="10" class="form-control" placeholder="Tulis deskripsi..."></textarea>
                    <span class="text-danger error-text subcategory_name_error"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Keluar
                </button>
                <button type="submit" class="btn btn-primary action" onclick="return confirmSubmit()">Simpan</button>
            </div>
        </form>
    </div>
</div>