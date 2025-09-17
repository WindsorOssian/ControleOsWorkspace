function MostrarMensagem(ret) {
    // console.log(ret);  comando para testar o console na pagina anônima

    // Porém com '' nos case gera um problema no php, para corrigir utilizamos o if
    if (ret == 1) {
        toastr.success('Ação realizada com sucesso.');
    } else if (ret == 0) {
        toastr.warning('Preencher os campos obrigatórios.');
    } else if (ret == -1) {
        toastr.error('Ocorreu um erro na operação.');
    } else if (ret == -2) {
        toastr.error('CEP não encontrado.');
    } else if (ret == -3) {
        toastr.error('Formato de CEP inválido.');
    } else if (ret == -4) {
        toastr.error('CPF inválido.');
    } else if (ret == -5) {
        toastr.error('E-MAIL inválido.');
    } else if (ret == -6) {
        toastr.error('E-MAIL já cadastrado.');
    } else if (ret == -7) {
        toastr.info('Nenhum resultado encontrado.');
    } else if (ret == -8) {
        toastr.error('Usuário não encontrado!');
    }








}



// switch (ret) {
//     case '-1':
//         toastr.error('Ocorreu um erro na operação.')
//         break;

//     case '0':
//         toastr.warning('Preencher os campos obrigatórios.')
//         break;

//     case '1': // Precisa colocar entre '' por o echo le como string caso não tenha
//         toastr.success('Ação realizada com sucesso.')
//         break;
// }