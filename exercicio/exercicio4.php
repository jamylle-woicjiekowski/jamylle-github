<?php

class Aluno
{
    private string $nome;
    private float $nota;

    public function __construct(string $nome)
    {
        $this->nome = $nome;
        $this->nota = 0;
    }

    public function setNota(float $nota): void
    {
        
        $this->nota = $nota;
    }

    public function getNota(): float
    {
        return $this->nota;
    }

    public function getSituacao(): string
    {
        return $this->nota >= 7 ? "Aprovado" : "Recuperação";
    }

    public function exibir(): void
    {
        echo "Nome: {$this->nome}, Nota: {$this->nota}, Situação: {$this->getSituacao()}<br>";
    }
}

$Bruna = new Aluno("Bruna");
$Bruna->setNota(10);

$Bella = new Aluno("Bella");
$Bella->setNota(5);

$Bruna->exibir();
$Bella->exibir();