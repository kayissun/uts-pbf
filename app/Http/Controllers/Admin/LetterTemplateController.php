<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LetterTemplate;
use Illuminate\Support\Str;

class LetterTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() { $templates = LetterTemplate::latest()->paginate(10); return view('admin.templates.index', compact('templates')); }

    /**
     * Show the form for creating a new resource.
     */
    public function create() { return view('admin.templates.form'); }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,archived'],
            'content_template' => ['required', 'string'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['meta'] = [];
        LetterTemplate::create($data);
        return redirect()->route('template-surat.index')->with('success', 'Template surat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LetterTemplate $template_surat)
    {
        $template = $template_surat;
        return view('admin.templates.form', compact('template'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LetterTemplate $template_surat)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,active,archived'],
            'content_template' => ['required', 'string'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $template_surat->update($data);
        return redirect()->route('template-surat.index')->with('success', 'Template surat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LetterTemplate $template_surat)
    {
        $template_surat->delete();
        return back()->with('success', 'Template surat berhasil dihapus.');
    }
}
