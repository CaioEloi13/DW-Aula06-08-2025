<?php
function calcularJurosSimples($capital, $taxa, $tempo) {
    return $capital * $taxa/100 * $tempo;
}

function calcularJurosCompostos($capital, $taxa, $tempo) {
    return $capital * (pow(1 + $taxa/100, $tempo) - 1);
}

function subtrair($a, $b) {
    return $a - $b;
}

function multiplicarVetor($vetor) {
    return $vetor[0] * $vetor[1] * $vetor[2];
}

function dividirPorReferencia(&$dividendo, $divisor) {
    if ($divisor == 0) return false;
    $dividendo = $dividendo / $divisor;
    return true;
}