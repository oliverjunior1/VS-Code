"use strict";
function podeBatalhar(nome, nivel) {
    if (nivel >= 10) {
        return true;
    }
    return false;
}
console.log(podeBatalhar("Charmander", 12));
console.log(podeBatalhar("Squirtle", 7));
