<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\BumdesProduct;
use App\Models\PageView;
use App\Models\Product;
use App\Models\setting;
use App\Models\Umkm;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $setting = setting::first();

        $totalUmkm         = Umkm::count();
        $totalProdukUmkm   = Product::count();
        $totalBerita       = Agenda::count();
        $totalProdukBumdes = BumdesProduct::count();

        $latestUmkms   = Umkm::latest()->take(5)->get();
        $latestAgendas = Agenda::latest()->take(5)->get();

        // ---- Real 30-Day Visitor Chart ----
        $start = Carbon::now()->subDays(29)->startOfDay();
        $end   = Carbon::now()->endOfDay();

        // Query page_views grouped by date
        $rawViews = PageView::query()
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('visited_at', '>=', $start)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $chartLabels  = [];
        $chartVisitors = [];
        $totalBulanIni    = 0;
        $totalBulanLalu   = 0;

        // Build full 30-day range, filling zeros where no visits
        for ($i = 29; $i >= 0; $i--) {
            $date   = Carbon::now()->subDays($i)->toDateString();
            $count  = $rawViews[$date] ?? 0;

            $chartLabels[]   = Carbon::parse($date)->translatedFormat('d M');
            $chartVisitors[] = $count;
            $totalBulanIni  += $count;
        }

        // Bulan lalu for growth % comparison
        $totalBulanLalu = PageView::query()
            ->where('visited_at', '>=', Carbon::now()->subDays(59)->startOfDay())
            ->where('visited_at', '<', $start)
            ->count();

        $persentasePertumbuhan = $totalBulanLalu > 0
            ? round((($totalBulanIni - $totalBulanLalu) / $totalBulanLalu) * 100, 1)
            : ($totalBulanIni > 0 ? 100.0 : 0.0);

        return view('admin.dashboard', compact(
            'setting',
            'totalUmkm',
            'totalProdukUmkm',
            'totalBerita',
            'totalProdukBumdes',
            'latestUmkms',
            'latestAgendas',
            'chartLabels',
            'chartVisitors',
            'totalBulanIni',
            'persentasePertumbuhan'
        ));
    }
}
