public class Funcionario {

    // Atributos privados
    private String nome;
    private int idade;
    private double salario;

    // Construtor
    public Funcionario(String nome, int idade, double salario) {
        this.nome = nome;
        this.idade = idade;
        this.salario = salario;
    }

    // Getter e Setter do nome
    public String getNome() {
        return nome;
    }

    public void setNome(String nome) {
        this.nome = nome;
    }

    // Getter e Setter da idade
    public int getIdade() {
        return idade;
    }

    public void setIdade(int idade) {
        this.idade = idade;
    }

    // Getter e Setter do salário
    public double getSalario() {
        return salario;
    }

    public void setSalario(double salario) {
        this.salario = salario;
    }

    // Método para exibir os dados do funcionário
    public void exibirDados() {
        System.out.println("Nome: " + nome);
        System.out.println("Idade: " + idade);
        System.out.printf("Salário: R$ %.2f%n", salario);
    }

    // Método para calcular o bônus do funcionário
    public double calcularBonus() {

        // Salário menor que 3000: bônus de 10%
        if (salario < 3000) {
            return salario * 0.10;

            // Salário entre 3000 e 5000: bônus de 5%
        } else if (salario >= 3000 && salario <= 5000) {
            return salario * 0.05;

            // Salário acima de 5000: sem bônus
        } else {
            return 0.0;
        }
    }
}