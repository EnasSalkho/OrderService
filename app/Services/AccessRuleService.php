<?php

namespace App\Services;

use App\Models\AccessRule;

class AccessRuleService
{
    public function check($user, string $model, string $action, $entity = null): bool
    {
        $rules = AccessRule::where('model', $model)
            ->where('action', $action)
            ->orderByDesc('priority')
            ->get();

        foreach ($rules as $rule) {

            $conditions = json_decode($rule->conditions, true) ?? [];

            if (!empty($conditions['owner'])) {
                if (!$user || !$entity || $entity->user_id !== $user->id) {
                    continue;
                }
            }
            if (!empty($conditions['status'])) {
                if (!$entity || !in_array($entity->status, $conditions['status'])) {
                    continue;
                }
            }

            return true;
        }

        return false;
    }
}
