<?php
function calcularImposto($cpf, $dependentes, $renda) {
    $salario_minimo = 1412;
    
    $desconto_dependentes = ($salario_minimo * 5 / 100) * $dependentes;
    $renda_liquida = $renda - $desconto_dependentes;
    
    $salarios_minimos = $renda_liquida / $salario_minimo;
    
    if($salarios_minimos <= 2) {
        $imposto = 0;
        echo "Isento<br>";
    } elseif($salarios_minimos > 2 && $salarios_minimos <= 3) {
        $imposto = $renda_liquida * 5 / 100;
    } elseif($salarios_minimos > 3 && $salarios_minimos <= 4) {
        $imposto = $renda_liquida * 10 / 100;
    } elseif($salarios_minimos > 4 && $salarios_minimos <= 5) {
        $imposto = $renda_liquida * 15 / 100;
    } else {
        $imposto = $renda_liquida * 20 / 100;
    }
    
    echo "CPF: $cpf<br>";
    echo "Dependentes: $dependentes<br>";
    echo "Renda mensal: R$ $renda<br>";
    echo "Desconto dependentes: R$ $desconto_dependentes<br>";
    echo "Renda líquida: R$ $renda_liquida<br>";
    echo "Imposto a pagar: R$ $imposto<br>";
}

$cpf = $_POST['cpf'];
$dependentes = $_POST['dependentes'];
$renda = $_POST['renda'];

calcularImposto($cpf, $dependentes, $renda);
?>