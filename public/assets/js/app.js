document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('input[name="cnpj"], input[name="cpf"], input[name="phone"]').forEach((input) => {
    input.addEventListener('input', () => {
      input.value = input.value.replace(/[^\d\-\.\/\(\)\s]/g, '');
    });
  });
});
