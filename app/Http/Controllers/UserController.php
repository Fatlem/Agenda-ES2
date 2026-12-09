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
            'users' => User::with('pejabat:id,nama')->orderBy('name')
                ->get(['id', 'name', 'email', 'role', 'pejabat_id', 'created_at']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Pengguna/Form', ['user' => null, 'pejabat' => $this->pejabatList()]);
    }

    public function edit(User $user): Response
    {
        return Inertia::render('Pengguna/Form', [
            'user' => $user->only('id', 'name', 'email', 'role', 'pejabat_id'),
            'pejabat' => $this->pejabatList(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = User::create($this->validated($request));

        return to_route('pengguna.index')->with('success', "User {$user->name} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        if ($user->is($request->user()) && $data['role'] !== $user->role) {
            return back()->with('error', 'Role akun yang sedang dipakai tidak bisa diubah.');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return to_route('pengguna.index')->with('success', "Data {$user->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }
        $user->delete();

        return back()->with('success', "User {$user->name} berhasil dihapus.");
    }

    private function pejabatList()
    {
        return Pejabat::orderBy('urutan')->get(['id', 'nama']);
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(User::ROLES)],
            'pejabat_id' => ['nullable', 'required_if:role,sekretaris', 'exists:pejabats,id'],
        ]);

        if ($data['role'] !== 'sekretaris') {
            $data['pejabat_id'] = null;
        }

        return $data;
    }
}
