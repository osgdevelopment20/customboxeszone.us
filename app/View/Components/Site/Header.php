<?php

namespace App\View\Components\Site;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\Component;

/**
 * Site header for the redesigned layout: <x-site.header />.
 *
 * Builds the three mega menus (by industry, material and style) with the
 * same category rules as the legacy Menu component, plus a thumbnail and a
 * preview photo per category. The result is plain arrays cached under
 * "menu_categories", which the admin already clears whenever a category is
 * created, updated or deleted (and /run/cache-command clears too).
 */
class Header extends Component
{
    public function render()
    {
        $menus = Cache::remember('menu_categories', now()->addDay(), fn () => $this->buildMenus());

        return view('site.partials.header', [
            'menus' => $menus,
            'phone' => trim((string) sys_settings('phone')),
            'email' => trim((string) sys_settings('email')),
        ]);
    }

    private function buildMenus(): array
    {
        $groups = Category::where('parent_id', 0)
            ->active()
            ->with(['categories' => function ($query) {
                $query->select('id', 'parent_id', 'name', 'slug', 'by_industry', 'by_style', 'by_material')
                    ->where(fn ($q) => $q->where('by_industry', 1)->orWhere('by_style', 1)->orWhere('by_material', 1))
                    ->with('media');
            }])
            ->select('id', 'name', 'slug', 'by_industry', 'by_style', 'by_material')
            ->get();

        $toArray = fn ($items) => $items->map(fn ($group) => [
            'name' => $group->name,
            'url' => route('page', $group->slug),
            'subs' => $group->categories->map(function ($sub) {
                $media = $sub->getMedia('category_img')->first();

                return [
                    'name' => $sub->name,
                    'url' => route('page', $sub->slug),
                    'thumb' => $media ? $media->getUrl('dropdown-icon') : null,
                    'preview' => $media ? $media->getUrl('l') : null,
                ];
            })->values()->all(),
        ])->filter(fn ($group) => count($group['subs']) > 0)->values()->all();

        return [
            ['id' => 'industry', 'label' => 'Box by industry', 'groups' => $toArray($groups->where('by_industry', 1))],
            ['id' => 'material', 'label' => 'Box by material', 'groups' => $toArray($groups->where('by_material', 1))],
            ['id' => 'style', 'label' => 'Box by style', 'groups' => $toArray($groups->where('by_style', 1))],
        ];
    }
}
