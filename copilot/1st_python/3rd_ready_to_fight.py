pokemons = [
    {'nome': "Charmander", "nivel":5},
    {"nome": "Squirtle", "nivel":7},
    {"nome": "Bulbasaur", "nivel":6},
    {"nome": "Vulpix", "nivel":8}
    
]

for pokemon in pokemons:
    if pokemon['nivel'] >= 7:
        print(pokemon['nome'], "esta pronto para batalhar!")