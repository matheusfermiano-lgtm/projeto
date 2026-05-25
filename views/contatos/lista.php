<div class="card">
    <h2>Lista de Contatos</h2>
    <a href="index.php?pagina=contato_form" class="btn btn-primary">Adicionar Novo Contato</a>
    
    <div class="table-container">
        <table border="1">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($contatos)): ?>
                    <?php foreach ($contatos as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['nome']); ?></td>
                        <td><?php echo htmlspecialchars($c['email']); ?></td>
                        <td><?php echo htmlspecialchars($c['telefone']); ?></td>
                        <td>
                            <a href="index.php?pagina=contato_editar&id=<?= $c['id'] ?>" class="btn-editar">Editar</a>
                            <a href="index.php?acao=excluir_contato&id=<?php echo $c['id']; ?>" class="btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Nenhum contato encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>