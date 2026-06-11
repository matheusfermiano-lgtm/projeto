<?php
$id = isset($contato) ? htmlspecialchars((string) $contato->getId()) : '';
$nome = isset($contato) ? htmlspecialchars((string) $contato->getNome()) : '';
$email = isset($contato) ? htmlspecialchars((string) $contato->getEmail()) : '';
$telefone = isset($contato) ? htmlspecialchars((string) $contato->getTelefone()) : '';
?>

<div class="form-container">
    <h2>Editar Contato</h2>

    <form action="index.php?acao=atualizar_contato" method="POST">
        

        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= $nome ?>" required>
        </div>

        <div class="form-group">
            <label>E-mail:</label>
            <input type="email" name="email" value="<?= $email ?>" required>
        </div>

        <div class="form-group">
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?= $telefone ?>">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Alterações</button>
            <a href="index.php?pagina=contatos" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>