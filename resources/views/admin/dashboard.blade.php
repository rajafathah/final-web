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
            background-color: #09090b;
            color: #d8b4fe;
        }
        
        h1, h2, h3, h4, h5, h6, .fw-bold, .navbar-brand {
            color: #f3e8ff !important;
        }

        .text-muted {
            color: #a78bfa !important;
        }

        .admin-navbar {
            background-color: #18181b;
            border-bottom: 1px solid #27272a;
            box-shadow: none;
        }

        .card-stats {
            border: 1px solid #27272a;
            border-radius: 12px;
            background-color: #18181b !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.1), 0 4px 6px -4px rgba(168, 85, 247, 0.1);
        }

        /* Container Section */
        .bg-white {
            background-color: #18181b !important;
            border: 1px solid #27272a !important;
        }

        /* Form styling */
        .form-select, .form-control {
            background-color: #09090b !important;
            border: 2px solid #581c87 !important;
            color: #f3e8ff !important;
            border-radius: 8px;
        }

        .form-select:focus, .form-control:focus {
            border-color: #d946ef !important;
            box-shadow: 0 0 0 0.25rem rgba(217, 70, 239, 0.25) !important;
        }

        .form-select option {
            background-color: #09090b;
            color: #f3e8ff;
        }

        /* Table styling */
        .table {
            color: #d8b4fe !important;
            background-color: #18181b !important;
            border-color: #27272a !important;
        }

        .table th, .table td {
            background-color: #18181b !important;
            border-color: #27272a !important;
        }

        .table-light {
            background-color: #27272a !important;
            color: #f3e8ff !important;
        }

        .table-light th {
            background-color: #27272a !important;
            color: #f3e8ff !important;
            border-color: #27272a !important;
        }

        .table-hover tbody tr:hover td {
            background-color: #2e1065 !important;
            color: #ffffff !important;
        }

        /* Tabs styling */
        .nav-pills .nav-link {
            color: #a78bfa !important;
            background-color: #09090b !important;
            border: 1px solid #27272a !important;
            margin-right: 8px;
        }

        .nav-pills .nav-link.active {
            background-color: #581c87 !important;
            color: #f3e8ff !important;
            border-color: #581c87 !important;
        }

        .nav-pills .nav-link:hover:not(.active) {
            background-color: #1e1b4b !important;
            color: #f3e8ff !important;
        }

        /* Modals styling */
        .modal-content {
            background-color: #18181b !important;
            color: #d8b4fe !important;
            border: 1px solid #27272a !important;
        }

        .modal-header, .modal-footer {
            border-color: #27272a !important;
        }

        .modal-header .btn-close {
            filter: invert(1) grayscale(1) brightness(2);
        }

        /* Pagination styling */
        .pagination .page-link {
            background-color: #09090b !important;
            border-color: #27272a !important;
            color: #a78bfa !important;
        }

        .pagination .page-item.active .page-link {
            background-color: #581c87 !important;
            border-color: #581c87 !important;
            color: #f3e8ff !important;
        }

        .pagination .page-link:hover {
            background-color: #1e1b4b !important;
            color: #f3e8ff !important;
        }

        .pagination svg {
            width: 1em;
            height: 1em;
            vertical-align: middle;
            fill: currentColor;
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
            <div class="col-md-3">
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
            <div class="col-md-3">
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
            <div class="col-md-3">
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
            <div class="col-md-3">
                <div class="card card-stats bg-white p-4 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase small fw-bold">Total Visits</span>
                        <h2 class="fw-bold mb-0 mt-1">{{ $stats['total_visits'] }}</h2>
                    </div>
                    <div class="bg-warning-subtle text-warning p-3 rounded-3">
                        <i class="bi bi-eye-fill fs-3"></i>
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
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold px-4 py-2" id="visitors-tab" data-bs-toggle="pill" data-bs-target="#visitors-sec" type="button" role="tab">
                        <i class="bi bi-eye me-2"></i>Visitor Logs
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

                <!-- Visitor Logs Section -->
                <div class="tab-pane fade" id="visitors-sec" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold m-0">Visitor Tracking Logs</h5>
                        <form action="{{ route('admin.visitor-logs.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua log kunjungan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm fw-bold px-3 py-2">
                                <i class="bi bi-trash3-fill me-1"></i>Clear Visitor Logs
                            </button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>User</th>
                                    <th>IP Address</th>
                                    <th>Page Visited</th>
                                    <th>Method</th>
                                    <th>Browser / User Agent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($visitorLogs as $log)
                                    <tr>
                                        <td>
                                            <span class="text-dark fw-semibold">
                                                {{ $log->created_at->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($log->user)
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 14px; font-weight: bold;">
                                                        {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $log->user->name }}</div>
                                                        <small class="text-muted">{{ $log->user->email }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 14px; font-weight: bold;">
                                                        G
                                                    </div>
                                                    <div>
                                                        <span class="badge bg-secondary">Guest (Tamu)</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <code>{{ $log->ip_address }}</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">/{{ $log->path ?: '' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $log->method }}</span>
                                        </td>
                                        <td class="text-truncate" style="max-width: 250px;" title="{{ $log->user_agent }}">
                                            <small class="text-muted">{{ $log->user_agent }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No visitor logs recorded.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $visitorLogs->appends(request()->except('visitors_page'))->links('pagination::bootstrap-5') }}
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
                    <button type="button" class="btn-secondary btn" data-bs-dismiss="modal">Close</button>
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

    <!-- Tab Persistence Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            let activeTabId = null;

            if (urlParams.has('articles_page')) {
                activeTabId = 'articles-tab';
            } else if (urlParams.has('visitors_page')) {
                activeTabId = 'visitors-tab';
            } else if (urlParams.has('ports_page')) {
                activeTabId = 'ports-tab';
            } else {
                activeTabId = localStorage.getItem('admin_active_tab');
            }

            if (activeTabId) {
                const tabEl = document.getElementById(activeTabId);
                if (tabEl) {
                    const tab = new bootstrap.Tab(tabEl);
                    tab.show();
                }
            }

            const tabButtons = document.querySelectorAll('#crudTab button');
            tabButtons.forEach(btn => {
                btn.addEventListener('shown.bs.tab', function(e) {
                    localStorage.setItem('admin_active_tab', e.target.id);
                });
            });
        });
    </script>
</body>
</html>
