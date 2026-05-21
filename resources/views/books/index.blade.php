<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>គ្រប់គ្រងបណ្ណាល័យ</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font (Kantumruy Pro) -->
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #4e73df; color: white; }
        .btn-create { border-radius: 10px; padding: 10px 20px; transition: 0.3s; }
        .btn-create:hover { transform: translateY(-2px); box-shadow: 0 5px 10px rgba(78,115,223,0.3); }
        .action-btns .btn { border-radius: 8px; margin: 0 2px; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold text-primary"><i class="fas fa-book-open me-2"></i>បញ្ជីសៀវភៅក្នុងបណ្ណាល័យ</h4>
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-create">
                    <i class="fas fa-plus-circle me-1"></i> បន្ថែមសៀវភៅថ្មី
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <!-- បន្ថែម ID នៅទីនេះ -->
                                <th class="text-center">ID</th>
                                <th>ចំណងជើង</th>
                                <th>អ្នកនិពន្ធ</th>
                                <th>ប្រភេទ</th>
                                <th>តម្លៃ</th>
                                <th class="text-center">សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                            <tr>
                                <!-- បង្ហាញលេខ ID -->
                                <td class="text-center text-muted fw-bold">#{{ $book->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $book->title }}</div>
                                    <small class="text-muted"><i class="fas fa-print me-1"></i> {{ $book->bookDetail->publisher ?? 'N/A' }}</small>
                                </td>
                                <td><span class="badge bg-light text-primary border"><i class="fas fa-user-nib me-1"></i> {{ $book->author->name ?? 'N/A' }}</span></td>
                                <td><span class="badge bg-soft-success text-success border border-success" style="background-color: #e8f5e9;">{{ $book->category->name ?? 'N/A' }}</span></td>
                                <td class="text-danger fw-bold">${{ number_format($book->price, 2) }}</td>
                                <td class="text-center action-btns">
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-warning btn-sm" title="កែប្រែ">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('តើអ្នកពិតជាចង់លុបមែនទេ?')" title="លុប">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>