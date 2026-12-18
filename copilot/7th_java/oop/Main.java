public class Main {
    public static void main(String[] args) {

        // Criando três objetos da classe Funcionario
        Funcionario funcionario1 = new Funcionario("Joaquim", 30, 2500);
        Funcionario funcionario2 = new Funcionario("Maria", 25, 4000);
        Funcionario funcionario3 = new Funcionario("Carlos", 35, 6000);

        // Exibindo dados e bônus do primeiro funcionário
        funcionario1.exibirDados();
        System.out.printf("Bônus: R$ %.2f%n", funcionario1.calcularBonus());

        System.out.println("--------------------------");

        // Exibindo dados e bônus do segundo funcionário
        funcionario2.exibirDados();
        System.out.printf("Bônus: R$ %.2f%n", funcionario2.calcularBonus());

        System.out.println("--------------------------");

        // Exibindo dados e bônus do terceiro funcionário
        funcionario3.exibirDados();
        System.out.printf("Bônus: R$ %.2f%n", funcionario3.calcularBonus());
    }

    private static class Funcionario {
        private final String nome;
        private final int idade;
        private final double salario;

        private Funcionario(String nome, int idade, double salario) {
            this.nome = nome;
            this.idade = idade;
            this.salario = salario;
        }

        private void exibirDados() {
            System.out.printf("Nome: %s, Idade: %d, Salário: R$ %.2f%n", nome, idade, salario);
        }

        private double calcularBonus() {
            return salario * 0.10;
        }
    }
}