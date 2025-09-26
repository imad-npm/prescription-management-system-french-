<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Ordonnance — PDF</title>
<style>
    /* --- Page / Reset --- */
    @page { size: A4; margin: 12mm; }

    *, *::before, *::after { box-sizing: border-box; }

    html, body {
        margin: 0;
        padding: 0;
        /* Ne pas forcer height: 297mm; */
        font-family: "DejaVu Sans", Arial, sans-serif;
        color: #1a1a1a;
        font-size: 11px;
        -webkit-text-size-adjust: none;
        overflow-x: hidden; /* filet de sécurité */
    }

    /* wrapper : doit tenir dans la zone imprimable :
       largeur disponible = 210mm - 2 * @page margin (ici 12mm) = 186mm */
    .wrapper {
        width: 100%;
        max-width: 186mm; /* zone imprimable */
        margin: 0 auto;
        padding: 4mm; /* espace interne *dans* la zone imprimable */
        box-sizing: border-box;
    }

    /* --- Header en table (stable pour DomPDF) --- */
    table.header-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed; /* crucial pour éviter overflow */
        margin-bottom: 6px;
        border-bottom: 1px solid #ddd;
    }
    .header-left { vertical-align: top; padding-right: 8px; padding-bottom: 1rem}
    .header-right { vertical-align: top; text-align: right; padding-left: 8px; }

    .doctor-name { font-size: 15px; font-weight: bold; margin: 0 0 2px 0; }
    .doctor-meta { margin: 0; line-height: 1.25; font-size: 10.5px; color: #111;
         word-wrap: break-word; overflow-wrap: break-word; }

    .header-right .barcode { display: inline-block; border: 1px solid #222; 
        padding: 1px 5px; font-size: 8px; letter-spacing: 1px; margin-bottom: 4px; }
    .header-right .date { font-size: 10px; margin: 0; }

    /* Forcer le retour ligne et éviter overflow dans toutes les cellules */
    table.header-table td { word-wrap: break-word;
         overflow-wrap: break-word; word-break: break-word; }

    /* --- Patient info (inline-block safe widths) --- */
    .patient-row {
        margin: 8px 0;
        padding-bottom: 6px;
        border-bottom: 1px solid #eee;
        font-size: 10.5px;
        clear: both;
    }
    .patient-item {
        display: inline-block;
        vertical-align: top;
        margin-right: 18px;
        min-width: 0;               /* <-- important pour ne pas forcer width */
        max-width: 45%;             /* limite pour éviter overflow */
        word-break: break-word;
    }
    .patient-item strong { font-weight: 600; }

    /* --- Title --- */
    .title { text-align: center; font-size: 20px; font-weight: bold; text-decoration: underline; margin: 10px 0; }

    /* --- Med list --- */
    .med-list {
        margin: 6px 0 10px 0;
        padding-left: 20px;
        font-size: 11px;
        max-width: 100%;
        word-break: break-word;
    }
    .med-list li { margin-bottom: 4px; break-inside: avoid; } /* avoid page-break inside item if possible */

    .med-name { display: block; font-weight: 700; text-transform: uppercase; 
        font-size: 11px; word-break: break-word; }
    .med-meta { color: #444; font-size: 10.5px; word-break: break-word; }
    .med-poso { margin-top: 4px; font-size: 10.5px; white-space: pre-wrap; } /* conserve retours ligne */

    /* --- Signature --- */
    .signature {
        width: 220px;
        float: right;
        text-align: center;
        margin-top: 12px;
    }
    .signature .name { display: block; text-decoration: underline; font-weight: 700; margin-top: 36px; }

    /* --- Footer fixed (DomPDF) --- */
    .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #f7f7f7;
        border-top: 1px solid #ddd;
        padding: 6px 12mm;
        font-size: 9px;
        color: #333;
        box-sizing: border-box;
    }
    .footer .left { display: inline-block; width: 50%; vertical-align: top; }
    .footer .right { display: inline-block; width: 48%; text-align: right; vertical-align: top; word-break: break-word; }

    /* images and long inline elements protection */
    img { max-width: 100%; height: auto; display: block; }
    .inline-elem { max-width: 100%; word-break: break-word; overflow-wrap: break-word; }

    /* safety helpers */
    .clear { clear: both; }
    .muted { color: #666; font-size: 10px; }
</style>
</head>
<body>
@php
    use Carbon\Carbon;
    $consult = $ordonnance->consultation ?? null;
    $patient = $consult->patient ?? null;
    $medicaments = $ordonnance->medicaments ?? collect();
    $ordoDate = $ordonnance->date_ordo ?? $consult->date_consultation ?? now();
@endphp

<div class="wrapper">
    <table class="header-table">
        <tr>
            <td class="header-left" style="width:65%;">
                <div class="doctor-name">Dr {{ ($doctor->name ?? 'NOM') }}</div>
                <div class="doctor-meta">
                    Médecine Générale<br>
                    @if(!empty($doctor->address)) {{ $doctor->address }}<br>@endif
                    @if(!empty($doctor->tel)) Tél : {{ $doctor->tel }}<br>@endif
                    @if(!empty($doctor->email)) Email : {{ $doctor->email }} @endif
                </div>
            </td>
            <td class="header-right" style="width:35%;">
                <div class="barcode">{{ $ordonnance->code ?? $ordonnance->id ?? 'N/A' }}</div>
                <div class="date muted">{{ 'Ville' }}, le {{ Carbon::parse($ordoDate)->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="patient-row">
        <div class="patient-item"><strong>Nom :</strong> {{ $patient->nom ?? $ordonnance->nom_patient ?? '—' }}</div>
        <div class="patient-item"><strong>Prénom :</strong> {{ $patient->prenom ?? $ordonnance->prenom_patient ?? '—' }}</div>
        @if(!empty($patient->date_naissance))
            <div class="patient-item"><strong>Âge :</strong> {{ Carbon::parse($patient->date_naissance)->age }} ans</div>
            <div class="patient-item"><strong>DN :</strong> {{ Carbon::parse($patient->date_naissance)->format('d/m/Y') }}</div>
        @elseif(!empty($ordonnance->age))
            <div class="patient-item"><strong>Âge :</strong> {{ $ordonnance->age }}</div>
        @endif
        @if(!empty($patient->numero_dossier))
            <div class="patient-item"><strong>Dossier :</strong> {{ $patient->numero_dossier }}</div>
        @endif
    </div>

    <div class="title">ORDONNANCE</div>

    <ol class="med-list">
        @forelse($medicaments as $med)
            @php
                $pivot = $med->pivot ?? null;
                $medNom = trim(($med->nom ?? $med->designation ?? 'Médicament') . ' ' . ($med->dosage ?? ''));
                $presentation = $pivot->presentation ?? $med->presentation ?? $med->forme ?? null;
                $posologie = $pivot->posologie ?? $pivot->instructions ?? 'Selon prescription.';
                $duree = $pivot->duree ?? $pivot->duration ?? null;
            @endphp

            <li>
                <span class="med-name inline-elem">{{ $medNom }}</span>
                @if(!empty($pivot->quantite))
                    <span class="med-meta inline-elem"> (Qté: {{ $pivot->quantite }})</span>
                @endif
                <br>
                <span class="med-meta"><strong>Posologie:</strong> {!! nl2br(e($posologie)) !!}</span>
                @if($duree)
                    <span class="med-meta" style="margin-left:8px;"><strong>Durée:</strong> {{ $duree }}</span>
                @endif
                @if(!empty(trim($pivot->instructions ?? '')))
                    <br><span class="med-meta"><strong>Instructions:</strong> {!! nl2br(e($pivot->instructions)) !!}</span>
                @endif
            </li>
        @empty
            <li>Aucun médicament prescrit.</li>
        @endforelse
    </ol>

    <div class="signature">
        <div class="muted">Signature et cachet</div>
        <span class="name">Dr {{ ($doctor->name ?? '') }}</span>
    </div>
    <div class="clear"></div>
</div>

<div class="footer">
    <div class="left"><strong>Allergies :</strong> {{ $patient->allergies ?? ($ordonnance->allergies ?? 'Non renseignées') }}</div>
    <div class="right">
        <span>{{ $doctor->address ?? 'Adresse du cabinet' }}</span> — <span>Tél: {{ $doctor->tel ?? '—' }}</span>
    </div>
</div>
</body>
</html>
