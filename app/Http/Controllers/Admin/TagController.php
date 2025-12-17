<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function __construct(protected TagService $service) {}

    public function index(Request $request)
    {
        $tags = $this->service->all($request->only('search'));
        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.form');
    }

    public function store(StoreTagRequest $request)
    {
        $this->service->store($request->validated());
        return redirect()->route('dashboard.tags.index')->with('success', __('Tag created'));
    }

    public function show(Tag $tag)
    {
        return view('admin.tags.show', compact('tag'));
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.form', compact('tag'));
    }

    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $this->service->update($tag, $request->validated());
        return redirect()->route('dashboard.tags.index')->with('success', __('Tag updated'));
    }

    public function destroy(Tag $tag)
    {
        $this->service->delete($tag);
        return redirect()->route('dashboard.tags.index')->with('success', __('Tag deleted'));
    }
}
