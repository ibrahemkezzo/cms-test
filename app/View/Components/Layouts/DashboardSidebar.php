<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DashboardSidebar extends Component
{
    public $sidebarItems;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->sidebarItems = config('sidebar.items');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layouts.dashboard-sidebar');
    }
}
