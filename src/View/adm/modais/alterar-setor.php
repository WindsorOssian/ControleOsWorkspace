<div class="modal fade" id="alterar-setor">
    <div class="modal-dialog">
        <div class="modal-content bg-warning">
            <div class="modal-header">
                <h4 class="modal-title">Alterar Setor</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_alterar" id="id_alterar">
                <div class="form-group">
                    <p>Setor Selecionado</p>
                    <input maxlength="30" class="form-control obg"
                        placeholder="Digite aqui o novo nome do setor..."
                        name="setor_alterar" id="setor_alterar" onkeypress="FocarCampoTravar(event, 'btn_alterar')">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-outline-dark" name="btn_alterar"
                    onclick=" AlterarSetor('formAlt')">Gravar</button>
            </div>
        </div>
    </div>
</div>