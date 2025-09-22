<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $totalPengaduans = Pengaduan::count();
        $totalMasyarakat = User::whereHas('role', function ($query) {
            $query->where('name', 'user');
        })->count();
        $totalPetugas = User::whereHas('role', function ($query) {
            $query->where('name', 'admin');
        })->count();

        $pengaduanPerStatus = Status::withCount('pengaduans')->get();

        $dataPengaduanBulanan = Pengaduan::selectRaw("EXTRACT(MONTH FROM created_at) as month, COUNT(*) as count")
            ->whereYear('created_at', date('Y'))
            ->groupByRaw("EXTRACT(MONTH FROM created_at)")
            ->orderByRaw("EXTRACT(MONTH FROM created_at)")
            ->get();

        $labels = [];
        $data = [];
        $bulanIndonesia = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $bulanIndonesia[$i];
            $found = false;
            foreach ($dataPengaduanBulanan as $item) {
                if ($item->month == $i) {
                    $data[] = $item->count;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $data[] = 0;
            }
        }

        $chartData = [
            'labels' => $labels,
            'data' => $data,
        ];

        $averageRating = Pengaduan::avg('rating') ?? 0;

        $dataRatingBulanan = Pengaduan::selectRaw("EXTRACT(MONTH FROM created_at) as month, AVG(rating) as average_rating")
            ->whereYear('created_at', date('Y'))
            ->whereNotNull('rating')
            ->groupByRaw("EXTRACT(MONTH FROM created_at)")
            ->orderByRaw("EXTRACT(MONTH FROM created_at)")
            ->get();

        $ratingData = [];
        for ($i = 1; $i <= 12; $i++) {
            $foundRating = false;
            foreach ($dataRatingBulanan as $item) {
                if ($item->month == $i) {
                    $ratingData[] = round($item->average_rating, 2);
                    $foundRating = true;
                    break;
                }
            }
            if (!$foundRating) {
                $ratingData[] = 0;
            }
        }

        $ratingChartData = [
            'labels' => $labels,
            'data' => $ratingData,
        ];

        $recentPengaduans = Pengaduan::with(['user', 'status'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPengaduans',
            'totalMasyarakat',
            'totalPetugas',
            'pengaduanPerStatus',
            'chartData',
            'recentPengaduans',
            'averageRating',
            'ratingChartData'
        ));
    }
}
