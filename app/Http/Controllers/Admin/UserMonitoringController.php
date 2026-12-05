<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserMonitoringController extends Controller
{
    public function index(Request $request): View
    {
        $dateToRules = ['nullable', 'date'];
        if ($request->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in([User::ROLE_ADMIN, User::ROLE_CUSTOMER, User::ROLE_CASHIER])],
            'activity' => ['nullable', Rule::in([LoginHistory::ACTIVITY_LOGIN, LoginHistory::ACTIVITY_LOGOUT])],
            'date_from' => ['nullable', 'date'],
            'date_to' => $dateToRules,
            'users_page' => ['nullable', 'integer', 'min:1'],
            'history_page' => ['nullable', 'integer', 'min:1'],
        ]);

        $onlineSince = now()->subMinutes(5);
        $search = $filters['search'] ?? null;
        $role = $filters['role'] ?? null;

        $usersQuery = User::query()
            ->select([
                'id',
                'name',
                'email',
                'role',
                'is_online',
                'last_seen_at',
                'last_ip_address',
                'last_user_agent',
            ])
            ->when($search, static function ($query, string $search): void {
                $query->where(static function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($role, static fn ($query, string $role) => $query->where('role', $role))
            ->orderByRaw('CASE WHEN last_seen_at >= ? THEN 0 ELSE 1 END', [$onlineSince])
            ->orderByDesc('last_seen_at')
            ->orderBy('name');

        $historyQuery = LoginHistory::query()
            ->select([
                'id',
                'user_id',
                'user_name',
                'user_email',
                'user_role',
                'activity',
                'ip_address',
                'user_agent',
                'occurred_at',
            ])
            ->when($search, static function ($query, string $search): void {
                $query->where(static function ($query) use ($search): void {
                    $query->where('user_name', 'like', '%'.$search.'%')
                        ->orWhere('user_email', 'like', '%'.$search.'%');
                });
            })
            ->when($role, static fn ($query, string $role) => $query->where('user_role', $role))
            ->when($filters['activity'] ?? null, static fn ($query, string $activity) => $query->where('activity', $activity))
            ->when($filters['date_from'] ?? null, static fn ($query, string $date) => $query->where('occurred_at', '>=', Carbon::parse($date)->startOfDay()))
            ->when($filters['date_to'] ?? null, static fn ($query, string $date) => $query->where('occurred_at', '<=', Carbon::parse($date)->endOfDay()))
            ->orderByDesc('occurred_at')
            ->orderByDesc('id');

        $totalUsers = User::query()->count();
        $onlineUsersCount = User::query()
            ->where('is_online', true)
            ->where('last_seen_at', '>=', $onlineSince)
            ->count();
        $totalLogins = LoginHistory::query()
            ->where('activity', LoginHistory::ACTIVITY_LOGIN)
            ->count();
        $totalLogouts = LoginHistory::query()
            ->where('activity', LoginHistory::ACTIVITY_LOGOUT)
            ->count();

        return view('admin.user-monitoring.index', [
            'totalUsers' => $totalUsers,
            'onlineUsersCount' => $onlineUsersCount,
            'totalLogins' => $totalLogins,
            'totalLogouts' => $totalLogouts,
            'onlineSince' => $onlineSince,
            'users' => $usersQuery->paginate(10, ['*'], 'users_page')->appends($filters),
            'histories' => $historyQuery->paginate(15, ['*'], 'history_page')->appends($filters),
            'filters' => $filters,
        ]);
    }
}
