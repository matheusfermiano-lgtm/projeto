<?php
require_once "config/database.php";

class clienteDAO {
    private $conn; 

    // Construtor: obtém a conexão
    public function __construct() {
        $this->conn = database::getConexao();
    }

    //CREATE - insere uma Cliente no banco
    public function create(cliente $c) {
        $sql = "INSERT INTO clientes (nome, cpf, email, telefone, endereco, imagem) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),
            $c->getCPF(),
            $c->getEmail(),
            $c->getTelefone(),
            $c->getEndereco(),
            $c->getImagem()
        ]);
        
        $c->setId($this->conn->lastInsertId());
        return $c; 
    }

    // READ — Busca Cliente por ID
    public function read($id) {
        $sql = "SELECT * FROM clientes WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) return null;
            $c = new cliente($dados['nome'], $dados['cpf'], $dados['email'], $dados['telefone'], $dados['endereco'], $dados['imagem']);
            $c->setId($dados['id']);
            return $c;
    }

    // READ ALL — Retorna array de objetos Cliente
    public function readAll() {
        $sql = "SELECT * FROM clientes ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $clientes = [];

        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $c = new cliente(
                $dados['nome'],
                $dados['cpf'],
                $dados['email'],
                $dados['telefone'],
                $dados['endereco'],
                $dados['imagem']
            );

            $c->setId($dados['id']);
            $clientes[] = $c;
        }
        
        return $clientes;
    }

    // UPDATE — Atualiza dados de uma Pessoa
    public function update(cliente $c) {
        $sql = "UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ?, imagem = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),
            $c->getCPF(),
            $c->getEmail(),
            $c->getTelefone(),
            $c->getEndereco(),
            $c->getImagem(),
            $c->getId()
        ]);
        return $c;
    }

    // DELETE — Remove uma Pessoa do banco
    
    public function delete(cliente $c) {
        $sql = "DELETE FROM clientes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$c->getId()]);
        return $c;
    }

    //  NOVO: DELETE por ID (sem precisar criar um objeto Pessoa)
    public function deleteById($id) {
        $sql = "DELETE FROM clientes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }

}
?>