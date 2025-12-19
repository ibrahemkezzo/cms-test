<?php

namespace App\View\Components\Layouts\Website;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CategoryFilterWebsite extends Component
{
    public $displayCategories;
    public $hasMore = false;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        // جلب الأقسام النشطة والمرتبة
        $allCategories = Category::active()->sorted()->get();

        $totalCount = $allCategories->count();

        if ($totalCount > 5) {
            // إذا كان هناك أكثر من 5، نأخذ 4 فقط ونفعل خيار "عرض الكل"
            $this->displayCategories = $allCategories->take(4);
            $this->hasMore = true;
        } else {
            // إذا كان 5 أو أقل، نعرضهم كما هم
            $this->displayCategories = $allCategories;
            $this->hasMore = false;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layouts.website.category-filter-website');
    }
}
