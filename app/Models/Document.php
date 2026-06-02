<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'folder_id', 'title', 'description', 'file_name',
        'file_path', 'file_type', 'file_size', 'original_name',
        'uploaded_by', 'download_count', 'is_public',
    ];

    protected $casts = ['is_public' => 'boolean'];

    /* ── Relationships ── */
    public function folder()   { return $this->belongsTo(Folder::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }

    /* ── Scopes ── */
    public function scopeOfType($q, string $type) { return $q->where('file_type', $type); }
    public function scopePublic($q)               { return $q->where('is_public', true); }

    /* ── Accessors ── */
    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024)       return $bytes . ' B';
        if ($bytes < 1048576)    return round($bytes / 1024, 1) . ' KB';
        if ($bytes < 1073741824) return round($bytes / 1048576, 1) . ' MB';
        return round($bytes / 1073741824, 2) . ' GB';
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->file_type) {
            'pdf'             => 'bi-file-earmark-pdf-fill',
            'docx', 'doc'    => 'bi-file-earmark-word-fill',
            'pptx', 'ppt'    => 'bi-file-earmark-slides-fill',
            'xlsx', 'xls'    => 'bi-file-earmark-excel-fill',
            'jpg', 'jpeg',
            'png', 'gif',
            'webp'           => 'bi-file-earmark-image-fill',
            default          => 'bi-file-earmark-fill',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->file_type) {
            'pdf'             => '#EF4444',
            'docx', 'doc'    => '#2563EB',
            'pptx', 'ppt'    => '#F97316',
            'xlsx', 'xls'    => '#16A34A',
            'jpg', 'jpeg',
            'png', 'gif',
            'webp'           => '#8B5CF6',
            default          => '#64748B',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->file_type) {
            'pdf'          => 'PDF',
            'docx', 'doc' => 'Word',
            'pptx', 'ppt' => 'PowerPoint',
            'xlsx', 'xls' => 'Excel',
            default        => strtoupper($this->file_type),
        };
    }

    public function getIsPreviewableAttribute(): bool
    {
        return $this->file_type === 'pdf';
    }

    /* ── Increment download count ── */
    public function incrementDownloads(): void
    {
        $this->increment('download_count');
    }
}
