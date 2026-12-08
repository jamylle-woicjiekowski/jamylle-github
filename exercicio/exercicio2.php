<?php
class Retangulo
{
    public int $largura;
    public int $altura;

    public function __construct($largura, $altura)
    {
        $this->largura = $largura;
        $this->altura = $altura;
    }

    public function area ()
    {
        return $this->largura * $this->altura;
    }

    public function perimetro()
    {
        return 2 * ($this->largura + $this->altura);
    }

    public function exibir()
    {
        echo "Área: " . $this->area() . " | Perímetro: " . $this->perimetro() . "<br>";
    }
}

$retangulo1 = new Retangulo(4, 3);
$retangulo1->exibir();

$retangulo2 = new Retangulo(10, 2);
$retangulo2->exibir();