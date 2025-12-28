<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    // tampil halaman upload beserta daftar file
    public function index()
    {
        $uploads = Upload::orderBy('created_at', 'desc')->get();
        return view('upload', compact('uploads'));
    }

    // handle chunked upload
    public function store(Request $request)
    {
        $file = $request->file('file');
        $originalName = $request->input('originalName');
        $chunkIndex = $request->input('chunkIndex');
        $totalChunks = $request->input('totalChunks');

        $tempPath = storage_path('app/temp_uploads/'.$originalName);
        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0777, true);
        }

        file_put_contents($tempPath, file_get_contents($file->getRealPath()), FILE_APPEND);

        if ($chunkIndex == $totalChunks - 1) {
    $finalName = uniqid().'_'.basename($originalName);
    $size = filesize($tempPath);

    // Pindahkan ke public/uploads agar bisa diakses
    Storage::disk('public')->putFileAs('uploads', new \Illuminate\Http\File($tempPath), $finalName);

    Upload::create([
        'filename' => $finalName,
        'original_name' => $originalName,
        'size' => $size,
    ]);

    unlink($tempPath);
        }

        return response()->json(['status' => 'ok']);
    }

    // hapus file
    public function destroy(Upload $upload)
    {
        // hapus dari storage
        if (Storage::disk('public')->exists('uploads/'.$upload->filename)) {
    Storage::disk('public')->delete('uploads/'.$upload->filename);
}


        // hapus dari database
        $upload->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus');
    }
}
