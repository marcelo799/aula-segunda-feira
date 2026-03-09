<?php
$nome = "Vitório"; //Diferente de $Nome = "Vitório";
//pois o PHP é case-sensitive (diferencia maiúsculas de minúsculas)
echo "Olá,  $nome! Seja bem-vindo à aula de Php";
$IDADE = $IDADE/2;
$ALTURA = 1.81;
$professor = true;
//tipos de impressão de variáveis
var_dump($nome);
print($idade);
echo "A altura do $nome é $altura metros.";

//Arrays
$materias =[
        "Matemática",
        "Português",
        "História",
        "Geografia",
        "Ciências"
];
echo $materias{0}; // Imprime "Matemática"
echo $materias{1}; // Imprime "Portugês

//array associativo
$aluno = [
    "nome" => "Vitório",
    "idade" => 31,
    "altura" > 1.81,
    "professor" => true
];
echo $aluno["nome"];
//array multidimensional
$turma = [
    ["nome" => "Vitório", "idade" => 31],
    ["nome" => "Maria", "idade" => 28]
];

echo $turma[0]["nome"]; // Imprime "Vitório"
echo $turma[1]["nome"]; // Imprime "Maria"


/*Declare pelo menos 5 variáveis de tipos diferentes
(string, int, float, bool, null)*/

/* Use echo para exibir uma mensagem de boas-vindas com interpolação*/
/* Use print para exibir um valor e capture o retorno */
/* Use var_dump() para mostrar o tipo de todas as variaveis */

/*Demonstre case-sensitivity criando variáveis com nomes similares */

/* Concatene strings usando o operador ponto (.) */

?>