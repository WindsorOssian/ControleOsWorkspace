function GravarSetor(formID) {
    // Após alterar
    if (NotificarCampos(formID)) {

        let nome_setor = $("#nome_setor").val();

        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: 'post',
            url: BASE_URL_DATAVIEW('setor_dataview'),
            data: {
                btn_cadastrar: 'ajx',
                nome_setor: nome_setor
            },
            success: function (ret) {
                MostrarMensagem(ret); // Padronização do projeto, facíl manutenção
                ConsultarSetor();     // Chama a função para atualizar quando cadastrar
                LimparNotificacoes(formID);

            },
            complete: function () {
                RemoverLoad();
            }

        })

    }

    return false;
}


function CarregarSetores(){//Esse carrega os setores alocar mas se excluir trava o gerenciar setores
    
    $.ajax({

        beforeSend: function (){
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("setor_dataview"),
        data:{
            consultar_setores: 'ajx' // Precisa ser igual ao setor dataview, if (isset($_POST['consultar_setores'])) {
        },
        success: function(dados){
            $("#setor").html(dados); // Coloca o mesmo name do dataview <select class="form-control obg" name="setor" id="setor">
            // alert(dados);
        },
        complete: function (){
            RemoverLoad();
        }
    })
    
}

// Esse controla os setores do gerenciar setores
function ConsultarSetor(){
    $.ajax({
        beforeSend: function(){
           Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("setor_dataview"),
        data:{
            consultar_setor: 'ajx'
        },
        success: function(dados){
            $("#tableResult").html(dados);
        },
        complete: function(){
           RemoverLoad();
        }
    })
}


function Excluir(){
    let id = $("#id_excluir").val();
    $.ajax({
        
        type: "post",
        url: BASE_URL_DATAVIEW("setor_dataview"),
        data:{
            btn_excluir: 'ajx',
            id_excluir: id
        },
        success: function(ret){
            MostrarMensagem(ret);
            ConsultarSetor();
            FecharModal("modal-excluir");
        }
        
    })
}


function AlterarSetor(formID){
    if(NotificarCampos(formID)){
        let nome_setor = $("#setor_alterar").val();
        let id = $("#id_alterar").val();

        $.ajax({
            beforeSend: function(){
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("setor_dataview"),
            data: {
                btn_alterar: 'ajx',
                setor_alterar: nome_setor,
                id_alterar : id
            },
            success: function(ret){
                MostrarMensagem(ret);
                ConsultarSetor();
                FecharModal("alterar-setor");
            },
            complete: function(){
                RemoverLoad();
            }
        })
    }

}

