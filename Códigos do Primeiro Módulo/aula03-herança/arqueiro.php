<?php

require_once '03-personagem.php';

class Arqueiro extends Personagem {
    protected string $armadura;
    protected string $arma;
    protected string $montaria;
    private int $flechas;

    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, string $armadura, string $arma, string $montaria, int $flechas) {
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);

        $this->armadura = $armadura;
        $this->arma = $arma;
        $this->montaria = $montaria;
        $this->flechas = $flechas;
    }

    public function atirar(Personagem $alvo) {
        if ($this->flechas <= 0) {
            echo "{$this->nome} está sem flechas! <br>";
            return;
        }

        $this->flechas--;

        echo "{$this->classe} {$this->nome} atira uma flecha em {$alvo->classe} {$alvo->nome}. <br>";

        $alvo->receberDano(30);
    }
}