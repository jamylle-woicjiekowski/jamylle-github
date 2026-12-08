<?php

class Gato
{
    public string $nome;
    public int $idade;

    public function __construct(string $nome, int $idade)
    {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function miar() {
  
        echo "{$this->nome} está miando: Miau! <br>";
    }
}

$mimi = new Gato("Mimi", 3);
$tom = new Gato("Tom", 5);

$mimi->miar();
$tom->miar();
echo "Idade do Tom: {$tom->idade} anos <br>";
 