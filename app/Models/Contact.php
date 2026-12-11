<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contact extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'email',
        'photo',
        'user_id',
        'token',
    ];

    public function jiris(): BelongsToMany
    {
        return $this->belongsToMany(Jiri::class);
    }

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* public function projects(): BelongsToMany
     {
         return $this->belongsToMany(Project::class)->withPivot('link_website', 'link_github', 'note');
     }*/


    public function jiriProjects(): BelongsToMany
    {
        return $this->belongsToMany(
            JiriProject::class, 'contact_project', 'contact_id', 'jiri_project_id'
        )->withPivot('link_website', 'link_github', 'note', 'comment')->withTimestamps();
    }
}
