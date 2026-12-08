<?php 

require_once '03-personagem.php';

class Guerreiro  extends Personagem {
protected string $armadura;
protected string $arma;    
protected string $montaria;
protected int $forca;
    


public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas, string $armadura, string $arma, string $montaria, int $forca){
        // puxando os atributos da classe (Personagem) e adicionando os atributos da classe (Guerreiro)
    
        parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas); // puxando os atributos da classe (Personagem)

    $this->armadura = $armadura;
    $this->arma = $arma;
    $this->montaria = $montaria;
    $this->forca = $forca;

  }

  public function golpear(Personagem $alvo): void {
    // uma função de golpear que recebe um objeto da classe Personagem como parâmetro, ou seja, o alvo do golpe
    // void significa que a função não retorna nada, apenas executa uma ação

  echo "{$this->nome} golpeia o {$alvo->classe} {$alvo->nome}! <br>";
  $alvo->receberDano($this->forca); 
  // chamando a função receberDano do objeto alvo, passando a força do guerreiro como parâmetro
  


  }
  
  public function atacar(Personagem $alvo):void {
    echo "{$this->nome} golpeia {$alvo->nome} com um soco muito forte! <br>";
    $alvo->receberDano(10);

  }
  
}
