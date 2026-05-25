<div class="form-container">
    <h2>Novo Contato</h2>
    <form action="index.php?acao=salvar_contato" method="POST">
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
        </div>

        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="exemplo@email.com">
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Contato</button>
            <a href="index.php?pagina=contatos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>