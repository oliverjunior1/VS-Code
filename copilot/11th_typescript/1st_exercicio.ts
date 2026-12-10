function verificarAprovacao(nome: string, nota: number) {
    if (nota >= 7.0) {
        console.log(nome, "Aprovado");
    } else {
        console.log(nome, "Reprovado");
    }
}

verificarAprovacao("Joaquim", 7.5);