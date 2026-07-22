<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - RiskIntel Supply Chain Platform</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }
        .admin-navbar {
            background-color: #0f172a;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .card-stats {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease;
        }
        .card-stats:hover {
            transform: translateY(-2px);
        }
        /* Pagination Styling Fix */
        .pagination svg {
            width: 1em;
            height: 1em;
            vertical-align: middle;
        }
        nav[aria-label="Pagination Navigation"] svg {
            width: 1.25rem;
            height: 1.25rem;
        }
    </style>
</head>
<body>

    <!-- Admin Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark admin-navbar py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="{{ route('dashboard') }}">
                <i class="bi bi-shield-fill-check me-2"></i>RiskIntel Admin Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3 text-light opacity-75 small">
                        <i class="bi bi-person-circle me-1"></i>Logged in as: <strong>{{ Auth::user()->name }}</strong>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3" style="box-shadow: none;"><i class="bi bi-box-arrow-left me-1"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 10px;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Stats Overview Row -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-stats bg-white p-4 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase small fw-bold">Total Users</span>
                        <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_users'] }}</h2>
                    </div>
                    <div class="bg-primary-subtle text-primary p-3 rounded-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats bg-white p-4 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase small fw-bold">Active Ports</span>
                        <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_ports'] }}</h2>
                    </div>
                    <div class="bg-success-subtle text-success p-3 rounded-3">
                        <i class="bi bi-anchor fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats bg-white p-4 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase small fw-bold">Analysis Articles</span>
                        <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_articles'] }}</h2>
                    </div>
                    <div class="bg-info-subtle text-info p-3 rounded-3">
                        <i class="bi bi-file-text-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CRUD Section Tabs -->
        <div class="bg-white p-4 rounded-4 shadow-sm">
            <ul class="nav nav-pills mb-4" id="crudTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold px-4 py-2" id="ports-tab" data-bs-toggle="pill" data-bs-target="#ports-sec" type="button" role="tab">
                        <i class="bi bi-anchor me-2"></i>Manage Ports
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4 py-2" id="articles-tab" data-bs-toggle="pill" data-bs-target="#articles-sec" type="button" role="tab">
                        <i class="bi bi-file-text me-2"></i>Manage Articles
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="crudTabContent">
                <!-- Manage Ports Section -->
                <div class="tab-pane fade show active" id="ports-sec" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0">Dataset Pelabuhan Global</h5>
                        <button class="btn btn-primary btn-sm fw-bold px-3 py-2" data-bs-toggle="modal" data-bs-target="#addPortModal">
                            <i class="bi bi-plus-lg me-1"></i>Add New Port
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Port Name</th>
                                    <th>Country</th>
                                    <th>WPI ID</th>
                                    <th>Coordinates</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ports as $port)
                                    <tr>
                                        <td>{{ $port->id }}</td>
                                        <td class="fw-bold">{{ $port->name }}</td>
                                        <td>{{ $port->country ? $port->country->name : 'N/A' }}</td>
                                        <td><span class="badge bg-secondary">{{ $port->world_port_index_id }}</span></td>
                                        <td><small class="text-muted">{{ $port->latitude }}, {{ $port->longitude }}</small></td>
                                        <td class="text-end">
                                            <button class="btn btn-outline-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editPortModal{{ $port->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="{{ route('admin.ports.destroy', $port->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Port Modal -->
                                    <div class="modal fade" id="editPortModal{{ $port->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.ports.update', $port->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Port Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Port Name</label>
                                                        <input type="text" class="form-control" name="name" value="{{ $port->name }}" required>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col">
                                                            <label class="form-label small fw-bold">Latitude</label>
                                                            <input type="number" step="any" class="form-control" name="latitude" value="{{ $port->latitude }}" required>
                                                        </div>
                                                        <div class="col">
                                                            <label class="form-label small fw-bold">Longitude</label>
                                                            <input type="number" step="any" class="form-control" name="longitude" value="{{ $port->longitude }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Country</label>
                                                        <select class="form-select" name="country_id" required>
                                                            @foreach($countries as $c)
                                                                <option value="{{ $c->id }}" {{ $port->country_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">World Port Index ID</label>
                                                        <input type="text" class="form-control" name="world_port_index_id" value="{{ $port->world_port_index_id }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No ports data available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $ports->appends(request()->except('ports_page'))->links('pagination::bootstrap-5') }}
                    </div>
                </div>

                <!-- Manage Articles Section -->
                <div class="tab-pane fade" id="articles-sec" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0">Artikel Analisis Logistik</h5>
                        <button class="btn btn-primary btn-sm fw-bold px-3 py-2" data-bs-toggle="modal" data-bs-target="#addArticleModal">
                            <i class="bi bi-plus-lg me-1"></i>Write Article
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($articles as $article)
                                    <tr>
                                        <td>{{ $article->id }}</td>
                                        <td class="fw-bold text-truncate" style="max-width: 250px;">{{ $article->title }}</td>
                                        <td>{{ $article->user ? $article->user->name : 'N/A' }}</td>
                                        <td>
                                            <span class="badge {{ $article->status == 'published' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ ucfirst($article->status) }}
                                            </span>
                                        </td>
                                        <td><small class="text-muted">{{ $article->created_at }}</small></td>
                                        <td class="text-end">
                                            <button class="btn btn-outline-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editArticleModal{{ $article->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Edit Article Modal -->
                                    <div class="modal fade" id="editArticleModal{{ $article->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" class="modal-content">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Article</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Title</label>
                                                        <input type="text" class="form-control" name="title" value="{{ $article->title }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold">Content</label>
                                                        <textarea class="form-control" name="content" rows="6" required>{{ $article->content }}</textarea>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col">
                                                            <label class="form-label small fw-bold">Author</label>
                                                            <select class="form-select" name="user_id" required>
                                                                @foreach($users as $u)
                                                                    <option value="{{ $u->id }}" {{ $article->user_id == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col">
                                                            <label class="form-label small fw-bold">Status</label>
                                                            <select class="form-select" name="status" required>
                                                                <option value="draft" {{ $article->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                                                <option value="published" {{ $article->status == 'published' ? 'selected' : '' }}>Published</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No articles data available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $articles->appends(request()->except('articles_page'))->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Port Modal -->
    <div class="modal fade" id="addPortModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.ports.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New Port</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Port Name</label>
                        <input type="text" class="form-control" name="name" placeholder="e.g. Port of Jakarta" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label small fw-bold">Latitude</label>
                            <input type="number" step="any" class="form-control" name="latitude" placeholder="-6.1" required>
                        </div>
                        <div class="col">
                            <label class="form-label small fw-bold">Longitude</label>
                            <input type="number" step="any" class="form-control" name="longitude" placeholder="106.8" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Country</label>
                        <select class="form-select" name="country_id" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">World Port Index ID</label>
                        <input type="text" class="form-control" name="world_port_index_id" placeholder="e.g. 50320" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Port</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Article Modal -->
    <div class="modal fade" id="addArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.articles.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Write New Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Title</label>
                        <input type="text" class="form-control" name="title" placeholder="Enter article title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Content</label>
                        <textarea class="form-control" name="content" rows="6" placeholder="Write supply chain analysis content..." required></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label small fw-bold">Author</label>
                            <select class="form-select" name="user_id" required>
                                <option value="">Select Author</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label small fw-bold">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Article</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
