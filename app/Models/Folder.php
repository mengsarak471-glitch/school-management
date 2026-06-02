<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'icon', 'color',
        'parent_id', 'subject_id', 'created_by',
        'is_public', 'sort_order',
    ];

    protected $casts = ['is_public' => 'boolean'];

    /* ── Relationships ── */
    public function parent()    { return $this->belongsTo(Folder::class, 'parent_id'); }
    public function children()  { return $this->hasMany(Folder::class, 'parent_id')->orderBy('sort_order'); }
    public function documents() { return $this->hasMany(Document::class); }
    public function subject()   { return $this->belongsTo(Subject::class); }
    public function creator()   { return $this->belongsTo(User::class, 'created_by'); }

    /* ── Recursive children for tree ── */
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    /* ── Scopes ── */
    public function scopeRoots($q)  { return $q->whereNull('parent_id'); }
    public function scopePublic($q) { return $q->where('is_public', true); }

    /* ── Breadcrumb trail ── */
    public function breadcrumbs(): array
    {
        $crumbs = [];
        $folder = $this;
        while ($folder) {
            array_unshift($crumbs, $folder);
            $folder = $folder->parent;
        }
        return $crumbs;
    }

    /* ── Total documents including subfolders ── */
    public function totalDocuments(): int
    {
        $count = $this->documents()->count();
        foreach ($this->children as $child) {
            $count += $child->totalDocuments();
        }
        return $count;
    }

    public function getIconHtmlAttribute(): string
    {
        return '<i class="bi '.$this->icon.'" style="color:'.$this->color.';"></i>';
    }
}
