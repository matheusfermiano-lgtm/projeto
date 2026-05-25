<?php if (!empty($mensagem)): ?>
    <div class="alert alert-<?= $tipoMensagem ?>">
        <?= $mensagem ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h2>Novo Cliente</h2>
    <form action="index.php?acao=salvar_cliente" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
        </div>

        <div class="form-group">
            <label for="cpf">CPF:</label>
            <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00">
        </div>

        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="exemplo@email.com">
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" placeholder="(00) 00000-0000">
        </div>

        <div class="form-group">
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" placeholder="Digite o endereço completo">
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Cliente:</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
        </div>


        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Cliente</button>
            <a href="index.php?pagina=clientes" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>