<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Resident;
use App\Models\LetterTemplate;
use App\Models\Letter;
use App\Models\Setting;
use Illuminate\Support\Str;

class ResidentController extends Controller
{
    public function showLogin()
    {
        return view('resident.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::guard('resident')->attempt(['nik' => $credentials['nik'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('resident.dashboard');
        }

        throw ValidationException::withMessages(['nik' => 'NIK atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('resident')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('resident.login');
    }

    public function dashboard()
    {
        $resident = Auth::guard('resident')->user();
        $letters = $resident->letters()->latest()->limit(5)->get();
        $counts = [
            'all' => $resident->letters()->count(),
            'pending' => $resident->letters()->where('status', 'pending')->count(),
            'completed' => $resident->letters()->where('status', 'completed')->count(),
        ];
        return view('resident.dashboard', compact('resident', 'letters', 'counts'));
    }

    public function home()
    {
        $resident = Auth::guard('resident')->user();
        $templates = LetterTemplate::where('status', 'active')->get();
        return view('resident.home', compact('resident', 'templates'));
    }

    public function letters()
    {
        $resident = Auth::guard('resident')->user();
        $letters = $resident->letters()->with('letterTemplate')->latest()->paginate(10);
        return view('resident.letters', compact('letters'));
    }

    public function createLetter()
    {
        $resident = Auth::guard('resident')->user();
        $templates = LetterTemplate::where('status', 'active')->get();
        return view('resident.letter-create', compact('resident', 'templates'));
    }

    public function storeLetter(Request $request)
    {
        $request->validate([
            'letter_template_id' => ['required', 'exists:letter_templates,id'],
        ]);

        $resident = Auth::guard('resident')->user();
        $template = LetterTemplate::findOrFail($request->letter_template_id);
        $setting = Setting::first();
        $payload = $request->except(['_token', 'letter_template_id']);

        $letter = Letter::create([
            'letter_template_id' => $template->id,
            'resident_id' => $resident->id,
            'resident_snapshot' => $resident->toArray(),
            'village_snapshot' => $setting?->toArray() ?? [],
            'official_snapshot' => $setting?->only([
                'official_name', 'official_position', 'official_phone', 'official_email', 'official_nipd',
            ]) ?? [],
            'title' => $template->name,
            'reference' => 'SR-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8)),
            'status' => 'pending',
            'payload' => $payload,
        ]);

        return redirect()->route('resident.letters')->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    public function printLetter(Letter $letter)
    {
        $resident = Auth::guard('resident')->user();
        abort_unless($letter->resident_id === $resident->id, 403);
        abort_unless($letter->status === 'completed', 404);
        $letter->loadMissing(['resident', 'letterTemplate']);
        $setting = Setting::first();
        return view('resident.letter-print', compact('letter', 'setting'));
    }
}
