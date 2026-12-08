
<?php

class Bateria
{
    private $carga;

    public function __construct($carga = 100)
    {
        $this->carga = max(0, min(100, $carga));
    }

    public function getCarga()
    {
        return $this->carga;
    }

    public function gastar($quantidade)
    {
        $this->carga -= $quantidade;

        if ($this->carga < 0) {
            $this->carga = 0;
        }
    }

    public function carregar()
    {
        $this->carga = 100;
    }
}

class Celular
{
    private $modelo;
    private $bateria;

    public function __construct($modelo, Bateria $bateria)
    {
        $this->modelo = $modelo;
        $this->bateria = $bateria;
    }

    public function usar($minutos)
    {
        if ($this->bateria->getCarga() <= 0) {
            echo "Celular sem bateria! Não é possível continuar usando.<br>";
            return;
        }

        $this->bateria->gastar($minutos);

        echo "Você usou o celular por $minutos minutos.<br>";
        echo "Bateria restante: " . $this->bateria->getCarga() . "%<br>";

        if ($this->bateria->getCarga() <= 0) {
            echo "A bateria acabou com 0%.<br>";
        }
    }

    public function carregar()
    {
        $this->bateria->carregar();

        echo "Celular carregado!<br>";
        echo "Carga atual: " . $this->bateria->getCarga() . "%<br>";
    }
}

$bateria = new Bateria(30);
$celular = new Celular("Samsung", $bateria);

echo "<h2>Teste do celular</h2>";
echo "Modelo: Samsung<br>";
echo "Carga inicial: " . $bateria->getCarga() . "%<br><br>";

$celular->usar(25);
$celular->usar(5);
$celular->carregar();
?>
