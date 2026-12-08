<?php

class Pessoa
{
    protected string $nome;
    protected int $idade;

    public function __construct(string $nome, int $idade)
    {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function apresentar(): void
    {
        echo "Meu nome é {$this->nome} e tenho {$this->idade} anos.";
    }
}

class Aluno extends Pessoa
{
    private string $turma;

    public function __construct(string $nome, int $idade, string $turma)
    {
        parent::__construct($nome, $idade);
        $this->turma = $turma;
    }

    public function apresentar(): void
    {
        parent::apresentar();
        echo " Sou aluno da turma {$this->turma}.<br>";
    }
}

class Professor extends Pessoa
{
    private string $disciplina;

    public function __construct(string $nome, int $idade, string $disciplina)
    {
        parent::__construct($nome, $idade);
        $this->disciplina = $disciplina;
    }

    public function apresentar(): void
    {
        parent::apresentar();
        echo " Sou professor de {$this->disciplina}.<br>";
    }
}

$aluno = new Aluno("Mylle", 17, "2º A");
$aluno->apresentar();

$professor = new Professor("Otavio", 35, "Programação");
$professor->apresentar();