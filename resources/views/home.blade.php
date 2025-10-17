<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Folha de Registro</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <h1>Bem-vindo ao Sistema de Avaliação de Consciência Fonológica</h1>
    <p>Escolha uma tarefa para começar:</p>
    <ul>
        <li><a href="{{ route('tarefa1') }}">Tarefa 1: Identificação de palavras</a></li>
        <li><a href="{{ route('tarefa2') }}">Tarefa 2: Identificação de letras específicas</a></li>
        <li><a href="{{ route('tarefa3') }}">Tarefa 3: Remoção de sílabas</a></li>
    </ul>
</body>
</html>
