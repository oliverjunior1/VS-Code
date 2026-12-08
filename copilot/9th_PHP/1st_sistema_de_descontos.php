<?php
$cliente = "Joaquim";
$valorCompra = 600.00;
$descontoUm = 0.95;
$descontoDois = 0.90;

if($valorCompra < 100) {
    $valorComDesconto = $valorCompra;
}
else if($valorCompra>=100 && $valorCompra < 500) {
    $valorComDesconto = $valorCompra * $descontoUm;
}else {
    $valorComDesconto = $valorCompra * $descontoDois;
}

echo "Cliente:",$cliente, "\n", "Valor da Compra:", $valorCompra, "\n", "Desconto aplicado:";
?>
