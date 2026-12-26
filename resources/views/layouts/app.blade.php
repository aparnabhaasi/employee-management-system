<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <aside class="sidebar offcanvas-lg offcanvas-start flex-shrink-0" id="sidebar" tabindex="-1">
            <div class="sidebar-inner d-flex flex-column flex-grow-1">
                <div class="brand">
                    <i class="bi bi-people-fill"></i>
                    <span>Employee Portal</span>
                    <button type="button" class="btn-close btn-close-white ms-auto d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close menu"></button>
                </div>

                <nav class="side-nav flex-grow-1">
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin-employee.index') }}" class="{{ request()->routeIs('admin-employee.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i> Employees
                    </a>
                    <a href="{{ route('admin-department.index') }}" class="{{ request()->routeIs('admin-department.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i> Departments
                    </a>
                </nav>

                <div class="side-user">
                    <span class="avatar">{{ mb_strtoupper(mb_substr(auth('admin')->user()->name, 0, 1)) }}</span>
                    <div class="flex-grow-1 text-truncate">{{ auth('admin')->user()->name }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light" title="Log out" aria-label="Log out"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-grow-1 p-3 p-lg-4 min-w-0">
            <div class="d-flex align-items-center gap-3 mb-4">
                <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="h4 mb-0">@yield('title')</h1>
            </div>

            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // one modal is shared by add and edit
        function setupModal(baseUrl, label) {
            const modal = document.getElementById('formModal');
            const form = modal.querySelector('form');

            function fill(data, id) {
                form.reset();
                form.action = id ? baseUrl + '/' + id : baseUrl;
                form.querySelector('[name=_method]').value = id ? 'PUT' : 'POST';
                form.querySelector('[name=record_id]').value = id || '';
                modal.querySelector('.modal-title').textContent = (id ? 'Edit ' : 'Add ') + label;

                form.querySelectorAll('input:not([type=hidden]):not([type=file]), select, textarea')
                    .forEach(el => el.value = data[el.name] ?? '');
            }

            modal.addEventListener('show.bs.modal', e => {
                const btn = e.relatedTarget;
                if (btn) {
                    modal.querySelector('.form-error')?.remove();
                    fill(JSON.parse(btn.dataset.record || '{}'), btn.dataset.id);
                }
            });

             
            const old = @json(old());
            if (@json($errors -> any()) && 'record_id' in old) {
                fill(old, old.record_id);
                new bootstrap.Modal(modal).show();
            }
        }
    </script>
    @stack('scripts')
</body>

</html>