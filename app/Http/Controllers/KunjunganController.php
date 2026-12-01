<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class KunjunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kunjungan = $this->filteredKunjungan($request)->paginate(10)->withQueryString();

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function exportPdf(Request $request)
    {
        $kunjungans = $this->filteredKunjungan($request)->get();

        return Pdf::loadView('kunjungan.pdf', compact('kunjungans'))
            ->setPaper('A4', 'landscape')
            ->download('data-kunjungan-uks.pdf');
    }

    public function exportExcel(Request $request)
    {
        $kunjungans = $this->filteredKunjungan($request)->get();

        return Excel::download(new KunjunganExport($kunjungans), 'data-kunjungan-uks.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::all();
        $obat = Obat::all();

        return view('kunjungan.create', compact('siswa', 'obat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswas,id'],
            'obat_id' => ['nullable', 'integer', 'exists:obats,id'],
            'keluhan' => ['required', 'string'],
            'jumlah_obat' => [
                'required',
                'integer',
                'min:0',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    if (! $request->filled('obat_id') && (int) $value > 0) {
                        $fail('Jumlah obat harus 0 jika obat tidak dipilih.');
                    }
                },
            ],
            'tanggal_kunjungan' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            if (! empty($validated['obat_id']) && $validated['jumlah_obat'] > 0) {
                $obat = Obat::query()->lockForUpdate()->findOrFail($validated['obat_id']);

                if ($validated['jumlah_obat'] > $obat->jumlah_stok) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Jumlah obat melebihi stok yang tersedia.',
                    ]);
                }

                $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
            }

            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kunjungan $kunjungan)
    {
        return redirect()->route('kunjungan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kunjungan $kunjungan)
    {
        $siswa = Siswa::all();
        $obat = Obat::all();

        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'integer', 'exists:siswas,id'],
            'obat_id' => ['nullable', 'integer', 'exists:obats,id'],
            'keluhan' => ['required', 'string'],
            'jumlah_obat' => [
                'required',
                'integer',
                'min:0',
                function (string $attribute, mixed $value, \Closure $fail) use ($request) {
                    if (! $request->filled('obat_id') && (int) $value > 0) {
                        $fail('Jumlah obat harus 0 jika obat tidak dipilih.');
                    }
                },
            ],
            'tanggal_kunjungan' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($kunjungan, $validated) {
            if ($kunjungan->obat_id && $kunjungan->jumlah_obat > 0) {
                $oldObat = Obat::query()->lockForUpdate()->find($kunjungan->obat_id);
                if ($oldObat) {
                    $oldObat->increment('jumlah_stok', $kunjungan->jumlah_obat);
                }
            }

            if (! empty($validated['obat_id']) && $validated['jumlah_obat'] > 0) {
                $newObat = Obat::query()->lockForUpdate()->findOrFail($validated['obat_id']);

                if ($validated['jumlah_obat'] > $newObat->jumlah_stok) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Jumlah obat melebihi stok yang tersedia.',
                    ]);
                }

                $newObat->decrement('jumlah_stok', $validated['jumlah_obat']);
            }

            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            if ($kunjungan->obat_id && $kunjungan->jumlah_obat > 0) {
                $obat = Obat::query()->lockForUpdate()->find($kunjungan->obat_id);
                if ($obat) {
                    $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
                }
            }

            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

    private function filteredKunjungan(Request $request): Builder
    {
        $dateToRules = ['nullable', 'date'];
        if ($request->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => $dateToRules,
        ]);

        $query = Kunjungan::with(['siswa', 'obat']);

        if ($filters['search'] ?? false) {
            $search = $filters['search'];
            $query->where(function ($query) use ($search) {
                $query->where('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($query) use ($search) {
                        $query->where('nama', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%");
                    })
                    ->orWhereHas('obat', function ($query) use ($search) {
                        $query->where('nama_obat', 'like', "%{$search}%");
                    });
            });
        }

        if ($filters['date_from'] ?? false) {
            $query->whereDate('tanggal_kunjungan', '>=', $filters['date_from']);
        }

        if ($filters['date_to'] ?? false) {
            $query->whereDate('tanggal_kunjungan', '<=', $filters['date_to']);
        }

        return $query->latest('tanggal_kunjungan');
    }
}
