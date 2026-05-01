<?php

include "Cliente.php";
include "Produto.php";
include "Loja.php";
include "Venda.php";

$loja = new Loja("Casa do Queijo");

$p1 = new Produto("Queijo Minas",35,10);
$p2 = new Produto("Queijo Nozinho",35,8);
$p3 = new Produto("Queijo Palito",35,6);
$p4 = new Produto("Queijo Prato",35,6);
$p5 = new Produto("Salaminho",18,12);

$produtos = [
    1 => $p1,
    2 => $p2,
    3 => $p3,
    4 => $p4,
    5 => $p5
];

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nomeCliente = $_POST["cliente"] ?? "";
    $produtoEscolhido = $_POST["produto"] ?? "";
    $quantidade = $_POST["quantidade"] ?? 0;

    if($nomeCliente != "" && $quantidade > 0){

        $cliente = new Cliente($nomeCliente);

        $produto = $produtos[$produtoEscolhido];

        $venda = new Venda();

        $msg = "Cliente: ".$cliente->nome."<br>";
        $msg .= $venda->vender($produto,$quantidade);

    }else{

        $msg = "Preencha todos os campos corretamente.";

    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Casa do Queijo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center text-success mb-4">
Sistema Casa do Queijo
</h1>

<div class="row">

<div class="col-md-6">

<div class="card shadow p-3">

<h3>Produtos Disponíveis</h3>

<table class="table table-striped">

<tr>
<th>Produto</th>
<th>Preço</th>
<th>Estoque</th>
</tr>

<?php foreach($produtos as $p){ ?>

<tr>
<td><?php echo $p->nome; ?></td>
<td>R$ <?php echo $p->preco; ?></td>
<td><?php echo $p->estoque; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

<div class="col-md-6">

<div class="card shadow p-3">

<h3>Nova Venda</h3>

<form method="POST">

<label>Seu Nome</label>
<input type="text" name="cliente" class="form-control mb-3" required>

<label>Produto</label>

<select name="produto" class="form-control mb-3">

<?php foreach($produtos as $id => $p){ ?>

<option value="<?php echo $id; ?>">
<?php echo $p->nome; ?>
</option>

<?php } ?>

</select>

<label>Quantidade</label>
<input type="number" name="quantidade" class="form-control mb-3" required>

<button class="btn btn-success w-100">
Finalizar Venda
</button>

</form>

<?php if($msg != ""){ ?>

<div class="alert alert-success mt-3">
<?php echo $msg; ?>
</div>

<?php } ?>

</div>

</div>

</div>

</div>

</body>
</html>