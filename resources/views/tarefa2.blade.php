<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa 2 - Identificação de Palavra</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            text-align: center;
            padding: 20px;
        }
        .button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>Tarefa 2 - Identifique a palavra que começa com a letra sorteada</h1>

    <p>Escolha a palavra que começa com a letra: <strong>{{ $letraSorteada }}</strong></p>

    <form action="{{ route('tarefa2.result') }}" method="POST">
        @csrf

        <!-- Lista de palavras -->
        <div>
            @foreach ($palavras as $palavra)
                <label>
                    <input type="radio" name="resposta" value="{{ $palavra }}"> {{ $palavra }}
                </label><br>
            @endforeach
        </div>

        <!-- Passando a letra sorteada e as palavras -->
        <input type="hidden" name="letra" value="{{ $letraSorteada }}">
        <input type="hidden" name="palavras" value="{{ implode(',', $palavras) }}">

        <button type="submit" class="button">Enviar Resposta</button>
    </form>

</body>
</html>
