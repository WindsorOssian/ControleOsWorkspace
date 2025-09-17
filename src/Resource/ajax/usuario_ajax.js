function VerificarEmailDuplicado(email) {

    if (validarEmail(email)) {
        // Se for true, irá executar esse teste para ver se tem email duplicado no banco de dados
        $.ajax({

            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                verificar_email_duplicado: 'ajx',
                email: email // O que estiver pegando por Jquery o email seu valor, o #email é o id que está na página no input email
            },
            success: function (ret) {
                if (ret) {
                    MostrarMensagem(-6);
                    $("#email").val(''); // Para limpar os campos
                }
            },
            complete: function () {
                RemoverLoad();
            }
        })

        // Não colocar comentários com html no php  exemplo: <!--  --> vai da erro

    }
}

function CadastrarUsuario(formID) {
    if (NotificarCampos(formID)) {

        let tipo = $("#tipo").val();

        $.ajax({

            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                btn_cadastrar: 'ajx',
                tipo: tipo,
                nome_empresa: tipo == 3 ? $("#empresa").val() : '',
                setor: tipo == 2 ? $("#setor").val() : '',
                nome: $("#nome").val(),
                email: $("#email").val(),
                cpf: $("#cpf").val(),
                telefone: $("#telefone").val(),
                rua: $("#rua").val(),
                bairro: $("#bairro").val(),
                cep: $("#cep").val(),
                cidade: $("#cidade").val(),
                estado: $("#estado").val()
            },
            success: function (ret) {
                if (ret == 1) {
                    MostrarMensagem(ret);
                    CarregarCamposUsuario(0); // Para limpar os campos

                    $("#tipo").val(""); // Para retornar o Selecione após concluir o cadastro
                }
            },
            complete: function () {
                RemoverLoad();
            }
        })
    }
}

function FiltrarUsuario() {

    // Nesse caso seria trazer o campo sem usar o JQuery usando JS puro
    // let nome = document.getElementById("nome_filtro").value;
    // o nome_filtro é o id do campo de input da consultar_usuario.php

    let nome = document.getElementById("nome_filtro").value;
    // alert(nome); está vindo o nome
    // if(nome.length >3) { caso precise digitar só três caracteres, seria o caso para evitar consumir pesquisa no banco
    // if (nome != ""){ esse era o antigo caso padrão, não havia limite de caracteres
    if (nome.length >= 2) { // No meu caso 
        // Quero que os caracteres sejam superiores a 3 e diferente de vazio para impedir a pessoa de precionar o backspace para excluir e deixa vazio
        // Nesse caso não impede a pessoa de procurar por espaço, vai aparecer todo mundo que tem sobrenome, pois registraram o espaço
        $.ajax({

            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                filtrar_usuario: 'ajx',
                nome_filtro: nome
            },
            success: function (dados) {
                if (dados == 0) {
                    MostrarMensagem(-7);
                    $("#divResult").hide();
                } else {
                    $("#tableResult").html(dados);
                    $("#divResult").show(); // Serve para mostrar a tabela quando encontrou algo
                }
            },
            complete: function () {
                RemoverLoad();
            }
        })

    } else {
        $("#tableResult").html(""); // Para limpar os campos quando vazio divResult
        $("#divResult").hide(); // Serve para esconder a tabela quando não encontrou algo
    }


}

function AlterarStatusUsuario(id, status) {

    // Fazendo teste para ver se chama a função
    // alert(id);  funcionou, chamou o id o usuario clicado e seu status
    // alert(status);

    $.ajax({

        beforeSend: function () {
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("usuario_dataview"),
        data: {
            alterar_status_usuario: 'ajx',
            id_user: id,
            status_user: status
        },
        success: function (ret) {

            MostrarMensagem(ret);

            if (ret == 1)
                FiltrarUsuario(); // Para recarregar a tela depois de mudar o status do usuario

        },
        complete: function () {
            RemoverLoad();
        }
    })

}

function AlterarUsuario(formID) { // ctrl + tab vc volta para aonde estava na pagina anterior
    if (NotificarCampos(formID)) {

        let tipo = $("#tipo_usuario").val();
        let id_usuario = $("#cod_usuario").val();
        let id_endereco = $("#cod_endereco").val();

        $.ajax({

            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                btn_alterar: 'ajx',
                tipo: tipo,
                nome_empresa: tipo == 3 ? $("#empresa").val() : '',
                setor: tipo == 2 ? $("#setor").val() : '',
                nome: $("#nome").val(),
                email: $("#email").val(),
                cpf: $("#cpf").val(),
                telefone: $("#telefone").val(),
                rua: $("#rua").val(),
                bairro: $("#bairro").val(),
                cep: $("#cep").val(),
                cidade: $("#cidade").val(),
                estado: $("#estado").val(),
                cod_usuario: id_usuario,
                cod_endereco: id_endereco
            },
            success: function (ret) {
                MostrarMensagem(ret);

                RedirecionarPagina("consultar_usuario.php?filtro=" + $("#nome").val(), 5)

            },
            complete: function () {
                RemoverLoad();
            }
        })
    }
}

function Logar(formID) {
    if (NotificarCampos(formID)) {
        let login = $("#login").val();
        let senha = $("#senha").val();
        
        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                btn_logar: 'ajx',
                login_usuario: login,
                senha_usuario: senha
            },
            success: function (ret) {
                
                MostrarMensagem(ret);
                
            },
            complete: function () {
                RemoverLoad();
            }

        })

    }
}
