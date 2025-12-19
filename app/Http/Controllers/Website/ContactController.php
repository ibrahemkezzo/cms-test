<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(protected ContactService $contactService)
    {
    }

    public function index()
    {
        return view('website.contact-us');
    }

    public function store(Request $request)
    {
        $result = $this->contactService->store($request);

        if (!$result['success']) {
            return back()->withErrors($result['errors'])->withInput();
        }

        return back()->with('success', $result['message']);
    }
}
