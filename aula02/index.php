<?php

require_once "aula02.php";
require_once 'ContaPrivado.php';

// $livro1 = new Livro ();
// $livro1->titulo ='Senhor dos Anéis';
// $livro1->autor = 'J.R.R. tolkien';
// $livro1->lido = true;
// $livro1->abrir();
// $livro1->avancar(10);


// $livro1 = new Livro("A montanha mágica", "Thomas Mann", 763);


// $livro1->abrir();


// $livro2 = new livro();
// $livro2->titulo = 'Quarto de despejo';
// $livro2->abrir();



// Conta Bancaria

$conta = new ContaBancaria('Jamylle', 100);
$conta->depositar(100);
$conta->sacar(50);



$conta->exibirSaldo();

$saldoAtual = $conta->getSaldo();
echo "Saldo personalizado da Jamylle: {$saldoAtual} <hr>";

// ------------------------------------------------------------

$conta1 = new ContaBancaria('Enzo', 800);
$conta1->depositar(500);
$conta1->sacar(250);


$conta1->exibirSaldo();

$saldoAtual = $conta1->getSaldo();
echo "Saldo personalizado do  Enzo : {$saldoAtual}";














