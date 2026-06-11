<?php
$id = isset($cliente) ? htmlspecialchars((string) $cliente->getId()) : '';
$nome = isset($cliente) ? htmlspecialchars((string) $cliente->getNome()) : '';
$cpf = isset($cliente) ? htmlspecialchars((string) $cliente->getCpf()) : '';
$email = isset($cliente) ? htmlspecialchars((string) $cliente->getEmail()) : '';
$telefone = isset($cliente) ? htmlspecialchars((string) $cliente->getTelefone()) : '';
$endereco = isset($cliente) ? htmlspecialchars((string) $cliente->getEndereco()) : '';
$imagem = isset($cliente) ? htmlspecialchars((string) $cliente->getImagem()) : '';
?>

<div class="form-container">
    <h2>Editar Cliente</h2>
    <form action="index.php?acao=atualizar_cliente" method="POST" enctype="multipart/form-data">
        
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="imagem_atual" value="<?= $imagem ?>">

        <div class="form-group">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" value="<?= $nome ?>" required>
        </div>

        <div class="form-group">
            <label for="cpf">CPF:</label>
            <input type="text" name="cpf" id="cpf" value="<?= $cpf ?>" required>
        </div>

        <div class="form-group">
            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" value="<?= $email ?>" required>
        </div>

        <div class="form-group">
            <label for="telefone">Telefone:</label>
            <input type="text" name="telefone" id="telefone" value="<?= $telefone ?>">
        </div>

        <div class="form-group">
            <label for="endereco">Endereço:</label>
            <input type="text" name="endereco" id="endereco" value="<?= $endereco ?>">
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Cliente:</label>
            <input type="file" name="imagem" id="imagem" accept="image/*">
        </div>

        <div class="btn-actions">
            <button type="submit" class="btn-submit">Salvar Alterações</button>
            <a href="index.php?pagina=clientes" class="link-cancel">Cancelar</a>
        </div>
    </form>
</div>