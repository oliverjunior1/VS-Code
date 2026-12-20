import random

def mega():
    numeros = random.sample(range(1, 61), 6)
    numeros.sort()
    print(numeros) 


def lotofacil():
    numeros = random.sample(range(1, 26), 15)
    numeros.sort()
    print(numeros) 

def luckday():
    months = ['jan', 'fev', 'mar', 'abr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec']
    numeros = random.sample(range(1, 38), 7)
    months_sorted = random.choice(months)
    numeros.sort()
    print(numeros, months_sorted)

while True:
    option = int(input("Tip 1 to mega, 2 to lotofacil, 3 to luckday and 4 to exit."))
    match option:
        case 1:
            mega()
        case 2:
            lotofacil()
        case 3:
            luckday()
        case 4:
            break










