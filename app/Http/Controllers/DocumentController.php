<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
public function index(Request $request)
{
    // Ambil input dari form (keyword + category)
    $keyword  = $request->get('keyword');
    $category = $request->get('category');

    // Bangun query dengan kondisi optional
    $documents = Document::query()
        ->when($keyword, function ($q, $keyword) {
            $q->where('original_name', 'LIKE', "%{$keyword}%");
        })
        ->when($category, function ($q, $category) {
            $q->where('category', $category);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // Kirim ke view
    return view('documents.index', compact('documents'));
}

    public function create()
    {
        return view('documents.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'files.*' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png'
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('documents', 'public');

                Document::create([
                    'original_name' => $file->getClientOriginalName(),
                    'stored_path' => $path,
                    'category' => $request->category,
                ]);
            }
        }

        return redirect()->route('documents.index')->with('success', 'File berhasil diupload!');
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->stored_path, $document->original_name);
    }

   public function preview($id)
{
    $document = Document::findOrFail($id);

    // Lokasi file asli
    $path = storage_path('app/public/' . $document->stored_path);

    if (!file_exists($path)) {
        abort(404, "File tidak ditemukan");
    }

    $mime = \Illuminate\Support\Facades\File::mimeType($path);

    $previewable = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain'
    ];

    // Jika bisa dibuka langsung oleh browser
    if (in_array($mime, $previewable)) {
        return response()->file($path, [
            'Content-Type' => $mime
        ]);
    }

    // Jika DOC/DOCX, gunakan Google Docs Viewer
    if (in_array($mime, [
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ])) {
        $fileUrl = asset('storage/' . $document->stored_path);
        return redirect("https://docs.google.com/gview?url=$fileUrl&embedded=true");
    }

    // Fallback: download file
    return response()->download($path, $document->original_name);
}

    public function destroy($id)
{
    $document = Document::findOrFail($id);

    // Hapus file fisik di storage/public/...
    if ($document->file_path && file_exists(storage_path('app/public/' . $document->file_path))) {
        unlink(storage_path('app/public/' . $document->file_path));
    }

    // Hapus data dari database
    $document->delete();

    return redirect()->route('documents.index')->with('success', 'File berhasil dihapus');
}

}
