const produtos = [
    {nome: "Notebook", preco:3500, quantidade:5},
    {nome:'Mouse', preco:80, quantidade:10},
    {nome:'Teclado', preco:150, quantidade: 8},
    {nome:'Monitor', preco:1200, quantidade: 4},
    {nome:'Headset', preco:250, quantidade: 6}
]

// Crie uma função chamada calcularFaturamento que receba um produto como parãmetro, multiplique o preço pela quantidade
function calcularFaturamento(produto) {
    return produto.preco * produto.quantidade;
}

// Utilize um laço for ou for...of para percorrer os produtos
for (const produto of produtos) {
    // Chame a função calcularFaturamento para cada produto e exiba o resultado no console
    const faturamento = calcularFaturamento(produto);
    console.log(`O faturamento do produto ${produto.nome} é: R$ ${faturamento}`);
}

// Exiba o faturamento individual de cada produto
console.log("Faturamento individual dos produtos:");
for (const produto of produtos) {
    const faturamento = calcularFaturamento(produto);
    console.log(`${produto.nome}: R$ ${faturamento}`);
}

// Calcule o faturamento total da loja
let faturamentoTotal = 0;
for (const produto of produtos) {
    faturamentoTotal += calcularFaturamento(produto);
}

console.log(`O faturamento total da loja é: R$ ${faturamentoTotal}`);

// Utilize uma condicional para idetificar os produtos com faturamento superior a R$ 5000
console.log("Produtos com faturamento superior a R$ 5000:");
for (const produto of produtos) {
    const faturamento = calcularFaturamento(produto);
    if (faturamento > 5000) {
        console.log(`${produto.nome}: R$ ${faturamento}`);
    }
}