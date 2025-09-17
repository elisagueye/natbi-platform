<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Investisseur - Nat-Bi</title>
    <style>
        /* Styles de base */
        :root {
            --natbi-primary: #2a7f3a;
            --natbi-secondary: #1e6b2d;
            --natbi-orange: #e67e22;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        
        /* En-tête */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--natbi-primary);
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: var(--natbi-primary);
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .user-info {
            background-color: rgba(42, 127, 58, 0.08);
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 15px;
            display: inline-block;
            text-align: left;
        }
        
        /* Sections */
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            color: var(--natbi-primary);
            font-size: 18px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        /* Tableaux */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background-color: var(--natbi-primary);
            color: white;
            text-align: left;
            padding: 10px;
            font-weight: bold;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* Total */
        .total-row {
            background-color: rgba(230, 126, 34, 0.1) !important;
        }
        
        .total {
            font-weight: bold;
            color: var(--natbi-orange);
        }
        
        /* Statuts */
        .statut {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .statut-termine {
            background-color: rgba(42, 127, 58, 0.1);
            color: var(--natbi-primary);
            border: 1px solid rgba(42, 127, 58, 0.3);
        }
        
        .statut-encours {
            background-color: rgba(41, 128, 185, 0.1);
            color: #2980b9;
            border: 1px solid rgba(41, 128, 185, 0.3);
        }
        
        /* Icônes */
        .bi {
            font-family: 'DejaVu Sans';
            font-style: normal;
            font-weight: normal;
        }
        
        /* Pied de page */
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            font-size: 11px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <h1>Rapport d'Investissement - Nat-Bi</h1>
        <div class="user-info">
            <div><strong>Investisseur :</strong> {{ $user->name }}</div>
            <div><strong>Email :</strong> {{ $user->email }}</div>
            <div><strong>Date du rapport :</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <!-- Projets financés -->
    <div class="section">
        <div class="section-title">
            <span>📊</span> Projets financés
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre du projet</th>
                    <th>Montant investi (FCFA)</th>
                    <th>Membre porteur</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($projets as $index => $projet)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $projet->titre }}</td>
                        <td>{{ number_format($projet->pivot->montant_investi, 0, ',', ' ') }}</td>
                        <td>{{ $projet->membre->name }}</td>
                        <td>
                            <span class="statut statut-{{ $projet->statut === 'termine' ? 'termine' : 'encours' }}">
                                {{ ucfirst($projet->statut) }}
                            </span>
                        </td>
                    </tr>
                    @php $total += $projet->pivot->montant_investi; @endphp
                @endforeach
                <tr class="total-row">
                    <td colspan="2" class="total">Total investi</td>
                    <td colspan="3" class="total">{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Statistiques -->
    <div class="section">
        <div class="section-title">
            <span>📈</span> Statistiques d'investissement
        </div>
        <table>
            <thead>
                <tr>
                    <th>Projets terminés</th>
                    <th>Projets en cours</th>
                    <th>Montant total investi</th>
                    <th>Projet le plus financé</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $projets->where('statut', 'termine')->count() }}</td>
                    <td>{{ $projets->where('statut', '!=', 'termine')->count() }}</td>
                    <td>{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @php
                            $maxProjet = $projets->sortByDesc('pivot.montant_investi')->first();
                        @endphp
                        {{ $maxProjet->titre }} ({{ number_format($maxProjet->pivot->montant_investi, 0, ',', ' ') }} FCFA)
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        <p>© {{ date('Y') }} Nat-Bi - Coopérative Agricole</p>
        <p>Rapport généré le {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>