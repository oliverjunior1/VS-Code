/* Console.WriteLine("Insert your name: ");
string name = Console.ReadLine();

Console.WriteLine("Olá, " + name + "! Bem vindo aos estudos de C#."); */

// Armazene os nomes dos produtos em uma lista.
List<string> produtos = new List<string>();

// Armazene os preços dos produtos em uma outra lista.
List<decimal> precos = new List<decimal>();

// Utilize um laço for para percorrer os produtos.
for (int i = 0; i < 5; i++)
{
    Console.WriteLine("Digite o nome do produto " + (i + 1) + ":");
    string produto = Console.ReadLine();
    produtos.Add(produto);

    Console.WriteLine("Digite o preço do produto " + (i + 1) + ":");
    decimal preco = Convert.ToDecimal(Console.ReadLine());
    precos.Add(preco);
}

// Utilize if e else para verificar o estoque
for (int i = 0; i < 5; i++)
{
    if (precos[i] > 100)
    {
        Console.WriteLine("O produto " + produtos[i] + " é caro.");
    }
    else
    {
        Console.WriteLine("O produto " + produtos[i] + " é barato.");
    }
}

// Exiba o nome, a quantidade e a situação de cada produto.
for (int i = 0; i < 5; i++)
{
    Console.WriteLine("Produto: " + produtos[i] + ", Preço: " + precos[i]);
}

// Conte quantos produtos estão com estoque baixo.
int estoqueBaixo = 0;
for (int i = 0; i < 5; i++)
{
    if (precos[i] < 50)
    {
        estoqueBaixo++;
    }
}
Console.WriteLine("Quantidade de produtos com estoque baixo: " + estoqueBaixo);