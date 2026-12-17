<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;

class AdminBlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('user')
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        $pendingCount = $posts->where('status', 'pending')->count();

        return view('admin.blogs.index', compact('posts', 'pendingCount'));
    }

    public function approve(BlogPost $blog)
    {
        $blog->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Blog yazısı onaylandı ve yayınlandı.');
    }

    public function reject(BlogPost $blog)
    {
        $blog->update([
            'status' => 'rejected',
            'approved_at' => null,
        ]);

        return back()->with('success', 'Blog yazısı reddedildi.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();

        return back()->with('success', 'Blog yazısı silindi.');
    }
}
