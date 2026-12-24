</main>
<footer class="footer">SERCON Serviços Contábeis • Petrolina - PE</footer>
<script>
document.querySelectorAll('[data-cnpj]').forEach((field) => {
  const maskCnpj = (value) => {
    const d = value.replace(/\D/g, '').slice(0, 14);
    return d.replace(/^(\d{2})(\d)/, '$1.$2')
      .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
      .replace(/\.(\d{3})(\d)/, '.$1/$2')
      .replace(/(\d{4})(\d)/, '$1-$2');
  };
  field.addEventListener('input', () => {
    const start = field.selectionStart;
    field.value = maskCnpj(field.value);
    try { field.setSelectionRange(field.value.length, field.value.length); } catch (_) {}
  });
  field.value = maskCnpj(field.value);
});
</script>
</body>
</html>
