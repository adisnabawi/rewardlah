<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Redeem;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Levels, achievements and streaks derived from existing data (no extra tables).
 *
 * XP is "lifetime earned points": current balance plus everything already redeemed,
 * so redeeming a reward never drops a user's level.
 */
class Gamification
{
    /** @var array<int, array{name: string, min: int, color: string, icon: string}> */
    public const TIERS = [
        ['name' => 'Rookie', 'min' => 0, 'color' => '#94a3b8', 'icon' => 'feather'],
        ['name' => 'Bronze', 'min' => 250, 'color' => '#c77d4a', 'icon' => 'shield'],
        ['name' => 'Silver', 'min' => 750, 'color' => '#8f9bb3', 'icon' => 'star'],
        ['name' => 'Gold', 'min' => 1500, 'color' => '#e3a008', 'icon' => 'award'],
        ['name' => 'Platinum', 'min' => 3000, 'color' => '#14b8a6', 'icon' => 'hexagon'],
        ['name' => 'Legend', 'min' => 6000, 'color' => '#8b5cf6', 'icon' => 'zap'],
    ];

    public static function xp(User $user): float
    {
        return (float) $user->points + (float) Redeem::where('user_id', $user->id)->sum('points');
    }

    /**
     * @return array{name: string, min: int, color: string, icon: string, level: int, xp: float, next: ?array, progress: int, to_next: float}
     */
    public static function tier(float $xp): array
    {
        $index = 0;
        foreach (self::TIERS as $i => $tier) {
            if ($xp >= $tier['min']) {
                $index = $i;
            }
        }

        $current = self::TIERS[$index];
        $next = self::TIERS[$index + 1] ?? null;
        $progress = $next
            ? (int) floor(($xp - $current['min']) / ($next['min'] - $current['min']) * 100)
            : 100;

        return $current + [
            'level' => $index + 1,
            'xp' => $xp,
            'next' => $next,
            'progress' => max(0, min(100, $progress)),
            'to_next' => $next ? max(0, $next['min'] - $xp) : 0,
        ];
    }

    public static function tierFor(User $user): array
    {
        return self::tier(self::xp($user));
    }

    /**
     * Consecutive days (ending today, or yesterday if nothing sent yet today)
     * on which the user recognised someone.
     */
    public static function givingStreak(User $user): int
    {
        $days = Transaction::where('sender_id', $user->id)
            ->where('created_at', '>=', now()->subDays(60)->startOfDay())
            ->pluck('created_at')
            ->map(fn ($date) => $date->toDateString())
            ->unique()
            ->flip();

        $cursor = $days->has(today()->toDateString()) ? today() : today()->subDay();
        $streak = 0;
        while ($days->has($cursor->toDateString())) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return $streak;
    }

    /**
     * @return Collection<int, array{key: string, name: string, description: string, icon: string, unlocked: bool, progress: int, goal: int}>
     */
    public static function achievements(User $user): Collection
    {
        $sent = Transaction::where('sender_id', $user->id)->count();
        $received = Transaction::where('receiver_id', $user->id)->count();
        $redeemed = Redeem::where('user_id', $user->id)->count();
        $booked = Booking::where('user_id', $user->id)->count();
        $rank = $user->isAdmin() ? null : User::where('company_id', $user->company_id)
            ->where('level', User::LEVEL_EMPLOYEE)
            ->where('points', '>', $user->points)
            ->count() + 1;

        $defs = [
            ['first-thanks', 'First Thanks', 'Recognise a colleague', 'heart', $sent, 1],
            ['generous', 'Generous Spirit', 'Send 10 recognitions', 'gift', $sent, 10],
            ['appreciated', 'Appreciated', 'Receive 5 recognitions', 'smile', $received, 5],
            ['podium', 'On the Podium', 'Reach the top 3', 'award', $rank !== null && $rank <= 3 ? 1 : 0, 1],
            ['treat', 'Treat Yourself', 'Redeem your first reward', 'shopping-bag', $redeemed, 1],
            ['learner', 'Lifelong Learner', 'Book a mentoring session', 'book-open', $booked, 1],
        ];

        return collect($defs)->map(fn ($d) => [
            'key' => $d[0],
            'name' => $d[1],
            'description' => $d[2],
            'icon' => $d[3],
            'progress' => min($d[4], $d[5]),
            'goal' => $d[5],
            'unlocked' => $d[4] >= $d[5],
        ]);
    }

    /**
     * Tier for many users at once (one query for redeemed totals).
     *
     * @param  Collection<int, User>  $users
     * @return array<int, array>
     */
    public static function tiersFor(Collection $users): array
    {
        $redeemed = Redeem::whereIn('user_id', $users->pluck('id'))
            ->selectRaw('user_id, SUM(points) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return $users->mapWithKeys(fn (User $u) => [
            $u->id => self::tier((float) $u->points + (float) ($redeemed[$u->id] ?? 0)),
        ])->all();
    }
}
