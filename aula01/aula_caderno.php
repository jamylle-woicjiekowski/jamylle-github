<?php

class caderno{

public string $tamanho;
public string $capa_dura;

public int $quantidade_paginas;

public bool $tem_capa_dura = true;
public bool $aberto = false;

public function abrir_caderno(){
    echo "Abrindo caderno de tamanho: $this->tamanho, com capa dura: $this->capa_dura, quantidade de páginas: $this->quantidade_paginas <br>";
}
}


