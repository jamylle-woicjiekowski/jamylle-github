<?php 


class Produto {   
    public string $codigo;
    private string $nome; 
    private int $quantidade = 0;


    private function quantidadeValida(int $quantidade): bool {
        return $quantidade > 0;
    }
    

    function entrada(int $quantidade): void {
        if(!$this->quantidadeValida($quantidade)) {
            echo "Quantidade inválida! {$quantidade}<br>";
            return;
        }

        $this->quantidade += $quantidade;
        echo "Entrada de {$quantidade} <br>  {$this->nome} Estoque: {$this->quantidade} <br>  <h1> realizada com sucesso! </h1> <br>";

        }

}

