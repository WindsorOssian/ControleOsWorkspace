function BASE_URL_DATAVIEW(dataview) { // Função para retornar o caminho, igual quando fez a PATH
    return '../../Resource/dataview/' + dataview + '.php';

}

function BASE_PATH() {
    return "http://localhost/ControleOs/src/View/adm/";

}

function LimparNotificacoes(formID) {
    $("#" + formID + " input, #" + formID + " textarea, #" + formID + " select").each(function () {
        $(this).val('');// Limpar campos (O item da vez = this e val = valor e deixar '' vazio)
        $(this).removeClass("is-invalid").removeClass("is-valid");

    });

}

function FecharModal(nome_modal) {
    $("#" + nome_modal).modal("hide");

}

function NotificarCampos(formID) {
    // console.log("FormID recebido =", formID);

    let ret = true;

    // Usar o for it no Js utilizando o Jquery   Seria- "Hasteg" + FormId + "Input,"    each do foreach
    // Um erro comum é esquecer do espaços entre as palavras, segue o exemplo:
    // $("#" + formID + "*espaço*input, #" + formID + "*espaço*textarea, #" + formID + "*espaço*select")
    $("#" + formID + " input, #" + formID + " textarea, #" + formID + " select").each(function () {

        if ($(this).hasClass("obg")) { // Class customizada

            if ($(this).val() == "") {
                ret = false;
                $(this).addClass("is-invalid");
            } else {
                $(this).removeClass("is-invalid").addClass("is-valid");
            }

        }
    });
    if (!ret)
        MostrarMensagem(0);
    return ret;

}

function NotificarCamposAlocar(formID) {
    let ret = true;


    $("#" + formID + " select").each(function () {

        if ($(this).hasClass("obg")) {

            if ($(this).val() == "") {
                ret = false;
                $(this).addClass("is-invalid");
            } else {
                $(this).removeClass("is-invalid").addClass("is-valid");
            }

        }
    });
    if (!ret)
        MostrarMensagem(0);
    return ret;

}

function FocarCampoTravar(e, next) { // e é um parametro e next seria o próximo campo
    if (e.keyCode === 13) { // e seria o evento, a ação do usuario     
        e.preventDefault(); // Não irá para o Servidor      PreventDefault seria como um typebutton
        $("#" + next).focus(); // coloca o focus no campo desejado
    }

}

function Load() {
    $(".loader").addClass("is-active");
}

function RemoverLoad() {
    $(".loader").removeClass("is-active");
}

function CarregarCamposUsuario(tipo) {

    // Remove os dois ao chamar a função
    $("#setor").removeClass("obg");
    $("#empresa").removeClass("obg");
    // Limpar os campos
    LimparNotificacoes("formCAD");
    // Recuperar o tipo de novo
    $("#tipo").val(tipo);

    switch (tipo) {
        // Define o que irá mostrar usando o switch case
        case '1': // ADM, precisa esconder as opções desnecessárias com hide

            $("#divDadosUsuario").show();
            $("#divDadosEndereco").show();
            $("#btn_cadastrar").show();
            $("#divUsuarioFuncionario").hide();
            $("#divUsuarioTecnico").hide();

            break;

        case '2': // FUNCIONÁRIO, precisa esconder as opções desnecessárias com hide

            $("#divDadosUsuario").show();
            $("#divDadosEndereco").show();
            $("#divUsuarioFuncionario").show();
            $("#btn_cadastrar").show();
            $("#divUsuarioTecnico").hide();

            // Seta o obg
            $("#setor").addClass("obg");
            // Função para carregar setores quando selecionado o FUNCIONÁRIO
            CarregarSetores();

            break;

        case '3': // TÉCNICO, precisa esconder as opções desnecessárias com hide

            $("#divDadosUsuario").show();
            $("#divDadosEndereco").show();
            $("#divUsuarioTecnico").show();
            $("#btn_cadastrar").show();
            $("#divUsuarioFuncionario").hide();

            // Seta o obg
            $("#empresa").addClass("obg");


            break;

        default: // Se for nesse caso esconde tudo

            $("#divDadosUsuario").hide();
            $("#divDadosEndereco").hide();
            $("#divUsuarioTecnico").hide();
            $("#btn_cadastrar").hide();
            $("#divUsuarioFuncionario").hide();

            break;
    }
}

// function validarCpf(cpf) {
//     cpf = cpf.replace(/\D/g, '');
//     if (cpf.toString().length != 11 || /^(\d)\1{10}$/.test(cpf)) {
//         MostrarMensagem(-4);
//         $("#cpf").val('');
//         return false;
//     }

