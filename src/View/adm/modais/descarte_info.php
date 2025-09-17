<div class="modal fade" id="modal-descarteinfo">
    <div class="modal-dialog">
        <div class="modal-content bg-secondary"> <!-- Fica com a cor cinza escuro o Modal -->
            <div class="modal-header">
                <h4 class="modal-title">Confirmação de descarte</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <div class="form-group">

                    <label>Dados do equipamento: <span id="nome_descarte_info"></span></label>

                </div>

                <div class="form-group">
                    <label>Data de descarte</label>
                    <input disabled type="date" class="form-control" id="data_descarte_info" name="data_descarte_info">
                </div>

                <div class="form-group">
                    <label>Motivo do descarte</label>
                    <textarea disabled maxlength="100" class="form-control" id="motivo_info" name="motivo_info"></textarea>
                </div>

            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Fechar</button>
            </div> <!-- Type="button" impede ir para o servidor -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>