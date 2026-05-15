<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
    protected $fillable = [
        'name',
        'description',
        'unique_hash'
    ];
    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): string
    {

        return "https://ui-avatars.com/api/?name={$this->name}";

    }
    function facebookPages()
    {
        return $this->hasMany(FacebookPage::class, 'user_id', 'id');
    }
    function InstagramPages()
    {
        return $this->hasMany(InstagramPage::class, 'user_id', 'id');
    }
    function linkedinProfiles()
    {
        return $this->hasMany(LinkedinProfile::class, 'user_id', 'id');
    }
    function linkedinPages()
    {
        return $this->hasMany(LinkedinPage::class, 'user_id', 'id');
    }
    function tiktokPages()
    {
        return $this->hasMany(TiktokAccount::class, 'user_id', 'id');
    }
}
