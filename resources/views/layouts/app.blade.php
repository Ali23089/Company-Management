<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Company Management')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --sidebar-bg: #1a1d23;
            --sidebar-hover: #2c3040;
            --sidebar-active: #3b82f6;
            --sidebar-text: #9ca3af;
            --sidebar-text-active: #ffffff;
        }

        body {
            background-color: #f3f4f6;
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────────────────── */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .25s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand .brand-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .4px;
        }

        .sidebar-brand .brand-subtitle {
            font-size: .7rem;
            color: var(--sidebar-text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
        }

        .sidebar-section-label {
            padding: .35rem 1.25rem;
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #4b5563;
            margin-top: .5rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 1.25rem;
            color: var(--sidebar-text);
            font-size: .875rem;
            font-weight: 500;
            border-radius: 0;
            transition: background .15s, color .15s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }

        .sidebar-nav .nav-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .nav-link:hover {
            background-color: var(--sidebar-hover);
            color: #e5e7eb;
        }

        .sidebar-nav .nav-link.active {
            background-color: rgba(59,130,246,.15);
            color: var(--sidebar-text-active);
            border-left-color: var(--sidebar-active);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active i {
            color: var(--sidebar-active);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.07);
            font-size: .72rem;
            color: #4b5563;
        }

        /* ── Main content ─────────────────────────────────────── */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: .75rem 1.5rem;
            display: none; /* shown only on mobile */
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar .brand-title {
            font-weight: 700;
            font-size: .95rem;
            color: #1a1d23;
        }

        .page-wrapper {
            padding: 2rem 1.75rem;
            flex: 1;
        }

        footer.page-footer {
            padding: 1rem 1.75rem;
            font-size: .78rem;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            background: #fff;
        }

        /* ── Sidebar overlay (mobile) ─────────────────────────── */
        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1039;
        }

        /* ── Shared card / table styles ──────────────────────── */
        .card {
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,.07);
            border-radius: .6rem;
        }

        .table thead th {
            background-color: #f9fafb;
            font-weight: 600;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-label {
            font-weight: 600;
            color: #9ca3af;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: .15rem;
        }

        .detail-value { font-size: .95rem; color: #111827; }
        .back-link { font-size: .875rem; }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #sidebar-overlay.show {
                display: block;
            }

            #main-content {
                margin-left: 0;
            }

            .topbar {
                display: flex;
            }

            .page-wrapper {
                padding: 1.25rem 1rem;
            }
        }
    </style>
</head>
<body>

{{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
<aside id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-building-fill text-primary fs-5"></i>
            <div>
                <div class="brand-title">CompanyMS</div>
                <div class="brand-subtitle">Management System</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main Menu</div>

        <a href="{{ route('companies.index') }}"
           class="nav-link {{ request()->is('companies*') ? 'active' : '' }}">
            <i class="bi bi-buildings"></i>
            Companies
        </a>

        <a href="{{ route('offices.index') }}"
           class="nav-link {{ request()->is('offices*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i>
            Offices
        </a>

        <a href="{{ route('departments.index') }}"
           class="nav-link {{ request()->is('departments*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i>
            Departments
        </a>

        <a href="{{ route('teams.index') }}"
           class="nav-link {{ request()->is('teams*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Teams
        </a>

        <a href="{{ route('employees.index') }}"
           class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>
            Employees
        </a>

        <a href="{{ route('designations.index') }}"
           class="nav-link {{ request()->is('designations*') ? 'active' : '' }}">
            <i class="bi bi-award"></i>
            Designations
        </a>
    </nav>

    <div class="sidebar-footer">
        &copy; {{ date('Y') }} CompanyMS
    </div>
</aside>

{{-- ── Mobile overlay ──────────────────────────────────────────────── --}}
<div id="sidebar-overlay"></div>

{{-- ── Main content ─────────────────────────────────────────────────── --}}
<div id="main-content">

    {{-- Mobile topbar --}}
    <div class="topbar">
        <span class="brand-title"><i class="bi bi-building-fill text-primary me-2"></i>CompanyMS</span>
        <button class="btn btn-sm btn-outline-secondary" id="sidebar-toggle" aria-label="Toggle sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    <div class="page-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @yield('content')
    </div>

    <footer class="page-footer">
        Company Management System &mdash; {{ date('Y') }}
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar        = document.getElementById('sidebar');
    const overlay        = document.getElementById('sidebar-overlay');
    const toggleBtn      = document.getElementById('sidebar-toggle');

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);

    // Close sidebar when a nav link is tapped on mobile
    sidebar.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) closeSidebar();
        });
    });
</script>
</body>
</html>
