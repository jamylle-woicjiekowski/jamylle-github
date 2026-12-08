<?php

class EstoqueInsuficienteException extends Exception
{
}

class Lanche
{
    private string $nome;
    private int $estoque;

    public function __construct(string $nome, int $estoque)
    {
        if ($estoque < 0) {
            throw new InvalidArgumentException("O estoque não pode ser negativo.");
        }

        $this->nome = $nome;
        $this->estoque = $estoque;
    }

    public function vender(int $quantidade): void
    {
        if ($quantidade > $this->estoque) {
            throw new EstoqueInsuficienteException("Estoque insuficiente para vender {$quantidade} unidades.");
        }

        $this->estoque -= $quantidade;
        echo "Venda realizada: {$quantidade} unidades de {$this->nome}. Estoque restante: {$this->estoque}.<br>";
    }
}

$pedidos = [3, 4, 5, 1, 3];
$lanche = new Lanche("Goiabada", 10);

foreach ($pedidos as $quantidade) {
    try {
        $lanche->vender($quantidade);
    } catch (EstoqueInsuficienteException $erro) {
        echo "Erro específico: " . $erro->getMessage() . "<br>";
    } catch (Exception $erro) {
        echo "Erro geral: " . $erro->getMessage() . "<br>";
    }
}