<?php

namespace App\Models\Menu;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{

    protected $table = null;

    protected $fillable = ['label', 'link', 'p_id', 'sort', 'class', 'menu_id', 'depth', 'role_id'];

    public function __construct(array $attributes = [])
    {
        //parent::construct( $attributes );
        $this->table = config('menu.table_prefix') . config('menu.table_name_items');
    }

    public function getSons($id)
    {
        return $this->where("p_id", $id)->get();
    }
    public function getAll($id)
    {
        return $this->where("menu_id", $id)->orderBy("sort", "asc")->get();
    }

    public static function getNextSortRoot($menu)
    {
        return self::where('menu_id', $menu)->max('sort') + 1;
    }

    public function parentMenu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }

    public function child()
    {
        return $this->hasMany(Menu::class, 'p_id')->orderBy('sort', 'ASC');
    }
}