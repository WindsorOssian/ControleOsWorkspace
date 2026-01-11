function CadastrarModeloEquipamento(formID) {
    // console.log('ola'); Para testar no console
    // o AJAX precisa chamar o dataview

    if (NotificarCampos(formID)) {

        let nome_modelo = $("#tipomodelo").val();

        // Chamada AJAX
        $.ajax({
            type: "post",
            url: BASE_URL_DATAVIEW('modelo_equipamento_dataview'),
            data:{
                tipomodelo: nome_modelo,
                btn_gravar: 'ajx' // Completamos o click de botão para passar as informações para o dataview sem piscar a tela

                // Segunda parte do Ajax, o retorno das informações
            },
            success: function(ret){ // retorno da chamada do php
                 //alert(ret); // Precisa ser feito na aba anônima

                MostrarMensagem(ret); // Padronização do projeto, facíl manutenção
                ConsultarModelo();     // Chama a função para atualizar quando cadastrar
                LimparNotificacoes(formID);

            }


        }) 

    }
}


function AlterarModeloEquipamento(formID){ 
    // Usamos o formID para que ele possa NotificarCampos daquele formulario, varrendo assim as informações após serem usadas

    if(NotificarCampos(formID)){
        let nome_modelo = $("#modelo_alterar").val(); // Olhe bem, em cadastrar e alterar ocorre a troca na linha do let e no bloco do date, você inverte o nomes no date, mas claro que os nomes são definidos com base no dataview
        let id = $("#id_alterar").val();

        $.ajax({
            type: "post",
            url: BASE_URL_DATAVIEW("modelo_equipamento_dataview"),
            data:{
                btn_alterar: 'ajx', // não esquecer essa linha, os names orecisam ser igual o da dataview
                modelo_alterar: nome_modelo,
                id_alterar: id

            },
            success: function(ret){
                MostrarMensagem(ret);
                ConsultarModelo();
                FecharModal("alterar-modelo"); // Foi criada uma função para fechar a modal
                // $("#alterar-tipo").modal("hide"); // Esconder modal

            }


        })

    }

}


function ConsultarModelo(){

    $.ajax({
        type: "post",
        url: BASE_URL_DATAVIEW("modelo_equipamento_dataview"),
        data:{
            consultar_modelo: 'ajx'

        },
        success: function(dados){
            $("#tableResult").html(dados); // Por Jquery vc coloca o elemento chamado tableresult e .html porque vc vai injetar conteudo html
            // alert(dados);
        }



    })

    // Não colocar comentários com html no php  exemplo: <!--  --> vai da erro

}


function Excluir(){ // Não precisa do FormID

    let id = $("#id_excluir").val();
    $.ajax({
        type: "post",
        url: BASE_URL_DATAVIEW("modelo_equipamento_dataview"),
        data:{
            btn_excluir: 'ajx',
            id_excluir: id
        },
        success: function(ret){
       
            MostrarMensagem(ret);
            ConsultarModelo();
            FecharModal("modal-excluir");

        }

    })

}