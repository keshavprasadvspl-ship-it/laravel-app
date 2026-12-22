<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $baseDir = public_path('uploads');
        if (!is_dir($baseDir)) {
            mkdir($baseDir, 0755, true);
        }

        $folder = trim((string) $request->input('folder', ''), '/');
        $folder = str_replace(['..', '\\'], ['', '/'], $folder);
        $targetDir = $folder ? $baseDir . DIRECTORY_SEPARATOR . $folder : $baseDir;
        if (!is_dir($targetDir)) {
            $targetDir = $baseDir;
            $folder = '';
        }

        // Top-level directories for quick navigation
        $folders = [];
        foreach (scandir($baseDir) as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            if (is_dir($baseDir . DIRECTORY_SEPARATOR . $entry)) {
                $folders[] = $entry;
            }
        }
        sort($folders);

        $search = strtolower(trim((string) $request->input('q', '')));
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($targetDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile()) {
                continue;
            }
            $ext = strtolower($fileInfo->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'pdf'], true)) {
                continue;
            }
            $rel = str_replace('\\', '/', substr($fileInfo->getPathname(), strlen($baseDir) + 1));
            if ($search !== '' && !str_contains(strtolower($rel), $search)) {
                continue;
            }
            $files[] = [
                'name' => $fileInfo->getFilename(),
                'rel' => $rel,
                'url' => '/uploads/' . $rel,
                'size' => $fileInfo->getSize(),
                'mtime' => $fileInfo->getMTime(),
                'is_image' => $ext !== 'pdf',
            ];
            if (count($files) >= 300) {
                break;
            }
        }

        usort($files, fn ($a, $b) => $b['mtime'] <=> $a['mtime']);

        return view('admin.media.index', compact('files', 'folders', 'folder'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required',
            'files.*' => 'file|mimes:jpg,jpeg,png,webp,gif,svg,pdf|max:10240',
            'folder' => 'nullable|string|max:100',
        ]);

        $folder = preg_replace('/[^a-zA-Z0-9_\/-]/', '', trim((string) $request->input('folder', 'media'), '/'));
        $folder = $folder ?: 'media';
        $dir = public_path('uploads/' . $folder);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $count = 0;
        foreach ((array) $request->file('files') as $file) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
            $filename = $base . '-' . time() . '-' . $count . '.' . $ext;
            $file->move($dir, $filename);
            $count++;
        }

        return back()->with('success', $count . ' file(s) uploaded to /uploads/' . $folder . '/!');
    }

    public function destroy(Request $request)
    {
        $rel = ltrim(str_replace(['..', '\\'], ['', '/'], (string) $request->input('path', '')), '/');
        $fullPath = realpath(public_path('uploads/' . $rel));
        $baseReal = realpath(public_path('uploads'));

        if (!$fullPath || !$baseReal || !str_starts_with($fullPath, $baseReal) || !is_file($fullPath)) {
            return back()->with('error', 'File not found or invalid path.');
        }

        @unlink($fullPath);
        return back()->with('success', 'Deleted /uploads/' . $rel);
    }
}
