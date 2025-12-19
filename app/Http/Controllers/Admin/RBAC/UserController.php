<?php

namespace App\Http\Controllers\Admin\RBAC;

use App\Http\Controllers\Controller;
use App\Http\Requests\RBAC\StoreUserRequest;
use App\Http\Requests\RBAC\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(protected UserService $service)
    {
        $this->authorizeResource(User::class, 'user');
    }

    /** Display a listing of the users */
    public function index(): View
    {
        $users = $this->service->paginate(request()->all());
        $roles = Role::all()->pluck('name');

        return view('admin.rbac.users.index', compact('users','roles'));
    }

    /** Show the form for creating a new user */
    public function create(): View
    {
        $roles = $this->service->getRoles();
        $user  = new User();

        return view('admin.rbac.users.form', compact('roles','user'));
    }

    /** Store a newly created user */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $request->validated();
        $this->service->create($request);

        return redirect()->route('dashboard.users.index')->with('message', [
            'type'    => 'success',
            'content' => __('User created successfully.'),
            // 'img'     => asset('images/congrats.gif'),
        ]);
    }

    /** Show the form for editing the specified user */
    public function edit(User $user): View
    {
        $roles = $this->service->getRoles();
        $user->load('roles');
        return view('admin.rbac.users.form', compact('user', 'roles'));
    }

    /** Update the specified user */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->service->update($request, $user);

        return redirect()->route('dashboard.users.index')->with('message', [
            'type'    => 'success',
            'content' => __('User updated successfully.'),
        ]);
    }

    /** Remove the specified user */
    public function destroy(User $user): RedirectResponse
    {
        try {
            $this->service->delete($user);
            $content = __('User deleted successfully.');
            $type = 'success';
        } catch (\Exception $e) {
            $content = $e->getMessage();
            $type = 'error';
        }

        return back()->with('message', [
            'type'    => $type,
            'content' => $content,
        ]);
    }

    public function show(User $user){
        $this->authorize('view', $user);
        $user = $this->service->getUser($user->id);
        // dd($user);
        return view('admin.rbac.users.show',compact('user'));
    }
}
