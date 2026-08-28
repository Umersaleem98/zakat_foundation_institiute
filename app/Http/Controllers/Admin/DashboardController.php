<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();

        $dashboardData = match ($authUser->user_type) {
            UserType::SUPER_ADMIN => $this->getSuperAdminData(),
            UserType::ADMIN => $this->getAdminData(),
            UserType::USER => $this->getUserData($authUser),
        };

        return view('dashboard', [
            'authUser' => $authUser,
            'dashboardData' => $dashboardData,
        ]);
    }

    private function getSuperAdminData(): array
    {
        return [
            'title' => 'Super Admin Dashboard',

            'statistics' => [
                'total_users' => User::count(),

                'total_super_admins' => User::where(
                    'user_type',
                    UserType::SUPER_ADMIN->value
                )->count(),

                'total_admins' => User::where(
                    'user_type',
                    UserType::ADMIN->value
                )->count(),

                'total_normal_users' => User::where(
                    'user_type',
                    UserType::USER->value
                )->count(),
            ],

            'users' => User::query()
                ->latest()
                ->paginate(10),
        ];
    }

    private function getAdminData(): array
    {
        return [
            'title' => 'Admin Dashboard',

            'statistics' => [
                'total_users' => User::where(
                    'user_type',
                    UserType::USER->value
                )->count(),
            ],

            'users' => User::query()
                ->where(
                    'user_type',
                    UserType::USER->value
                )
                ->latest()
                ->paginate(10),
        ];
    }

    private function getUserData(User $authUser): array
    {
        return [
            'title' => 'My Dashboard',
            'statistics' => [],
            'users' => collect([$authUser]),
        ];
    }
}