//     [9, 10].forEach(function (j) {
//         var soma = 0,
//             r;
//         cpf.split(/(?=)/).splice(0, j).forEach(function (e, i) {
//             soma += parseInt(e) * ((j + 2) - (i + 1));
//         });
//         r = soma % 11;
//         r = (r < 2) ? 0 : 11 - r;
//         if (r != cpf.substring(j, j + 1)) {
//             MostrarMensagem(-4);
//             $("#cpf").val('');
//             return false;
//         }
//     });

//     // if(!result)
//     //     MostrarMensagem(-4);
// }

function validarCpf(cpf) {
    let result = true; // Precisamos deixar inicializado como true
    if (cpf != "") {

        cpf = cpf.replace(/\D/g, '');
        
        if (cpf.toString().length != 11 || /^(\d)\1{10}$/.test(cpf)) {
            result = false;
        }

        [9, 10].forEach(function (j) {
            var soma = 0, r;
            cpf.split(/(?=)/).splice(0, j).forEach(function (e, i) {
                soma += parseInt(e) * ((j + 2) - (i + 1));
            });
            r = soma % 11;
            r = (r < 2) ? 0 : 11 - r;
            if (r != cpf.substring(j, j + 1)) {
                result = false;
            }
        });

        if (!result) {
            MostrarMensagem(-4);
            $("#cpf").val('');
        }
    }
    // Só vai ser false se tiver uma irregularidade no cpf
    return result; // Serve para evitar verificar se o cpf está copiado no banco de dados, porque aqui ja vemos se ele é valido ou não
    // Precisa da resposta dessa função para verificar se o cpf está copiado no banco de dados evitando uma requisição desnecessária
}

function validarEmail(email) {
    let re = /\S+@\S+\.\S+/;
    let retorno = true;
    // Se for true não executa o código abaixo que verifica se o email é valido
    if (!re.test(email)) {
        $("#email").val('');
        MostrarMensagem(-5);
        retorno = false;
    }

    return retorno;

}

function ContadordeArea() {
    $('textarea[maxlength]').each(function () {
        var $textarea = $(this);
        var maxLength = parseInt($textarea.attr('maxlength'));

        // Cria o contador abaixo do textarea (caso ainda não exista)
        if ($textarea.next('.contador-caracteres').length === 0) {
            $textarea.after('<div class="contador-caracteres" style="margin-top: 5px; font-size: 12px; color: gray;"></div>');
        }

        var $contador = $textarea.next('.contador-caracteres');

        // Função para atualizar contador
        function atualizarContador() {
            var restante = maxLength - $textarea.val().length;
            $contador.text('Caracteres restantes: ' + restante);

            if (restante <= 20) {
                $contador.css('color', 'red');
            } else if (restante <= 50) {
                $contador.css('color', 'orange');
            } else {
                $contador.css('color', 'green');
            }

            // Impede ultrapassar o limite
            if ($textarea.val().length > maxLength) {
                $textarea.val($textarea.val().substring(0, maxLength));
            }
        }

        // Inicializa o contador
        atualizarContador();

        // Atualiza ao digitar
        $textarea.on('input', atualizarContador);
    });
}

function RedirecionarPagina(url, segundos) {

    setTimeout(() => {
        window.location = BASE_PATH() + url;
    }, segundos * 1000);

}

function ativarEnterParaProximoCampo(selector = 'input, select, textarea') {
    const campos = document.querySelectorAll(selector);

    campos.forEach((campo, index) => {
        campo.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const proximo = campos[index + 1];
                if (proximo) {
                    proximo.focus();
                }
            }
        });
    });
}

// Bloquear datas futuras no campo de data de descarte
function BloquearDataFutura() {
    let hoje = new Date().toISOString().split("T")[0];

    // Impede datas futuras
    document.getElementById("data_descarte").setAttribute("max", hoje);

    // (Opcional) já coloca a data atual
    document.getElementById("data_descarte").value = hoje;
}


