<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $members = [];
        $files = \Illuminate\Support\Facades\File::files(public_path('images/members'));
        
        $excludedFiles = [
            'foto_produk_depan',
            'foto_produk_belakang',
            'logo',
            'Launching Geniora SC 2026'
        ];

        foreach ($files as $file) {
            $filename = $file->getFilenameWithoutExtension();
            // simple check to avoid system files and excluded files
            if (str_starts_with($file->getFilename(), '.') || in_array($filename, $excludedFiles)) continue;

            $parts = explode('_', $filename);
            $name = trim($parts[0] ?? 'Unknown');
            $position = trim($parts[1] ?? 'Member');
            
            // Clean up underscores if any remaining in position usually
            $position = str_replace('_', ' ', $position);

            $members[] = (object) [
                'name' => $name,
                'position' => $position,
                'image' => 'images/members/' . $file->getFilename(),
            ];
        }

        return view('landing', compact('members'));
    }
}
