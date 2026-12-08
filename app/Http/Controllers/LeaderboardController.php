<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\XpTransaction;
use App\Services\XpProgressService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(
        Request $request,
        XpProgressService $xpProgressService
    ): View {
        // ==========================================
        // PERIODE PAPAN PERINGKAT
        // ==========================================

        $period = $request->query('periode', 'mingguan');

        if (! in_array($period, ['mingguan', 'bulanan', 'semua'], true)) {
            $period = 'mingguan';
        }

        $startDate = match ($period) {
            'mingguan' => Carbon::now()->startOfWeek(Carbon::MONDAY),
            'bulanan' => Carbon::now()->startOfMonth(),
            default => null,
        };

        $periodLabels = [
            'mingguan' => 'Minggu Ini',
            'bulanan' => 'Bulan Ini',
            'semua' => 'Sepanjang Waktu',
        ];


        // ==========================================
        // AGREGASI TOTAL XP
        // ==========================================

        $xpTotalsQuery = XpTransaction::query()
            ->select('user_id')
            ->selectRaw('SUM(amount) as total_xp')
            ->when($startDate, function ($query) use ($startDate) {
                $query->where('created_at', '>=', $startDate);
            })
            ->groupBy('user_id');


        // ==========================================
        // JUMLAH PESERTA
        // ==========================================

        $totalParticipants = User::query()
            ->joinSub(
                clone $xpTotalsQuery,
                'xp_totals',
                function ($join) {
                    $join->on('users.id', '=', 'xp_totals.user_id');
                }
            )
            ->where('users.is_active', true)
            ->where('xp_totals.total_xp', '>', 0)
            ->count();


        // ==========================================
        // DATA PERINGKAT
        // ==========================================

        $users = User::query()
            ->joinSub(
                clone $xpTotalsQuery,
                'xp_totals',
                function ($join) {
                    $join->on('users.id', '=', 'xp_totals.user_id');
                }
            )
            ->where('users.is_active', true)
            ->where('xp_totals.total_xp', '>', 0)
            ->select('users.*')
            ->addSelect('xp_totals.total_xp')
            ->with('memberProfile')
            ->orderByDesc('xp_totals.total_xp')
            ->orderBy('users.name')
            ->take(100)
            ->get();


        // ==========================================
        // HITUNG PANGKAT LITERASI
        // ==========================================

        $pangkatNames = [
            'penjelajah' => 'Penjelajah',
            'cendekia' => 'Cendekia',
            'ksatria' => 'Ksatria',
            'panglima' => 'Panglima',
        ];

        $users->each(function ($member, $index) use (
            $xpProgressService,
            $pangkatNames
        ) {
            $progress = $xpProgressService->getProgress($member);

            $member->rank_number = $index + 1;
            $member->total_xp = (int) $member->total_xp;

            $unlockedRank = $progress['unlocked_status'] ?? null;

            $member->pangkat_literasi = $unlockedRank
                ? ($pangkatNames[$unlockedRank] ?? 'Belum berpangkat')
                : 'Belum berpangkat';
        });


        return view('panglima.leaderboard.index', [
            'users' => $users,
            'period' => $period,
            'periodLabel' => $periodLabels[$period],
            'totalParticipants' => $totalParticipants,
        ]);
    }
}