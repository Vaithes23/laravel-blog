<!DOCTYPE html>
<html>
<head>
<title>Laravel Blog</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body {
    background: #f5f7fa;
}

.blog-card img {
    height: 200px;
    object-fit: cover;
}

.blog-title {
    font-weight: 600;
}

.navbar-brand {
    font-size: 22px;
    font-weight: 700;
}

svg {
    display: inline;
    width: auto;
    height: auto;
    max-width: 20px;
    max-height: 20px;
}

.preview-img{
    width:200px;
    height:120px;
    object-fit:cover;
    border-radius:8px;
}

</style>

</head>
<body>


{{-- NAVBAR --}}

<nav class="navbar navbar-dark px-4 mb-4"
    style="background-color:#1e3a5f;">

    <a class="navbar-brand" href="/">
        Laravel Blog
    </a>

    <div class="d-flex gap-2 align-items-center">

        @auth

        <button
            class="btn btn-sm px-3 text-white fw-bold"
            style="background-color:#f97316;border:none;"
            onclick="showForm()"
        >
            + New Post
        </button>


        <span class="text-white small">

            {{ auth()->user()->name }}

        </span>


        <form action="/logout" method="POST">

            @csrf

            <button class="btn btn-outline-light btn-sm">

                Logout

            </button>

        </form>

        @else

        <a href="/login" class="btn btn-outline-light btn-sm">

            Login

        </a>

        @endauth

    </div>

</nav>



<div class="container">


{{-- FORM --}}

@auth

<div
    id="postBox"
    style="display:none; max-width:650px; margin:0 auto;"
    class="card p-4 mb-5 shadow-sm"
>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h5
            class="mb-0 fw-bold"
            id="formHeading"
        >
            Create New Post
        </h5>

        <button
            type="button"
            class="btn-close"
            onclick="hideForm()"
        ></button>

    </div>



    <form id="postForm" enctype="multipart/form-data">

        @csrf

        <input type="hidden" id="post_id">



        {{-- TITLE --}}

        <div class="mb-3">

            <label class="form-label fw-bold">

                Post Title

                <span class="text-danger">*</span>

            </label>

            <input
                type="text"
                name="title"
                id="title"
                class="form-control"
                placeholder="Enter post title"
                required
            >

        </div>



        {{-- CONTENT --}}

        <div class="mb-3">

            <label class="form-label fw-bold">

                Content

                <span class="text-danger">*</span>

            </label>

            <textarea
                name="content"
                id="content"
                class="form-control"
                placeholder="Write your blog..."
                rows="5"
                required
            ></textarea>

        </div>



        {{-- IMAGE --}}

        <div class="mb-3">

            <label class="form-label fw-bold">

                Image

                <span class="text-muted fw-normal small">
                    (optional)
                </span>

            </label>

            <input
                type="file"
                name="image"
                id="image"
                class="form-control"
                accept="image/*"
                onchange="previewImage(event)"
            >

            <div id="preview" class="mt-2"></div>

        </div>



        {{-- STATUS --}}

        <div class="mb-3">

            <label class="form-label fw-bold">

                Status

                <span class="text-danger">*</span>

            </label>

            <select
                name="status"
                id="status"
                class="form-select"
            >

                <option value="draft">
                    Draft
                </option>

                <option value="published">
                    Published
                </option>

            </select>

        </div>



        {{-- BUTTONS --}}

        <div class="d-flex justify-content-between">

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="hideForm()"
            >
                Cancel
            </button>


            <button
                type="submit"
                class="btn btn-success"
                id="saveBtn"
            >
                Submit
            </button>

        </div>

    </form>

</div>

@endauth



{{-- POSTS HEADING --}}

<div class="d-flex justify-content-between align-items-center mb-3">

    <h5 class="fw-bold mb-0 d-flex align-items-center">

        All Posts

        <span
            class="badge bg-secondary ms-1"
            style="font-size:14px; padding:5px 9px;"
        >
            {{ $posts->total() }}
        </span>

    </h5>


    @auth

    <div class="d-flex gap-2 align-items-center">

        <span
            class="badge bg-success"
            style="font-size:13px; padding:6px 10px;"
        >
            Published: {{ $publishedCount }}
        </span>


        <span
            class="badge bg-secondary"
            style="font-size:13px; padding:6px 10px;"
        >
            Draft: {{ $draftCount }}
        </span>

    </div>

    @endauth

</div>



{{-- POSTS --}}

