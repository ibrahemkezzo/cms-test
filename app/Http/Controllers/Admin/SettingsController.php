<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateWebsiteSettingsRequest;
use App\Services\WebsiteSettingsService;

class SettingsController extends Controller
{
    protected WebsiteSettingsService $service;

    public function __construct(WebsiteSettingsService $service)
    {
        $this->service = $service;

        $this->middleware('permission:manage-settings');  // NEW: protect with permission
    }

    public function index()
    {
        $settings = $this->service->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(UpdateWebsiteSettingsRequest $request)
    {
        $this->service->updateFromArray($request->validated());
        return redirect()->route('dashboard.settings.index')
            ->with('message', [
                'type'    => 'success',
                'content' => __('Settings updated successfully.'),
            ]);
    }
}
