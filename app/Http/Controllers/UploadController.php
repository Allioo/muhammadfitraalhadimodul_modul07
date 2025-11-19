<?php

namespace App\Http\Controllers;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        
        if (!$request->hasFile('file') || !$request->file('file')->isValid()) {
            return back()->with('error', 'File tidak valid atau tidak dikirim.');
        }

        try {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $originalName);
            $path = $file->storeAs('uploads', $safeName, 'public');

            Upload::create([
                'filename' => $originalName,
                'filepath' => $path,
            ]);

            return back()->with('success', 'File berhasil diupload dan disimpan. Path: ' . $path);
        } catch (\Exception $e) {
            Log::error('Upload error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan file. Cek log aplikasi.');
        }
    }
}
