<div class="modal fade" id="laporan-perkara" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content" action="<?= route_to('laporan-pdf-perkara') ?>" method="post" id="form_laporan_perkara" target="_blank">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Laporan Perkara
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                    ×
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" class="ci_csrf_data">
                <div class="form-group">
                    <label><b>Cetak Semua</b></label><br>
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                        <label class="btn btn-outline-primary active">
                            <input type="radio" name="semua_perkara" value="ya" id="radioYesPerkara" onclick="toggleDateInputs(false)"> Ya
                        </label>
                        <label class="btn btn-outline-primary">
                            <input type="radio" name="semua_perkara" value="tidak" id="radioNoPerkara" onclick="toggleDateInputs(true)"> Tidak
                        </label>
                    </div>

                    <span class="text-danger error-text semua_perkara_error"></span><br><br>

                    <label for=""><b>Rentang Tanggal</b></label>
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <input type="date" name="start_date_perkara" id="start_date_perkara" class="form-control" disabled>
                            <span class="text-danger error-text start_date_perkara_error"></span>
                        </div>
                        <span class="mx-2 align-self-center">-</span>
                        <div class="flex-grow-1">
                            <input type="date" name="end_date_perkara" id="end_date_perkara" class="form-control" disabled>
                            <span class="text-danger error-text end_date_perkara_error"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Keluar
                </button>
                <button type="submit" class="btn btn-primary action">Cetak</button>
            </div>
        </form>
    </div>
</div>