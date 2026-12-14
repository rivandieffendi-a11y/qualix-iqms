<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Capa, Document, Inspection, InternalAudit, Ncr, Product, Umkm, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class QualityController extends Controller
{
    const LIM = ['incoming' => 4, 'in-process' => 3, 'final' => 2];

    private function lim()
    {
        $m = Umkm::find(auth()->user()->umkm_id);
        return $m
            ? ['incoming' => (float) $m->limit_incoming, 'in-process' => (float) $m->limit_inprocess, 'final' => (float) $m->limit_final]
            : self::LIM;
    }

    private function own($m)
    {
        abort_unless(auth()->user()->role === 'admin' || $m->umkm_id === auth()->user()->umkm_id, 404);
    }

    private function log($t)
    {
        ActivityLog::create(['user_id' => auth()->id(), 'action' => $t]);
    }

    private function code($p, $m)
    {
        return $p . '-' . now()->year . '-' . str_pad($m::withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
    }

    public static function kpi($pid = null)
    {
        $I = Inspection::when($pid, fn ($q) => $q->where('product_id', $pid));
        $s = (clone $I)->sum('sample_qty');
        $c = (clone $I)->sum('defect_qty');
        $n = (clone $I)->count();

        $N = Ncr::with('product')->when($pid, fn ($q) => $q->where('product_id', $pid))->get();
        $cost = $N->whereIn('disposition', ['Rework', 'Scrap']);

        return [
            'dr' => $s ? $c / $s * 100 : 0,
            'ftt' => $n ? (clone $I)->where('passed', 1)->count() / $n * 100 : 0,
            'rework' => $N->where('disposition', 'Rework')->sum('qty'),
            'scrap' => $N->where('disposition', 'Scrap')->sum('qty'),
            'cost' => $cost->sum(fn ($x) => $x->qty * ($x->product->unit_price ?? 0)),
            'ncrs' => $cost,
            'pareto' => $N->groupBy('defect_type')->map->sum('qty')->sortDesc(),
            'trend' => (clone $I)->orderBy('inspected_at')->get()->map(fn ($i) => [
                'd' => $i->inspected_at->format('d/m'),
                'v' => round($i->defect_qty / $i->sample_qty * 100, 1),
            ])->values(),
        ];
    }

    public function inspeksi()
    {
        return view('inspeksi', [
            'products' => Product::all(),
            'lim' => $this->lim(),
            'rows' => Inspection::with('product')->latest('inspected_at')->latest('id')->take(10)->get(),
        ]);
    }

    public function inspeksiStore(Request $r)
    {
        $d = $r->validate([
            'stage' => 'required|in:incoming,in-process,final',
            'product_id' => ['required', Rule::exists('products', 'id')->where('umkm_id', auth()->user()->umkm_id)],
            'lot' => 'required|max:30',
            'inspected_at' => 'required|date',
            'sample_qty' => 'required|integer|min:1',
            'defect_qty' => 'required|integer|min:0|lte:sample_qty',
        ]);

        $pass = $d['defect_qty'] / $d['sample_qty'] * 100 <= $this->lim()[$d['stage']];
        $i = Inspection::create($d + [
            'code' => $this->code('INS', Inspection::class),
            'passed' => $pass,
            'inspector_id' => auth()->id(),
        ]);

        $this->log('Menyimpan ' . $i->code . ($pass ? ' (lolos)' : ' (gagal)'));

        return $pass
            ? back()->with('ok', $i->code . ' disimpan: LOLOS.')
            : redirect()->route('ncr.index', ['from' => $i->id])->with('ok', $i->code . ' GAGAL. Buat NCR pada form di bawah.');
    }

    public function ncrIndex(Request $r)
    {
        $q = Ncr::with(['product', 'capa'])->latest('id');
        if ($r->status) {
            $q->where('status', $r->status);
        }
        if ($r->severity) {
            $q->where('severity', $r->severity);
        }
        if ($t = $r->q) {
            $q->where(fn ($w) => $w->where('code', 'like', "%$t%")->orWhere('lot', 'like', "%$t%")->orWhere('defect_type', 'like', "%$t%"));
        }

        return view('ncr', [
            'rows' => $q->get(),
            'products' => Product::all(),
            'from' => Inspection::find($r->from),
            'f' => $r->only('q', 'status', 'severity'),
        ]);
    }

    public function ncrStore(Request $r)
    {
        $d = $r->validate([
            'inspection_id' => ['nullable', Rule::exists('inspections', 'id')->where('umkm_id', auth()->user()->umkm_id)],
            'product_id' => ['required', Rule::exists('products', 'id')->where('umkm_id', auth()->user()->umkm_id)],
            'lot' => 'required|max:30',
            'defect_type' => 'required|max:80',
            'qty' => 'required|integer|min:1',
            'severity' => 'required|in:Mayor,Minor',
            'disposition' => 'required|in:Rework,Scrap,Terima bersyarat',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:4096',
        ]);

        $path = $r->file('photo') ? $r->file('photo')->store('ncr', 'public') : null;
        unset($d['photo']);

        $n = Ncr::create($d + [
            'code' => $this->code('NCR', Ncr::class),
            'photo_path' => $path,
            'status' => 'Open',
            'created_by' => auth()->id(),
        ]);

        $this->log('Membuat ' . $n->code);

        return redirect()->route('ncr.show', $n)->with(
            'ok',
            $n->code . ' berhasil disimpan' . ($n->severity === 'Mayor' ? '. NCR Mayor wajib memiliki CAPA dari Manajer Mutu.' : '.') . ($path ? '' : ' Bukti foto belum dilampirkan.')
        );
    }

    public function ncrShow(Ncr $ncr)
    {
        $this->own($ncr);
        $ncr->load('product', 'capa.pic');

        return view('ncr_show', [
            'n' => $ncr,
            'pics' => User::whereIn('role', ['sv', 'mm'])->where('umkm_id', auth()->user()->umkm_id)->where('is_active', 1)->get(),
        ]);
    }

    public function ncrStart(Ncr $ncr)
    {
        $this->own($ncr);
        abort_unless($ncr->status === 'Open', 422);
        $ncr->update(['status' => 'In Progress']);
        $this->log($ncr->code . ' menjadi In Progress');

        return back()->with('ok', 'Penanganan ' . $ncr->code . ' dimulai.');
    }

    public function ncrClose(Ncr $ncr)
    {
        $this->own($ncr);
        abort_if($ncr->capa || $ncr->severity === 'Mayor', 422, 'NCR Mayor atau yang memiliki CAPA ditutup melalui verifikasi CAPA.');
        $ncr->update(['status' => 'Closed']);
        $this->log('Menutup ' . $ncr->code);

        return back()->with('ok', $ncr->code . ' ditutup.');
    }

    public function capaIndex()
    {
        return view('capa', [
            'rows' => Capa::with('ncr', 'pic')->latest('id')->get(),
            'wajib' => Ncr::where('severity', 'Mayor')->doesntHave('capa')->where('status', '!=', 'Closed')->get(),
        ]);
    }

    public function capaStore(Request $r, Ncr $ncr)
    {
        $this->own($ncr);
        abort_if($ncr->capa, 422, 'NCR ini sudah memiliki CAPA.');

        $d = $r->validate([
            'why' => 'required|array|size:5',
            'why.*' => 'required|string|max:200',
            'corrective' => 'required|string',
            'preventive' => 'required|string',
            'pic_id' => ['required', Rule::exists('users', 'id')->where('umkm_id', auth()->user()->umkm_id)],
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        $c = Capa::create($d + [
            'code' => $this->code('CAPA', Capa::class),
            'ncr_id' => $ncr->id,
            'status' => 'Open',
        ]);

        if ($ncr->status === 'Open') {
            $ncr->update(['status' => 'In Progress']);
        }
        $this->log('Membuat ' . $c->code);

        return back()->with('ok', $c->code . ' berhasil disimpan (status Open).');
    }

    public function capaProgress(Capa $capa)
    {
        $this->own($capa);
        abort_unless($capa->status === 'Open', 422);
        $capa->update(['status' => 'In Progress']);
        $this->log('Progres ' . $capa->code);

        return back()->with('ok', $capa->code . ' menjadi In Progress.');
    }

    public function capaVerify(Capa $capa)
    {
        $this->own($capa);
        abort_unless($capa->status === 'In Progress', 422, 'CAPA harus berstatus In Progress sebelum diverifikasi.');
        $capa->update(['status' => 'Closed', 'verified_by' => auth()->id()]);
        $capa->ncr->update(['status' => 'Closed']);
        $this->log('Verifikasi dan menutup ' . $capa->code);

        return back()->with('ok', $capa->code . ' diverifikasi dan ditutup.');
    }

    public function dokumen()
    {
        $q = Document::latest('id');
        if (auth()->user()->role !== 'mm') {
            $q->where('status', 'Aktif');
        }

        return view('dokumen', ['rows' => $q->get()]);
    }

    public function dokumenStore(Request $r)
    {
        $d = $r->validate([
            'code' => 'required|max:30',
            'title' => 'required|max:150',
            'type' => 'required|in:SOP,Instruksi Kerja,Formulir',
            'file' => 'required|file|mimes:pdf,docx|max:10240',
        ]);

        $code = strtoupper($d['code']);
        $doc = Document::create([
            'code' => $code,
            'title' => $d['title'],
            'type' => $d['type'],
            'revision' => Document::withTrashed()->where('code', $code)->count() + 1,
            'status' => 'Menunggu',
            'file_path' => $r->file('file')->store('documents'),
            'uploaded_by' => auth()->id(),
        ]);

        $this->log('Mengajukan ' . $doc->code . ' Rev ' . $doc->revision);

        return back()->with('ok', $doc->code . ' Rev ' . $doc->revision . ' diajukan, menunggu persetujuan.');
    }

    public function dokumenApprove(Document $document)
    {
        $this->own($document);
        Document::where('code', $document->code)->where('status', 'Aktif')->update(['status' => 'Arsip']);
        $document->update(['status' => 'Aktif', 'approved_by' => auth()->id()]);
        $this->log('Menyetujui ' . $document->code . ' Rev ' . $document->revision);

        return back()->with('ok', 'Dokumen aktif; versi lama diarsipkan.');
    }

    public function dokumenDownload(Document $document)
    {
        $this->own($document);
        if (auth()->user()->role !== 'mm') {
            abort_unless($document->status === 'Aktif', 403, 'Hanya dokumen berstatus Aktif yang dapat diunduh.');
        }

        $ext = pathinfo($document->file_path, PATHINFO_EXTENSION) ?: 'pdf';
        $filename = $document->code . '_Rev' . $document->revision . '.' . $ext;

        if (Storage::disk('local')->exists($document->file_path)) {
            $this->log('Mengunduh ' . $document->code . ' Rev ' . $document->revision);
            return Storage::disk('local')->download($document->file_path, $filename);
        }

        if (Storage::disk('public')->exists($document->file_path)) {
            $this->log('Mengunduh ' . $document->code . ' Rev ' . $document->revision);
            return Storage::disk('public')->download($document->file_path, $filename);
        }

        abort(404, 'File fisik dokumen tidak ditemukan di penyimpanan.');
    }

    // =========================================================================
    // AUDIT INTERNAL (ISO 9001 KLAUSUL 9.2)
    // =========================================================================
    public function auditIndex()
    {
        return view('audit', [
            'rows' => InternalAudit::with(['auditor', 'ncr'])->latest('audit_date')->latest('id')->get(),
            'products' => Product::all(),
        ]);
    }

    public function auditStore(Request $r)
    {
        $d = $r->validate([
            'audit_date' => 'required|date',
            'area' => 'required|string|max:120',
            'clause' => 'nullable|string|max:80',
            'auditee_name' => 'nullable|string|max:100',
            'status' => 'required|in:Dijadwalkan,Selesai,Tindak Lanjut',
            'summary' => 'nullable|string',
            'items' => 'nullable|array',
            'items.*.question' => 'required_with:items|string|max:255',
            'items.*.result' => 'required_with:items|in:Sesuai,Observasi,Ketidaksesuaian',
            'items.*.note' => 'nullable|string|max:255',
        ]);

        $items = collect($d['items'] ?? [])
            ->filter(fn ($row) => !empty(trim($row['question'] ?? '')))
            ->values()
            ->all();

        $conformity = collect($items)->where('result', 'Sesuai')->count();
        $observation = collect($items)->where('result', 'Observasi')->count();
        $nc = collect($items)->where('result', 'Ketidaksesuaian')->count();

        $status = $d['status'];
        if ($nc > 0 && $status === 'Selesai') {
            $status = 'Tindak Lanjut';
        }

        $audit = InternalAudit::create([
            'code' => $this->code('AUD', InternalAudit::class),
            'audit_date' => $d['audit_date'],
            'area' => $d['area'],
            'clause' => $d['clause'] ?? 'ISO 9001:2015',
            'auditor_id' => auth()->id(),
            'auditee_name' => $d['auditee_name'] ?? '-',
            'checklist' => $items,
            'summary' => $d['summary'] ?? null,
            'conformity_count' => $conformity,
            'observation_count' => $observation,
            'nc_count' => $nc,
            'status' => $status,
        ]);

        $this->log('Mencatat Audit Internal ' . $audit->code . ' (' . $audit->area . ')');

        return redirect()->route('audit.show', $audit)->with('ok', 'Audit Internal ' . $audit->code . ' berhasil disimpan.');
    }

    public function auditShow(InternalAudit $audit)
    {
        $this->own($audit);
        $audit->load(['auditor', 'ncr.capa']);

        return view('audit_show', [
            'audit' => $audit,
            'products' => Product::all(),
        ]);
    }

    public function auditComplete(InternalAudit $audit)
    {
        $this->own($audit);
        $audit->update(['status' => 'Selesai']);
        $this->log('Menyelesaikan Audit Internal ' . $audit->code);

        return back()->with('ok', 'Status Audit ' . $audit->code . ' diperbarui menjadi Selesai.');
    }

    public function auditCreateNcr(Request $r, InternalAudit $audit)
    {
        $this->own($audit);
        abort_if($audit->ncr_id, 422, 'Audit ini sudah ditindaklanjuti ke NCR.');

        $d = $r->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('umkm_id', auth()->user()->umkm_id)],
            'lot' => 'required|max:30',
            'defect_type' => 'required|max:80',
            'qty' => 'required|integer|min:1',
            'severity' => 'required|in:Mayor,Minor',
            'disposition' => 'required|in:Rework,Scrap,Terima bersyarat',
            'description' => 'nullable|string',
        ]);

        $ncr = Ncr::create($d + [
            'code' => $this->code('NCR', Ncr::class),
            'status' => 'Open',
            'created_by' => auth()->id(),
            'description' => ($d['description'] ? $d['description'] . ' ' : '') . '[Temuan Audit Internal: ' . $audit->code . ' - ' . $audit->area . ']',
        ]);

        $audit->update([
            'ncr_id' => $ncr->id,
            'status' => 'Tindak Lanjut',
        ]);

        $this->log('Membuat ' . $ncr->code . ' dari temuan ' . $audit->code);

        return redirect()->route('ncr.show', $ncr)->with('ok', 'NCR ' . $ncr->code . ' berhasil dibuat dari temuan audit ' . $audit->code . '.');
    }

    // =========================================================================
    // LAPORAN KPI & EKSPOR CSV/EXCEL
    // =========================================================================
    public function laporan(Request $r)
    {
        return view('laporan', [
            'k' => self::kpi($r->product),
            'products' => Product::all(),
            'pid' => $r->product,
        ]);
    }

    public function laporanExport(Request $r)
    {
        $pid = $r->product;
        $k = self::kpi($pid);
        $umkm = auth()->user()->umkm;
        $productLabel = $pid ? (Product::find($pid)->name ?? 'Produk Terpilih') : 'Semua Produk';
        $filename = 'Laporan_KPI_Mutu_' . str_replace(' ', '_', $umkm->name ?? 'UMKM') . '_' . now()->format('Ymd_His') . '.csv';

        $this->log('Mengekspor Laporan KPI Mutu (' . $productLabel . ')');

        return response()->streamDownload(function () use ($k, $umkm, $productLabel) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN KPI MUTU & COST OF POOR QUALITY (COPQ) - IQMS']);
            fputcsv($out, ['Nama UMKM', $umkm->name ?? 'Platform']);
            fputcsv($out, ['Filter Produk', $productLabel]);
            fputcsv($out, ['Tanggal Ekspor', now()->format('d/m/Y H:i')]);
            fputcsv($out, []);

            fputcsv($out, ['RINGKASAN KPI UTAMA']);
            fputcsv($out, ['Indikator', 'Nilai']);
            fputcsv($out, ['Defect Rate (%)', number_format($k['dr'], 2, '.', '') . '%']);
            fputcsv($out, ['First Time Through / FTT (%)', number_format($k['ftt'], 2, '.', '') . '%']);
            fputcsv($out, ['Total Unit Rework', $k['rework']]);
            fputcsv($out, ['Total Unit Scrap', $k['scrap']]);
            fputcsv($out, ['Estimasi Biaya Mutu Buruk / COPQ (Rp)', (int) $k['cost']]);
            fputcsv($out, []);

            fputcsv($out, ['PARETO PENYEBAB CACAT']);
            fputcsv($out, ['Jenis Cacat', 'Jumlah Unit Cacat']);
            foreach ($k['pareto'] as $type => $qty) {
                fputcsv($out, [$type, $qty]);
            }
            fputcsv($out, []);

            fputcsv($out, ['RINCIAN NCR PENYUMBANG BIAYA MUTU (REWORK & SCRAP)']);
            fputcsv($out, ['Kode NCR', 'SKU', 'Nama Produk', 'Lot', 'Jenis Cacat', 'Severity', 'Disposisi', 'Qty', 'Harga Satuan (Rp)', 'Estimasi COPQ (Rp)', 'Status']);
            foreach ($k['ncrs'] as $x) {
                $unitPrice = (float) ($x->product->unit_price ?? 0);
                fputcsv($out, [
                    $x->code,
                    $x->product->sku ?? '-',
                    $x->product->name ?? '-',
                    $x->lot,
                    $x->defect_type,
                    $x->severity,
                    $x->disposition,
                    $x->qty,
                    (int) $unitPrice,
                    (int) ($x->qty * $unitPrice),
                    $x->status,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function produk()
    {
        return view('admin.products', ['rows' => Product::orderBy('id')->get()]);
    }

    public function produkStore(Request $r)
    {
        $d = $r->validate([
            'sku' => 'required|max:20',
            'name' => 'required|max:100',
            'unit_price' => 'required|numeric|min:1',
        ]);

        $p = Product::create(['sku' => strtoupper($d['sku'])] + $d);
        $this->log('Menambah produk ' . $p->sku);

        return back()->with('ok', 'Produk ' . $p->sku . ' disimpan.');
    }
}
