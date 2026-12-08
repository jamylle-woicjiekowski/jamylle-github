<?php

class Livro {
    public string $titulo; /*Public em aberto*/
    public string $autor;
    public int $nrPaginas;
    public int $anoPublicacao;
    public bool $estaLido;
    public bool $aberto;
    public int $paginaAtual = 1;

    public function __construct(string $titulo, string $autor, int $paginas){

    $this->titulo = $titulo;
    $this->autor = $autor;
    $this->nrPagninas = $nrPaginas;


    }

    /* função/ metodos*/
    public function abrir () {
     $this->aberto = true;
     echo"O livro {$this->titulo} foi aberto.<br>";


    }

    public function avancar(int $quantas) {
      
         $this->paginaAtual += $quantas;
         echo "{$this->titulo}: Você esta na pagina {$this->paginaAtual}<br>";
    }

}


