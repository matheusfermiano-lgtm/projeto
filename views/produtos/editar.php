<?php
$id = isset($produto) ? htmlspecialchars((string) $produto->getId()) : '';
$nome = isset($produto) ? htmlspecialchars((string) $produto->getNome()) : '';
$descricao = isset($produto) ? htmlspecialchars((string) $produto->getDescricao()) : '';
$preco = isset($produto) ? htmlspecialchars((string) $produto->getPreco()) : '';
$estoque = isset($produto) ? htmlspecialchars((string) $produto->getEstoque()) : '';
?>

<div class="form-container">
    <h2>Editar Produto</h2>
    <form action="index.php?acao=atualizar_produto" method="POST">
        
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?= $nome ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <input type="text" name="descricao" id="descricao" value="<?= $descricao ?>" required>
        </div>

        <div class="form-group">
            <label for="preco">Preço:</label>
            <input type="number" name="preco" id="preco" value="<?= $preco ?>" required>
        </div>

        <div class="form-group">
            <label for="estoque">Quantidade:</label>
            <input type="number" name="estoque" id="estoque" value="<?= $estoque ?>" required>
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Produto:</label>
            <input type="file" name="imagem" id="imagem" accept="image/*">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Alterações</button>
            <a href="index.php?pagina=produtos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>