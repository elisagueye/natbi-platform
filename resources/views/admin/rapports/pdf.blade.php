<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Global PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h1 { text-align: center; margin-bottom: 20px; }
        ul { list-style-type: none; padding: 0; }
        li { margin-bottom: 10px; font-size: 16px; }
    </style>
</head>
<body>
    <h1>📊 Rapport Global Administrateur</h1>
    <ul>
        <li>Nombre d'utilisateurs : {{ $nbUsers }}</li>
        <li>Nombre de produits : {{ $nbProduits }}</li>
        <li>Stock total : {{ $stockTotal }}</li>
        <li>Nombre de cotisations : {{ $nbCotisations }}</li>
        <li>Nombre de projets : {{ $nbProjets }}</li>
        <li>Nombre de participations : {{ $nbParticipations }}</li>
    </ul>
</body>
</html>
