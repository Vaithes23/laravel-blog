<!DOCTYPE html>
<html>
<head>
<title>Laravel Blog</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { background: #f5f7fa; }
.blog-card img { height: 200px; object-fit: cover; }
.blog-title { font-weight: 600; }
.navbar-brand { font-size: 22px; font-weight: 700; }
svg { display: inline; width: auto; height: auto; max-width: 20px; max-height: 20px; }
</style>
</head>
<body>

<nav class="navbar navbar-dark px-4 mb-4" style="background-color: #1e3a5f;">
    <a class="navbar-brand" href="/">Laravel Blog</a>
    <div class="d-flex gap-2 align-items-center">
        @auth
            <button class="btn btn-sm px-3 text-white fw-bold"
                style="background-color: #f97316; border:none;"
                onclick="document.getElementById('postBox').style.display='block'; window.scrollTo({top:0,behavior:'smooth'})">
                + New Post
            </button>
            <span class="text-white small">{{ auth()->user()->name }}</span>
            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        @endauth
        @guest
            <a href="/login" class="btn btn-outline-light btn-sm">Login</a>
        @endguest
    </div>
</nav>

<div class="container">

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false,
            toast: false,
            position: 'center'
        });
    });
</script>
@endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Single form for both Create and Edit --}}
    <div id="postBox" style="display:none; max-width:650px; margin:0 auto;" class="card p-4 mb-5 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold" id="formHeading">Create New Post</h5>
            <button type="button" class="btn-close" onclick="resetForm()"></button>
        </div>

        <form id="postForm" action="/store" method="POST" enctype="multipart/form-data">
            @csrf
            <span id="methodField"></span>

            <div class="mb-3">
                <label class="form-label fw-bold">Post Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="formTitle" class="form-control"
                    placeholder="Enter post title" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                <textarea name="content" id="formContent" class="form-control"
                    placeholder="Write your blog..." rows="5" required>{{ old('content') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Image <span class="text-muted fw-normal small">(optional)</span></label>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*"
                    onchange="previewImage(this)">
                <div id="imagePreview" class="mt-2"></div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                <select name="status" id="formStatus" class="form-select">
                    <option value="draft">Draft</option>
                    <option value="published" selected>Published</option>
                </select>
            </div>

            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">Cancel</button>
                <button type="submit" class="btn btn-success" id="submitBtn">Submit</button>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">All Posts
        <span class="badge bg-secondary ms-1" style="font-size:14px; padding:5px 9px;">
            {{ $posts->total() }}
        </span>
    </h5>
    @auth
    <div class="d-flex gap-2">
        <span class="badge bg-success" style="font-size:13px; padding:6px 10px;">
            Published: {{ $publishedCount }}
        </span>
        <span class="badge bg-secondary" style="font-size:13px; padding:6px 10px;">
            Draft: {{ $draftCount }}
        </span>
    </div>
    @endauth
</div>

    <div class="row">
        @forelse($posts as $post)
        <div class="col-md-4 mb-4">
            <div class="card blog-card shadow-sm h-100">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top">
                @else
                    <img src="{{ asset('images/default' . (($post->id % 5) + 1) . '.jpg') }}" class="card-img-top">
                @endif

                <div class="card-body d-flex flex-column">
                    <div class="mb-1">
                        @if($post->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </div>

                    <h5 class="blog-title mt-1">{{ $post->title }}</h5>

                    <p class="text-muted small flex-grow-1">
                        {{ \Illuminate\Support\Str::limit($post->content, 120) }}
                    </p>

                    <p class="text-muted small mb-2">
                        {{ $post->created_at->format('M d, Y') }}
                    </p>

                    <div class="d-flex gap-2">
                        <a href="/posts/{{ $post->id }}" class="btn btn-sm text-white"
                            style="background-color: #1e3a5f;">Read More</a>

                        @auth
                        <button class="btn btn-warning btn-sm"
                            onclick="editPost(
                                {{ $post->id }},
                                {{ Js::from($post->title) }},
                                {{ Js::from($post->content) }},
                                {{ Js::from($post->status) }},
                                {{ Js::from($post->image) }}
                            )">Edit</button>

                        <form id="delete-form-{{ $post->id }}" action="/delete/{{ $post->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="confirmDelete({{ $post->id }})">Delete</button>
                        </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">No posts yet. Click <strong>+ New Post</strong> to create one!</p>
        </div>
        @endforelse
    </div>

    <div class="mt-2 mb-5">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

function editPost(id, title, content, status, image) {
    document.getElementById('formHeading').textContent = 'Edit Post';
    document.getElementById('formTitle').value = title;
    document.getElementById('formContent').value = content;
    document.getElementById('formStatus').value = status;
    document.getElementById('postForm').action = '/update/' + id;
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('submitBtn').textContent = 'Update';

    const preview = document.getElementById('imagePreview');
    if (image) {
        preview.innerHTML = '<img src="/storage/' + image + '" style="width:200px; height:120px; object-fit:cover; border-radius:8px;">';
    } else {
        preview.innerHTML = '<img src="/images/default' + (id % 5 + 1) + '.jpg" style="width:200px; height:120px; object-fit:cover; border-radius:8px;">';
    }

    document.getElementById('postBox').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('formHeading').textContent = 'Create New Post';
    document.getElementById('postForm').reset();
    document.getElementById('postForm').action = '/store';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('submitBtn').textContent = 'Submit';
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('postBox').style.display = 'none';
}

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="width:200px; height:120px; object-fit:cover; border-radius:8px;">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This post will be permanently deleted!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

@if($errors->any())
    document.getElementById('postBox').style.display = 'block';
@endif

</script>
</body>
</html>