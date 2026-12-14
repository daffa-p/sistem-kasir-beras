<?php

namespace App\Contracts\Navigation;

use App\Enums\UserRole;
use App\Navigation\NavigationItem;

interface NavigationProvider
{
    public function supports(UserRole $role): bool;

    /**
     * @return list<NavigationItem>
     */
    public function items(): array;
}
