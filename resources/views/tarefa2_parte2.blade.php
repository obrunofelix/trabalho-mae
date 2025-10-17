<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa 2 - Parte 2</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <h1>Tarefa 2 - Parte 2: Identificação de palavras que terminam com a letra</h1>
    <p>Escolha a palavra que termina com a letra: <strong>{{ strtoupper($letra) }}</strong></p>

    <form action="{{ route('tarefa2.parte2.result') }}" method="POST">
        @csrf
        @foreach($palavras as $index => $palavra)
            <div>
                <input type="radio" id="palavra{{ $index }}" name="resposta" value="{{ $palavra }}" required>
                <label for="palavra{{ $index }}">{{ $palavra }}</label>
            </div>
        @endforeach
        <input type="hidden" name="letra" value="{{ $letra }}">
        <input type="hidden" name="palavras[]" value="{{ implode(',', $palavras) }}">
        <button type="submit">Enviar Resposta</button>
    </form>
</body>
</html>
