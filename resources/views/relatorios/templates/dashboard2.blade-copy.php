<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>{{ $relatorio['titulo'] }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Arial', sans-serif; margin: 40px; }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Relatório: {{ $relatorio['titulo'] }}</h1>
    <p>Evento: <strong>{{ $relatorio['evento']['nome'] ?? 'Evento não encontrado' }}</strong></p>
    <p>Período: {{ \Carbon\Carbon::parse($relatorio['inicio'])->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($relatorio['fim'])->format('d/m/Y') }}</p>
    <p>Tipo: <strong>{{ strtoupper($relatorio['tipo']) }}</strong></p>

    <h2>Ranking</h2>
    <table>
        <thead>
            <tr>
                <th>Posição</th>
                <th>Obra</th>
                <th>Likes</th>
                <th>Dislikes</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rank as $i => $arte)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $arte['titulo'] }}</td>
                    <td>{{ $arte['like'] }}</td>
                    <td>{{ $arte['dislike'] }}</td>
                    <td>{{ $arte['saldo'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
