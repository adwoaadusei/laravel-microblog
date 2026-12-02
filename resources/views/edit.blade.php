<!DOCTYPE html>
<html>
<head>
    <title>Update Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="antialiased m-10">

    <h1 class="text-3xl font-bold mb-10">Update Post</h1>

    <form action="{{ url('/posts/'.$post->id) }}" method="POST">
        @csrf

        <textarea name="content" rows="3"
            class="block border border-gray-500 w-80 mb-3">{{ $post->content }}</textarea>

        <button type="submit"
            class="p-2 rounded-md bg-indigo-500 text-white">
            Update
        </button>
    </form>

</body>
</html>