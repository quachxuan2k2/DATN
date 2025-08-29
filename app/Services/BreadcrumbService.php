<?php
namespace App\Services;

use App\Models\Menu\MenuItem;

class BreadcrumbService
{
    public function generate(MenuItem $menuItem)
    {
        if ($menuItem->depth != 0) {
            $nextParentMenuItem = MenuItem::query()
                ->where('depth', '=', 0)->where('sort', '<=', $menuItem->sort)->first();

            $menuItems = MenuItem::query()
                ->where('menu_id', $menuItem->menu_id)
                ->where('depth', '<', $menuItem->depth)
                ->where('sort', '<=', $menuItem->sort)
                ->where('sort', '>=', $nextParentMenuItem->sort)
                ->orderBy('sort', 'asc')
                ->get();
            $menuItems->push($menuItem);

        } else {
            $menuItems = MenuItem::query()->where('id', '=', $menuItem->id)->get();
        }




        $breadcrumbs = $menuItems->map(function (MenuItem $menuItem) {
            return [
                'label' => $menuItem->label,
                'link' => $menuItem->link,
            ];
        });
        return $breadcrumbs;
    }
}
