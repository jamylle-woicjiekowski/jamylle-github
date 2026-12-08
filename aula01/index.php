<?php
require_once 'aula_caderno.php';
$caderno1 = new Caderno();
$caderno1->tamanho = 'A4';
$caderno1->capa_dura = 'Sim';
$caderno1->quantidade_paginas = 96;
$caderno1->abrir_caderno();


$caderno2 = new Caderno();
$caderno2->tamanho = 'A5';
$caderno2->capa_dura = 'Não';
$caderno2->quantidade_paginas = 48;
$caderno2->abrir_caderno();