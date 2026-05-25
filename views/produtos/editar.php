<div class="form-container">
    <h2>Editar Produto</h2>
    <form action="index.php?acao=atualizar_produto" method="POST">
        
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">

        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição:</label>
            <input type="text" name="descricao" id="descricao" value="<?= htmlspecialchars($produto['descricao']) ?>" required>
        </div>

        <div class="form-group">
            <label for="preco">Preço:</label>
            <input type="number" name="preco" id="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required>
        </div>

        <div class="form-group">
            <label for="estoque">Quantidade:</label>
            <input type="number" name="estoque" id="estoque" value="<?= htmlspecialchars($produto['estoque']) ?>" required>
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Produto:</label>
            <input type="file" name="imagem" id="imagem" accept="image/*">


        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Alterações</button>
            <a href="index.php?pagina=produtos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>