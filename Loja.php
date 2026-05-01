<?php

class Loja{

    public $nome;

    public function __construct($nome){
        $this->nome = $nome;
    }

    public function mostrarLoja(){
        return $this->nome;
    }

}

?>