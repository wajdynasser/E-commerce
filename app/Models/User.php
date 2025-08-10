<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $with = ['role.permissions'];

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'profile_image',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $appends = ['profile_image_url'];

    /*
    |--------------------------------------------------------------------------
    | العلاقات
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(Role::class);
    }



    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image
            ? asset('storage/' . $this->profile_image)
            : asset('images/image.png');
    }

    /*
    |--------------------------------------------------------------------------
    | إدارة الصور
    |--------------------------------------------------------------------------
    */

    public function uploadProfileImage($file)
    {
        if (!$file) return;

        if ($this->profile_image) {
            Storage::disk('public')->delete($this->profile_image);   // ✅ use same disk
        }

        $path = $file->store('profiles', 'public');
        $this->profile_image = $path;
    }

    public function deleteProfileImage()
    {
        if ($this->profile_image) {
            // before: Storage::delete('public/'.$this->profile_image);
            Storage::disk('public')->delete($this->profile_image);   // ✅
            $this->profile_image = null;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | صلاحيات المستخدم
    |--------------------------------------------------------------------------
    */

    public function hasPermission($permission)
    {
        if ($this->isSuperAdmin()) return true;

        return $this->role?->permissions->pluck('name')->contains($permission);
    }



    public function isAdmin()
    {
        return $this->role && in_array($this->role->name, ['admin', 'super_admin']);
    }

    public function isSuperAdmin()
    {
        return $this->role && $this->role->name === 'super_admin';
    }
}
