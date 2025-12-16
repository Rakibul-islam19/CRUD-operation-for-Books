<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div style="max-width:700px;margin:2rem auto;font-family:Arial,Helvetica,sans-serif;">
        <h1>Add Book</h1>
        @if ($errors->any())
            <div style="color:#721c24;background:#f8d7da;padding:1rem;border-radius:4px;margin-bottom:1rem;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            <div style="margin-bottom:0.75rem;">
                <label for="title">Title</label><br>
                <input id="title" name="title" value="{{ old('title') }}" required style="width:100%;padding:0.5rem;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label for="author">Author</label><br>
                <input id="author" name="author" value="{{ old('author') }}" required style="width:100%;padding:0.5rem;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label for="published_date">Published Date</label><br>
                <input id="published_date" name="published_date" type="date" value="{{ old('published_date') }}" required style="width:100%;padding:0.5rem;" />
            </div>
            <div style="margin-bottom:0.75rem;">
                <label for="genre">Genre</label><br>
                <input id="genre" name="genre" value="{{ old('genre') }}" required style="width:100%;padding:0.5rem;" />
            </div>
            <div style="margin-top:1rem;">
                <button type="submit" style="padding:0.5rem 1rem;">Add Book</button>
                <a href="{{ route('books.index') }}" style="margin-left:1rem;">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
