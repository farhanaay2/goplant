<h3 class="mb-2">Komentar</h3>

@forelse ($forum->comments as $comment)
    <div class="comment-item">
        <strong>{{ $comment->user->name }}</strong>:
        <span>{{ $comment->isi }}</span>

        @if(auth()->id() === $comment->user_id)
            <div class="comment-actions">
                <a href="{{ route('admin.forums.comments.edit', $comment->id) }}" class="btn-edit">✏️</a>

				<form action="{{ route('admin.forums.comments.destroy', $comment->id) }}"
					  method="POST">

                    @csrf
                    @method('DELETE')
                    <button class="btn-delete">🗑️</button>
                </form>
            </div>
        @endif
    </div>
@empty
    <p><em>Belum ada komentar.</em></p>
@endforelse
