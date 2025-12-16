<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Book List</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div style="max-width:900px;margin:2rem auto;font-family:Arial,Helvetica,sans-serif;">
        <h1>Books</h1>
        @if(session('success'))
            <div style="background:#d4edda;color:#155724;padding:0.75rem;border-radius:4px;margin-bottom:1rem;">{{ session('success') }}</div>
        @endif
        <a href="{{ route('books.create') }}" style="padding:0.5rem 1rem;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;">Add Book</a>
        <table style="width:100%;border-collapse:collapse;margin-top:1rem;border:1px solid #ddd;">
            <thead>
                <tr>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">ID</th>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">Title</th>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">Author</th>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">Published Date</th>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">Genre</th>
                    <th style="padding:0.5rem;border:1px solid #ddd;text-align:left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td style="padding:0.5rem;border:1px solid #eee;">{{ $book->id }}</td>
                        <td style="padding:0.5rem;border:1px solid #eee;">{{ $book->title }}</td>
                        <td style="padding:0.5rem;border:1px solid #eee;">{{ $book->author }}</td>
                        <td style="padding:0.5rem;border:1px solid #eee;">{{ $book->published_date }}</td>
                        <td style="padding:0.5rem;border:1px solid #eee;">{{ $book->genre }}</td>
                        <td style="padding:0.5rem;border:1px solid #eee;">
                            <a href="{{ route('books.edit', $book) }}">Edit</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this book?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none;border:none;color:#c00;cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No books found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
