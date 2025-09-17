function CarregarTipos() {

    $.ajax({
        beforeSend: function () {
            Load(); // Exibe algum tipo de carregamento/loader antes da requisição iniciar
        },
        type: 'post', // Define o método HTTP como POST
        url: BASE_URL_DATAVIEW('equipamento_dataview'), // Define a URL para onde os dados serão enviados
        data: {
            carregar_tipos: 'ajx', // Dados enviados para o servidor, indicando que queremos carregar os tipos via AJAX
            tipo_id: $("#tipo_id").val()

        },
        success: function (dados) {
            // console.log(dados);
            $("#tipo").html(dados); // Quando a requisição for bem-sucedida, insere a resposta no elemento com id="tipo"
        },
        complete: function () {
            RemoverLoad(); // Remove o carregamento/loader após a requisição ser concluída
        }
    })


}

function CarregarModelos() {

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: 'post',
        url: BASE_URL_DATAVIEW('equipamento_dataview'),
        data: {
            carregar_modelos: 'ajx',
            modelo_id: $("#modelo_id").val()
        },
        success: function (dados) {
            $("#modelo").html(dados);
        },
        complete: function () {
            RemoverLoad();
        }

    })
}

function Excluir() {

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: 'post',
        url: BASE_URL_DATAVIEW('equipamento_dataview'),
        data: {
            btn_excluir: $('#tela').val() == 'tela_remover' ? 'remover_equipamento' : 'excluir',

            id_equipamento: $("#id_excluir").val()
        },
        success: function (ret) {
            MostrarMensagem(ret);
            if ($('#tela').val() == 'excluir')
                FiltrarEquipamentos();
            else
            CarregarEquipamentosAlocados($("#setor").val());
            FecharModal("modal-excluir");
        },
        complete: function () {
            RemoverLoad();
        }

    })

}

function GravarEquipamento(formID) {
    // Após alterar
    if (NotificarCampos(formID)) {

        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: 'post',
            url: BASE_URL_DATAVIEW('equipamento_dataview'),
            data: {
                btn_gravar: $("#id_equipamento").val() == "" ? 'cadastrar' : 'alterar',
                identificacao: $("#identificacao").val(),
                tipo: $("#tipo").val(),
                modelo: $("#modelo").val(),
                descricao: $("#descricao").val(),
                id_equipamento: $("#id_equipamento").val()
            },
            success: function (ret) {
                MostrarMensagem(ret);
                // LimparNotificacoes(formID);

                if ($("#id_equipamento").val() == "") {
                    LimparNotificacoes(formID);
                } else {
                    setTimeout(function () {
                        window.location.href = 'consultar_equipamento.php';
                    }, 1500); // 1500 milissegundos = 1,5 segundos
                }

            },
            complete: function () {
                RemoverLoad();
            }

        })

    }

}

function FiltrarEquipamentos() {
    // alert(id); Serve para testar se está retornando o id que foi usado no this.value

    let idTipo = $("#tipo").val();
    let idModelo = $("#modelo").val();

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: 'post',
        url: BASE_URL_DATAVIEW("equipamento_dataview"),
        data: {
            filtrar_equipamentos: 'ajax',
            tipo: idTipo,
            modelo: idModelo
        },

        success: function (dados) {
            $("#tableResult").html(dados);
            // alert(dados);
        },

        complete: function () {
            RemoverLoad();
        }
    })

}

function AlocarEquipamento(formID) {
    if (NotificarCampos(formID)) {
        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: "post",
            url: BASE_URL_DATAVIEW("equipamento_dataview"),
            data: {
                alocar_equipamento: 'ajx',
                id_equipamento: $("#equipamento").val(),
                id_setor: $("#setor").val()
            }, success: function (ret) {
                MostrarMensagem(ret);
                LimparNotificacoes(formID);
                CarregarEquipamentosNaoAlocados();

            }, complete: function () {
                RemoverLoad();
            }

        })
    }
}

function Descartar(formID) {
    if (NotificarCampos(formID)) {
        // Verifique se estão id da dataview e o modal     Dataview primeira coluna: btn_descarte, id_equipamento, motivo_descarte, data_descarte  Modal segunda coluna: #id_descarte, #motivo, #data_descarte
        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: 'post',
            url: BASE_URL_DATAVIEW('equipamento_dataview'),
            data: {
                btn_descarte: 'Descarte',
                id_equipamento: $("#id_descarte").val(),
                motivo_descarte: $("#motivo").val(),
                data_descarte: $("#data_descarte").val()

            },
            success: function (ret) {
                MostrarMensagem(ret);
                LimparNotificacoes(formID);
                FiltrarEquipamentos();
                FecharModal("modal-descarte");
            },
            complete: function () { // Fecha a modal
                RemoverLoad();
            }

        })

    }

}

function CarregarEquipamentosNaoAlocados() {

    $.ajax({
        beforeSend: function () {
            Load();
        },
        type: 'post',
        url: BASE_URL_DATAVIEW('equipamento_dataview'),
        data: { // o carregar_equipamentos_nao_alocados pegamos da equipamento_dataview na linha 165 no else if
            carregar_equipamentos_nao_alocados: 'ajx'
        },
        success: function (dados) {
            // o #equipamento pegamos no alocar_equipamento.php na linha 54
            $("#equipamento").html(dados);
        },
        complete: function () {
            RemoverLoad();
        }

    })
}

function CarregarEquipamentosAlocados(idSetor) {

    if (idSetor != '') {


        $.ajax({
            beforeSend: function () {
                Load();
            },
            type: 'post',
            url: BASE_URL_DATAVIEW('equipamento_dataview'),
            data: { 
                filtrar_equipamentos_alocados: 'ajx',
                id_setor: idSetor
            },
            success: function (dados) {
                
                $("#tableResult").html(dados);
                $("#divResultado").show(); // Item para esconder o campo
            },
            complete: function () {
                RemoverLoad();
            }

        })
    }else {
        $("#divResultado").hide(); // Item para esconder o campo
        $('#tableResult').html('');
    }
}

// Mudei para function e melhorei
// function ativarContadorCaracteres(idCampo) {
//     const $textarea = $('#' + idCampo);
//     const idContador = 'contador-' + idCampo;

//     // Detecta o limite pelo atributo maxlength
//     const limite = parseInt($textarea.attr('maxlength')) || 100; // fallback para 100 se não houver

//     // Cria o contador abaixo, se ainda não existir
//     if ($('#' + idContador).length === 0) {
//         $textarea.after(`<small id="${idContador}" class="form-text text-muted"></small>`);
//     }

//     const $contador = $('#' + idContador);

//     function atualizarContador() {
//         const restante = limite - $textarea.val().length;
//         $contador.text(`Restam ${restante} caracteres.`);

//         if (restante <= 20) {
//             $contador.attr('style', 'color: red !important;');
//         } else {
//             $contador.removeAttr('style');
//         }
//     }

//     // Garante que tenha maxlength definido no campo
//     $textarea.attr('maxlength', limite);

//     // Atualiza na digitação e ao carregar
//     $textarea.on('input', atualizarContador);
//     atualizarContador();
// }


