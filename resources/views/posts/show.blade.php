<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }} — Laravel Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .post-image { width: 60%; height: 250px; object-fit: cover; border-radius: 10px; display: block; margin: 0 auto; }
        .post-body { font-size: 16px; line-height: 1.8; color: #444; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark px-4 mb-4" style="background-color: #1e3a5f;">
    <a class="navbar-brand fw-bold" href="/">Laravel Blog</a>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm p-4">

                <div class="text-center mb-2">
                    <span class="badge {{ $post->status === 'published' ? 'bg-success' : 'bg-secondary' }}"
                        style="font-size:14px; padding:8px 40%;">
                        {{ ucfirst($post->status) }}
                    </span>
                </div>

                <h1 class="fw-bold mb-1" style="font-size:26px">{{ $post->title }}</h1>

                <p class="text-muted small mb-3">Posted on {{ $post->created_at->format('F d, Y') }}</p>

                <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('images/default' . (($post->id % 5) + 1) . '.jpg') }}"
                    class="post-image mb-4">

                <div class="post-body">
                    {!! nl2br(e($post->content)) !!}
                </div>

                <div class="text-center mt-3">
                    <a href="/" class="btn text-white" style="background-color: #1e3a5f;">← Back to Blog</a>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>