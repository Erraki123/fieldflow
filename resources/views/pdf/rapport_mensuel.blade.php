<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:11px; color:#1a1a1a; direction:rtl; }
        .header { background:#1e3a5f; color:white; padding:16px; margin-bottom:16px; }
        h1 { margin:0; font-size:18px; }
        h3 { background:#f1f5f9; padding:5px 10px; font-size:12px; border-right:4px solid #2563eb; margin:12px 0 6px; }
        table { width:100%; border-collapse:collapse; margin-bottom:12px; }
        td, th { padding:5px 8px; border:1px solid #dee2e6; font-size:10px; }
        th { background:#f8fafc; font-weight:bold; }
        .kpi { display:inline-block; width:22%; text-align:center; padding:10px; border:1px solid #dee2e6; border-radius:6px; margin:2px; }
        .kpi .val { font-size:20px; font-weight:bold; color:#1e3a5f; }
        .footer { text-align:center; color:#6c757d; font-size:9px; border-top:1px solid #dee2e6; padding-top:8px; margin-top:12px; }
    </style>
</head>
<body>
    @php $moisNoms=['','يناير','فبراير','مارس','أبريل','ماي','يونيو','يوليوز','غشت','شتنبر','أكتوبر','نونبر','دجنبر']; @endphp

    <div class="header">
        <h1>التقرير الشهري — {{ $moisNoms[$mois] }} {{ $annee }}</h1>
        <div>Field Service — {{ now()->format('d/m/Y') }}</div>
    </div>

    <div class="kpi"><div class="val">{{ $data['statuts']['total'] }}</div>إجمالي التدخلات</div>
    <div class="kpi"><div class="val">{{ number_format($data['ca_total'],0) }}</div>رقم الأعمال (DH)</div>
    <div class="kpi"><div class="val">{{ $data['statuts']['valide'] }}</div>تدخلات مقبولة</div>
    <div class="kpi"><div class="val">{{ $data['note_moyenne'] ?: 'N/A' }}</div>معدل التقييم ⭐</div>

    <h3>أداء التقنيين</h3>
    <table>
        <thead>
            <tr>
                <th>التقني</th>
                <th>التدخلات</th>
                <th>المنجزة</th>
                <th>رقم الأعمال (DH)</th>
                <th>التقييم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['par_technicien'] as $t)
                <tr>
                    <td>{{ $t['nom'] }}</td>
                    <td>{{ $t['total'] }}</td>
                    <td>{{ $t['valide'] }}</td>
                    <td>{{ number_format($t['ca'],2) }}</td>
                    <td>{{ $t['moyenne_note'] ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>قائمة التدخلات</h3>
    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>العميل</th>
                <th>التقني</th>
                <th>التاريخ</th>
                <th>الحالة</th>
                <th>المبلغ (DH)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['interventions'] as $i)
                <tr>
                    <td>{{ $i->numero }}</td>
                    <td>{{ $i->client->nom_complet }}</td>
                    <td>{{ $i->technicien->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($i->date_intervention)->format('d/m/Y') }}</td>
                    <td>{{ $i->statut }}</td>
                    <td>{{ number_format($i->pieces->sum('total') + $i->montant_main_oeuvre,2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="5" style="text-align:right; font-weight:bold;">الإجمالي</td>
                <td>{{ number_format($data['ca_total'],2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">تم التوليد في: {{ now()->format('d/m/Y H:i') }} — Field Service Management System</div>
</body>
</html>
