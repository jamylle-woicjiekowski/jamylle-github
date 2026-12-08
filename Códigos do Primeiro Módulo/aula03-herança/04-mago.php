 <?php


require_once '03-personagem.php';

class Mago extends Personagem {
 
    protected int $energia; // Mana/Energia são a mesma coisa

public function __construct(string $nome, int $vida, string $classe, string $habilidades, string $fraquezas , int $energia){
// constructor da classe Mago, que herda os atributos da classe Personagem    

// parent referencia a classe pai, ou seja, Personagem
parent::__construct($nome, $vida, $classe, $habilidades, $fraquezas);

// puxei o atributo energia da classe Mago 
    $this->energia = $energia;
}



    public function lancarFeitico(Personagem $alvo): void {
         
    
        if ($this->energia < 20) {
         echo "{$this->nome} não tem energia suficiente para lançar um feitiço! <br>";
            return; 
     }

     // vai subtrair 20 da energia do mago a cada vez que ele lançar um feitiço
            $this->energia -= 20;
            // removendo energia do mago a cada vez que ele lança um feitiço
        
        echo "{$this->nome} lança um feitiço no {$alvo->classe} {$alvo->nome}! <br>";
        $alvo->receberDano(20); 
  
        $this->energia -= 20;
        // 
        // chamando a função receberDano do objeto alvo, passando 20 como parâmetro
}




public function beberPocao(int $cura = 20):void{
    
$this->vida += $cura;

    echo "{$this->nome} bebeu uma poção e recuperou {$cura}. Agora tem {$this->vida}. <br>";

}






}  
