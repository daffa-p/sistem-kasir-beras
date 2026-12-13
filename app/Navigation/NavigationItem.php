<?php

namespace App\Navigation;

final readonly class NavigationItem
{
    public function __construct(
        public string $label,
        public string $url,
        public string $icon,
        public ?string $activeRoute = null,
    ) {}
}
