<div class="card">
    <h2>Lista de Clientes</h2>
    <a href="index.php?pagina=cliente_form" class="btn btn-primary">Adicionar Novo Cliente</a>
    <div class="table-container">
        <table border="1">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($clientes)): foreach ($clientes as $cl): ?>
                <tr>
                    <td>
                        <?php 
                            $fotoCliente = (!empty($cl['imagem']) && file_exists('uploads/' . $cl['imagem'])) 
                                        ? 'uploads/' . $cl['imagem'] 
                                        : 'uploads/nouser.png'; 
                        ?>
                        <img src="<?= $fotoCliente ?>" width="40" height="40" style="border-radius: 50%;">
                    </td>
                    <td><?= htmlspecialchars($cl['nome']) ?></td>
                    <td><?= htmlspecialchars($cl['cpf']) ?></td>
                    <td><?= htmlspecialchars($cl['email']) ?></td>
                    <td><?= htmlspecialchars($cl['telefone']) ?></td>
                    <td><?= htmlspecialchars($cl['endereco']) ?></td>
                    <td>
                        <a href="index.php?pagina=cliente_editar&id=<?= $cl['id'] ?>" class="btn-editar">Editar</a>
                        <a href="index.php?acao=excluir_cliente&id=<?= $cl['id'] ?>"  class="btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="7">Nenhum cliente encontrado.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>