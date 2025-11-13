<?php

class Usuario{
        public $idusuario, $arroba, $nome, $senha, $bio, $perfil;


    //----------------- Construção do objeto usuario com os dados corretos do BD ----------------------------------------//

        function __construct($idusuario, $arroba, $nome, $senha, $bio, $perfil) {
            $this->idusuario = $idusuario;
            $this->arroba = $arroba;
            $this->nome = $nome;
            $this->senha = $senha;
            $this->bio = $bio;
            $this->perfil = $perfil;
        }
    
    //------------------ Comparação do HTML com o BD para autenticação ------------------------------------------------//

    function validaUsuario ($arroba, $senha){

        if ($this->arroba === $arroba && $this->senha === $senha){
            return true;
            } else {
                return false;
            }
        }
    }

?>