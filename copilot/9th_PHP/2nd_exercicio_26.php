<?php
// 1. Lista de produtos
$produtos = [
    ["nome" => "Notebook", "preco" => 3500, "quantidade" => 5],
    ["nome" => "Mouse", "preco" => 80, "quantidade" => 10],
    ["nome" => "Teclado", "preco" => 150, "quantidade" => 8],
    ["nome" => "Monitor", "preco" => 1200, "quantidade" => 4],
    ["nome" => "Headset", "preco" => 250, "quantidade" => 6]
];
// 2. Função para calcular o faturamento
function calcularFaturamento($preco, $quantidade) {
    return $preco * $quantidade;
}
// 3. Variáveis de controle
$faturamentoTotal = 0;
$quantidadeTotal = 0;
$maiorFaturamento = 0;
$produtoMaiorFaturamento = "";
// 4. Percorrer os produtos
foreach ($produtos as $produto) {
    $nome = $produto["nome"];
    $preco = $produto["preco"];
    $quantidade = $produto["quantidade"];
    // Calcular faturamento individual
    $faturamento = calcularFaturamento($preco, $quantidade);
    // Acumular os totais
    $faturamentoTotal += $faturamento;
    $quantidadeTotal += $quantidade;
    // Verificar o maior faturamento
    if ($faturamento > $maiorFaturamento) {
        $maiorFaturamento = $faturamento;
        $produtoMaiorFaturamento = $nome;
    }
    // Exibir informações
    echo "Produto: " . $nome . PHP_EOL;
    echo "Faturamento: R$ " .
        number_format($faturamento, 2, ',', '.') .
        PHP_EOL;
    // Verificar a meta
    if ($faturamento > 5000) {
        echo "Situação: Meta superada!" . PHP_EOL;
    } else {
        echo "Situação: Meta não superada." . PHP_EOL;
    }
    echo "------------------------" . PHP_EOL;
}
// 5. Exibir resultados gerais
echo PHP_EOL;
echo "===== RESUMO DA LOJA =====" . PHP_EOL;
echo "Faturamento total: R$ " .
    number_format($faturamentoTotal, 2, ',', '.') .
    PHP_EOL;
echo "Total de unidades vendidas: " .
    $quantidadeTotal . PHP_EOL;
echo "Produto com maior faturamento: " .
    $produtoMaiorFaturamento . PHP_EOL;
echo "Maior faturamento: R$ " .
    number_format($maiorFaturamento, 2, ',', '.') .
    PHP_EOL;



?>