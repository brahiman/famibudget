<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dépenses - FamiBudget</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 30px;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #34495e;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #34495e;
            color: white;
        }
        .text-end {
            text-align: right;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #34495e;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>Liste des Dépenses - FamiBudget</h1>
    <p>Date d'export : {{ now()->format('d/m/Y à H:i') }}</p>
</div>

<table>
    <thead>
    <tr>
        <th>Date</th>
        <th>Description</th>
        <th>Catégorie</th>
        <th>Payeur</th>
        <th>Bénéficiaire</th>
        <th>Compte</th>
        <th class="text-end">Montant</th>
    </tr>
    </thead>
    <tbody>
    @foreach($expenses as $expense)
        <tr>
            <td>{{ $expense->transaction_date->format('d/m/Y') }}</td>
            <td>{{ $expense->description }}</td>
            <td>{{ $expense->category?->name ?? '—' }}</td>
            <td>{{ $expense->member?->name ?? '—' }}</td>
            <td>
                @if($expense->external_beneficiary)
                    {{ $expense->external_beneficiary }} <small>(extérieur)</small>
                @elseif($expense->beneficiary)
                    {{ $expense->beneficiary->name }}
                @else
                    Famille entière
                @endif
            </td>
            <td>{{ $expense->account?->name ?? '—' }}</td>
            <td class="text-end text-danger fw-bold">
                -{{ number_format($expense->amount, 0, ',', ' ') }} XOF
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<p style="text-align: center; margin-top: 30px; color: #7f8c8d;">
    Total des dépenses : <strong>{{ number_format($expenses->sum('amount'), 0, ',', ' ') }} XOF</strong>
</p>
</body>
</html>
