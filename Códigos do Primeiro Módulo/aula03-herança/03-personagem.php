<?php



class Personagem {
    protected string $nome;
    protected int $vida;
    protected string $classe;
    protected string $habilidades;
    protected string $fraquezas;
   


    public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas){
    
    $this->nome = $nome;
    $this->vida = $vida;
    $this->classe = $classe;
    $this->habilidades = $habilidades;
    $this->fraquezas = $fraquezas;

  }
  
  public function apresentar(): void {
    echo "{$this->nome} Entra na arena com {$this->vida} de vida <br>";
  }
  

    public function receberDano(int $dano): void {
    $this->vida -= $dano;
    if ($this->vida <= 0) {
      echo "{$this->nome} foi derrotado! <br>";
    } else {
          echo "{$this->nome} perdeu {$dano} de vida. Restam {$this->vida}.! <br>";
    }

   }


   public function atacar(Personagem $salvo): void {
    echo "{$this->nome} dá um soco em {$this->nome}. <br>";
    $alvo->receberDano(5);
      
   }
}
