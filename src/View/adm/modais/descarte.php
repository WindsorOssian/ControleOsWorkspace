<div class="modal fade" id="modal-descarte">
    <div class="modal-dialog">
        <div class="modal-content bg-default"> <!-- Fica com a cor branca o Modal -->
            <div class="modal-header">
                <h4 class="modal-title">Confirmação de descarte</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <div class="form-group">

                    <label>Deseja descartar o equipamento: <span id="nome_descarte"></span></label>

                </div>

                <div class="form-group">
                    <label>Data de descarte</label>
                    <input type="date" class="form-control obg" id="data_descarte" name="data_descarte">
                </div>

                <div class="form-group">
                    <label>Motivo do descarte</label>
                    <textarea maxlength="100" class="form-control obg" id="motivo" name="motivo" placeholder="Descreva o motivo..."></textarea>
                </div>

                <!-- Campo oculto para mostrar o nome e mandar o id para alterar -->
                <input type="hidden" name="id_descarte" id="id_descarte">


            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-outline-dark" name="btn_descarte" onclick="Descartar('formDesc')">Sim</button>
            </div> <!-- Type="button" impede ir para o servidor -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>