<?php

namespace Database\Seeders;

use App\Models\{
    AcceptanceCriterion,
    ActivityLog,
    AuditFinding,
    Capa,
    DefectType,
    Document,
    Inspection,
    InternalAudit,
    Ncr,
    Notification,
    Organization,
    Product,
    User
};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = Hash::make('Pass1234');

        // 1. Organizations (Garment SMEs)
        $org1 = Organization::create([
            'code' => 'ORG-0147',
            'name' => 'Bintang Jaya Collection',
            'monogram' => 'BJ',
            'industry' => 'Garment & Apparel',
            'phone' => '+62 22 8742 1099',
            'address' => 'Jl. Industri Tekstil No. 18, Cimahi, Jawa Barat',
            'status' => 'Active',
            'limit_incoming' => 3.00,
            'limit_inprocess' => 2.50,
            'limit_final' => 1.00,
        ]);

        $org2 = Organization::create([
            'code' => 'ORG-0146',
            'name' => 'Konveksi Basir Klaten',
            'monogram' => 'BK',
            'industry' => 'Garment & Apparel',
            'phone' => '+62 272 321 440',
            'address' => 'Jl. Raya Solo-Jogja KM 24, Klaten, Jawa Tengah',
            'status' => 'Active',
            'limit_incoming' => 3.00,
            'limit_inprocess' => 2.50,
            'limit_final' => 1.00,
        ]);

        $org3 = Organization::create([
            'code' => 'ORG-0145',
            'name' => 'CV Iqra Textile',
            'monogram' => 'IT',
            'industry' => 'Textile & Garment',
            'phone' => '+62 21 5589 2210',
            'address' => 'Kawasan Industri Cikupa Blok C4, Tangerang',
            'status' => 'Review',
            'limit_incoming' => 3.00,
            'limit_inprocess' => 2.50,
            'limit_final' => 1.00,
        ]);

        // 2. Users (5 Roles + Multi-tenant users)
        $admin = User::create([
            'organization_id' => null,
            'name' => 'System Administrator',
            'email' => 'admin@qualix.io',
            'role' => 'admin',
            'is_active' => true,
            'password' => $pw,
        ]);

        $budi = User::create([
            'organization_id' => $org1->id,
            'name' => 'Budi Santoso',
            'email' => 'budi@qualix.io',
            'role' => 'ow',
            'is_active' => true,
            'password' => $pw,
        ]);

        $rina = User::create([
            'organization_id' => $org1->id,
            'name' => 'Rina Wijaya',
            'email' => 'rina@qualix.io',
            'role' => 'qc',
            'is_active' => true,
            'password' => $pw,
        ]);

        $dedi = User::create([
            'organization_id' => $org1->id,
            'name' => 'Dedi Kurniawan',
            'email' => 'dedi@qualix.io',
            'role' => 'sv',
            'is_active' => true,
            'password' => $pw,
        ]);

        $alex = User::create([
            'organization_id' => $org1->id,
            'name' => 'Alex Morgan',
            'email' => 'alex@qualix.io',
            'role' => 'mm',
            'is_active' => true,
            'password' => $pw,
        ]);

        User::create([
            'organization_id' => $org1->id,
            'name' => 'Siti Rahma',
            'email' => 'siti@qualix.io',
            'role' => 'qc',
            'is_active' => false,
            'password' => $pw,
        ]);

        // Users for Tenant 2 & Tenant 3 (for isolation testing)
        $basirOwner = User::create([
            'organization_id' => $org2->id,
            'name' => 'Basir Hidayat',
            'email' => 'basir@qualix.io',
            'role' => 'ow',
            'is_active' => true,
            'password' => $pw,
        ]);
        User::create([
            'organization_id' => $org2->id,
            'name' => 'Tono QC Basir',
            'email' => 'tono@qualix.io',
            'role' => 'qc',
            'is_active' => true,
            'password' => $pw,
        ]);
        User::create([
            'organization_id' => $org3->id,
            'name' => 'Hendra Iqra',
            'email' => 'hendra@qualix.io',
            'role' => 'ow',
            'is_active' => true,
            'password' => $pw,
        ]);

        // 3. Acceptance Criteria
        foreach ([$org1, $org2, $org3] as $org) {
            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'incoming', 'max_defect_rate' => 3.00, 'description' => 'Fabric & accessories incoming inspection']);
            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'in-process', 'max_defect_rate' => 2.50, 'description' => 'Cutting & sewing line inline check']);
            AcceptanceCriterion::create(['organization_id' => $org->id, 'stage' => 'final', 'max_defect_rate' => 1.00, 'description' => 'Finished garment & packaging audit']);
        }

        // 4. Garment Products (IDR)
        $p1 = Product::create(['organization_id' => $org1->id, 'sku' => 'KMJ-01', 'name' => 'Kemeja Formal Lengan Panjang', 'category' => 'Garments', 'unit_price' => 85000]);
        $p2 = Product::create(['organization_id' => $org1->id, 'sku' => 'JKT-02', 'name' => 'Jaket Parka Canvas', 'category' => 'Outerwear', 'unit_price' => 145000]);
        $p3 = Product::create(['organization_id' => $org1->id, 'sku' => 'PLO-03', 'name' => 'Kaos Polo Pique Bordir', 'category' => 'Garments', 'unit_price' => 65000]);
        $p4 = Product::create(['organization_id' => $org1->id, 'sku' => 'CHN-04', 'name' => 'Celana Chino Slim Fit', 'category' => 'Garments', 'unit_price' => 95000]);

        // Global Master Products (for Admin catalog)
        Product::create(['organization_id' => null, 'sku' => 'MST-KMJ-01', 'name' => 'Kemeja Formal Standard', 'category' => 'Garments', 'unit_price' => 85000]);
        Product::create(['organization_id' => null, 'sku' => 'MST-JKT-02', 'name' => 'Jaket Parka Canvas', 'category' => 'Outerwear', 'unit_price' => 145000]);
        Product::create(['organization_id' => null, 'sku' => 'MST-PLO-03', 'name' => 'Kaos Polo Pique', 'category' => 'Garments', 'unit_price' => 65000]);

        // Tenant 2 Product (isolated)
        $pBasir = Product::create(['organization_id' => $org2->id, 'sku' => 'BSR-01', 'name' => 'Seragam Sekolah SD', 'category' => 'Garments', 'unit_price' => 75000]);

        // 5. Defect Types
        $dt1 = DefectType::create(['organization_id' => $org1->id, 'name' => 'Jahitan Loncat (Skip Stitch)', 'default_severity' => 'Major']);
        $dt2 = DefectType::create(['organization_id' => $org1->id, 'name' => 'Noda Minyak Mesin', 'default_severity' => 'Minor']);
        $dt3 = DefectType::create(['organization_id' => $org1->id, 'name' => 'Ukuran Melenceng (Out of Spec)', 'default_severity' => 'Major']);
        $dt4 = DefectType::create(['organization_id' => $org1->id, 'name' => 'Kancing / Resleting Rusak', 'default_severity' => 'Minor']);
        $dt5 = DefectType::create(['organization_id' => $org1->id, 'name' => 'Serat Kain Cacat', 'default_severity' => 'Major']);

        // 6. 12 Inspections across Incoming / In-Process / Final
        $inspData = [
            ['INS-2026-001', 'incoming', $p1->id, 'LOT-0501-A', 14, 150, 2, true],
            ['INS-2026-002', 'in-process', $p1->id, 'LOT-0502-B', 13, 120, 2, true],
            ['INS-2026-003', 'final', $p2->id, 'LOT-0503-A', 11, 200, 1, true],
            ['INS-2026-004', 'incoming', $p3->id, 'LOT-0504-C', 10, 100, 2, true],
            ['INS-2026-005', 'in-process', $p4->id, 'LOT-0505-A', 9, 100, 1, true],
            ['INS-2026-006', 'final', $p1->id, 'LOT-0506-B', 8, 100, 0, true],
            ['INS-2026-007', 'incoming', $p2->id, 'LOT-0507-A', 7, 100, 6, false],
            ['INS-2026-008', 'in-process', $p3->id, 'LOT-0508-B', 6, 120, 5, false],
            ['INS-2026-009', 'final', $p4->id, 'LOT-0509-A', 5, 100, 0, true],
            ['INS-2026-010', 'incoming', $p1->id, 'LOT-0510-C', 4, 150, 3, true],
            ['INS-2026-011', 'in-process', $p2->id, 'LOT-0511-B', 2, 100, 7, false],
            ['INS-2026-012', 'final', $p3->id, 'LOT-0512-A', 1, 100, 4, false],
        ];

        $inspections = [];
        foreach ($inspData as $row) {
            $inspections[$row[0]] = Inspection::create([
                'organization_id' => $org1->id,
                'code' => $row[0],
                'stage' => $row[1],
                'product_id' => $row[2],
                'lot' => $row[3],
                'inspected_at' => now()->subDays($row[4]),
                'sample_qty' => $row[5],
                'defect_qty' => $row[6],
                'passed' => $row[7],
                'inspector_id' => $rina->id,
            ]);
        }

        // 7. 4 NCRs (NCR-2026-006 to NCR-2026-009)
        $ncr6 = Ncr::create([
            'organization_id' => $org1->id,
            'code' => 'NCR-2026-006',
            'inspection_id' => $inspections['INS-2026-007']->id,
            'product_id' => $p2->id,
            'defect_type_id' => $dt5->id,
            'lot' => 'LOT-0507-A',
            'defect_type' => 'Serat Kain Cacat',
            'qty' => 6,
            'severity' => 'Major',
            'disposition' => 'Scrap',
            'description' => 'Kain canvas roll #3 mengalami sobek serat pada bagian bahu jaket.',
            'status' => 'Closed',
            'created_by' => $rina->id,
        ]);

        $ncr7 = Ncr::create([
            'organization_id' => $org1->id,
            'code' => 'NCR-2026-007',
            'inspection_id' => $inspections['INS-2026-008']->id,
            'product_id' => $p3->id,
            'defect_type_id' => $dt2->id,
            'lot' => 'LOT-0508-B',
            'defect_type' => 'Noda Minyak Mesin',
            'qty' => 5,
            'severity' => 'Minor',
            'disposition' => 'Conditional Acceptance',
            'description' => 'Bercak minyak ringan di bagian dalam kerah, dapat dibersihkan dengan spot cleaning.',
            'status' => 'In Progress',
            'created_by' => $rina->id,
        ]);

        $ncr8 = Ncr::create([
            'organization_id' => $org1->id,
            'code' => 'NCR-2026-008',
            'inspection_id' => $inspections['INS-2026-011']->id,
            'product_id' => $p2->id,
            'defect_type_id' => $dt1->id,
            'lot' => 'LOT-0511-B',
            'defect_type' => 'Jahitan Loncat (Skip Stitch)',
            'qty' => 7,
            'severity' => 'Major',
            'disposition' => 'Rework',
            'description' => 'Jahitan rantai pada lengan kiri loncat sepanjang 4 cm.',
            'status' => 'Open',
            'created_by' => $rina->id,
        ]);

        $ncr9 = Ncr::create([
            'organization_id' => $org1->id,
            'code' => 'NCR-2026-009',
            'inspection_id' => $inspections['INS-2026-012']->id,
            'product_id' => $p3->id,
            'defect_type_id' => $dt3->id,
            'lot' => 'LOT-0512-A',
            'defect_type' => 'Ukuran Melenceng (Out of Spec)',
            'qty' => 4,
            'severity' => 'Major',
            'disposition' => 'Rework',
            'description' => 'Lingkar dada size L selisih +2.5 cm dari spec pattern.',
            'status' => 'In Progress',
            'created_by' => $rina->id,
        ]);

        // 8. 4 CAPAs (2 Closed, 1 Open Overdue, 1 In Progress)
        Capa::create([
            'organization_id' => $org1->id,
            'code' => 'CAPA-2026-003',
            'ncr_id' => $ncr6->id,
            'why' => [
                'Kain canvas cacat lolos ke lini potong',
                'Pengecekan visual roll kain tidak dilakukan penuh',
                'Meja inspeksi kain kurang pencahayaan',
                'Lampu LED meja inspeksi putus 1 minggu lalu',
                'Belum ada jadwal maintenance lampu area incoming',
            ],
            'corrective' => 'Ganti lampu LED meja inspeksi dan pisahkan roll kain cacat untuk retur supplier.',
            'preventive' => 'Wajibkan checklist pencahayaan & 4-point fabric inspection sebelum pemotongan.',
            'pic_id' => $rina->id,
            'due_date' => now()->subDays(10),
            'status' => 'Closed',
            'verified_by' => $alex->id,
            'verified_at' => now()->subDays(8),
        ]);

        Capa::create([
            'organization_id' => $org1->id,
            'code' => 'CAPA-2026-004',
            'ncr_id' => $ncr6->id,
            'why' => [
                'Supplier mengirim batch kain grade B',
                'Tidak ada sampling meteran di awal penerimaan',
                'PO tidak mencantumkan klausul toleransi cacat kain',
                'Template PO lama masih dipakai bagian pembelian',
                'Kurangnya koordinasi QC dan Purchasing',
            ],
            'corrective' => 'Koordinasi klaim penggantian roll kain dengan supplier.',
            'preventive' => 'Perbarui klausul standar mutu kain di seluruh PO pembelian.',
            'pic_id' => $dedi->id,
            'due_date' => now()->subDays(6),
            'status' => 'Closed',
            'verified_by' => $alex->id,
            'verified_at' => now()->subDays(5),
        ]);

        // Overdue Open CAPA (due_date < today and status != Closed)
        Capa::create([
            'organization_id' => $org1->id,
            'code' => 'CAPA-2026-005',
            'ncr_id' => $ncr7->id,
            'why' => [
                'Terdapat noda minyak di area kerah polo',
                'Oli mesin jahit menetes dari kepala jarum',
                'Seal penahan oli pada mesin #04 aus',
                'Penggantian seal tidak tercatat pada kartu mesin',
                'Belum ada jadwal preventive maintenance berkala',
            ],
            'corrective' => 'Ganti seal oli mesin #04 dan bersihkan 5 pcs kaos dengan cairan spot cleaner.',
            'preventive' => 'Buat kartu perawatan mesin mingguan dan pasang oil guard pada tiang jarum.',
            'pic_id' => $dedi->id,
            'due_date' => now()->subDays(3), // Overdue!
            'status' => 'Open',
        ]);

        Capa::create([
            'organization_id' => $org1->id,
            'code' => 'CAPA-2026-006',
            'ncr_id' => $ncr9->id,
            'why' => [
                'Ukuran lingkar dada melebihi toleransi 2.5 cm',
                'Operator potong mengikuti garis kapur yang bergeser',
                'Pola karton bagian depan sudah melengkung di pinggir',
                'Pola karton dipakai lebih dari 6 bulan tanpa kalibrasi',
                'Belum ada prosedur pengecekan ulang pola kerja',
            ],
            'corrective' => 'Cetak ulang master pola size L berbahan fiber dan rework 4 pcs.',
            'preventive' => 'Lakukan verifikasi dimensi master pola setiap awal bulan.',
            'pic_id' => $dedi->id,
            'due_date' => now()->addDays(5),
            'status' => 'In Progress',
        ]);

        // 9. 5 Controlled Documents
        Document::create([
            'organization_id' => $org1->id,
            'code' => 'SOP-QC-001',
            'title' => 'Sewing Quality Control Procedure',
            'type' => 'SOP',
            'revision' => 2,
            'status' => 'Active',
            'file_path' => 'documents/sop-qc-001.pdf',
            'uploaded_by' => $alex->id,
            'approved_by' => $alex->id,
            'approved_at' => now()->subDays(20),
        ]);

        Document::create([
            'organization_id' => $org1->id,
            'code' => 'SOP-QC-002',
            'title' => 'In-Process Inspection Procedure',
            'type' => 'SOP',
            'revision' => 3,
            'status' => 'Pending Approval',
            'file_path' => 'documents/sop-qc-002-rev3.pdf',
            'uploaded_by' => $alex->id,
        ]);

        Document::create([
            'organization_id' => $org1->id,
            'code' => 'IK-CUT-004',
            'title' => 'Fabric Cutting & Marker Work Instruction',
            'type' => 'Work Instruction',
            'revision' => 2,
            'status' => 'Active',
            'file_path' => 'documents/ik-cut-004.pdf',
            'uploaded_by' => $alex->id,
            'approved_by' => $alex->id,
            'approved_at' => now()->subDays(15),
        ]);

        Document::create([
            'organization_id' => $org1->id,
            'code' => 'FRM-QC-006',
            'title' => 'Final Inspection Checklist Form',
            'type' => 'Form',
            'revision' => 4,
            'status' => 'Active',
            'file_path' => 'documents/frm-qc-006.pdf',
            'uploaded_by' => $alex->id,
            'approved_by' => $alex->id,
            'approved_at' => now()->subDays(10),
        ]);

        Document::create([
            'organization_id' => $org1->id,
            'code' => 'SOP-QC-002',
            'title' => 'In-Process Inspection Procedure',
            'type' => 'SOP',
            'revision' => 2,
            'status' => 'Archived',
            'file_path' => 'documents/sop-qc-002-rev2.pdf',
            'uploaded_by' => $alex->id,
            'approved_by' => $alex->id,
            'approved_at' => now()->subDays(45),
        ]);

        // 10. 4 Internal Audits (AUD-2026-003 to AUD-2026-006)
        $aud3 = InternalAudit::create(['organization_id' => $org1->id, 'code' => 'AUD-2026-003', 'audit_date' => now()->addDays(6), 'area' => 'Quality Planning', 'iso_clause' => '6.1', 'auditor_id' => $alex->id, 'status' => 'Scheduled']);
        $aud4 = InternalAudit::create(['organization_id' => $org1->id, 'code' => 'AUD-2026-004', 'audit_date' => now()->subDays(18), 'area' => 'Fabric Purchasing', 'iso_clause' => '8.4', 'auditor_id' => $dedi->id, 'status' => 'Closed']);
        $aud5 = InternalAudit::create(['organization_id' => $org1->id, 'code' => 'AUD-2026-005', 'audit_date' => now()->subDays(10), 'area' => 'Document Control', 'iso_clause' => '7.5', 'auditor_id' => $alex->id, 'status' => 'Closed']);
        $aud6 = InternalAudit::create(['organization_id' => $org1->id, 'code' => 'AUD-2026-006', 'audit_date' => now()->subDays(2), 'area' => 'Sewing Production', 'iso_clause' => '8.5.1', 'auditor_id' => $alex->id, 'status' => 'Report Ready']);

        AuditFinding::create(['organization_id' => $org1->id, 'internal_audit_id' => $aud6->id, 'type' => 'Conformity', 'clause' => '8.5.1', 'description' => 'Operator jahit menggunakan instruksi kerja terbaru di stasiun kerja.', 'status' => 'Closed']);
        AuditFinding::create(['organization_id' => $org1->id, 'internal_audit_id' => $aud6->id, 'type' => 'Observation', 'clause' => '7.1.5', 'description' => 'Label kalibrasi mesin obras line 3 perlu diperjelas tanggal berlakunya.', 'status' => 'Open']);
        AuditFinding::create(['organization_id' => $org1->id, 'internal_audit_id' => $aud6->id, 'type' => 'Non-Conformance', 'clause' => '8.5.1', 'description' => 'Ditemukan jahitan loncat pada lot produksi tanpa penandaan rework.', 'status' => 'Open', 'ncr_id' => $ncr8->id]);

        // 11. Notifications & Activity Logs
        Notification::create(['organization_id' => $org1->id, 'role' => 'mm', 'title' => 'Monthly COPQ report is ready to export', 'message' => 'Laporan biaya mutu periode berjalan telah tersedia.', 'icon' => 'bar-chart-2', 'link' => '/reports']);
        Notification::create(['organization_id' => $org1->id, 'role' => 'mm', 'title' => '1 Major NCR is awaiting CAPA creation', 'message' => 'NCR-2026-008 belum memiliki rencana tindakan CAPA.', 'icon' => 'alert-triangle', 'link' => '/capa']);
        Notification::create(['organization_id' => $org1->id, 'role' => 'mm', 'title' => 'SOP-QC-002 Rev 3 awaiting approval', 'message' => 'Dokumen prosedur inspeksi menunggu persetujuan.', 'icon' => 'file-check', 'link' => '/documents']);

        ActivityLog::create(['organization_id' => $org1->id, 'user_id' => $rina->id, 'model_type' => 'Ncr', 'model_id' => $ncr8->id, 'old_status' => null, 'new_status' => 'Open', 'action' => 'Created NCR-2026-008 (Major - Jahitan Loncat)', 'changed_at' => now()->subDays(2)]);
        ActivityLog::create(['organization_id' => $org1->id, 'user_id' => $dedi->id, 'model_type' => 'Ncr', 'model_id' => $ncr9->id, 'old_status' => 'Open', 'new_status' => 'In Progress', 'action' => 'Started handling NCR-2026-009', 'changed_at' => now()->subDay()]);
    }
}
