<?php

function listarClientes($pdo) {
    $stmt = $pdo->query("SELECT * FROM clientes ORDER BY nome ASC");
    return $stmt->fetchAll();
}


function salvarCliente($conexao, $nome, $cpf, $email, $telefone, $endereco) {
    try {
        $sql = "INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $cpf, $email, $telefone, $endereco]);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            return "Este CPF já está cadastrado no sistema.";
        }
        return "Erro ao salvar: " . $e->getMessage();
    }
}
function buscarClientePorId($conexao, $id) {
    $sql = "SELECT * FROM clientes WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarCliente($conexao, $id, $nome, $cpf, $email, $telefone, $endereco, $imagem) {
    try {
        $sql = "UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ?, imagem = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $cpf, $email, $telefone, $endereco, $imagem, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function excluirCliente($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
    return $stmt->execute([$id]);
}