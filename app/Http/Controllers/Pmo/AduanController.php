<?php

//app/Http/Controllers/AduanController.php
namespace App\Http\Controllers;

use App\Models\Aduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AduanController extends Controller
{
    /**
     * Display a listing of the resource. (Replaces faq2.php)
     */
    public function index()
    {
        $aduans = Aduan::orderBy('tarikh', 'desc')->get();
        return view('aduan.index', compact('aduans'));
    }

    /**
     * Display the specified resource. (Replaces maklumbalas_detail.php)
     */
    public function show(Aduan $aduan)
    {
        return view('aduan.show', compact('aduan'));
    }

    /**
     * Show the form for editing the specified resource. (Replaces maklumbalas_detail_update.php)
     */
    public function edit(Aduan $aduan)
    {
        return view('aduan.edit', compact('aduan'));
    }

    /**
     * Update the specified resource in storage. (Replaces process-pertanyaan-update.php)
     */
    public function update(Request $request, Aduan $aduan)
    {
        $request->validate([
            'tajuk' => 'required|string|max:255',
            'butiran' => 'required|string',
            'maklumbalas' => 'nullable|string',
            'uploadFile' => 'nullable|file|mimes:pdf,gif,png,jpg,jpeg|max:10240', // 10MB max
        ]);

        $data = $request->only(['tajuk', 'butiran', 'maklumbalas']);

        // If 'maklumbalas' has content, mark status as "Answered"
        if ($request->filled('maklumbalas')) {
            $data['status'] = 1; // Telah Dijawab
            
            // If it's the first time answering, set FAQ status to "Tidak"
            if ($aduan->faq == 0) {
                $data['faq'] = 1; // Default to Tidak
            }
        }

        // Handle file upload for feedback attachment
        if ($request->hasFile('uploadFile')) {
            // Delete old file if it exists
            if ($aduan->fileName2 && Storage::disk('public')->exists('uploads/PMO2/' . $aduan->fileName2)) {
                Storage::disk('public')->delete('uploads/PMO2/' . $aduan->fileName2);
            }
            $fileName = time() . '_' . $request->file('uploadFile')->getClientOriginalName();
            $request->file('uploadFile')->storeAs('uploads/PMO2', $fileName, 'public');
            $data['fileName2'] = $fileName;
        }

        $aduan->update($data);

        return redirect()->route('aduan.index')->with('success', 'Aduan telah berjaya dikemaskini.');
    }

    /**
     * A custom method to toggle the FAQ status.
     */
    public function toggleFaq(Aduan $aduan)
    {
        if ($aduan->status == 1) { // Only answered aduan can be FAQ
            $aduan->faq = ($aduan->faq == 2) ? 1 : 2; // Toggle between 1 (Tidak) and 2 (Ya)
            $aduan->save();
            return back()->with('success', 'Status FAQ telah dikemaskini.');
        }
        return back()->with('error', 'Hanya aduan yang telah dijawab boleh dijadikan FAQ.');
    }
    
    /**
     * Remove the specified resource from storage. (Optional)
     */
    public function destroy(Aduan $aduan)
    {
        // Add delete logic if needed
        // $aduan->delete();
        // return redirect()->route('aduan.index')->with('success', 'Aduan dipadam.');
    }
}