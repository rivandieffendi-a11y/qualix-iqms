<?php

namespace App\Console\Commands;

use App\Models\{Umkm, User};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\{DB, Schema};

class IqmsCek extends Command
{
    protected $signature = 'iqms:cek';
    protected $description = 'Cek pemisahan data per UMKM';

    public function handle()
    {
        $tables = ['products', 'inspections', 'ncrs', 'capas', 'documents'];
        $headers = ['ID', 'UMKM', 'Akun', 'Produk', 'Inspeksi', 'NCR', 'CAPA', 'Dokumen'];

        if (Schema::hasTable('internal_audits')) {
            $tables[] = 'internal_audits';
            $headers[] = 'Audit Internal';
        }

        $rows = Umkm::orderBy('id')->get()->map(fn ($m) => [
            $m->id,
            $m->name,
            User::where('umkm_id', $m->id)->count(),
            ...array_map(fn ($t) => DB::table($t)->where('umkm_id', $m->id)->count(), $tables),
        ]);

        $this->table($headers, $rows);

        foreach ($tables as $t) {
            if ($n = DB::table($t)->whereNull('umkm_id')->count()) {
                $this->warn("$t: $n baris belum punya umkm_id");
            }
        }

        $o = User::whereNull('umkm_id')->where('role', '!=', 'admin')->get(['id', 'name', 'email', 'role']);
        $o->isEmpty()
            ? $this->info('Semua akun non-admin sudah punya UMKM.')
            : $this->warn('Akun tanpa UMKM (atur di Admin > Pengguna): ' . $o->pluck('email')->implode(', '));
    }
}
