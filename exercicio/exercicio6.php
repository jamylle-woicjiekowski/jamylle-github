<?php

   class Animal
{
      protected string $nome;

      public function __construct(string $nome)
    {
        $this->nome = $nome;
    }

      public function falar()
    {
        echo "{$this->nome} diz: glub glub 🐠 <br>";
    }
}

class Cachorro extends Animal
{
      public function falar()
    {
        echo "{$this->nome} diz: au-au, au-au 🐶<br>";
    }
}

  class Gato extends Animal
{
    public function falar()
    {
        echo "{$this->nome} diz: miau, miau, miau 🐈 <br>";
    }
}

class Vaca extends Animal
{
    public function falar()
    {
        echo "{$this->nome} diz: muu muu 🐮<br>";
    }
}

$sitio = [
    new Cachorro("Cachorro"),
    new Gato("Gato"),
    new Vaca("Vaca"),
    new Animal("Peixe")
];

   foreach ($sitio as $animal) {
    $animal->falar();
}