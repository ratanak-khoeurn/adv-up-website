<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interactive Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { overflow-x: hidden; background: #f8f9fa; font-family: 'Inter', sans-serif; }
        #wrapper { display: flex; transition: all 0.3s ease; }
        #sidebar-wrapper { width: 250px; min-height: 100vh; background: #212529; z-index: 1000; }
        
        /* Sidebar Interaction */
        .list-group-item {
            border: none;
            padding: 15px 20px;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        .list-group-item:hover {
            background: #2c3136 !important;
            border-left: 4px solid #0d6efd;
            padding-left: 25px;
        }
        .list-group-item.active {
            background: #0d6efd !important;
            border-left: 4px solid #fff;
        }

        /* Card Hover Effects */
        .card { transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: pointer; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }

        /* Table Row Highlights */
        tbody tr { transition: background 0.2s; cursor: pointer; }
        tbody tr:hover { background-color: rgba(13, 110, 253, 0.05) !important; }

        #page-content-wrapper { width: 100%; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -250px; }
        
        /* Smooth status badge pulses */
        .badge { font-weight: 500; padding: 0.5em 0.8em; }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading text-white text-center py-4 fs-4 fw-bold border-bottom border-secondary">
                Admin Panel
            </div>
            <div class="list-group list-group-flush mt-2">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white active"><i class="fas fa-tachometer-alt me-3"></i>Dashboard</a>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white"><i class="fas fa-users me-3"></i>Users</a>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white"><i class="fas fa-list me-3"></i>Category</a>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white"><i class="fas fa-box me-3"></i>Product</a>
                <a href="#" class="list-group-item list-group-item-action bg-dark text-white"><i class="fas fa-cog me-3"></i>Settings</a>
                <a href="{{ route('login') }}" class="list-group-item list-group-item-action bg-dark text-white mt-4 border-top border-secondary text-danger"><i class="fas fa-sign-out-alt me-3"></i>Logout</a>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3">
                <button class="btn btn-primary shadow-sm" id="menu-toggle"><i class="fas fa-bars"></i></button>
                <h5 class="ms-3 mb-0 fw-bold">Dashboard Overview</h5>
            </nav>

            <div class="container-fluid p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 bg-white">
                            <div class="card-body">
                                <h6 class="text-muted small text-uppercase fw-bold">Total Users</h6>
                                <h3 class="mb-0 counter" data-target="1250">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 bg-white">
                            <div class="card-body text-success">
                                <h6 class="text-muted small text-uppercase fw-bold">Sales</h6>
                                <h3 class="mb-0">$<span class="counter" data-target="5400">0</span></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 bg-white">
                            <div class="card-body">
                                <h6 class="text-muted small text-uppercase fw-bold">Orders</h6>
                                <h3 class="mb-0 counter" data-target="320">0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 bg-white">
                            <div class="card-body text-danger">
                                <h6 class="text-muted small text-uppercase fw-bold">Pending</h6>
                                <h3 class="mb-0 counter" data-target="12">0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title fw-bold mb-0">Recent Users</h5>
                            <button class="btn btn-sm btn-outline-primary">View All</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="fw-semibold">John Doe</span></td>
                                        <td>john@example.com</td>
                                        <td><span class="badge bg-success shadow-sm">Active</span></td>
                                        <td>
                                            <button class="btn btn-sm text-primary p-1 me-2"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm text-danger p-1" onclick="deleteRow(this)"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="fw-semibold">Jane Smith</span></td>
                                        <td>jane@example.com</td>
                                        <td><span class="badge bg-warning text-dark shadow-sm">Pending</span></td>
                                        <td>
                                            <button class="btn btn-sm text-primary p-1 me-2"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm text-danger p-1" onclick="deleteRow(this)"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="fw-semibold">Sam Wilson</span></td>
                                        <td>sam@example.com</td>
                                        <td><span class="badge bg-danger shadow-sm">Blocked</span></td>
                                        <td>
                                            <button class="btn btn-sm text-primary p-1 me-2"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm text-danger p-1" onclick="deleteRow(this)"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        document.getElementById("menu-toggle").addEventListener("click", () => {
            document.getElementById("wrapper").classList.toggle("toggled");
        });

        // Delete Row Interaction
        function deleteRow(btn) {
            if(confirm("Are you sure you want to delete this user?")) {
                const row = btn.closest('tr');
                row.style.opacity = '0';
                setTimeout(() => row.remove(), 300);
            }
        }

        // Number Counting Animation
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / 50;
            const updateCounter = () => {
                const c = +counter.innerText;
                if (c < target) {
                    counter.innerText = Math.ceil(c + increment);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCounter();
        });
    </script>
</body>
</html>