<?php

class Cliente{

    public $nome;

    public function __construct($nome){
        $this->nome = $nome;
    }

    public function mostrarCliente(){
        return $this->nome;
    }

}

?>