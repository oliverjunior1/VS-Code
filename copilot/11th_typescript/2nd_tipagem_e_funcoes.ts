function podeBatalhar(
    nome: string,
    nivel: number
): boolean {
    if (nivel >= 10) {
    return true;}
    return false;}

console.log(podeBatalhar("Charmander", 12))
console.log(podeBatalhar("Squirtle", 7))