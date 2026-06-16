<div class="modal fade" id="edit-dokumen-modal" tabindex="10" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content" action="<?= route_to('edit-dokumen-perkara') ?>" method="post" id="edit_dokumen_form" enctype="multipart/form-data">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Edit
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                <input type="hidden" name="perkara_id" value="">

                <!-- Mulai Grid Sistem -->
                <div class="row">
                    <!-- Kolom Pertama -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""><b>Nama Bersangkutan</b></label>
                            <select name="nama_bersangkutan" id="nama_bersangkutan" class="form-control">
                                <option value="">Belum Dipilih</option>
                            </select>
                            <span class="text-danger error-text nama_bersangkutan_error"></span><br>

                            <label for=""><b>No. Perkara</b></label>
                            <input type="text" name="no_perkara" id="no_perkara" class="form-control">
                            <span class="text-danger error-text no_perkara_error"></span><br>

                            <label for=""><b>Pasal</b></label>
                            <textarea name="pasal" id="pasal" class="form-control" rows="3"></textarea>
                            <span class="text-danger error-text pasal_error"></span><br>
                        </div>
                    </div>

                    <!-- Kolom Kedua -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><b>Status Kasus</b></label><br>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <label class="btn btn-outline-primary active">
                                    <input type="radio" name="status" value="2" id="radioYesDamai"> Damai
                                </label>
                                <label class="btn btn-outline-primary">
                                    <input type="radio" name="status" value="1" id="radioNoDamai"> Berlanjut
                                </label>
                            </div><br>
                            <span class="text-danger error-text status_error"></span><br><br><br>
                            <label for=""><b>Deskripsi</b></label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" disabled></textarea>
                            <span class="text-danger error-text deskripsi_error"></span><br>

                            <label for="dokumen"><b>Surat Putusan</b></label><br>
                            <!-- Menampilkan dokumen yang sudah ada -->
                            <div id="existing-dokumen-container">
                                <a href="#" id="existing-dokumen-link" target="_blank" class="btn btn-sm btn-info">Lihat Dokumen</a>
                            </div>
                            <!-- Input untuk mengganti dokumen jika perlu -->
                            <input type="file" name="dokumen" id="dokumen" class="form-control">
                            <span class="text-danger error-text dokumen_error"></span><br>
                        </div>
                    </div>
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