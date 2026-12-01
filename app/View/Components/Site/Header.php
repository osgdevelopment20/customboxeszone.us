<?php

namespace App\View\Components\Site;

use App\View\Components\Menu;

/**
 * Site header for the redesigned layout: <x-site.header />.
 *
 * Reuses the legacy Menu component's category query (by industry,
 * material and style) so both headers show the same navigation while
 * pages are migrated.
 */
class Header extends Menu
{
    public function render()
    {
        return view('site.partials.header', [
            'menus' => [
                ['id' => 'industry', 'label' => 'Box by industry', 'groups' => $this->byIndustries, 'all' => route('allcategories')],
                ['id' => 'material', 'label' => 'Box by material', 'groups' => $this->byMaterials, 'all' => null],
                ['id' => 'style', 'label' => 'Box by style', 'groups' => $this->byStyles, 'all' => null],
            ],
            'phone' => trim((string) sys_settings('phone')),
            'email' => trim((string) sys_settings('email')),
        ]);
    }
}
