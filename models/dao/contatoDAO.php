<?php
require_once "config/database.php";


class contatoDAO {
    private $conn; 

    // Construtor: obtém a conexão
    public function __construct() {
        $this->conn = database::getConexao();
    }

    //CREATE - insere uma Pessoa no banco
    public function create(Contato $c) {
        $sql = "INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),
            $c->getEmail(),
            $c->getTelefone()
        ]);
        
        $c->setId($this->conn->lastInsertId());
        return $c; 
    }

    // READ — Busca Contato por ID
    public function read($id) {
        $sql = "SELECT * FROM contatos WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) return null;
            $c = new Contato($dados['nome'], $dados['email'], $dados['telefone']);
            $c->setId($dados['id']);
            return $c;
    }

    // READ ALL — Retorna array de objetos Contato
    public function readAll() {
        $sql = "SELECT * FROM contatos ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $contatos = [];

        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $c = new Contato(
                $dados['nome'],
                $dados['email'],
                $dados['telefone']
            );

            $c->setId($dados['id']);
            $contatos[] = $c;
        }
        
        return $contatos;
    }

    // UPDATE — Atualiza dados de uma Contato
    public function update(Contato $c) {
        $sql = "UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),
            $c->getEmail(),
            $c->getTelefone(),
            $c->getId()
        ]);
        return $c;
    }


    //DELETE por ID (sem precisar criar um objeto Contato)
    public function deleteById($id) {
        $sql = "DELETE FROM contatos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }

}
?>