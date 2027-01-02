from random import sample, choice

def mega():
    x = sorted(sample(range(1,61),6))
    print(x)

def lotofacil():
    x = sorted(sample(range(1,26),15))
    print(x)

def luckday():
    months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec']
    x = sorted(sample(range(1,37),17))
    months_sorted = choice(months)
    print(x, months_sorted)


while True:

    option = int(input("Put 1 to megasena, 2 to lotofacil, 3 to luckday and 4 to exit:"))

    match option:
        case 1:
            mega()
        case 2:
            lotofacil()
        case 3:
            luckday()
        case 4:
            break

