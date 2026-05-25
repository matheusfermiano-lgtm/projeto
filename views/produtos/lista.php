
<div class="card">
    <h2>Lista de Produtos</h2>
    <a href="index.php?pagina=produto_form" class="btn btn-primary">Adicionar Novo Produto</a>
    <div class="table-container">
        <table border="1">
            <thead>
                <tr>
                    <th>Imagem</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <div class="table-container">
        <tbody>
            <?php foreach ($produtos as $p): ?>
            <tr>
                <td>
                    <?php 
                        $caminhoFoto = (!empty($p['imagem']) && file_exists('uploads/' . $p['imagem'])) 
                                    ? 'uploads/' . $p['imagem'] 
                                    : 'uploads/noproduto.jpg'; 
                    ?>
                    <img src="<?= $caminhoFoto ?>" width="50" height="50" style="object-fit: cover;">
                </td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td><?= htmlspecialchars($p['descricao']) ?></td>
                <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($p['estoque']) ?></td>
                <td>
                    <a href="index.php?pagina=produto_editar&id=<?= $p['id'] ?>" class="btn-editar">Editar</a>
                    <a href="index.php?acao=excluir_produto&id=<?= $p['id'] ?>" class="btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
    </div>
</div>