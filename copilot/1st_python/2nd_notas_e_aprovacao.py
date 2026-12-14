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

