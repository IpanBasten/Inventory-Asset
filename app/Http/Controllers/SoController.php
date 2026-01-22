<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\SoReport;
use App\Models\AssetAuditLog;
use App\Imports\AssetImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SoController extends Controller
{
    /**
     * DASHBOARD SYSTEM
     */
    public function dashboard()
    {
        $totalAsset   = Asset::count();
        $sudahScanned = Asset::whereNotNull('condition')->count();
        $belumScanned = Asset::whereNull('condition')->count();
        $kondisiRusak = Asset::where('condition', 'rusak')->count();
        $percentage   = $totalAsset > 0 ? round(($sudahScanned / $totalAsset) * 100) : 0;

        $globalStatus = DB::table('so_statuses')->where('id', 1)->value('status');

        return view('dashboard', compact(
            'totalAsset', 'sudahScanned', 'belumScanned', 
            'kondisiRusak', 'percentage', 'globalStatus'
        ));
    }

// import Asset

  public function import(Request $request) 
    {
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:2048'
    ]);

    try {
        Excel::import(new AssetImport, $request->file('file'));
        return back()->with('success', 'Data aset berhasil diunggah secara massal!');
    } catch (\Exception $e) {
        return back()->withErrors('Terjadi kesalahan: ' . $e->getMessage());
    }
    }

    /**
     * SO SCAN OPERATIONS (Halaman Scanner)
     */
    public function index()
    {
        $statusRecord = DB::table('so_statuses')->where('id', 1)->first();
        $globalStatus = $statusRecord ? $statusRecord->status : 'idle';

        // Ambil 5 aset terbaru yang baru saja di-scan untuk feedback user
        $latestAssets = Asset::whereNotNull('condition')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('so-asset.index', [
            'globalStatus' => $globalStatus,
            'assets'       => $latestAssets
        ]);
    }

    public function process(Request $request)
    {
        $asset = Asset::where('asset_code', $request->qr)->first();
        if (!$asset) {
            return response()->json(['status' => 'error', 'message' => 'Asset tidak ditemukan']);
        }

        return response()->json([
            'status' => 'success',
            'already_scanned' => (bool) $asset->condition,
            'asset' => [
                'asset_name' => $asset->asset_name,
                'asset_code' => $asset->asset_code,
                'location'   => $asset->location,
                'condition'  => $asset->condition
            ]
        ]);
    }

    public function store(Request $request)
    {
        $asset = Asset::where('asset_code', $request->asset_code)->first();
        if (!$asset) {
            return response()->json(['status' => 'error', 'message' => 'Asset tidak ditemukan']);
        }

        $asset->condition = $request->condition;
        $asset->status = $request->condition === 'rusak' ? 'inactive' : 'active';
        $asset->save();

        return response()->json([
            'status' => 'success', 
            'message' => 'Condition asset berhasil diperbarui'
        ]);
    }

    public function toggleStatus(Request $request) 
    {
        $current = DB::table('so_statuses')->where('id', 1)->first();
        $newStatus = ($current->status == 'idle') ? 'active' : 'idle';
        
        DB::table('so_statuses')->where('id', 1)->update([
            'status' => $newStatus,
            'started_at' => $newStatus == 'active' ? now() : null,
            'started_by' => $newStatus == 'active' ? Auth::id() : null,
            'updated_at' => now()
        ]);

        return response()->json(['status' => $newStatus]);
    }

    /**
     * AUDIT REPORT (Sesi Aktif)
     */
    public function report()
    {
        $allAssets = Asset::all();
        $summary = [
            'total'       => $allAssets->count(),
            'scanned'     => $allAssets->whereNotNull('condition')->count(),
            'not_scanned' => $allAssets->whereNull('condition')->count(),
            'rusak'       => $allAssets->where('condition', 'rusak')->count(),
        ];

        // Tampilkan 5 scan terbaru saja di tabel agar tidak lag
        $latestAssets = Asset::whereNotNull('condition')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        $soReport = SoReport::with('user')->where('is_validated', true)
            ->latest('validated_at')
            ->first();

        return view('reports.index', [
            'assets'        => $latestAssets,
            'summary'       => $summary,
            'soValidatedAt' => $soReport?->validated_at,
            'validatedBy'   => $soReport?->user?->name ?? 'System',
        ]);
    }

    public function validateSO()
    {
        $assets = Asset::all();
        SoReport::create([
            'so_date'       => today(),
            'user_id'       => Auth::id(),
            'total_asset'   => $assets->count(),
            'total_scanned' => $assets->whereNotNull('condition')->count(),
            'total_good'    => $assets->where('condition', 'baik')->count(),
            'total_broken'  => $assets->where('condition', 'rusak')->count(),
            'is_validated'  => true,
            'validated_at'  => now(),
        ]);

        return back()->with('success', 'SO berhasil divalidasi & data dikunci.');
    }

    /**
     * FINALIZE & ARCHIVE (RESET SYSTEM)
     */
    public function finalize(Request $request)
    {
        $scannedAssets = Asset::whereNotNull('condition')->get();

        if ($scannedAssets->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data scan untuk diarsip.');
        }

        $period = "SO-" . strtoupper(now()->format('M-Y'));

        try {
            DB::beginTransaction();

            foreach ($scannedAssets as $asset) {
                // 1. Buat log history
                AssetAuditLog::create([
                    'asset_code'   => $asset->asset_code,
                    'asset_name'   => $asset->asset_name,
                    'condition'    => $asset->condition,
                    'auditor_name' => Auth::user()->name,
                    'period_name'  => $period,
                ]);

                // 2. Simpan kondisi terakhir ke Master Asset & Reset kolom scan
                $asset->update([
                    'last_so_condition' => $asset->condition,
                    'condition'         => null 
                ]);
            }

            // 3. Hapus status validasi sesi aktif
            SoReport::query()->delete(); 

            DB::commit();

            return redirect()->route('reports.history', ['search' => $period])
                             ->with('status', "Audit periode $period berhasil diarsipkan!");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses arsip: ' . $e->getMessage());
        }
    }

    /**
     * HISTORY ARCHIVE
     */
