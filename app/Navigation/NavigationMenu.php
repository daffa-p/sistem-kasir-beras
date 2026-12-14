<?php

namespace App\Navigation;

use App\Contracts\Navigation\NavigationProvider;
use App\Enums\UserRole;
use LogicException;

final class NavigationMenu
{
    /**
     * @param iterable<NavigationProvider> $providers
     */
    public function __construct(private readonly iterable $providers) {}

    /**
     * @return list<NavigationItem>
     */
    public function forRole(UserRole $role): array
    {
        $matchingProviders = [];

        foreach ($this->providers as $provider) {
            if ($provider->supports($role)) {
                $matchingProviders[] = $provider;
            }
        }

        if (count($matchingProviders) !== 1) {
            throw new LogicException('Harus tersedia tepat satu provider navigasi untuk setiap role.');
        }

        return $matchingProviders[0]->items();
    }
}
