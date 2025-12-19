<?php

namespace App\View\Components\Layouts\Website;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class HeroWebsite extends Component
{
public function __construct(
        public $title = null,
        public $backgroundImage = null,
        public $searchAction = null,
        public $placeholder = null,
        public $height = '50vh', // الارتفاع الافتراضي
        public $showSearch = true, // عرض البحث افتراضياً
        public $showTitle = true, // عرض العنوان افتراضياً
        public $curv = true,
        public $searchName = 'title'
    ) {
        $this->title = $title ?? "Welcome to the World of Knowledge! <br> Discover fresh perspectives and inspiring stories every day";
        $this->placeholder = $placeholder ?? "What do you want to read today?";
        $this->searchAction = $searchAction ?? route('home');
        $this->backgroundImage = $backgroundImage ?? 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=2070&auto=format&fit=crop';
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layouts.website.hero-website');
    }
}
