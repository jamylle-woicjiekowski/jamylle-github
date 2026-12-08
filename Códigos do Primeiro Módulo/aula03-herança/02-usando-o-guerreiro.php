<?php 

require_once '01-guerreiro.php';

$Tom = new Guerreiro();

$Tom->nome = "Tom albuquerque";
$Tom->vida = 100;
$Tom->classe = "Guerreiro";
$Tom->armadura = "Armadura de Ferro";
$Tom->arma = "Espada de Ferro";
$Tom->montaria = "Cavalo de Guerra";
$Tom->habilidades = "Ataque Físico, Defesa, Intimidacao";
$Tom->fraquezas = "Vulnerável a belas donzelas, e não sabe nadar";



$mago = new Mago();
$mago->nome = "Mago";
$mago->vida = 80;
$mago->energia = 100;
$mago->armadura = "Manto de Magia";
$mago->arma = "Cajado de Energia";
$mago->montaria = "Grama de Fogo";