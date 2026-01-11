$(document).ready(function () {
    
    // -----------------------------------------------------------------
    // 1. CONFIGURAÇÃO DA MÁSCARA DINÂMICA DE TELEFONE (SPMASK)
    //    Esta sintaxe é mais robusta para lidar com os 14 e 15 caracteres.
    // -----------------------------------------------------------------
    var SPMaskBehavior = function (val) {
        // Se a string (sem pontuação) tiver 11 dígitos, aplica o formato de celular.
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    };
    
    var spOptions = {
        // O `clearIfNotMatch: true` pode ser útil, mas pode limpar números válidos. 
        // Vamos manter a validação no focusout para ter mais controle.
        onKeyPress: function(val, e, field, options) {
            field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };
    
    // Aplica a Máscara Dinâmica APENAS à classe .cel
    $('.cel').mask(SPMaskBehavior, spOptions);
    
    
    // -----------------------------------------------------------------
    // 2. DEFINIÇÃO DAS DEMAIS MÁSCARAS FIXAS
    // -----------------------------------------------------------------
    
    $('.date').mask('00/00/0000');
    $('.time').mask('00:00:00');
    $('.date_time').mask('00/00/0000 00:00:00');
    $('.cep').mask('00000-000');
    $('.cnpj').mask('00.000.000/0000-00');
    $('.tel').mask('(00) 0000-0000');
    
    // Removida: A linha $('.cel').mask('(00) 00000-0000'); para evitar conflito.
    
    $('.phone_us').mask('(000) 000-0000');
    $('.mixed').mask('AAA 000-S0S');
    
    // Máscaras com preenchimento reverso
    $('.cpf').mask('000.000.000-00', {reverse: true});
    $('.dinheiro').mask('00000000.00', {reverse: true});
    $('.porcentagem').mask('00.00', {reverse: true});
    $('.money').mask('000.000.000.000.000,00', {reverse: true});
    
    
    // -----------------------------------------------------------------
    // 3. VALIDAÇÕES DE FOCO (focusout) - Impede o salvamento incompleto
    // -----------------------------------------------------------------
    
    // Validação para o campo Telefone (#telefone)
    $("#telefone").focusout(function () {
        var length = $(this).val().length;
        // Limpa se o campo não estiver vazio E for menor que 14 caracteres (mínimo fixo)
        if (length > 0 && length < 14) {
            $(this).val(''); 
        }
    });

    // Demais validações originais
    $(".telpree").focusout(function () {
        if ($('#telcel').val().length < 14)
            $('#telcel').val('');
    });
    
    $(".datapree").focusout(function () {
        if ($('.date').val().length < 10)
            $('.date').val('');
    });
    
    // -----------------------------------------------------------------
    // 4. BLOQUEIO DE CARACTERES - Permite apenas números (0-9) e Backspace
    // -----------------------------------------------------------------
    
    $('.num').keypress(function (event) {
        var tecla = (window.event) ? event.keyCode : event.which;
        if ((tecla > 47 && tecla < 58))
            return true;
        else {
            if (tecla != 8) 
                return false;
            else
                return true;
        }
    });
});