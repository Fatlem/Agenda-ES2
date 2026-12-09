<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pejabat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AgendaController extends Controller
{
    public function index(Request $request): Response
    {
        $request->validate(['tanggal' => ['nullable', 'date_format:Y-m-d']]);
        $tanggal = $request->query('tanggal', today()->toDateString());

        $agendas = Agenda::with('pejabat:id,nama,jabatan')
            ->whereDate('tanggal', $tanggal)
            ->whereHas('pejabat', fn ($q) => $q->where('aktif', true))
            ->orderBy('jam_mulai')
            ->get();

        return Inertia::render('Agenda/Index', [
            'tanggal' => $tanggal,
            'agendas' => $agendas,
            'pejabat' => Pejabat::where('aktif', true)->orderBy('urutan')->get(['id', 'nama', 'jabatan']),
            'editableIds' => $request->user()->editablePejabatIds(),
        ]);
    }

    public function create(Request $request): Response
    {
        $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'posisi' => ['nullable', 'in:kantor,luar'],
        ]);

        return Inertia::render('Agenda/Form', [
            'tanggal' => $request->query('tanggal', today()->toDateString()),
            'diKantor' => $request->query('posisi', 'kantor') === 'kantor',
            'agenda' => null,
            'pegawai' => $this->pegawaiEditable($request),
        ]);
    }

    public function edit(Request $request, Agenda $agenda): Response
    {
        $this->authorizeFor($request, $agenda->pejabat_id);

        return Inertia::render('Agenda/Form', [
            'tanggal' => $agenda->tanggal->toDateString(),
            'diKantor' => $agenda->di_kantor,
            'agenda' => $agenda,
            'pegawai' => $this->pegawaiEditable($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            ...$this->rules($request),
            'pejabat_ids' => ['required', 'array', 'min:1'],
            'pejabat_ids.*' => ['integer', 'exists:pejabats,id'],
        ]);

        $ids = array_unique($data['pejabat_ids']);
        foreach ($ids as $id) {
            $this->authorizeFor($request, $id);
        }
        unset($data['pejabat_ids']);

        DB::transaction(function () use ($ids, $data, $request) {
            foreach ($ids as $id) {
                Agenda::create([...$data, 'pejabat_id' => $id, 'dibuat_oleh' => $request->user()->id]);
            }
        });

        return redirect()->route('agenda.index', ['tanggal' => $data['tanggal']])
            ->with('success', count($ids) > 1 ? 'Agenda berhasil disimpan untuk '.count($ids).' pegawai.' : 'Agenda berhasil disimpan.');
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorizeFor($request, $agenda->pejabat_id);
        $data = $request->validate([...$this->rules($request), 'pejabat_id' => ['required', 'exists:pejabats,id']]);
        $this->authorizeFor($request, (int) $data['pejabat_id']);
        $agenda->update($data);

        return redirect()->route('agenda.index', ['tanggal' => $data['tanggal']])->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Request $request, Agenda $agenda): RedirectResponse
    {
        $this->authorizeFor($request, $agenda->pejabat_id);
        $agenda->delete();

        return back()->with('success', "Agenda \"{$agenda->kegiatan}\" berhasil dihapus.");
    }

    /** Aturan isian yang sama untuk tambah dan ubah. Lokasi wajib bila kegiatan di luar kantor. */
    private function rules(Request $request): array
    {
        return [
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'kegiatan' => ['required', 'string', 'max:200'],
            'lokasi' => [Rule::requiredIf(! $request->boolean('di_kantor')), 'nullable', 'string', 'max:150'],
            'di_kantor' => ['required', 'boolean'],
        ];
    }

    private function pegawaiEditable(Request $request)
    {
        return Pejabat::whereIn('id', $request->user()->editablePejabatIds())
            ->where('aktif', true)->orderBy('urutan')->get(['id', 'nama', 'jabatan']);
    }

    private function authorizeFor(Request $request, int $pejabatId): void
    {
        abort_unless(in_array($pejabatId, $request->user()->editablePejabatIds(), true), 403);
    }
}
