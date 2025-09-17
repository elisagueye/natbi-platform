<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport individuel - Nat-Bi</title>
    <style>
        /* Styles de base inspirés de public.blade.php */
        :root {
            --natbi-primary: #2a7f3a;
            --natbi-secondary: #1e6b2d;
            --natbi-light: #f8f9fa;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.5;
        }
        
        h1, h2, h3 {
            color: var(--natbi-primary);
            font-family: 'DejaVu Sans', sans-serif;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            border-bottom: 2px solid var(--natbi-primary);
            padding-bottom: 10px;
        }
        
        h2 {
            margin-top: 25px;
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 5px;
        }
        
        /* Tableaux améliorés */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 13px;
        }
        
        th {
            background-color: var(--natbi-primary);
            color: white;
            text-align: left;
            padding: 8px 10px;
            font-weight: 600;
        }
        
        td {
            padding: 7px 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: rgba(42, 127, 58, 0.08);
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-success {
            background-color: rgba(42, 127, 58, 0.1);
            color: var(--natbi-primary);
            border: 1px solid rgba(42, 127, 58, 0.3);
        }
        
        /* En-tête */
        .header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .logo {
            height: 50px;
            margin-bottom: 10px;
        }
        
        .user-info {
            margin-top: 20px;
            padding: 10px;
            background-color: rgba(42, 127, 58, 0.05);
            border-radius: 5px;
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
    <!-- En-tête du rapport -->
    <div class="header">
        <h1>Rapport individuel - Nat-Bi</h1>
        <div class="user-info">
            <strong>Membre:</strong> {{ $user->name }}<br>
            <strong>Date du rapport:</strong> {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Section Produits -->
    <h2><i class="bi bi-basket-fill"></i> Produits</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produits as $produit)
                <tr>
                    <td>{{ $produit->nom }}</td>
                    <td>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                    <td>
                        <span class="badge {{ $produit->stock > 0 ? 'badge-success' : '' }}">
                            {{ $produit->stock }} {{ $produit->stock > 0 ? 'disponible(s)' : 'épuisé' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #777;">
                        Aucun produit enregistré
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section Projets -->
    <h2><i class="bi bi-lightbulb-fill"></i> Projets</h2>
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Montant</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projets as $projet)
                <tr>
                    <td>{{ $projet->titre }}</td>
                    <td>{{ number_format($projet->montant, 0, ',', ' ') }} FCFA</td>
                    <td>
                        @if($projet->statut === 'termine')
                            <span class="badge badge-success">Terminé</span>
                        @else
                            <span>{{ ucfirst($projet->statut) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #777;">
                        Aucun projet enregistré
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section Cotisations -->
    <h2><i class="bi bi-cash-stack"></i> Cotisations</h2>
    <table>
        <thead>
            <tr>
                <th>Montant</th>
                <th>Date</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cotisations as $cotisation)
                <tr>
                    <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $cotisation->created_at->format('d/m/Y') }}</td>
                    <td>
                        @if($loop->last)
                            <strong>{{ number_format($cotisations->sum('montant'), 0, ',', ' ') }} FCFA</strong>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #777;">
                        Aucune cotisation enregistrée
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Section Participations -->
    <h2><i class="bi bi-calendar-event"></i> Participations aux activités</h2>
    <table>
        <thead>
            <tr>
                <th>Activité</th>
                <th>Type</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($participations as $part)
                <tr>
                    <td>{{ $part->activite->titre ?? 'Inconnu' }}</td>
                    <td>{{ ucfirst($part->activite->type ?? 'Non défini') }}</td>
                    <td>{{ \Carbon\Carbon::parse($part->activite->date)->format('d/m/Y') ?? '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #777;">
                        Aucune participation enregistrée
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pied de page -->
    <div class="footer">
        Rapport généré le {{ now()->format('d/m/Y H:i') }}<br>
        © {{ date('Y') }} Nat-Bi - Coopérative Agricole
    </div>
</body>
</html>