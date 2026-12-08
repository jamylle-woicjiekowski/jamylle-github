 <?php 

require_once 'exercicio.php';


$usuario = new Usuario("enzo.lemes.castanho@gmail.com", "1aaaa23456781111");

$usuario->alterarSenha("1aaaa23456781111", "1aaaa23456781111");

 
$texto = "GERALT";

echo mb_strlen($texto);