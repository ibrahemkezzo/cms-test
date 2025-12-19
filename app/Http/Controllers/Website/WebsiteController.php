<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function __construct(
        protected ArticleService $articleService
    )
    {}

    public function index(Request $request)
    {
        // تجهيز الفلاتر بناءً على طلبات البحث أو التصنيف من الـ Request
        $filters = [
            'title'        => $request->get('search'),
            'category_id'  => $request->get('category'),
            'is_published' => true, // لضمان عرض المقالات المنشورة فقط في الموقع العام [cite: 30]
        ];

        // جلب المقالات مع الترقيم (Pagination) [cite: 10, 49]
        // ملاحظة: الـ Repository عندك يستخدم بالفعل Cache لزيادة السرعة
        $articles = $this->articleService->all($filters);
        // dd($articles);
        return view('website.home', compact('articles'));
    }
}
