<?php

class Contato {
  private $nome;
  private $email;
  private $telefone;
  private $id;

  public function __construct($nome, $email, $telefone, $id = null) {
    $this->setNome($nome);
    $this->setEmail($email);
    $this->setTelefone($telefone);
    $this->setId($id);
    
  }

  public function getNome()  { return $this->nome; }
  public function getEmail() { return $this->email; }
  public function getTelefone() { return $this->telefone; }
  public function getId() { return $this->id; }

  public function setNome($n)  { $this->nome = trim($n); }
  public function setEmail($e) { $this->email = trim($e); }
  public function setTelefone($t) { $this->telefone = trim($t); }
  public function setId($id)  { $this->id = $id; }


}?>