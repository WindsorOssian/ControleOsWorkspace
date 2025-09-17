<div class="modal fade" id="modal-excluir">
    <div class="modal-dialog">
        <div class="modal-content bg-danger">
            <div class="modal-header">
                <h4 class="modal-title">Confirmação de remoção</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">



                <!-- Campo oculto para mostrar o nome e mandar o id para alterar -->
                <input type="hidden" name="id_excluir" id="id_excluir">

                <div class="form-group">

                    <label>Deseja remover o registro: <span id="nome_excluir"></span></label>
                

                </div>




            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-dark" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-outline-dark" name="btn_excluir" onclick="Excluir()">Sim</button>
            </div> <!-- Type="button" impede ir para o servidor -->
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>