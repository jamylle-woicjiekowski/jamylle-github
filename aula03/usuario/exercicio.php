<?php 


// crie a classe usuario com public  string $email e private  string $senha, e um construtor que recebe os dois


Class Usuario {

    public string $email;
    private string $senha;

    public function __construct(string $email, string $senha) {
        $this->email = $email;
        $this->senha = $senha;

     }

    public function verificarSenha(string $tentativa): bool {
        return $this->senha === $tentativa;
    }

    // ser o  usuario digitar a senha correta, exibir "Senha correta!", caso contrário, exibir "Senha incorreta!"

    public function alterarSenha(string $atual, string $nova): void {
        if (!$this->verificarSenha($atual)) {        
        echo "Senha   incorreta!<br> <br>";
        
        } 

        if (mb_strlen($nova) < 8) {
            echo "A nova senha deve ter pelo menos 8 caracteres! <br>";
        }
        return;

        $this->senha = $nova;
        echo "Senha alterada com sucesso!<br>";
        
    }
}




