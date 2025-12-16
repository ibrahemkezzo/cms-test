<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'model_type', 'model_id', 'uuid', 'collection_name', 'name',
        'file_name', 'mime_type', 'disk', 'size', 'custom_properties', 'order_column'
    ];

    protected $casts = [
        'manipulations' => 'array',
        'custom_properties' => 'array',
        'generated_conversions' => 'array',
    ];

    /**
     * MorphTo relation with the parent model (e.g., Article).
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function model()
    {
        return $this->morphTo();
    }

    /**
     * Get the URL of the media file, with optional conversion (e.g., 'thumb').
     *
     * @param string $conversion The conversion name (default '').
     * @return string The URL of the file or conversion.
     */
    public function getUrl(string $conversion = ''): string
    {
        if ($conversion && is_array($this->generated_conversions) && !isset($this->generated_conversions[$conversion])) {
            // Fallback to original if conversion not generated
            return Storage::disk($this->disk)->url($this->file_name);
        }

        $path = $conversion ? "conversions/{$this->file_name}-{$conversion}.jpg" : $this->file_name;
        return Storage::disk($this->disk)->url($path);
    }

    /**
     * Override delete to remove file and conversions from storage.
     *
     * @return bool|null
     */
    public function delete(): ?bool
    {
        // حذف الملف الأصلي والتحويلات
        Storage::disk($this->disk)->delete($this->file_name);
        Storage::disk($this->disk)->deleteDirectory("conversions/{$this->file_name}-*");

        return parent::delete();
    }

    // Optional: Scope for ordering
    public function scopeOrdered($query)
    {
        return $query->orderBy('order_column');
    }
}


/**
 * ===================================================================
 * شرح الكلاس: Media Model
 * ===================================================================
 * الهدف: إدارة ملف واحد مرفوع (صورة، PDF...) مرتبط بأي مودل
 * لماذا وُجد: لتوفير واجهة سهلة للحصول على روابط الملفات وحذفها
 * المهام الرئيسية:
 *   - getUrl() للحصول على رابط (مع/بدون conversion مثل thumb)
 *   - delete() يحذف الملف الفعلي من الديسك
 *   - علاقة morphTo مع أي مودل
 * كيفية الاستخدام:
 *   1. إنشاء: $media = new Media([...]); $media->save();
 *   2. في Blade: <img src="{{ $media->getUrl('thumb') }}">
 *   3. حذف: $media->delete(); // يحذف من DB + Storage
 *   مثال: في Article: foreach($article->media as $media) { echo $media->getUrl(); }
 * ===================================================================
 */
