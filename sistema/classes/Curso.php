<?php

require_once "Professor.php";
require_once "Aluno.php";

class Curso {
    private $nome;
    private $cargaHoraria;
    private $professor;
    private $alunos = [];

    public function __construct($nome, $cargaHoraria, $professor) {
        $this->nome = $nome;
        $this->cargaHoraria = $cargaHoraria;
        $this->professor = $professor;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getCargaHoraria() {
        return $this->cargaHoraria;
    }

    public function getProfessor() {
        return $this->professor;
    }

    public function getAlunos() {
        return $this->alunos;
    }

    public function adicionarAluno($aluno) {
        $this->alunos[] = $aluno;
    }

    public function totalAlunos() {
        return count($this->alunos);
    }
}
?>
