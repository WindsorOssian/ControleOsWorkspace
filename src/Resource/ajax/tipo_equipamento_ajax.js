function CadastrarTipoEquipamento(formID) {
    // console.log('ola'); Para testar no console
    // o AJAX precisa chamar o dataview

    if (NotificarCampos(formID)) {

        let nome = $("#tipoequipamento").val();

        // Chamada AJAX
        $.ajax({

            beforeSend: function (){
                Load();
            },

            type: "post",
            url: BASE_URL_DATAVIEW('tipo_equipamento_dataview'),
            data:{
                tipoequipamento: nome,
                btn_gravar: 'ajx' // Completamos o click de botão para passar as informações para o dataview sem piscar a tela

                // Segunda parte do Ajax, o retorno das informações
            },
            success: function(ret){ // retorno da chamada do php
                 //alert(ret); // Precisa ser feito na aba anônima

                MostrarMensagem(ret); // Padronização do projeto, facíl manutenção
                ConsultarTipo();      // Chama a função para atualizar quando cadastrar
                LimparNotificacoes(formID);

            },

            complete: function (){
                RemoverLoad();
            }


        }) 

    }
}


function AlterarTipoEquipamento(formID){

    if(NotificarCampos(formID)){
        let nome_tipo = $("#tipo_alterar").val();
        let id = $("#id_alterar").val();

        $.ajax({

            beforeSend: function (){
                Load();
            },

            type: "post",
            url: BASE_URL_DATAVIEW("tipo_equipamento_dataview"),
            data:{
                btn_alterar: 'ajx', // não esquecer essa linha
                tipo_alterar: nome_tipo,
                id_alterar: id

            },
            success: function(ret){
                MostrarMensagem(ret);
                ConsultarTipo();
                FecharModal("alterar-tipo"); // Foi criada uma função para fechar a modal
                // $("#alterar-tipo").modal("hide"); // Esconder modal

            },

            complete: function (){
                RemoverLoad();
            }


        })

    }

}


function ConsultarTipo(){

    $.ajax({

        beforeSend: function (){
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("tipo_equipamento_dataview"),
        data:{
            consultar_tipo: 'ajx'
        },
        success: function(dados){
            $("#tableResult").html(dados); // Por Jquery vc coloca o elemento chamado tableresult e .html porque vc vai injetar conteudo html
            // alert(dados);
        },
        complete: function (){
            RemoverLoad();
        }
    })

    // Não colocar comentários com html no php  exemplo: <!--  --> vai da erro

}


function Excluir(){ // Não precisa do FormID

    let id = $("#id_excluir").val();
    $.ajax({

        beforeSend: function (){
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("tipo_equipamento_dataview"),
        data:{
            btn_excluir: 'ajx',
            id_excluir: id
        },
        success: function(ret){
            MostrarMensagem(ret);
            ConsultarTipo();
            FecharModal("modal-excluir"); 

        },
        complete: function (){
            RemoverLoad();
        }
    })

}










