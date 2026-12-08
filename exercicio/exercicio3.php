<?php

class Carteira
{
    private float $saldo;

    public function __construct()
    {
        $this->saldo = 0;
    }

    public function depositar(float $valor): void
    {
        if ($valor <= 0) {
            echo "Valor inválido.<br>";
            return;
        }

        $this->saldo += $valor;
        echo "Depositou R$ {$valor}.<br>";
    }

    public function gastar(float $valor): void
    {
        if ($valor <= 0) {
            echo "Valor inválido.<br>";
            return;
        }

        if ($valor > $this->saldo) {
            echo "Saldo insuficiente.<br>";
            return;
        }

        $this->saldo -= $valor;
        echo "Gastou R$ {$valor}.<br>";
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

$carteira = new Carteira();
$carteira->depositar(100);
$carteira->gastar(20);
$carteira->gastar(100);
$carteira->depositar(-5);
echo "Saldo atual: R$ " . $carteira->getSaldo() . ".<br>";

try {
    $carteira->saldo = 1000;
} catch (Error $erro) {
    echo "Erro ao tentar alterar o saldo privado: " . $erro->getMessage() . "<br>";
}