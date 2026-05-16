<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Récapitulatif - {{ $teacher->full_name }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.5;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }

        .university-name {
            font-size: 18px;
            font-bold: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .document-title {
            font-size: 14px;
            margin: 10px 0;
            color: #555;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .info-grid td {
            padding: 5px 0;
        }

        .label {
            font-weight: bold;
            width: 150px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table.data-table th {
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }

        table.data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }

        .totals-section {
            margin-top: 30px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1 class="university-name">{{ $university_name }}</h1>
        <div class="document-title">Récapitulatif Individuel des Activités Pédagogiques</div>
        <div>Année Académique : {{ $academic_year }}</div>
    </div>

    <div class="info-section">
        <table class="info-grid">
            <tr>
                <td class="label">Nom de l'enseignant :</td>
                <td>{{ $teacher->full_name }}</td>
                <td class="label">Grade :</td>
                <td>{{ $teacher->grade }}</td>
            </tr>
            <tr>
                <td class="label">Département :</td>
                <td>{{ $teacher->department }}</td>
                <td class="label">Date d'édition :</td>
                <td>{{ $date }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Cours</th>
                <th>Séquence</th>
                <th>Ressource</th>
                <th>Complexité</th>
                <th>Type</th>
                <th style="text-align: right;">Heures (h)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td>{{ $activity->resource->sequence->course->title }}</td>
                    <td>{{ $activity->resource->sequence->title }}</td>
                    <td>{{ ucfirst($activity->resource->type) }}</td>
                    <td>Niveau {{ $activity->resource->complexity_level }}</td>
                    <td>{{ $activity->resource->is_update ? 'Mise à jour' : 'Création' }}</td>
                    <td style="text-align: right;">{{ number_format($activity->hours, 1) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Aucune activité validée trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="totals-section">
        <table style="width: 250px; margin-left: auto; border: 1px solid #444; border-collapse: collapse;">
            <tr>
                <td style="padding: 5px; font-weight: bold;">Volume Total Validé :</td>
                <td style="padding: 5px; text-align: right;">{{ number_format($teacher->total_validated_hours, 1) }} h</td>
            </tr>
            <tr>
                <td style="padding: 5px; font-weight: bold;">Seuil Statutaire :</td>
                <td style="padding: 5px; text-align: right;">{{ number_format($threshold, 1) }} h</td>
            </tr>
            @if($teacher->complimentary_hours > 0)
                <tr style="color: #d97706;">
                    <td style="padding: 5px; font-weight: bold;">Heures Complémentaires :</td>
                    <td style="padding: 5px; text-align: right;">{{ number_format($teacher->complimentary_hours, 1) }} h</td>
                </tr>
            @endif
        </table>
    </div>

    <div class="footer">
        Document généré automatiquement par le système Gestion des heures - Page 1/1
    </div>
</body>

</html>