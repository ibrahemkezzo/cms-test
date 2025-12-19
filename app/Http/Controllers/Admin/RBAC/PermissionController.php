<?php

namespace App\Http\Controllers\Admin\RBAC;

use App\Http\Controllers\Controller;
use App\Http\Requests\RBAC\StorePermissionRequest;
use App\Http\Requests\RBAC\UpdatePermissionRequest;
use App\Models\Permission;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\View\View;

class PermissionController extends Controller
{

    public function __construct(protected PermissionService $service)
    {
        $this->authorizeResource(Permission::class, 'permission');
    }

    /** Display a listing of permissions */
    public function index(): View
    {
        // foreach(FacadesAuth::user()->roles->first()->permissions as $permission){
        //     dump($permission->name);
        // };
        // dd(5);
        $permissions = $this->service->paginate([
            'search' => request('search'),
            'per_page' => request('per_page', 25),
        ]);

        return view('admin.rbac.permissions.index', compact('permissions'));
    }

    /** Show the form for creating a new permission */
    public function create(): View
    {
        $permission = new Permission;

        return view('admin.rbac.permissions.form', compact('permission'));
    }

    /** Store a newly created permission */
    public function store(StorePermissionRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('dashboard.permissions.create')->with('message', [
            'type' => 'success',
            'content' => __('Permission created successfully.'),
            // 'img'     => asset('images/congrats.gif'),
        ]);
    }

    /** Show the form for editing the specified permission */
    public function edit(Permission $permission): View
    {
        return view('admin.rbac.permissions.form', compact('permission'));
    }

    /** Update the specified permission */
    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        $this->service->update($permission, $request->validated());

        return redirect()->route('dashboard.permissions.index')->with('message', [
            'type' => 'success',
            'content' => __('Permission updated successfully.'),
        ]);
    }

    public function show(Permission $permission): View
    {
        $this->authorize('view', $permission);

        $permission = $this->service->findWithRoles($permission->id);

        return view('admin.rbac.permissions.show', compact('permission'));
    }

    /** Remove the specified permission */
    public function destroy(Permission $permission): RedirectResponse
    {
        try {
            $this->service->delete($permission);
            $content = __('Permission deleted successfully.');
            $type = 'success';
        } catch (\Exception $e) {
            $content = $e->getMessage();
            $type = 'error';
        }

        return back()->with('message', [
            'type' => $type,
            'content' => $content,
        ]);
    }
}
