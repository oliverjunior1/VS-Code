# Criar uma lista com cinco notas
notas_lista = [10,7.5,6.9,5.0,8.0]

# Criar uma função chamada verificar_aprovacao().
def verificar_aprovacao():
    media = sum(notas_lista) / len(notas_lista)
    if media >= 7:
        print("Aprovado")
    else:
        print("Reprovado")

verificar_aprovacao()

# Utilizar if e else para verificar cada nota.
for nota in notas_lista:
    if nota >= 7:
        print(f"{nota}: Aprovado")
    else:
        print(f"{nota}: Reprovado")

# Utilizar o laço for para percorrer a lista.
for nota in notas_lista:
    if nota >= 7:
        print(f"{nota}: Aprovado")
    else:
        print(f"{nota}: Reprovado")

# Exibir a nota e a situação (Aprovado ou Reprovado) de cada aluno.
print("Notas e situação dos alunos:")
for nota in notas_lista:
    situacao = "Aprovado" if nota >= 7 else "Reprovado"
    print(f"Nota: {nota}, Situação: {situacao}")
# Contar quantos alunos foram aprovados.
aprovados = 0
for nota in notas_lista:
    if nota >= 7:
        aprovados += 1
print(f"Quantidade de alunos aprovados: {aprovados}")