/**
 * HISTORY ARCHIVE (Tampil Detail Per Baris Aset)
 */
public function historyIndex(Request $request)
{
    $search = $request->input('search');
    $fromDate = $request->input('from_date');
    $toDate = $request->input('to_date');

    $hasFilter = $request->filled('search') || ($request->filled('from_date') && $request->filled('to_date'));
    $history = collect(); 

    if ($hasFilter) {
        // JANGAN gunakan groupBy agar ID tiap baris aset muncul secara unik
        $query = AssetAuditLog::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('period_name', 'like', '%' . $search . '%')
                  ->orWhere('asset_code', 'like', '%' . $search . '%')
                  ->orWhere('asset_name', 'like', '%' . $search . '%');
            });
        }

        if ($fromDate && $toDate) {
            $query->whereBetween('created_at', [$fromDate . ' 00:00:00', $toDate . ' 23:59:59']);
        }

        $history = $query->orderBy('created_at', 'desc')->get();
    }

    return view('reports.history', compact('history', 'hasFilter'));
}

/**
 * DELETE PER BARIS (Menggunakan ID Unik)
 */
public function destroyHistory($id)
{
    $log = AssetAuditLog::find($id);

    if ($log) {
        $log->delete();
        return back()->with('status', "Record aset {$log->asset_code} berhasil dihapus dari history.");
    }

    return back()->with('error', 'Data tidak ditemukan.');
}

    /**
     * EXPORT & DOCUMENTS
     */
    public function export()
    {
        abort_unless(SoReport::where('is_validated', true)->exists(), 403, 'SO belum divalidasi');

        $assets = Asset::all();
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=so-report-" . date('Ymd') . ".csv",
        ];

        $callback = function () use ($assets) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Name', 'Category', 'Location', 'Status', 'Condition']);
            foreach ($assets as $asset) {
                fputcsv($file, [$asset->asset_code, $asset->asset_name, $asset->category, $asset->location, $asset->status, $asset->condition]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $report = SoReport::where('is_validated', true)->latest('validated_at')->firstOrFail();

        $pdf = Pdf::loadView('reports.pdf', [
            'report' => $report,
            'assets' => Asset::all(),
            'user'   => Auth::user(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download('Berita_Acara_SO_' . now()->format('Ymd') . '.pdf');
    }

    public function reprintPdf($period_name)
    {
        $logs = AssetAuditLog::where('period_name', $period_name)->get()->unique('asset_code');
        if ($logs->isEmpty()) return back()->with('error', 'Data tidak ditemukan.');

        $fakeReport = (object)[
            'so_date'       => $logs->first()->created_at,
            'total_asset'   => $logs->count(),
            'total_scanned' => $logs->count(),
            'total_good'    => $logs->where('condition', 'baik')->count(),
            'total_repair'  => $logs->where('condition', 'perbaikan')->count(),
            'total_broken'  => $logs->where('condition', 'rusak')->count(),
        ];

        $pdf = Pdf::loadView('reports.pdf', [
            'report' => $fakeReport,
            'assets' => $logs,
            'user'   => Auth::user(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download("REPRINT_SO_{$period_name}.pdf");
    }

    public function reprintCsv($period_name)
    {
        $logs = AssetAuditLog::where('period_name', $period_name)->get()->unique('asset_code');
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=REPRINT_SO_{$period_name}.csv",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Asset Code', 'Name', 'Condition', 'Auditor', 'Date Archive']);
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->asset_code, 
                    $log->asset_name, 
                    $log->condition, 
                    $log->auditor_name, 
                    $log->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * USER MANAGEMENT
     */
    public function userIndex() {
        $users = \App\Models\User::all();
        return view('users.index', compact('users'));
    }

    public function userCreate() {
        return view('users.create_user');
    }

    public function userStore(Request $request) {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required', 'role' => 'required']);
        \App\Models\User::create([
            'name' => $request->name, 'email' => $request->email, 
            'password' => bcrypt($request->password), 'position' => $request->position, 'role' => $request->role,
        ]);
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function userEdit($id) {
        $user = \App\Models\User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function userUpdate(Request $request, $id) {
        $user = \App\Models\User::findOrFail($id);
        $request->validate(['email' => 'required|email|unique:users,email,' . $id, 'name' => 'required']);
        $user->name = $request->name; $user->email = $request->email;
        $user->position = $request->position; $user->role = $request->role;
        if ($request->password) { $user->password = bcrypt($request->password); }
        $user->save();
        return redirect()->route('users.index')->with('success', 'Data user diperbarui');
    }
}