<?php

$nome = readline("Informe seu nome: ");
//Mostre a quatidade de caracteres (sem espaços); //mb_strlen


$nomeSemEspaco = str_replace(" ", "", $nome);
print("O nome possui " . mb_strlen($nome) . "carateres\n\n");


print("Maiúsculo: " . strtoupper($nome) . "\n\n");

print("Minúsculo: " . strtoupper($nome) . "\n\n");

//MOstre o primeiro nome

$nomeExplodido = explode(" ", $nome);

var_dump($nomeExplodido);

print_r("Primeiro nome" . $nomeExplodido[0] . "\n\n");

//Substitua todas as letras a por @

print(str_replace("a", "@", mb_strtolower($nome)));










