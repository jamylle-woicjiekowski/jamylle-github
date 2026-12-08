<?php 

require_once "01-guerreiro.php";

class Naruto extends Guerreiro {

    private int $defesa;

    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, string $armadura, string $arma, string $montaria, int $forca, int $defesa = 0){
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas, $armadura, $arma, $montaria, $forca);

        $this->defesa = $defesa;
    
    }

    public function receberDano(int $Dano): void {
        $danoReal = $Dano - $this->defesa;
        if ($danoReal < 1 ){
            $danoReal = 1;
        }

        echo "A defesa de {$this->nome} segura {$this->defesa} de dano. <br>";
        
        parent::receberDano($danoReal);
        }

    

    
}