<?php include('includes/header.php'); ?>
<h2 class="text-3xl font-bold mb-6">Preencha as informações do seu currículo</h2>

<form id="formCurriculo" method="POST" action="preview.php" class="space-y-8">

  <!-- Dados Pessoais -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-xl font-semibold mb-4">Dados Pessoais</h3>
    <div class="grid grid-cols-2 gap-4">
      <input type="text" id="nome" name="nome" placeholder="Nome completo" required class="border p-2 rounded w-full">
      <input type="email" id="email" name="email" placeholder="E-mail" required class="border p-2 rounded w-full">
      <input type="tel" id="telefone" name="telefone" placeholder="Telefone" required class="border p-2 rounded w-full">
      <input type="text" id="endereco" name="endereco" placeholder="Endereço" class="border p-2 rounded w-full">
      <input type="text" id="linkedin" name="linkedin" placeholder="LinkedIn / GitHub" class="border p-2 rounded w-full">
      <input type="date" id="nascimento" name="nascimento" class="border p-2 rounded w-full">
      <input type="text" id="idade" name="idade" placeholder="Idade" readonly class="border p-2 rounded bg-gray-100">
    </div>
  </div>

  <!-- Experiência Profissional -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-xl font-semibold mb-4">Experiência Profissional</h3>
    <div id="experiencias" class="space-y-4"></div>
    <button type="button" id="addExperiencia" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Adicionar Experiência</button>
  </div>

  <!-- Habilidades -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-xl font-semibold mb-4">Habilidades</h3>
    <input type="text" id="habilidade" placeholder="Digite uma habilidade" class="border p-2 rounded w-full mb-3">
    <button type="button" id="addHabilidade" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Adicionar Habilidade</button>
    <ul id="listaHabilidades" class="mt-3 list-disc list-inside"></ul>
  </div>

  <div class="flex space-x-4">
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Pré-visualizar</button>
    <button type="reset" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Limpar Formulário</button>
  </div>
</form>

<script src="assets/js/script.js"></script>
</main></body></html>
