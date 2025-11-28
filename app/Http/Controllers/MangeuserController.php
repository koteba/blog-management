<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class MangeuserController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::user()->can('view users')) {
            return redirect(route('error'));
        }
        $search = $request->input('search', ''); // قيمة البحث أو فارغة
        $usersQuery = User::query();
        if (!empty($search)) {
            $usersQuery->where('name', 'LIKE', '%' . $search . '%');
        }
        $users = $usersQuery->paginate(10);
        return view('users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }
    public function create()
    {
        if (! Auth::user()->can('create users')) {
            return redirect(route('error'));
        }

        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }
    public function edit(User $user)
    {
        if (! Auth::user()->can('edit users')) {
            return redirect(route('error'));
        }

        $roles = Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function show(Request $request, $user)
    {
        if (! Auth::user()->can('view users')) {
            return redirect(route('error'));
        }
        $user = User::find($user);
        return view('users.show')
            ->with('user', $user);
    }
    public function store(Request $request)
    {
        if (! Auth::user()->can('create users')) {
            return redirect(route('error'));
        }

        $rules = [
            'name' => 'required|max:200',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|confirmed|min:6',
            'role' => 'nullable|string',
        ];

        $data = $request->validate($rules);

        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        if (! empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }

        $user = User::create($userData);

        if (! empty($data['role'])) {
            $user->assignRole($data['role']);
        }

        return redirect(route('users.index'))->with('success', 'تم إضافة المستخدم بنجاح');
    }
    public function update(Request $request, $user)
    {
        if (! Auth::user()->can('edit users')) {
            return redirect(route('error'));
        }

        $user = User::find($user);

        $rules = [
            'name' => 'required|max:200',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:6',
            'role' => 'nullable|string',
        ];

        $data = $request->validate($rules);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        if (! empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        if (! empty($data['role'])) {
            $user->syncRoles([$data['role']]);
        } else {
            $user->roles()->detach();
        }

        return redirect()->route('users.index')->with('success', 'تم التعديل بنجاح');
    }

    public function destroy(Request $request, $user)
    {
        if (! Auth::user()->can('delete users')) {
            return redirect(route('error'));
        }
        $delete = User::find($user);
        if (! $delete) {
            return redirect(route('users.index'))->with('warning', 'المستخدم غير موجود');
        }
        $delete->delete();
        return redirect(route('users.index'))->with('delete', 'تم حذف المستخدم بنجاح');
    }
}
