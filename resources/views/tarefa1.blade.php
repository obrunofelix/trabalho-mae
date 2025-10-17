<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa 1 - Identificação de Palavras</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <h1>Tarefa 1: Identificação de palavras em frases</h1>
    <form action="{{ route('tarefa1.result') }}" method="POST">
        @csrf
        @foreach($frases as $index => $frase)
            <p>{{ $frase }}</p>
            <label for="resposta{{ $index }}">Quantas palavras?</label>
            <input type="number" name="respostas[{{ $index }}][resposta]" required>
            <input type="hidden" name="respostas[{{ $index }}][frase]" value="{{ $frase }}">
        @endforeach
        <button type="submit">Enviar Respostas</button>
    </form>
</body>
</html>
