<?php

require_once 'Controle.php';

class ControleXbox implements Controle {

        public function getNome(): string {
            return 'Controle do xbox. <br>';
        }

        public function pular (): string {
            return 'apertou o botão A. <br>';
        }

        public function atacar(): string {
            return 'Apertou o botão X <br>';
        }

        public function vibrar(): string {
            return 'Os motores de vibração tremem. <br>';
        }
}

 