<div class="form-container">
    <h2>Editar Contato</h2>

    <form action="index.php?acao=atualizar_contato" method="POST">
        

        <input type="hidden" name="id" value="<?= $contato['id'] ?>">

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($contato['nome']) ?>" required>
        </div>

        <div class="form-group">
            <label>E-mail:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($contato['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?= htmlspecialchars($contato['telefone']) ?>">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Alterações</button>
            <a href="index.php?pagina=contatos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>