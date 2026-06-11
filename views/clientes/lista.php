<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $p = new Cliente(
      filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_URL),
      filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
      filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'imagem', FILTER_SANITIZE_URL)
    );

    $dao = new ClienteDAO();
    $dao->create($p);
    $mensagem = " Cliente salvo com ID: {$p->getId()}";
  } catch (Exception $e) {
    $erro = " Erro: " . $e->getMessage();
  }
}

if (!isset($clientes)) {
  $clientes = [];
}
?>
<div class="card">
    <a href="index.php?pagina=cliente_form" class="btn btn-primary">Adicionar Cliente</a>
  <div class="table-container">
    <table border="1">
      <thead>
        <tr>
            <th>Imagem</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($clientes as $c): ?>
        <tr>
            <td>
                <?php if ($c->getImagem()): ?>
                    <img src="uploads/<?= $c->getImagem() ?>" alt="Foto" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                <?php else: ?>
                    <img src="assets/img/sem-foto.png" width="50">
                <?php endif; ?>
            </td>
            <td><?= $c->getNome() ?></td>
            <td><?= $c->getCPF() ?></td>
            <td><?= $c->getEmail() ?></td>
            <td><?= $c->getTelefone() ?></td>
            <td><?= $c->getEndereco() ?></td>
            <td>
                <a href="index.php?pagina=cliente_editar&id=<?= $c->getId() ?>" class="btn-editar">Editar</a>
                <a href="index.php?acao=excluir_cliente&id=<?= $c->getId() ?>" class="btn-danger" onclick="return confirm('Tu tem Certeza?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

