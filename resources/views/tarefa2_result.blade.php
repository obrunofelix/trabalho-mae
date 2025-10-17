<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Tarefa 2</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            text-align: center;
            padding: 20px;
        }
        .result {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 20px;
        }
        .error {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            font-size: 20px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>Resultado da Tarefa 2</h1>

    @if($pontuacao == 10)
        <div class="result">
            <p>Você acertou! Pontuação: {{$pontuacao}} pontos</p>
        </div>
    @else
        <div class="error">
            <p>Resposta errada! Pontuação: {{$pontuacao}} pontos</p>
        </div>
    @endif

    <!-- Link para voltar à tarefa -->
    <a href="{{ route('tarefa2') }}">Voltar para a Tarefa 2</a>

</body>
</html>
