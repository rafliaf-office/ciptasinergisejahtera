<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $user?->loadMissing('profile.userLevel');

        return [
            ...parent::share($request),
            'csrf_token' => csrf_token(),
            'current_route' => Route::currentRouteName(),
            'current_url' => $request->getRequestUri(),
            'pending_gate_approvals_count' => function () use ($user) {
                if (!$user || !method_exists($user, 'hasRole') || !$user->hasRole('super-admin')) {
                    return 0;
                }
                try {
                    return \App\Services\GateApprovalService::pendingCount();
                } catch (\Throwable $e) {
                    return 0;
                }
            },
            'unread_notifications_count' => function () use ($user) {
                if (!$user || !method_exists($user, 'hasRole') || !$user->hasRole('super-admin')) {
                    return 0;
                }
                try {
                    return \App\Services\ActivityNotificationService::unreadCount();
                } catch (\Throwable $e) {
                    return 0;
                }
            },
            'auth' => [
                'user' => $user ? [
                    'id' => $user->user_id ?? $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar_url' => $user->avatar_url ?? ('https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'Super Admin') . '&background=6366f1&color=fff&bold=true'),
                    'role' => ($user->profile?->userLevel?->user_level_name)
                        ?: (method_exists($user, 'getRoleNames') ? ($user->getRoleNames()->first() ?? 'Super Admin') : 'Super Admin'),
                    'user_level' => $user->profile?->userLevel ? [
                        'id' => $user->profile->userLevel->user_level_id,
                        'name' => $user->profile->userLevel->user_level_name,
                        'slug' => $user->profile->userLevel->user_level_slug,
                        'code' => $user->profile->userLevel->user_level_code,
                    ] : null,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
                'edit_container_url' => fn () => $request->session()->get('edit_container_url'),
                'edit_container_number' => fn () => $request->session()->get('edit_container_number'),
                'eir_delivery_id' => fn () => $request->session()->get('eir_delivery_id'),
                'eir_container_number' => fn () => $request->session()->get('eir_container_number'),
            ],
        ];
    }
}
