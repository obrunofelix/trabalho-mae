<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function tarefa3()
    {
        $palavras = [
            "cachorro", "elefante", "girafa", "leão", 
            "macaco", "pato", "urso", "gato", "girassol", "carro"
        ];

        // Exibe 10 palavras aleatórias
        shuffle($palavras);
        $palavrasSelecionadas = array_slice($palavras, 0, 10);

        return view('tarefa3', ['palavras' => $palavrasSelecionadas]);
    }

    // Processa as respostas da Tarefa 3
    public function tarefa3Result(Request $request)
    {
        $respostas = $request->input('respostas');
        $pontuacao = 0;

        // Lógica para verificar a remoção da primeira sílaba
        foreach ($respostas as $index => $resposta) {
            $palavraOriginal = $resposta['palavra'];
            $respostaAluno = $resposta['resposta'];

            // Função que remove a primeira sílaba
            $primeiraSyllabaRemovida = $this->removerPrimeiraSilaba($palavraOriginal);

            // Verifica se a resposta do aluno está correta
            if (strtolower($respostaAluno) == strtolower($primeiraSyllabaRemovida)) {
                $pontuacao += 10;
            }
        }

        return view('tarefa3_result', ['pontuacao' => $pontuacao]);
    }

    // Função simples para remover a primeira sílaba da palavra
    private function removerPrimeiraSilaba($palavra)
    {
        // Um simples algoritmo que divide a palavra em sílabas (com base em uma lógica simplificada)
        $palavra = strtolower($palavra);
        $silabas = preg_split('/(?=[aeiouáéíóúãõâêîôûàèìòù])/i', $palavra); // divide por vogais (simplificado)
        array_shift($silabas); // Remove a primeira sílaba
        return implode('', $silabas); // Retorna o restante da palavra
    }

    public function tarefa2(Request $request)
    {
        // Palavras da tarefa 2
        $palavras = ['banana', 'gato', 'cachorro', 'elefante'];

        // Escolhe uma letra aleatória das iniciais das palavras
        $letraSorteada = strtoupper(substr($palavras[array_rand($palavras)], 0, 1)); // Letra inicial

        // Passa as variáveis para a view
        return view('tarefa2', [
            'palavras' => $palavras,
            'letraSorteada' => $letraSorteada
        ]);
    }

    public function tarefa2Result(Request $request)
    {
        // Recebe as entradas do formulário
        $resposta = $request->input('resposta');
        $letraSorteada = $request->input('letra');
        $palavras = explode(',', $request->input('palavras'));  // Aqui, convertendo a string de volta para array

        // Verifica se a palavra começa com a letra sorteada
        $acertou = false;
        foreach ($palavras as $palavra) {
            if (strtolower($palavra[0]) == strtolower($letraSorteada)) {
                if ($palavra == strtolower($resposta)) {
                    $acertou = true;
                }
            }
        }

        // Pontuação: 10 pontos para acerto, 0 pontos para erro
        $pontuacao = $acertou ? 10 : 0;

        // Passa a pontuação para a view
        return view('tarefa2_result', ['pontuacao' => $pontuacao]);
    }

    // Exibe a Tarefa 2 - Parte 2
    public function tarefa2Parte2()
    {
        // Lista com 4 palavras para o sorteio
        $palavras = [
            "gato", "cachorro", "elefante", "girafa"
        ];

        // Sorteia 4 palavras aleatórias (neste caso, são 4 fixas)
        shuffle($palavras);

        // Sorteia uma letra final dessas palavras
        $letra = $this->sortearLetraFinal($palavras);

        return view('tarefa2_parte2', ['palavras' => $palavras, 'letra' => $letra]);
    }

    // Processa a resposta da Parte 2 da Tarefa 2
    public function tarefa2Parte2Result(Request $request)
    {
        $resposta = $request->input('resposta');
        $letra = $request->input('letra');
        $palavras = $request->input('palavras');

        // Verifica se a palavra termina com a letra sorteada
        $acertou = false;
        foreach ($palavras as $palavra) {
            if (strtolower(substr($palavra, -1)) == strtolower($letra)) {
                if ($palavra == $resposta) {
                    $acertou = true;
                }
            }
        }

        $pontuacao = $acertou ? 10 : 0;

        return view('tarefa2_parte2_result', ['pontuacao' => $pontuacao]);
    }

    // Função para sortear uma letra inicial entre as palavras
    private function sortearLetraInicial($palavras)
    {
        // Extraímos as iniciais das palavras
        $iniciais = array_map(function ($palavra) {
            return strtolower($palavra[0]); // Letra inicial
        }, $palavras);

        // Sorteia uma letra entre as iniciais
        $indice = rand(0, count($iniciais) - 1);
        return $iniciais[$indice];
    }

    // Função para sortear uma letra final entre as palavras
    private function sortearLetraFinal($palavras)
    {
        // Extraímos as letras finais das palavras
        $finais = array_map(function ($palavra) {
            return strtolower(substr($palavra, -1)); // Letra final
        }, $palavras);

        // Sorteia uma letra entre as finais
        $indice = rand(0, count($finais) - 1);
        return $finais[$indice];
    }
    
    public function index()
    {
        return view('home');
    }

    // Exibe as frases para a Tarefa 1
    public function tarefa1()
    {
        $frases = [
            "O cachorro corre no parque.",
            "O sol brilha no céu azul.",
            "As flores estão no jardim.",
            "O menino joga bola.",
            "O pássaro voa alto.",
            "A menina estuda para a prova.",
            "A lua aparece à noite.",
            "O peixe nada no aquário.",
            "A árvore tem muitas folhas.",
            "O carro anda rápido."
        ];

        return view('tarefa1', ['frases' => $frases]);
    }

    // Processa as respostas da Tarefa 1
    public function tarefa1Result(Request $request)
    {
        $respostas = $request->input('respostas');
        $pontuacao = 0;

        // Lógica para validar as respostas
        foreach ($respostas as $index => $resposta) {
            // Cada frase e sua respectiva resposta
            $frase = $resposta['frase'];
            $respostaAluno = $resposta['resposta'];

            // Contar o número de palavras na frase (dividir por espaços)
            $palavras = explode(' ', $frase);
            $numeroDePalavras = count($palavras);

            // Se a resposta do aluno estiver correta, ele ganha 10 pontos
            if ($respostaAluno == $numeroDePalavras) {
                $pontuacao += 10;
            }
        }

        return view('tarefa1_result', ['pontuacao' => $pontuacao]);
    }
}
