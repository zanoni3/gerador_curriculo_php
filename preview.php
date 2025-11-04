<?php
include('includes/header.php');

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$linkedin = $_POST['linkedin'] ?? '';
$idade = $_POST['idade'] ?? '';
$cargos = $_POST['cargo'] ?? [];
$empresas = $_POST['empresa'] ?? [];
$periodos = $_POST['periodo'] ?? [];
$descricoes = $_POST['descricao'] ?? [];
$habilidades = $_POST['habilidades'] ?? [];
?>

<div class="bg-white p-10 rounded-xl shadow max-w-3xl mx-auto">
  <h2 class="text-3xl font-bold mb-6 text-center">Pré-visualização do Currículo</h2>

  <h3 class="text-2xl font-semibold mb-2"><?= htmlspecialchars($nome) ?></h3>
  <p class="text-gray-600 mb-2">
    <strong>E-mail:</strong> <?= htmlspecialchars($email) ?><br>
    <strong>Telefone:</strong> <?= htmlspecialchars($telefone) ?><br>
    <strong>Endereço:</strong> <?= htmlspecialchars($endereco) ?><br>
    <strong>LinkedIn/GitHub:</strong> <?= htmlspecialchars($linkedin) ?><br>
    <strong>Idade:</strong> <?= htmlspecialchars($idade) ?>
  </p>

  <hr class="my-4">

  <h3 class="text-xl font-semibold mb-2">Experiência Profissional</h3>
  <?php if (!empty($cargos)): ?>
    <ul class="list-disc list-inside">
      <?php for ($i = 0; $i < count($cargos); $i++): ?>
        <li>
          <strong><?= htmlspecialchars($cargos[$i]) ?></strong> —
          <?= htmlspecialchars($empresas[$i] ?? '') ?> (<?= htmlspecialchars($periodos[$i] ?? '') ?>)
          <p class="text-gray-600"><?= htmlspecialchars($descricoes[$i] ?? '') ?></p>
        </li>
      <?php endfor; ?>
    </ul>
  <?php else: ?>
    <p>Nenhuma experiência adicionada.</p>
  <?php endif; ?>

  <hr class="my-4">

  <h3 class="text-xl font-semibold mb-2">Habilidades</h3>
  <?php if (!empty($habilidades)): ?>
    <ul class="list-disc list-inside">
      <?php foreach ($habilidades as $h): ?>
        <li><?= htmlspecialchars($h) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p>Nenhuma habilidade adicionada.</p>
  <?php endif; ?>
</div>

<div class="text-center mt-6">
  <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Gerar PDF</button>
  <a href="criar.php" class="ml-4 bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Editar Dados</a>
</div>
</main></body></html>
