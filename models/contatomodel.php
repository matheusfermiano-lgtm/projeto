<?php

function listarContatos($pdo) {
    $stmt = $pdo->query("SELECT * FROM contatos ORDER BY nome ASC");
    return $stmt->fetchAll();
}


function salvarContato($pdo, $nome, $email, $telefone) {
    $sql = "INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$nome, $email, $telefone]);
}

function buscarContatoPorId($conexao, $id) {
    $sql = "SELECT * FROM contatos WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function atualizarContato($conexao, $id, $nome, $email, $telefone) {
    try {
        $sql = "UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $email, $telefone, $id]);
    } catch (PDOException $e) {
        return false;
    }
}

function excluirContato($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM contatos WHERE id = ?");
    return $stmt->execute([$id]);
}