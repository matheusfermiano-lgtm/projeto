<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $p = new Produto(
      filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'imagem', FILTER_SANITIZE_URL),
      filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT),
      filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT)
    );
    $dao = new ProdutoDAO();
    $dao->create($p);
    $mensagem = " Produto salvo com ID: {$p->getId()}";
  } catch (Exception $e) {
    $erro = " Erro: " . $e->getMessage();
  }
}

if (!isset($produtos)) {
  $produtos = [];
}
?>
<div class="card">
    <a href="index.php?pagina=produto_form" class="btn btn-primary">Adicionar Produto</a>
  <div class="table-container">
    <table border="1" >
      <thead>
        <tr>
            <th>Imagem</th>
            <th>Nome</th>
            <th>descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($produtos as $p): ?>
        <tr>
            <td><img src="<?= $p->getImagem() ?>" alt="<?= $p->getNome() ?>" width="50"></td>
            <td><?= $p->getNome() ?></td>
            <td><?= $p->getDescricao() ?></td>
            <td><?= $p->getPreco() ?></td>
            <td><?= $p->getEstoque() ?></td>
            <td>
                <a href="index.php?pagina=produto_editar&id=<?= $p->getId() ?>" class="btn-editar">Editar</a>
                <a href="index.php?pagina=produto_excluir&id=<?= $p->getId() ?>"  class="btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>