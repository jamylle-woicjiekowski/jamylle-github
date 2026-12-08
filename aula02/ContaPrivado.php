<?php 

class ContaBancaria {

    private string $titular;
    private float $saldo;
    
    
// Chamado sempre no momento de instanciar um objeto
    public function __construct(string $titular, float $saldoInicial){
        $this->titular = $titular;
        $this->saldo = $saldoInicial;
        
    }
    public function depositar(float $valor){
        $this->saldo += $valor;
        echo "Depósito de R$ {$valor} realizado. <br><br>";
    }

    public function sacar(float $valor){
        if($valor > $this->saldo ) {
            echo "saldo Insuficiente para sacar R$ {$valor}. <br><br>";
        } else {
            $this->saldo -=$valor;
            echo "Saque de R$ {$valor} realizado <br><br>";
        }
    }

    public function exibirSaldo(){
        echo "saldo de {$this->titular}: R$ {$this->saldo} <br><br>";
    }
    
    public function getSaldo() : float {
        return $this->saldo;
    }
}