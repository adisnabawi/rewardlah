<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Purchase;
use App\Models\Redeem;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Gamification;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $companyId = $user->company_id;

        $companyTx = Transaction::where('company_id', $companyId);

        $stats = [
            'employees' => User::where('company_id', $companyId)->where('level', User::LEVEL_EMPLOYEE)->count(),
            'departments' => Department::where('company_id', $companyId)->count(),
            'points_this_month' => (clone $companyTx)->where('created_at', '>=', now()->startOfMonth())->sum('points'),
            'redemptions' => Redeem::where('company_id', $companyId)->count(),
            'recognitions_month' => (clone $companyTx)->where('created_at', '>=', now()->startOfMonth())->count(),
            'my_sent' => (clone $companyTx)->where('sender_id', $user->id)->count(),
            'my_redeemed' => Redeem::where('user_id', $user->id)->count(),
            'rewards_in_stock' => Purchase::where('company_id', $companyId)->sum('quantity'),
            'my_received_month' => (clone $companyTx)->where('receiver_id', $user->id)
                ->where('created_at', '>=', now()->startOfMonth())->sum('points'),
            'my_rank' => $user->isAdmin() ? null : User::where('company_id', $companyId)
                ->where('level', User::LEVEL_EMPLOYEE)
                ->where('points', '>', $user->points)
                ->count() + 1,
        ];

        // Points recognised across the company per day, last 14 days.
        $from = now()->subDays(13)->startOfDay();
        $daily = (clone $companyTx)->where('created_at', '>=', $from)
            ->get(['points', 'created_at'])
            ->groupBy(fn ($tx) => $tx->created_at->toDateString())
            ->map->sum('points');

        $chart = collect(CarbonPeriod::create($from, now()))->map(fn ($day) => [
            'label' => $day->format('d M'),
            'value' => (float) ($daily[$day->toDateString()] ?? 0),
        ])->values();

        $departments = Department::where('company_id', $companyId)
            ->withSum('users', 'points')
            ->orderByDesc('users_sum_points')
            ->limit(6)
            ->get();

        $recent = Transaction::with(['sender', 'receiver'])
            ->where('company_id', $companyId)
            ->latest()
            ->limit(6)
            ->get();

        $tier = Gamification::tierFor($user);
        $streak = Gamification::givingStreak($user);
        $achievements = $user->isAdmin() ? collect() : Gamification::achievements($user);

        // Share of employees recognised at least once this month.
        $recognised = (clone $companyTx)->where('created_at', '>=', now()->startOfMonth())
            ->distinct()->count('receiver_id');
        $participation = $stats['employees'] > 0 ? min(100, (int) round($recognised / $stats['employees'] * 100)) : 0;

        return view('dashboard', compact('stats', 'chart', 'departments', 'recent', 'tier', 'streak', 'achievements', 'participation'));
    }

    public function mypoints(Request $request): View
    {
        $user = $request->user();
        $sent = $request->integer('send') === 1;

        $employees = User::where('company_id', $user->company_id)
            ->whereKeyNot($user->id)
            ->orderBy('name')
            ->get();

        $transactions = Transaction::with($sent ? 'receiver' : 'sender')
            ->where('company_id', $user->company_id)
            ->where($sent ? 'sender_id' : 'receiver_id', $user->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPointsToday = Transaction::where('company_id', $user->company_id)
            ->whereDate('created_at', today())
            ->where('receiver_id', $user->id)
            ->sum('points');

        // Growth of today's points relative to the balance before today.
        $previous = $user->points - $totalPointsToday;
        $percentage = match (true) {
            $totalPointsToday <= 0 => 0,
            $previous <= 0 => 100,
            default => round($totalPointsToday / $previous * 100, 2),
        };

        $tier = Gamification::tierFor($user);
        $streak = Gamification::givingStreak($user);

        return view('mypoints', compact('employees', 'transactions', 'percentage', 'sent', 'tier', 'streak'));
    }

    public function leaderboard(Request $request): View
    {
        $ranked = User::with('department')
            ->where('company_id', $request->user()->company_id)
            ->where('level', User::LEVEL_EMPLOYEE)
            ->orderBy('points', 'desc')
            ->limit(10)
            ->get();

        $tops = $ranked->take(3)->values();
        $employees = $ranked->slice(3)->values();
        $tiers = Gamification::tiersFor($ranked);

        // "Climb" nudge: the current employee's rank and the gap to the person above.
        $me = $request->user();
        $climb = null;
        if (! $me->isAdmin()) {
            $rank = User::where('company_id', $me->company_id)->where('level', User::LEVEL_EMPLOYEE)
                ->where('points', '>', $me->points)->count() + 1;
            $above = User::where('company_id', $me->company_id)->where('level', User::LEVEL_EMPLOYEE)
                ->where('points', '>', $me->points)->orderBy('points')->value('points');
            $climb = ['rank' => $rank, 'gap' => $above !== null ? $above - $me->points : 0];
        }

        return view('leaderboard', compact('tops', 'employees', 'tiers', 'climb'));
    }
}
