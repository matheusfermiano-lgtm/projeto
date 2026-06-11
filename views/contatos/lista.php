<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $p = new Contato(
      filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
      filter_input(INPUT_POST, 'telefone', FILTER_VALIDATE_INT)
    );
    $dao = new ContatoDAO();
    $dao->create($p);
    $mensagem = " Pessoa salva com ID: {$p->getId()}";
  } catch (Exception $e) {
    $erro = " Erro: " . $e->getMessage();
  }
}

if (!isset($contatos)) {
  $contatos = [];
}
?>
<div class="card">
    <a href="index.php?pagina=contato_form" class="btn btn-primary">Adicionar Contato</a>
  <div class="table-container">
    <table border="1" >
      <thead>
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($contatos as $c): ?>
        <tr>

            <td><?= $c->getNome() ?></td>
            <td><?= $c->getEmail() ?></td>
            <td><?= $c->getTelefone() ?></td>
            <td>
                <a href="index.php?pagina=contato_editar&id=<?= $c->getId() ?>" class="btn-editar">Editar</a>
                <a href="index.php?acao=excluir_contato&id=<?= $c->getId() ?>" class="btn-danger" onclick="return confirm('Tu tem Certeza?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>