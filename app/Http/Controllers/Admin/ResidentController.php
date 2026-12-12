<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resident;
use Illuminate\Validation\Rule;

class ResidentController extends Controller
{
    public function index()
    {
        $residents = Resident::latest()->paginate(10);
        return view('admin.residents.index', compact('residents'));
    }

    public function create()
    {
        return view('admin.residents.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['password'])) {
            $data['password'] = bcrypt($data['nik']);
        }
        Resident::create($data);
        return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function edit(Resident $penduduk)
    {
        $resident = $penduduk;
        return view('admin.residents.form', compact('resident'));
    }

    public function update(Request $request, Resident $penduduk)
    {
        $data = $this->validated($request, $penduduk->id);
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        $penduduk->update($data);
        return redirect()->route('penduduk.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Resident $penduduk)
    {
        $penduduk->delete();
        return back()->with('success', 'Data penduduk berhasil dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('residents', 'nik')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_place' => ['required', 'string'],
            'birth_date' => ['required', 'date'],
            'religion' => ['required', 'string'],
            'occupation' => ['required', 'string'],
            'education' => ['required', 'string'],
            'marital_status' => ['required', 'string'],
            'address' => ['required', 'string'],
            'rt' => ['required', 'string', 'max:5'],
            'rw' => ['required', 'string', 'max:5'],
            'phone' => ['required', 'string', 'max:20'],
        ]);
        return $data;
    }
}
