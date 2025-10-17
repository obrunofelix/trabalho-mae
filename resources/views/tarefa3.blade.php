<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa 3 - Remoção de Sílabas</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <h1>Tarefa 3: Remoção de Sílabas</h1>
    <form action="{{ route('tarefa3.result') }}" method="POST">
        @csrf
        @foreach($palavras as $index => $palavra)
            <p>Remova a primeira sílaba da palavra: <strong>{{ $palavra }}</strong></p>
            <label for="resposta{{ $index }}">Sua resposta:</label>
            <input type="text" name="respostas[{{ $index }}][resposta]" required>
            <input type="hidden" name="respostas[{{ $index }}][palavra]" value="{{ $palavra }}">
        @endforeach
        <button type="submit">Enviar Respostas</button>
    </form>
</body>
</html>
