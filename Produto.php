<?php

class Produto{

    public $nome;
    public $preco;
    public $estoque;

    public function __construct($nome,$preco,$estoque){
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function mostrarProduto(){
        return $this->nome;
    }

}

?>