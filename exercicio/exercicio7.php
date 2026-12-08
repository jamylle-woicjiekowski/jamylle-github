<?php

interface MeioDePagamento
{
    public function pagar(float $valor): void;
}

class Pix implements MeioDePagamento
{
    public function pagar(float $valor): void
    {
        echo "Pagamento de R$ {$valor} realizado por Pix.<br>";
    }
}

class Cartao implements MeioDePagamento
{
    private int $parcelas;

    public function __construct(int $parcelas = 1)
    {
        $this->parcelas = $parcelas;
    }

    public function pagar(float $valor): void
    {
        $valorParcela = $valor / $this->parcelas;
        echo "Pagou R$ {$valor} no cartão em {$this->parcelas}x de R$ {$valorParcela}.<br>";
    }
}

class Boleto implements MeioDePagamento
{
    public function pagar(float $valor): void
    {
        echo "Boleto de R$ {$valor} gerado. Pague em até 2 dias úteis!<br>";
    }
}

function finalizarCompra(MeioDePagamento $meio, float $valor): void
{
    echo "Finalizando a compra...<br>";
    $meio->pagar($valor);
}

finalizarCompra(new Pix(), 50);
finalizarCompra(new Cartao(3), 60);
finalizarCompra(new Boleto(), 500);