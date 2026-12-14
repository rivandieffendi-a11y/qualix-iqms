<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Qualix Quality & COPQ Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 text-slate-800 bg-white" onload="window.print()">
    <div class="flex justify-between items-start border-b pb-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Qualix IQMS — Quality &amp; COPQ Report</h1>
            <p class="text-sm text-slate-500">{{ $org?->name ?? 'Organization' }} · Generated {{ now()->format('d M Y H:i') }}</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-slate-900 text-white text-xs rounded-lg print:hidden">Print / Save PDF</button>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="border p-4 rounded-xl"><div class="text-xs text-slate-500">First Time Through</div><div class="text-xl font-bold">{{ number_format($k['ftt'], 1) }}%</div></div>
        <div class="border p-4 rounded-xl"><div class="text-xs text-slate-500">Defect Rate</div><div class="text-xl font-bold">{{ number_format($k['dr'], 2) }}%</div></div>
        <div class="border p-4 rounded-xl"><div class="text-xs text-slate-500">Rework / Scrap</div><div class="text-xl font-bold">{{ $k['rework'] }} / {{ $k['scrap'] }}</div></div>
        <div class="border p-4 rounded-xl"><div class="text-xs text-slate-500">Estimated COPQ</div><div class="text-xl font-bold">Rp {{ number_format($k['cost'], 0, ',', '.') }}</div></div>
    </div>

    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b bg-slate-50">
                <th class="p-3">NCR Code</th>
                <th class="p-3">Product</th>
                <th class="p-3">Defect Type</th>
                <th class="p-3">Disposition</th>
                <th class="p-3">Qty</th>
                <th class="p-3 text-right">COPQ (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($k['copq_ncrs'] as $x)
            <tr class="border-b">
                <td class="p-3 font-semibold">{{ $x->code }}</td>
                <td class="p-3">{{ $x->product->name ?? '-' }}</td>
                <td class="p-3">{{ $x->defect_type }}</td>
                <td class="p-3">{{ $x->disposition }}</td>
                <td class="p-3">{{ $x->qty }}</td>
                <td class="p-3 text-right font-semibold">Rp {{ number_format($x->qty * ($x->product->unit_price ?? 0), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
