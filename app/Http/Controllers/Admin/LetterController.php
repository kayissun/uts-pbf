<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Letter;
use App\Models\Setting;

class LetterController extends Controller
{
    public function incoming()
    {
        $letters = Letter::with(['resident', 'letterTemplate'])
            ->whereIn('status', ['pending', 'approved', 'rejected'])
            ->latest()->paginate(10);
        return view('admin.letters.incoming', compact('letters'));
    }

    public function show(Letter $letter)
    {
        $letter->load(['resident', 'letterTemplate']);
        return view('admin.letters.show', compact('letter'));
    }

    public function updateStatus(Request $request, Letter $letter)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,completed'],
            'letter_number' => ['nullable', 'string', 'max:255'],
        ]);
        $letter->update($data);
        return back()->with('success', 'Status surat berhasil diperbarui.');
    }

    public function completed()
    {
        $letters = Letter::with(['resident', 'letterTemplate'])
            ->where('status', 'completed')->latest()->paginate(10);
        return view('admin.letters.completed', compact('letters'));
    }

    public function print(Letter $letter)
    {
        abort_unless($letter->status === 'completed', 404);
        $letter->load(['resident', 'letterTemplate']);
        $setting = Setting::first();
        return view('admin.letters.print', compact('letter', 'setting'));
    }
}
