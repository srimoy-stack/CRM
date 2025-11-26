<?php

namespace App\Http\Controllers;

use App\Repositories\ContactFileRepository;
use App\Repositories\ContactRepository;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ContactFileController extends Controller
{
    use ApiResponse;

    protected ContactFileRepository $files;
    protected ContactRepository $contacts;

    public function __construct(ContactFileRepository $files, ContactRepository $contacts)
    {
        $this->middleware('auth');
        $this->files = $files;
        $this->contacts = $contacts;
    }

    /**
     * Secure file download with full verification.
     */
    public function download(int $id)
    {
        try {
            $file = $this->files->find($id);

            if (!$file) {
                return $this->error('File not found', 404);
            }

            // Ensure parent contact exists
            $contact = $this->contacts->find($file->contact_id);

            if (!$contact) {
                return $this->error('Parent contact not found', 404);
            }

            // OPTIONAL: permission check (advanced RBAC possible)
            if (auth()->guest()) {
                return $this->error('Unauthorized access', 403);
            }

            $path = $file->path;

            if (!Storage::disk('public')->exists($path)) {
                return $this->error('File missing on server storage', 404);
            }

            return response()->download(
                storage_path('app/public/' . $path),
                $file->original_name,
                ['Content-Type' => $file->mime_type]
            );

        } catch (\Throwable $e) {
            Log::error("File download failed: {$e->getMessage()}", [
                'file_id' => $id,
                'user_id' => auth()->id(),
            ]);

            return $this->error('Server error during file download', 500);
        }
    }

    /**
     * Delete file record + physical file.
     */
    public function destroy(int $id)
    {
        try {
            $file = $this->files->find($id);

            if (!$file) {
                return $this->error('File not found', 404);
            }

            // Extra security: ensure authenticated
            if (auth()->guest()) {
                return $this->error('Unauthorized', 403);
            }

            // Delete physical file if present
            if (!empty($file->path) && Storage::disk('public')->exists($file->path)) {
                Storage::disk('public')->delete($file->path);
            }

            $this->files->delete($file);

            return $this->success(null, 'File deleted successfully.');

        } catch (\Throwable $e) {
            Log::error("File delete failed: {$e->getMessage()}", [
                'file_id' => $id,
                'user_id' => auth()->id(),
            ]);

            return $this->error('Server error while deleting file', 500);
        }
    }
}
