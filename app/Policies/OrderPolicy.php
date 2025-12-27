<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use App\Services\AccessRuleService;

class OrderPolicy
{
    protected AccessRuleService $access;

    public function __construct(AccessRuleService $access)
    {
        $this->access = $access;
    }

    public function view($user, Order $order): bool
    {
        return $this->access->check($user, 'Order', 'view', $order);
    }

    public function update($user, Order $order): bool
    {
        return $this->access->check($user, 'Order', 'update', $order);
    }

    public function delete($user, Order $order): bool
    {
        return $this->access->check($user, 'Order', 'delete', $order);
    }

    public function create($user): bool
    {
        return $this->access->check($user, 'Order', 'create');
    }
}
