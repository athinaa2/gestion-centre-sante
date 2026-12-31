<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 40px 45px 70px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5pt; color: #1e2b38; line-height: 1.45; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
        .entete { border-bottom: 3px solid #1e3a5f; padding-bottom: 8px; }
        .entete td { vertical-align: middle; }
        .centre { font-size: 16pt; font-weight: bold; color: #1e3a5f; }
        .sous { font-size: 8pt; color: #4a6078; }
        .reference { text-align: right; font-size: 8.5pt; color: #4a6078; }
        h1 { font-size: 14pt; color: #1e3a5f; text-align: center; margin: 22px 0 14px; text-transform: uppercase; }
        .infos { background: #e6f1f8; border: 1px solid #c5d9ea; }
        .infos td { padding: 6px 10px; }
        .infos .libelle { width: 22%; font-weight: bold; color: #1e3a5f; }
        h2 { font-size: 11pt; color: #1f4e8c; border-bottom: 1px solid #c5d9ea; padding-bottom: 3px; margin: 18px 0 6px; }
        .lignes td { padding: 7px 10px; border-bottom: 1px solid #dbe6ee; }
        .lignes .numero { width: 7%; font-weight: bold; color: #1f4e8c; }
        .signatures { margin-top: 30px; page-break-inside: avoid; }
        .signatures td { width: 50%; }
        .cachet { width: 128px; height: 128px; border: 3px solid #1f4e8c; border-radius: 70px; padding: 4px; transform: rotate(-9deg); }
        .cachet .interne { height: 126px; border: 1px solid #1f4e8c; border-radius: 64px; text-align: center; color: #1f4e8c; font-weight: bold; font-size: 7.5pt; line-height: 1.3; }
        .signature { text-align: right; }
        .nom { font-size: 13pt; font-style: italic; color: #1e3a5f; }
        .trait { margin-left: 40%; border-top: 1px solid #1e3a5f; margin-top: 4px; }
        footer { position: fixed; bottom: -45px; left: 0; right: 0; border-top: 1px solid #c5d9ea; padding-top: 5px; text-align: center; font-size: 7.5pt; color: #4a6078; }
    </style>
</head>
<body>
    <footer>Document médical confidentiel · Centre de Radiologie · Imagerie médicale · Tanger</footer>

    @php($logo = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"><path d="M12 1.5 21 5v6.5c0 5.5-3.8 9.3-9 11-5.2-1.7-9-5.5-9-11V5z" fill="#1f4e8c"/><path d="M10.6 7h2.8v3.6H17v2.8h-3.6V17h-2.8v-3.6H7v-2.8h3.6z" fill="#ffffff"/></svg>')

    <table class="entete">
        <tr>
            <td style="width:60px"><img src="data:image/svg+xml;base64,{{ base64_encode($logo) }}" width="48" height="48" alt="Logo"></td>
            <td><div class="centre">Centre de Radiologie</div><div class="sous">IMAGERIE MÉDICALE · TANGER</div></td>
            <td class="reference">Réf. @yield('reference')<br>Édité le {{ now()->format('d/m/Y') }}</td>
        </tr>
    </table>

    @yield('contenu')

    <table class="signatures">
        <tr>
            <td>
                <div class="cachet"><div class="interne"><div style="padding-top:30px">CENTRE DE<br>RADIOLOGIE</div><div style="font-size:13pt">✚</div><div>TANGER</div></div></div>
            </td>
            <td class="signature">
                <strong>Signature du médecin</strong><br>
                @if ($signature)
                    <img src="{{ $signature }}" style="max-width:180px; max-height:70px" alt="Signature"><br>
                    <span>Dr. {{ $medecin }}</span>
                @else
                    <div class="nom">Dr. {{ $medecin }}</div>
                    <div class="trait"></div>
                    <span class="sous">Signé électroniquement</span>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
