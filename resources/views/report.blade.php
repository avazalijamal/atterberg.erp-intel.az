<!doctype html>
<html lang="az"><head><meta charset="utf-8"><style>
@page{margin:24px 32px}
body{font-family:DejaVu Sans,sans-serif;color:#17293b;font-size:10px}
h1{font-size:24px;margin:0}
header{border-bottom:3px solid #087e72;margin-bottom:10px}
strong{color:#805000}
table{border-collapse:collapse;width:100%;table-layout:auto}
td{border-bottom:1px solid #dce5eb;padding:2.5px 5px;word-wrap:break-word}
th{text-align:left;padding:4px 5px;background:#e1edf1}
tr:nth-child(even){background:#f0f6f8}
.summary{table-layout:fixed;margin-bottom:12px}
.summary th{width:20%;background:transparent;font-weight:normal}
.summary td{width:30%}
footer{margin-top:16px}
.watermark{position:fixed;top:44%;left:0;right:0;text-align:center;font-size:66px;color:#203f54;opacity:.08;transform:rotate(-22deg)}
</style></head><body>
<div class="watermark">QARALAMA</div>
<header><h1>Atterberg Lab Pro</h1><p><strong>QARALAMA</strong> · {{ $file }}</p></header>
<table class="summary">
  @foreach ($summary as $pairs)
    <tr>@foreach ($pairs as [$label,$value])<th scope="row">{{ $label }}</th><td>{{ is_float($value) ? round($value,4) : ($value ?? '—') }}</td>@endforeach</tr>
  @endforeach
</table>
<table>
  <thead><tr>@foreach ($measurements[0] as $label)<th scope="col">{{ $label }}</th>@endforeach</tr></thead>
  <tbody>
    @foreach (array_slice($measurements,1) as $row)
      <tr>
        @foreach (array_pad($row,count($measurements[0]),null) as $value)
          <td>{{ is_float($value) ? round($value,4) : ($value ?? '—') }}</td>
        @endforeach
      </tr>
    @endforeach
  </tbody>
</table>
<footer>Laborant ____________________ &nbsp;&nbsp; Mühəndis ____________________</footer>
</body></html>
