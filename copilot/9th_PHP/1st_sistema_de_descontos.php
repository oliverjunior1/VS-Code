<?php
$cliente = "Joaquim";
$valorCompra = 600.00;

if($valorCompra < 100) {
    $valorComDesconto = $valorCompra;
}
else if($valorCompra>=100 && $valorCompra < 500) {
    $valorComDesconto = $valorCompra * 0.95;
}else {
    $valorComDesconto = $valorCompra * 0.90;
}

echo $valorComDesconto;
?>
