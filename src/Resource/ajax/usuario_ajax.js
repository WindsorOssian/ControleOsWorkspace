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
    // console.log("Nome digitado =", $("#nome").val());
    if (NotificarCampos(formID)) {
        let nome = $("#nome_usuario").val();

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
                nome: $("#nome_usuario").val(), //  nome_usuario é do formulário novo_usuario.php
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

            if (ret == -12) { // Verifica se o retorno é -12 (usuário tentando alterar o próprio status)
                MostrarMensagem(ret);
                return; // Sai da função para não prosseguir
            }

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

        let nome = $("#nome_usuario").val();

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
                nome: $("#nome_usuario").val(),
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

                RedirecionarPagina("consultar_usuario.php?filtro=" + $("#nome_usuario").val(), 5)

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

function VerificarCPFDuplicado(cpf) {

    if (validarCpf(cpf)) { // Recebemos o ValidarCpf das funcoes.js e verificamos se é true para prosseguir, se for true irá chamar essa função ajax
        // Se for true, irá executar esse teste para ver se tem cpf duplicado no banco de dados
        $.ajax({

            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                verificar_cpf: 'ajx', // Nome do indice que estamos enviando para o dataview
                cpf: cpf // O que estiver pegando por Jquery o cpf seu valor, o #cpf é o id que está na página no input cpf
            },
            success: function (ret) {
                if (ret) {
                    MostrarMensagem(-9);
                    $("#cpf").val(''); // Para limpar os campos
                }
            },
            complete: function () {
                RemoverLoad();
            }
        })

        // Não colocar comentários com html no php  exemplo: <!--  --> vai da erro

    }
}

// Função Original: VerificarCPFDuplicado (Usada no Cadastro)
// Essa função permanece INALTERADA.
// function VerificarCPFDuplicado(cpf) { /* ... */ }

// Nova Função: VerificarCPFDuplicadoEdicao (Usada na Alteração)
// 📄 Em usuario_ajax.js

// =======================================================
// 1. FUNÇÃO DE LÓGICA DE EVENTO (onblur)
// =======================================================
function DispararVerificacaoCPFEdicao() {
    let cpf = $('#cpf').val();
    let id_usuario = $('#cod_usuario').val();

    // Se o CPF for vazio, sai sem chamar o AJAX (Resolve o problema de campo vazio)
    if (cpf.length === 0) {
        return;
    }

    // Se o ID for válido, chama a função AJAX
    if (id_usuario.length > 0) {
        // Assume que validarCpf(cpf) já valida o formato
        VerificarCPFDuplicadoEdicao(cpf, id_usuario);
    }
}

// =======================================================
// 2. FUNÇÃO DE COMUNICAÇÃO (AJAX) - PRECISA SER GLOBAL
// =======================================================
function VerificarCPFDuplicadoEdicao(cpf, id_usuario) {

    // Adicione a validação de CPF aqui também, se ela for crítica.
    if (validarCpf(cpf)) {

        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                verificar_cpf_edicao: 'ajx',
                cpf: cpf,
                id_usuario: id_usuario
            },
            success: function (ret) {
                if (ret) {
                    MostrarMensagem(-9);
                    $("#cpf").val('');
                }
            },
            complete: function () {
                RemoverLoad();
            }
        });
    }
}


// =======================================================
// 3. REGISTRO DO EVENTO (DOM Ready)
// =======================================================
$(document).ready(function () {

    // ✅ NOVO MÉTODO: Event delegation (anexa o evento ao 'document')
    // Isso garante que o evento 'blur' no #cpf será capturado, mesmo que
    // algum plugin o substitua ou o campo seja adicionado dinamicamente.
    $(document).on('blur', '#cpf', DispararVerificacaoCPFEdicao);

});



















//------------------------------------------------------------
// Mudar Senha
function MudarSenha(formNova, formAtual) {

    if (!NotificarCampos(formNova))
        return;

    const nova = $("#nova_senha").val();
    const repetir = $("#repetir_senha").val();

    if (nova.length < 6) {
        MostrarMensagem(-20);
        return;
    }

    if (nova !== repetir) {
        MostrarMensagem(-21);
        return;
    }

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("usuario_dataview"),
        data: {
            alterar_senha_atual: 'ajx',
            nova_senha: nova
        },
        success: function (ret) {

            MostrarMensagem(ret);

            if (ret == 1) {
                LimparNotificacoes(formNova);
                LimparNotificacoes(formAtual);

                MostrarElemento(formNova, false);
                MostrarElemento(formAtual, true);
            }
        },
        complete: function () {
            RemoverLoad();
        }
    });
}





// --------------------------------
// --------------------------------
// Mudar senha adm
function VerificarSenhaAtual(formAtual, formNova) {

    if (!NotificarCampos(formAtual))
        return;

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("usuario_dataview"),
        data: {
            verificar_senha_atual: 'ajx',
            senha: $("#senha").val()
        },
        success: function (ret) {

            MostrarMensagem(ret);

            if (ret == 1) {
                MostrarElemento(formNova, true);
                MostrarElemento(formAtual, false);
            }
        },
        complete: function () {
            RemoverLoad();
        }
    });
}






//---------------------------------------------------
// -------------------------------------------------
// Email edição - AJAX
// =======================================================
// 1. FUNÇÃO DE LÓGICA DE EVENTO (onblur)
// =======================================================
function DispararVerificacaoEmailEdicao() {

    let email = $('#email').val();
    let id_usuario = $('#cod_usuario').val();

    // Se o e-mail for vazio, não chama o AJAX
    if (email.length === 0) {
        return;
    }

    // Se o ID for válido, chama a função AJAX
    if (id_usuario.length > 0) {
        VerificarEmailDuplicadoEdicao(email, id_usuario);
    }
}

// =======================================================
// 2. FUNÇÃO DE COMUNICAÇÃO (AJAX) - EMAIL (EDIÇÃO)
// =======================================================
function VerificarEmailDuplicadoEdicao(email, id_usuario) {

    if (validarEmailEdicao(email)) {

        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("usuario_dataview"),
            data: {
                verificar_email_edicao: 'ajx',
                email: email,
                id_usuario: id_usuario
            },
            success: function (ret) {
                if (ret) {
                    MostrarMensagem(-6); // email duplicado
                    $("#email").val('');
                }
            },
            complete: function () {
                RemoverLoad();
            }
        });
    }
}


// =======================================================
// 3. REGISTRO DO EVENTO (DOM Ready)
// =======================================================
$(document).ready(function () {

    // Event delegation para garantir funcionamento com plugins/dinâmico
    $(document).on('blur', '#email', DispararVerificacaoEmailEdicao);

});
