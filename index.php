<?php

// 1
$texto = "Exemplo de frase";
echo strlen($texto);

// 2
echo "\n";
$palavra = "Programacao";
echo str_ireplace(["a","e","i","o","u"], "X", $palavra);

// 3
echo "\n";
$cep = "12345-678";
echo substr(preg_replace("/\D/", "", $cep), -3);

// 4
echo "a";
$data = "2026-04-29";
list($ano, $mes, $dia) = explode("-", $data);
echo $dia . " " . $mes . " " . $ano;

// 5
echo "\n";
$data2 = "2026-04-29";
$dias = ["domingo","segunda","terca","quarta","quinta","sexta","sabado"];
echo $dias[date("w", strtotime($data2))];

// 6
echo "\n";
$str = "PHP";
echo strrev($str);

// 7
echo "\n";
$link = "rb.ude.psfi.www";
echo implode(".", array_reverse(explode(".", $link)));

?>