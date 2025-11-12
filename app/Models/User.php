<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Menu\Menu;
use App\Models\Permission\UserMenuPermission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    protected $table = 'tb_user';
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'usr',
        'email',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    public function getProfileObjectAttribute()
    {
        return json_decode(json_encode($this->makeHidden(['pswd'])->toArray()), false);
    }

    public function userPermission()
    {
        return $this->hasMany(UserMenuPermission::class, 'user_id', 'id')
            ->where('can_access', 1)->whereHas('menu');
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'tb_user_permissions', 'user_id', 'menu_id')
            ->wherePivot('can_access', true)
            ->where('apps_group', 'FG-MS');
    }

    public function hasAccess($id, $permission = 'can_access')
    {
        $query = $this->userPermission();
        return $query->where('menu_id', $id)->where($permission, true)->exists();
    }
}
