<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\Message;
use App\Models\Task;
use App\Models\User;

/**
 * Sidebar navigation for each role.
 */
class Navigation
{
    /**
     * @return list<array{heading: string|null, items: list<array{label: string, route: string, icon: string, active: string, badge?: int}>}>
     */
    public static function for(User $user): array
    {
        $unreadMessages = Message::query()->unreadFor($user)->count();

        return match ($user->role) {
            UserRole::Admin => [
                ['heading' => null, 'items' => [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home', 'active' => 'admin.dashboard'],
                ]],
                ['heading' => 'Pipeline', 'items' => [
                    ['label' => 'Surrogates', 'route' => 'admin.surrogates.index', 'icon' => 'heart', 'active' => 'admin.surrogates.*'],
                    ['label' => 'Intended Parents', 'route' => 'admin.parents.index', 'icon' => 'users', 'active' => 'admin.parents.*'],
                    ['label' => 'Matches', 'route' => 'admin.journeys.index', 'icon' => 'link', 'active' => 'admin.journeys.*'],
                ]],
                ['heading' => 'Workspace', 'items' => [
                    ['label' => 'Messages', 'route' => 'admin.messages', 'icon' => 'chat', 'active' => 'admin.messages', 'badge' => $unreadMessages],
                    ['label' => 'Scheduling', 'route' => 'admin.schedule', 'icon' => 'calendar', 'active' => 'admin.schedule'],
                    ['label' => 'To-Dos', 'route' => 'admin.tasks', 'icon' => 'check-circle', 'active' => 'admin.tasks', 'badge' => Task::query()->open()->whereDate('due_on', '<=', today())->count()],
                    ['label' => 'Security', 'route' => 'security', 'icon' => 'key', 'active' => 'security'],
                ]],
            ],
            UserRole::Surrogate, UserRole::Parent => [
                ['heading' => null, 'items' => array_values(array_filter([
                    ['label' => 'My journey', 'route' => 'portal.dashboard', 'icon' => 'home', 'active' => 'portal.dashboard'],
                    $user->isParent()
                        ? ['label' => 'Surrogates', 'route' => 'portal.surrogates', 'icon' => 'heart', 'active' => 'portal.surrogates']
                        : null,
                    $user->isSurrogate()
                        ? ['label' => 'Questionnaire', 'route' => 'portal.questionnaire', 'icon' => 'document', 'active' => 'portal.questionnaire']
                        : null,
                    ['label' => 'Messages', 'route' => 'portal.messages', 'icon' => 'chat', 'active' => 'portal.messages', 'badge' => $unreadMessages],
                    ['label' => 'My profile', 'route' => 'portal.profile', 'icon' => 'user', 'active' => 'portal.profile'],
                    ['label' => 'Security', 'route' => 'security', 'icon' => 'key', 'active' => 'security'],
                ]))],
            ],
        };
    }
}
