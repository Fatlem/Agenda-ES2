<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PejabatController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Pejabat/Index', [
            'pejabat' => Pejabat::orderBy('urutan')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Pejabat::create($this->validated($request));

        return back()->with('success', 'Pejabat ditambahkan.');
    }

    public function update(Request $request, Pejabat $pejabat): RedirectResponse
    {
        $pejabat->update($this->validated($request));

        return back()->with('success', 'Pejabat diperbarui.');
    }

    public function destroy(Pejabat $pejabat): RedirectResponse
    {
        $pejabat->delete();

        return back()->with('success', 'Pejabat dihapus beserta agendanya.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:120'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
            'aktif' => ['required', 'boolean'],
        ]);
    }
}
