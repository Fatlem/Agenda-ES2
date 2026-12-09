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

    public function create(): Response
    {
        return Inertia::render('Pejabat/Form', [
            'pejabat' => null,
            'urutanBerikutnya' => (Pejabat::max('urutan') ?? 0) + 1,
        ]);
    }

    public function edit(Pejabat $pejabat): Response
    {
        return Inertia::render('Pejabat/Form', ['pejabat' => $pejabat, 'urutanBerikutnya' => $pejabat->urutan]);
    }

    public function store(Request $request): RedirectResponse
    {
        $pejabat = Pejabat::create($this->validated($request));

        return to_route('pejabat.index')->with('success', "Pegawai {$pejabat->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Pejabat $pejabat): RedirectResponse
    {
        $pejabat->update($this->validated($request));

        return to_route('pejabat.index')->with('success', "Data {$pejabat->nama} berhasil diperbarui.");
    }

    public function destroy(Pejabat $pejabat): RedirectResponse
    {
        $pejabat->delete();

        return back()->with('success', "Pegawai {$pejabat->nama} berhasil dihapus beserta agendanya.");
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