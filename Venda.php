<?php

class Venda{

    public function vender($produto,$quantidade){

        if($quantidade <= $produto->estoque){

            $produto->estoque -= $quantidade;

            $total = $produto->preco * $quantidade;

            return "
            Venda realizada com sucesso! <br>
            Produto: $produto->nome <br>
            Quantidade: $quantidade <br>
            Total: R$ $total
            ";

        }else{

            return "Estoque insuficiente!";

        }

    }

}

?>