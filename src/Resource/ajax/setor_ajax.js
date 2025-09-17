// function AlocarEquipamentos(formID) {


    
//     if (NotificarCampos(formID)) {

//         $.ajax({
//             beforeSend: function () {
//                 Load();
//             },
//             type: "post",
//             url: BASE_URL_DATAVIEW('setor_dataview'),
//             data:{
//                 btn_gravar: 'ajx',
//                 setor: $("#setor").val(),
//                 equipamento: $("#equipamento").val()
//             },
//             success: function (ret) {
//                 MostrarMensagem(ret);
//                 // LimparNotificacoes(formID);

//                 if ($("#id_equipamento").val() == "") {
//                     LimparNotificacoes(formID);
//                 } else {
//                     setTimeout(function() {
//                         window.location.href = 'consultar_equipamento.php';
//                     }, 1500); // 1500 milissegundos = 1,5 segundos
//                 }

//             },
//             complete: function () {
//                 RemoverLoad();
//             }

//         })

//     }

// }

function CarregarSetores(){
    $.ajax({

        beforeSend: function (){
            Load();
        },
        type: "post",
        url: BASE_URL_DATAVIEW("setor_dataview"),
        data:{
            consultar_setor: 'ajx' // Precisa ser igual ao setor dataview, if (isset($_POST['consultar_setor'])) {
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