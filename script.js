// Calcular idade automaticamente
document.getElementById('nascimento').addEventListener('change', function() {
  const nasc = new Date(this.value);
  const hoje = new Date();
  let idade = hoje.getFullYear() - nasc.getFullYear();
  const mes = hoje.getMonth() - nasc.getMonth();
  if (mes < 0 || (mes === 0 && hoje.getDate() < nasc.getDate())) idade--;
  document.getElementById('idade').value = idade;
});

// Adicionar experiências dinamicamente
document.getElementById('addExperiencia').addEventListener('click', function() {
  const div = document.createElement('div');
  div.classList.add('border', 'p-3', 'rounded', 'bg-gray-50');
  div.innerHTML = `
    <input type="text" name="cargo[]" placeholder="Cargo" class="border p-2 rounded w-full mb-2">
    <input type="text" name="empresa[]" placeholder="Empresa" class="border p-2 rounded w-full mb-2">
    <input type="text" name="periodo[]" placeholder="Período" class="border p-2 rounded w-full mb-2">
    <textarea name="descricao[]" placeholder="Descrição das atividades" class="border p-2 rounded w-full"></textarea>
  `;
  document.getElementById('experiencias').appendChild(div);
});

// Adicionar habilidades dinamicamente
document.getElementById('addHabilidade').addEventListener('click', function() {
  const habilidade = document.getElementById('habilidade').value.trim();
  if (habilidade) {
    const li = document.createElement('li');
    li.textContent = habilidade;
    document.getElementById('listaHabilidades').appendChild(li);

    // Criar input oculto para enviar ao PHP
    const inputHidden = document.createElement('input');
    inputHidden.type = 'hidden';
    inputHidden.name = 'habilidades[]';
    inputHidden.value = habilidade;
    document.getElementById('formCurriculo').appendChild(inputHidden);

    document.getElementById('habilidade').value = '';
  }
});
