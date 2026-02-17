<div class="comment-list {{ $comment->parent_id ? 'left-padding' : '' }}">

    <div class="single-comment justify-content-between d-flex">

        <div class="user justify-content-between d-flex">

            <div class="thumb">
                @if ($comment->user)
                    <img src="{{ $comment->user->avatar
                        ? asset('storage/' . $comment->user->avatar)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) }}"
                        width="50" height="50">
                @endif
            </div>

            <div class="desc">

                <h5>
                    {{ $comment->user->name }}
                </h5>

                <p class="date">
                    {{ $comment->created_at->diffForHumans() }}
                </p>

                <p class="comment">
                    {{ $comment->comment }}
                </p>

            </div>

        </div>

        @auth
            <div class="reply-btn">

                <a href="javascript:void(0)" onclick="toggleReply({{ $comment->id }})" class="btn-reply text-uppercase">

                    Reply

                </a>

            </div>
        @endauth

    </div>


    {{-- Reply Form --}}
    @auth
        <div id="reply-{{ $comment->id }}" class="d-none mt-2">

            <form action="{{ route('comments.store') }}" method="POST">

                @csrf

                <input type="hidden" name="article_id" value="{{ $comment->article_id }}">

                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                <textarea name="comment" class="form-control mb-2" rows="2" placeholder="Write reply..." required></textarea>

                <button class="btn btn-sm btn-primary">
                    Reply
                </button>

            </form>

        </div>
    @endauth


    {{-- Recursion --}}
    @if ($comment->replies->count())

        @foreach ($comment->replies as $reply)
            @include('articles._comment', [
                'comment' => $reply,
            ])
        @endforeach

    @endif

</div>
<script>
    function toggleReply(id) {
        document
            .getElementById('reply-' + id)
            .classList
            .toggle('d-none');
    }
</script>