// Validação do campo Nome para impedir números e caracteres especiais
function validarNome(nome_input) {
    let nome = nome_input.val();
    let result = true;
    let erro_code = 0;

    if (nome !== "") {

        // 1. CHECAGEM ESPECÍFICA: NÚMEROS (-10)
        // Se a string CONTÉM qualquer dígito, ele retorna -10
        if (/\d/.test(nome)) { 
            result = false;
            erro_code = -10; 
        }

        // 2. CHECAGEM GENÉRICA: CARACTERES INVÁLIDOS (-11)
        // Só checamos se não encontrou números (result ainda é true)
        // E se a string NÃO CORRESPONDE ao padrão de NOME VÁLIDO (letras, espaços, acentos).
        else if (!/^[a-zA-Z\s'À-ÿ]+$/.test(nome)) { 
            result = false;
            erro_code = -11;
        }

        if (!result) {
            MostrarMensagem(erro_code); 
            nome_input.val('');    
            nome_input.focus();    
        }
    }
    return result; 
}


//----------------------------------------------------------------------
// Validação do campo Cidade para impedir números e caracteres especiais
function validarCidade(cidade_input) {
    let cidade = cidade_input.val();
    let result = true;
    let erro_code = 0;

    if (cidade !== "") {

        // 1. CHECAGEM ESPECÍFICA: NÚMEROS (-13)
        // Se a string CONTÉM qualquer dígito, retorna erro
        if (/\d/.test(cidade)) { 
            result = false;
            erro_code = -13; 
        }

        // 2. CHECAGEM GENÉRICA: CARACTERES INVÁLIDOS (-14)
        // Apenas letras, espaços e acentos são permitidos
        else if (!/^[A-Za-zÀ-ÿ\s]+$/.test(cidade)) { 
            result = false;
            erro_code = -14;
        }

        if (!result) {
            MostrarMensagem(erro_code);
            cidade_input.val('');
            cidade_input.focus();
        }
    }
    return result;
}


//----------------------------------------------------------------------
// Validação do campo Estado para impedir números e caracteres especiais
function validarEstado(estado_input) {
    let estado = estado_input.val();
    let result = true;
    let erro_code = 0;

    if (estado !== "") {

        // 1. CHECAGEM ESPECÍFICA: NÚMEROS (-15)
        if (/\d/.test(estado)) {
            result = false;
            erro_code = -15;
        }

        // 2. CHECAGEM GENÉRICA: CARACTERES INVÁLIDOS (-16)
        else if (!/^[A-Za-zÀ-ÿ\s]+$/.test(estado)) {
            result = false;
            erro_code = -16;
        }

        if (!result) {
            MostrarMensagem(erro_code);
            estado_input.val('');
            estado_input.focus();
        }
    }
    return result;
}


// -----------------------------------------------------------
// Validação do campo Bairro para impedir caracteres especiais
function validarBairro(bairro_input) {
    let bairro = bairro_input.val().trim();
    let result = true;
    let erro_code = 0;

    if (bairro !== "") {

       /*
         * Permitido:
         * Letras (com acento)
         * Números
         * Espaços
         * - . / ( ) ' º ª
         */
        const regexBairro = /^[A-Za-zÀ-ÿ0-9\s\-\.\/\(\)'ºª]+$/;

        if (!regexBairro.test(bairro)) {
            result = false;
            erro_code = -17;
        }



        if (!result) {
            MostrarMensagem(erro_code);
            bairro_input.val('');
            bairro_input.focus();
        }
    }
    return result;
}


// -----------------------------------------------------------
// Validação do campo Rua para impedir caracteres inválidos
function validarRua(rua_input) {
    let rua = rua_input.val().trim();
    let result = true;
    let erro_code = 0;

    if (rua !== "") {

        /*
         * Permitido:
         * Letras (com acento)
         * Números
         * Espaços
         * - . / ( ) ' º ª
         */
        const regexRua = /^[A-Za-zÀ-ÿ0-9\s\-\.\/\(\)'ºª]+$/;

        if (!regexRua.test(rua)) {
            result = false;
            erro_code = -18;
        }

        if (!result) {
            MostrarMensagem(erro_code);
            rua_input.val('');
            rua_input.focus();
        }
    }

    return result;
}











// -----------------------------------------------------------
// Olho para senha e repetir senha
function ativarToggleSenha() {

    document.querySelectorAll('[data-toggle-password]').forEach(wrapper => {

        const inputId = wrapper.getAttribute('data-toggle-password');
        const input = document.getElementById(inputId);

        if (!input) return;

        wrapper.addEventListener('click', function () {

            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }

        });
    });

}


// para mudar a senha adm
function MostrarElemento(id, mostrar) {
    const el = document.getElementById(id);
    if (!el) return;

    if (mostrar) {
        el.classList.remove("d-none");
    } else {
        el.classList.add("d-none");
    }
}




// ------------------------------- 
// para permitir o proprio email e impedir duplicado
// =======================================================
// Validação de e-mail (EDIÇÃO)
// =======================================================
function validarEmailEdicao(email) {

    let re = /\S+@\S+\.\S+/;
    let retorno = true;

    // Se não for válido
    if (!re.test(email)) {
        $("#email").val('');
        MostrarMensagem(-5); // email inválido
        retorno = false;
    }

    return retorno;
}











