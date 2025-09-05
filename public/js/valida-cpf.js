document.addEventListener("DOMContentLoaded", function () {
    const cpfInput = document.getElementById("cpf");
    const cpfError = document.getElementById("cpf-error");

    // Máscara de CPF ao digitar
    cpfInput.addEventListener("input", function () {
        let value = cpfInput.value.replace(/\D/g, "").slice(0, 11); // remove tudo que não for número

        if (value.length > 9) {
            value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, "$1.$2.$3-$4");
        } else if (value.length > 6) {
            value = value.replace(/(\d{3})(\d{3})(\d{1,3})/, "$1.$2.$3");
        } else if (value.length > 3) {
            value = value.replace(/(\d{3})(\d{1,3})/, "$1.$2");
        }

        cpfInput.value = value;
    });

    // Validação do CPF ao enviar o formulário
    const form = cpfInput.closest("form");

    form.addEventListener("submit", function (e) {
        const rawCPF = cpfInput.value.replace(/\D/g, '');

        if (!validarCPF(rawCPF)) {
            e.preventDefault();
            cpfError.classList.remove("d-none");
            cpfInput.classList.add("is-invalid");
            cpfInput.focus();
        } else {
            cpfError.classList.add("d-none");
            cpfInput.classList.remove("is-invalid");
        }
    });

    function validarCPF(cpf) {
        if (cpf.length !== 11 || /^(\d)\1+$/.test(cpf)) return false;

        let soma = 0, resto;

        for (let i = 1; i <= 9; i++) soma += parseInt(cpf[i - 1]) * (11 - i);
        resto = (soma * 10) % 11;
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(cpf[9])) return false;

        soma = 0;
        for (let i = 1; i <= 10; i++) soma += parseInt(cpf[i - 1]) * (12 - i);
        resto = (soma * 10) % 11;
        if (resto === 10 || resto === 11) resto = 0;
        return resto === parseInt(cpf[10]);
    }
});
