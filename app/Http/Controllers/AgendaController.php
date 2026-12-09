<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pejabat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AgendaController extends Controller
{
    public function index(Request $request): Response
    {
        $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);
        $tanggal = $request->query('tanggal', today()->toDateString());

        $pejabat = Pejabat::where('aktif', true)
            ->orderBy('urutan')
            ->with(['agendas' => fn ($q) => $q->whereDate('tanggal', $tanggal)->orderBy('jam_mulai')])
            ->get();

        return Inertia::render('Agenda/Index', [
            'tanggal' => $tanggal,
            'pejabat' => $pejabat,
            'editableIds' => $request->user()->editablePejabatIds(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Agenda::create([...$data, 'dibuat_oleh' => $request->user()->id]);

        return back()->with('success', 'Agenda disimpan.');
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorizeFor($request, $agenda->pejabat_id);
        $agenda->update($this->validated($request));

        return back()->with('success', 'Agenda diperbarui.');
    }

    public function destroy(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorizeFor($request, $agenda->pejabat_id);
        $agenda->delete();

        return back()->with('success', 'Agenda dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'pejabat_id' => ['required', 'exists:pejabats,id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'kegiatan' => ['required', 'string', 'max:200'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'di_kantor' => ['required', 'boolean'],
        ]);

        $this->authorizeFor($request, (int) $data['pejabat_id']);

        return $data;
    }

    private function authorizeFor(Request $request, int $pejabatId): void
    {
        abort_unless(in_array($pejabatId, $request->user()->editablePejabatIds(), true), 403);
    }
}
