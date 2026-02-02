<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostComment;
use Illuminate\Http\Request;

class PostCommentController extends Controller
{
    public function edit(PostComment $comment)
    {
        $this->authorize('update', $comment);

        return view('admin.comments.post.edit', compact('comment'));
    }

    public function update(Request $request, PostComment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'comment' => 'required|string',
        ]);

        $comment->update([
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Komentar diperbarui');
    }

    public function destroy(PostComment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Komentar dihapus');
    }
}
