<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $imagem = null;
    if (!empty($_FILES['imagem']['name'])) {
      $imagem = basename($_FILES['imagem']['name']);
    }

    $p = new Produto(
      filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS),
      filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT),
      filter_input(INPUT_POST, 'estoque', FILTER_VALIDATE_INT),
      $imagem
    );
    $dao = new ProdutoDAO();
    $dao->create($p);
    $mensagem = "Produto salvo com ID: {$p->getId()}";
  } catch (Exception $e) {
    $erro = "Erro: " . $e->getMessage();
  }
}
?>
<?php if (!empty($mensagem)): ?>
    <div class="alert alert-<?= $tipoMensagem ?>">
        <?= $mensagem ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h2>Novo Produto</h2>
    <form action="index.php?acao=salvar_produto" method="POST" enctype="multipart/form-data">
         <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required placeholder="Digite o nome do produto">
        </div>

        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <input type="text" id="descricao" name="descricao" required placeholder="Digite a descrição do produto">
        </div>

        <div class="form-group">
            <label for="preco">Preço:</label>
            <input type="number" id="preco" name="preco" step="0.01" required placeholder="0.00">
        </div>

        <div class="form-group">
            <label for="estoque">Estoque:</label>
            <input type="number" id="estoque" name="estoque" required placeholder="0">
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Produto:</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Produto</button>
            <a href="index.php?pagina=produtos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>