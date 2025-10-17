<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Tarefa 2 Parte 2</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <h1>Resultado da Tarefa 2 - Parte 2</h1>
    <p><strong>Pontuação: {{ $pontuacao }} pontos</strong></p>
    <a href="{{ route('home') }}">Voltar à página inicial</a>
</body>
</html>
