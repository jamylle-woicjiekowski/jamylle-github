<?php

require_once "04-mago.php";

class MagoTrovao extends Mago {
    
    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, int $energia){
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas, $energia);
    }

    public function lancaRaio(Personagem $alvo) {
        if($this->energia < 10) {
            echo "{$this->nome} está sem energia! <br>";
            return;
        }

        $this->energia -= 10;

        echo "{$this->nome} lança um raio em {$alvo->nome}!<br>";
        $alvo->receberDano(25);
    }
}