<?php
$num1 = 0;
$num2 = 0;
$nome = "";
$resultado = 0;
$idade = "";

echo "Bem vindo! ";
echo "digite seu nome ";
$nome = readline("");
echo "digite sua idade ";
$idade = readline("");

while (true) {


    echo "ESCOLHA UMA OPÇÃO \n";
    echo "1 - Objetivos da PSI\n";
    echo "2 - Escopo da política\n";
    echo "3 - Responsabilidade\n";
    echo "4 - Boas práticas de segurança\n";
    echo "5 - Consequência dos descumprimentos\n";
    echo "0 - Sair\n";

    $escolha = readline("Escolha uma opção: ");

    if ($escolha == 0) {
        echo "Encerrando...";
        break;
    }



    // CODIGO:
    switch ($escolha) {
        case 1:
            echo "Objetivos da PSI: ";
            echo "
A Política visa garantir a confidencialidade, integridade e disponibilidade das informações, assegurando seu uso adequado e a mitigação de riscosà segurança da informação, bem como o cumprimento da Lei Geral de Proteção de Dados Pessoais (LGPD) e de outras normas vigentes.
";
            break;
        case 2:
            echo "Escopo da política: ";
            echo "
Escopo Amplitude, é o alcance da Política que Define a quem e a quais ativos esta política se aplica. Listando os agentes públicos e colaboradores necessários para cumprir ou simplesmente indicar  o que todos devem cumprir. Também indica quaisquer exclusões ou exceções que estejam fora de escopo, ou seja, essas pessoas, elementos ou situações que não estejam cobertas por esta política ou onde uma consideração especial possa ser feita.
";
            break;
        case 3:
            echo "Responsabilidade: ";
            echo "
A Política visa garantir a confidencialidade, integridade e disponibilidade das informações, assegurando o seu uso adequado e a mitigação de riscos à segurança da informação, bem como o cumprimento da Lei Geral de Proteção de Dados Pessoais (LGPD) e de outras normas vigentes.
";
            break;
        case 4:
            echo "Boas práticas de segurança:";
            echo "
1. Fazer regularmente cópias de segurança de seus dados; 
2. Manter registro das cópias de segurança; 
3. Guardar as cópias de segurança em local seguro e distinto daquele onde se encontra a informação original;
4. Utilizar senhas que contenham, pelo menos, oito caracteres, compostos de letras, números e símbolos, evitando o uso de nomes, sobrenomes, números de documentos, placas de carros, números de telefones, datas que possam ser relacionadas com o usuário ou palavras constantes em dicionários;
5. Alterar periodicamente suas senhas; 
6. Utilizar criptografia sempre que enviar ou receber dados com informações sensíveis; 
7. Certificar a procedência do sítio e a utilização de conexões seguras (criptografadas) ao realizar transações via web
";
            break;
        case 5:
            echo "Consequência dos descumprimentos: ";
            echo "
1. Vazamento ou perda de dados sensíveis
2. Multas e penalidades legais
3. Impacto na reputação e confiança do cliente
4. Interrupção de operações e prejuízos financeiros
";
            break;

        default:
            echo "Opção inválida! Tente novamente.\n";
            break;
    }
}
