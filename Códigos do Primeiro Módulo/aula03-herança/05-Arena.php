<?php



require_once '01-guerreiro.php';
require_once '04-mago.php';
require_once 'arqueiro.php';
require_once 'inimigo.php';


$tom = new Guerreiro("Tom", 1000, "Guerreiro", "Ataque Forte", "Fraqueza: Magia", "Armadura de Ferro", "Espada de fogo", "Cavalo", 480);
$lorder = new Mago("Lorder", 900, "Mago", "Magia de gelo", "Fraqueza: Espadas", 400);
$eleonor = new Arqueiro("Eleonor", 800, "Arqueiro", "Ataque a distância", "Fraqueza: Magia", "Armadura de Couro", "Arco Longo", "Cavalo", 300);
$naruto = new Naruto ("Naruto", 1000, "Guerreiro", "Ataque Forte", "Fraqueza: Magia", "Armadura de Ferro", "Espada de fogo", "Cavalo", 482, 100);


// guerreiro (nome, vida, classe, habilidades, fraquezas, armadura, arma, montaria, energia)
// MAGO (nome, vida, classe, habilidades, fraquezas, energia)
// arqueiro (nome, vida, classe, habilidades, fraquezas, armadura, arma, montaria, flechas)


// $this->nome Entra na arena com $this->vida de vida
$tom->apresentar();
$lorder->apresentar();
$eleonor->apresentar();
$tom->golpear($lorder);


$tom->receberDano(1000);


$eleonor->apresentar();

 $eleonor->atirar($lorder);


$lorder->lancarFeitico($naruto);