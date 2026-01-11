<div class="modal fade" id="alterar-tipo">
    <div class="modal-dialog">
        <div class="modal-content bg-warning">
            <div class="modal-header">
                <h4 class="modal-title">Alterar Tipo</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">



                <!-- Campo oculto para mostrar o nome e mandar o id para alterar -->
                <input type="hidden" name="id_alterar" id="id_alterar">

                <div class="form-group">

                    <label>Nome do tipo</label>
                    <input maxlength="30" class="form-control obg" placeholder="Digite aqui..." name="tipo_alterar" id="tipo_alterar" onkeypress="FocarCampoTravar(event, 'btn_alterar')">
                    <!-- Onkeypress é um evento do js é algo reservado-->

                </div>




            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-outline-dark" name="btn_alterar" onclick="return AlterarTipoEquipamento('formAlt')">Gravar</button>
            </div> <!-- Type="button" impede ir para o servidor -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>