<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserFilterRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index(UserFilterRequest $request)
    {
        $data = $request->validated();
        $status = $data['status'] ?? 'active';
        $users = User::with('gender')
            ->when($status === 'deleted', fn ($query) => $query->onlyTrashed())
            ->when($status === 'all', fn ($query) => $query->withTrashed())
            ->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'status'));
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён. Его можно восстановить в разделе удалённых.');
    }

    public function restore(User $user)
    {
        abort_unless($user->trashed(), 404);
        $user->restore();

        return redirect()->route('admin.users.index', ['status' => 'deleted'])->with('success', 'Пользователь восстановлен.');
    }
}
