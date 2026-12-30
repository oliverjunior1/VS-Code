<?php
// 1. Lista de produtos
$produtos = [
    ["Nome"=>"Notebook", "preco"=>3500, "quantidade"=>5],
    ["Nome"=>"Mouse", "preco"=>80, "quantidade"=>10],
    ["Nome"=>"Teclado", "preco"=>150, "quantidade"=>8],
    ["Nome"=>"Monitor", "preco"=>1200, "quantidade"=>4],
    ["Nome"=>"Headset", "preco"=>250, "quantidade"=>6]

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
    $nome = $produto['nome'];
    $preco = $produto['preco'];
    $quantidade = $produto['quantidade'];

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



}
?>