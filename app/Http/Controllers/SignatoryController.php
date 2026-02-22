<?php

namespace App\Http\Controllers;

use App\Models\Signatory;
use Illuminate\Http\Request;

class SignatoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $signatories = Signatory::orderBy('created_at', 'desc')->paginate(15);
        return view('signatory.index', compact('signatories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('signatory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
        ]);

        Signatory::create($validated);

        return redirect()->route('signatory.index')->with('success', 'Data penandatangan berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $signatory = Signatory::findOrFail($id);
        return view('signatory.edit', compact('signatory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $signatory = Signatory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'is_active' => 'boolean',
        ]);

        $signatory->update($validated);

        return redirect()->route('signatory.index')->with('success', 'Data penandatangan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $signatory = Signatory::findOrFail($id);
        $signatory->delete();

        return redirect()->route('signatory.index')->with('success', 'Data penandatangan berhasil dihapus');
    }

    /**
     * Get signatories for select/modal
     */
    public function getActive()
    {
        return response()->json(Signatory::where('is_active', true)->get());
    }
}
