<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>{{ $relatorio['titulo'] }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/datatables.min.css">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fc;
            padding: 2rem;
        }
        .header-logo {
            max-height: 60px;
        }
        .color-bar {
            height: 6px;
            background: linear-gradient(to right, #5C6BC0, #26C6DA, #66BB6A, #FFCA28, #EF5350);
            margin: 20px 0;
        }
        .info-box {
            background-color: #ffffff;
            border-left: 5px solid #5C6BC0;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .totais-votos .card {
            border-left: 6px solid #26C6DA;
        }
        .codigo-autenticacao {
            font-size: 0.9rem;
            font-style: italic;
            color: #888;
        }
    </style>
</head>
<body>

    <!-- Logo e título -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <img src="{{ asset('images/logo-vivarte.png') }}" class="header-logo" alt="Logo">
        <div class="text-end">
            <small class="codigo-autenticacao">CÓDIGO DE AUTENTICAÇÃO: {{ $relatorio['slug'] ?? 'N/A' }}</small><br>
            <small>&copy; lmsouza.com – {{ now()->format('Y') }}</small>
        </div>
    </div>

    <div class="color-bar"></div>

    <!-- Informações do relatório -->
    <div class="info-box">
        <h4>{{ $relatorio['titulo'] }}</h4>
        <p><strong>Evento:</strong> {{ $relatorio['evento']['nome'] ?? 'Evento não encontrado' }}</p>
        <p><strong>Período:</strong> {{ \Carbon\Carbon::parse($relatorio['inicio'])->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($relatorio['fim'])->format('d/m/Y') }}</p>
        <p><strong>Tipo de Relatório:</strong> {{ strtoupper($relatorio['tipo']) }}</p>
        <p><strong>Data da Geração:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Solicitante:</strong> {{ Auth::user()->nome ?? 'Usuário' }}</p>
    </div>

    <!-- Totais de votos -->
    <div class="row text-center my-4 totais-votos">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Votos em Likes</h5>
                    <h3 class="text-success">{{ collect($rank)->sum('like') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Votos em Dislikes</h5>
                    <h3 class="text-danger">{{ collect($rank)->sum('dislike') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Votos em Branco</h5>
                    <h3 class="text-secondary">
                        {{ \App\Models\Voto::whereBetween('created_at', [$relatorio['inicio'], $relatorio['fim']])
                            ->where('tipo', 'branco')
                            ->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Ranking -->
    <h2 class="mt-5">Ranking</h2>
    <div class="table-responsive">
        <table class="table table-striped table-bordered" id="tabela-ranking">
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
    </div>

    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/datatables.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        $(document).ready(function() {
            $('#tabela-ranking').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                }
            });
        });
    </script>

</body>
</html>
