<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

print("6. O livro tem: " . round(strlen($livro) / 1024, ). " kilobytes \n\n");

print ("6.O livro tem: " . mb_strlen($livro) . "caracteres \n\n");

// 7. Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes?
// PORQUE BYTES E CARACTERES SÃO DUAS COISAS DIFERENTES, OS BYTES PODER TER MAIS QUANTIDADE QUE OS CARACTERES E VICE-VERSA.


// 8. Quantas linhas possui o livro? Conte as quebras de linha (\n) utilizando substr_count().
print("Este livro tem: " . substr_count($livro, "\n") . "linhas\n\n");

// 9. Quantas vezes o nome Alice aparece no livro? Utilize substr_count() e exiba o resultado no formato: "Alice" aparece X vezes.
 $numerodeAlice =substr_count($livro, "Alice");
 print("9. \"alice\" aparece $numerodeAlice vezes. \n\n");

//10.testes de contagem:
print("10.A - \"alice\" aparece $numerodeAlice vezes. \n\n");

$livroMinusculizado = mb_strtolower($livro); 

$numeroAlice = substr_count($livroMinusculizado, "alice"); 

 print("10.B - \"alice\") aparece $numeroAlice vezes. \n\n");

 //O que mudou e porque dos resultados?
 //O QUE MUDOU FOI QUE O TEXTO QUE ESTÁ EM MINUSCULO PASSA A TER O "alice" EM MINUSCULO.


//11. Quantas palavras terminam com o sufixo mente? Utilize substr_count() para realizar a contagem.
$sufixoMente = substr_count($livro, "mente");
 print("O sufixo \"mente\" aparece $sufixoMente vezes. \n\n");

 
// 13. Conte quantas vezes cada um dos seguintes personagens é citado no livro e Ordene os resultados do personagem mais citado para o menos citado, utilizando arsort().

$personagens = [];

//$personagens = substr_count($livro, "chapeleiro");
//array_push($personagens, mb_substr_count($livro, "chapeleiro"));
//$personagens[] = mb_substr_count($livro, "chapeleiro")

$personagens['chapeleiro'] = mb_substr_count($livro, "Chapeleiro");
$personagens['coelho'] = mb_substr_count($livro, "Coelho");
$personagens['gato'] = mb_substr_count($livro, "Gato");
$personagens['lagarta'] = mb_substr_count($livro, "Lagarta");
$personagens['Duquesa'] = mb_substr_count($livro, "Duquesa");
$personagens['lebre'] = mb_substr_count($livro, "Lebre");
$personagens['grifo'] = mb_substr_count($livro, "Grifo");
$personagens['tartaruga'] = mb_substr_count($livro, "Tartaruga");

arsort($personagens);

foreach($personagens as $key => $value) {
 print(str_pad($key, 15, " ") . $value . "\n");

}

//14. Identifique qual é a maior palavra presente no livro, considerando a quantidade de letras.

$livroMAIOR = str_replace(["\n", ";", ".", ",","\t", "?","!"], " ", $livro); 

$livroExplodido = explode(" ", $livroMAIOR); 

$maiorPalavra = "";

foreach ($livroExplodido as $palavra) { 
    if(mb_strlen($palavra) > mb_strlen($maiorPalavra)){
        $maiorPalavra = $palavra; 
    }
} 

print("$maiorPalavra");

// 15. Analise a pontuação do livro: ele é mais exclamativo ou interrogativo? Conte a quantidade de pontos de exclamação (!) e de interrogação (?) e compare os resultados.

$exclamacoes = substr_count($livro, "!");
$interrogacao = substr_count($livro, "?");

print(" O livro é masi exclamativo, tendo \nExclamacões: $exclamacoes e Interrogações: $interrogacao");
