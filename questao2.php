<?php
function somarPares(){
    $soma = 0;

    for($i = 10; $i <= 500; $i++){
        if( $i % 2 == 0){
        $soma = $soma + $i;
        }
    }
        echo "Soma dos numeros pares de 10 a 500: $soma";
    }
somarPares();
?>