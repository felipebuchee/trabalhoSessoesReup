<?php

class Aluno {
    private $nome;
    private $idade;
    private $turma;
    private $curso;

    public function __construct($nome, $idade, $turma, $curso) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->turma = $turma;
        $this->curso = $curso;
    }

    /**
     * Get the value of nome
     */
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome($nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of idade
     */
    public function getIdade()
    {
        return $this->idade;
    }

    /**
     * Set the value of idade
     */
    public function setIdade($idade): self
    {
        $this->idade = $idade;

        return $this;
    }

    /**
     * Get the value of turma
     */
    public function getTurma()
    {
        return $this->turma;
    }

    /**
     * Set the value of turma
     */
    public function setTurma($turma): self
    {
        $this->turma = $turma;

        return $this;
    }

    /**
     * Get the value of curso
     */
    public function getCurso()
    {
        return $this->curso;
    }

    /**
     * Set the value of curso
     */
    public function setCurso($curso): self
    {
        $this->curso = $curso;

        return $this;
    }
}