<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Pengguna/Index', [
            'users' => User::with('pejabat:id,nama')->orderBy('name')->get(['id', 'name', 'email', 'role', 'pejabat_id', 'created_at']),
            'pejabat' => Pejabat::orderBy('urutan')->get(['id', 'nama']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validated($request));

        return back()->with('success', 'Pengguna ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'Tidak bisa menghapus akun sendiri.');
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(User::ROLES)],
            'pejabat_id' => ['nullable', 'required_if:role,sekretaris', 'exists:pejabats,id'],
        ]);

        if ($data['role'] !== 'sekretaris') {
            $data['pejabat_id'] = null;
        }

        return $data;
    }
}
