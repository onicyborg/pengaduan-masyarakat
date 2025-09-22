<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    public function index()
    {
        $totalPengaduanUser = Auth::user()->pengaduans()->count();
        $pengaduanBaru = Auth::user()->pengaduans()->whereHas('status', function ($query) {
            $query->where('name', 'baru');
        })->count();
        $pengaduanDiproses = Auth::user()->pengaduans()->whereHas('status', function ($query) {
            $query->where('name', 'diproses');
        })->count();
        $pengaduanSelesai = Auth::user()->pengaduans()->whereHas('status', function ($query) {
            $query->where('name', 'selesai');
        })->count();

        $dataPengaduanBulanan = Auth::user()->pengaduans()
            ->selectRaw("EXTRACT(MONTH FROM created_at) as month, COUNT(*) as count")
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

        $recentPengaduans = Auth::user()->pengaduans()->with('status')->latest()->take(5)->get();

        return view('user.dashboard', compact(
            'totalPengaduanUser',
            'pengaduanBaru',
            'pengaduanDiproses',
            'pengaduanSelesai',
            'chartData',
            'recentPengaduans'
        ));
    }
}
