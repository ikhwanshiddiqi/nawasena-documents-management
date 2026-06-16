<div class="modal fade" id="perkara-edit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="<?= route_to('edit-perkara') ?>" method="post" id="edit_perkara_form">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Edit Data
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                <input type="hidden" name="perkara_id" value="">
                <div class="form-group">
                    <label for=""><b>Nama Pihak Berperkara</b></label>
                    <input type="text" name="nama" class="form-control">
                    <span class="text-danger error-text nama_error"></span><br>

                    <label for=""><b>Jenis Kelamin</b></label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <span class="text-danger error-text jenis_kelamin_error"></span><br>

                    <label for=""><b>Alamat</b></label>
                    <input type="text" name="alamat" class="form-control">
                    <span class="text-danger error-text alamat_error"></span><br>

                    <label for="jenis_perkara"><b>Jenis Perkara</b></label>
                    <select name="jenis_perkara" class="form-control">
                        <option value="Perdata">Perdata</option>
                        <option value="Pidana">Pidana</option>
                    </select>
                    <span class="text-danger error-text jenis_perkara_error"></span><br>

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