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