<div class="row">

    @forelse($posts as $post)

    <div class="col-md-4 mb-4">

        <div class="card blog-card shadow-sm h-100">

            @if($post->image)

                <img
                    src="{{ asset('storage/'.$post->image) }}"
                    class="card-img-top"
                >

            @else

                <img
                    src="{{ asset('images/default' . (($post->id % 5) + 1) . '.jpg') }}"
                    class="card-img-top"
                >

            @endif



            <div class="card-body d-flex flex-column">

                <div class="mb-1">

                    @if($post->status === 'published')

                        <span class="badge bg-success">
                            Published
                        </span>

                    @else

                        <span class="badge bg-secondary">
                            Draft
                        </span>

                    @endif

                </div>



                <h5 class="blog-title mt-1">

                    {{ $post->title }}

                </h5>



                <p class="text-muted small flex-grow-1">

                    {{ \Illuminate\Support\Str::limit($post->content,120) }}

                </p>



                <p class="text-muted small mb-2">

                    {{ $post->created_at->format('M d, Y') }}

                </p>



                <div class="d-flex gap-2">

                    <a
                        href="/posts/{{ $post->id }}"
                        class="btn btn-sm text-white"
                        style="background-color:#1e3a5f;"
                    >
                        Read More
                    </a>



                    @auth

                    <button
                        class="btn btn-warning btn-sm"
                        onclick='editPost(@json($post))'
                    >
                        Edit
                    </button>



                    <button
                        class="btn btn-danger btn-sm"
                        onclick="deletePost({{ $post->id }})"
                    >
                        Delete
                    </button>

                    @endauth

                </div>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12 text-center py-5">

        <p class="text-muted">

            No posts yet.

            <strong>+ New Post</strong>

            to create one!

        </p>

    </div>

    @endforelse

</div>



{{-- PAGINATION --}}

<div class="mt-2 mb-5">

    {{ $posts->links('pagination::bootstrap-5') }}

</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>


function showForm(){

    document.getElementById('postBox').style.display = 'block';

    window.scrollTo({
        top:0,
        behavior:'smooth'
    });
}



function hideForm(){

    document.getElementById('formHeading').textContent =
    'Create New Post';

    document.getElementById('postForm').reset();

    document.getElementById('post_id').value = '';

    document.getElementById('preview').innerHTML = '';

    document.getElementById('saveBtn').textContent =
    'Submit';

    document.getElementById('postBox').style.display =
    'none';
}



function previewImage(event){

    let file = event.target.files[0];

    if(file){

        let url = URL.createObjectURL(file);

        document.getElementById('preview').innerHTML = `
            <img src="${url}" class="preview-img">
        `;
    }
}



function editPost(post){

    showForm();

    document.getElementById('formHeading').textContent =
    'Edit Post';

    document.getElementById('post_id').value =
    post.id;

    document.getElementById('title').value =
    post.title;

    document.getElementById('content').value =
    post.content;

    document.getElementById('status').value =
    post.status;

    document.getElementById('saveBtn').textContent =
    'Update';


   if(post.image){

    document.getElementById('preview').innerHTML = `
        <img
            src="/storage/${post.image}"
            class="preview-img"
            
        >
    `;

}else{

    document.getElementById('preview').innerHTML = `
        <img
            src="/images/default${(post.id % 5) + 1}.jpg"
            class="preview-img"
        >
    `;
}
}

async function sendRequest(url, options){

    try{

        let response = await fetch(url, options);

        // alert(url);

        console.log(response)

        let data = await response.json();
        console.log(data)

        Swal.fire({
            icon:'success',
            title:'Success!',
            text:data.message,
            timer:2000,
            showConfirmButton:false
        });

        setTimeout(() => {

             location.reload();

        },1000);

    }catch(error){

        Swal.fire(
            'Error',
            'Something went wrong',
            'error'
        );
    }
}

const postForm = document.getElementById('postForm');

if (postForm) {
    postForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        let btn = document.getElementById('saveBtn');

        // your remaining submit logic...

        btn.disabled = true;

    btn.textContent = 'Saving...';


    let id =
    document.getElementById('post_id').value;

    let formData = new FormData(this);


    let url = id
        ? `/update/${id}`
        : '/store';


    if(id){

        formData.append('_method','PUT');
    }

    // let formData = new FormData(this);

for(let pair of formData.entries()){

    console.log(pair[0], pair[1]);
}

// debugger;

            console.log(formData);

    await sendRequest(url,{
   
        method:'POST',

        body:formData

    //    console.log(response); 
    });

    btn.disabled = false;

    btn.textContent = 'Submit';

    });
}




async function deletePost(id){

    Swal.fire({

        title:'Are you sure?',

        text:'This post will be permanently deleted!',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#ef4444',

        cancelButtonColor:'#6b7280',

        confirmButtonText:'Yes, delete it!'

    }).then(async(result) => {

        if(result.isConfirmed){

            await sendRequest(`/delete/${id}`,{

                    method:'DELETE',
                 headers: {
            'X-CSRF-TOKEN':
                document.querySelector('meta[name="csrf-token"]').content
        }
            });
        }

    });

}

</script>

</body>
</html>