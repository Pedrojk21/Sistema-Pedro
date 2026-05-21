<?php

class Professor {
    private $nome;
    private $especialidade;

    public function __construct($nome, $especialidade) {
        $this->nome = $nome;
        $this->especialidade = $especialidade;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEspecialidade() {
        return $this->especialidade;
    }
}
?>
