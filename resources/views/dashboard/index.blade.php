<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interactive Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --sidebar-bg: #212529;
            --accent-color: #3b71ca;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            transition: all 0.3s ease;
            background: var(--sidebar-bg);
        }

        .sidebar-heading {
            padding: 1.5rem 1rem;
            font-size: 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .list-group-item {
            border: none;
            padding: 12px 20px;
            transition: all 0.2s;
            color: #adb5bd !important;
        }

        .list-group-item:hover {
            background-color: rgba(255,255,255,0.05) !important;
            color: #fff !important;
            padding-left: 25px;
        }

        .list-group-item.active {
            background-color: var(--accent-color) !important;
            color: white !important;
        }

        /* Card Interactions */
        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        .icon-box {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* Chart Area */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        #wrapper.toggled #sidebar-wrapper {
            margin-left: -260px;
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-heading text-white fw-bold">
            <i class="fa-solid fa-gauge-high me-2"></i>Admin Panel
        </div>
        <div class="list-group list-group-flush mt-3">
            <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark active"><i class="fas fa-home me-3"></i>Dashboard</a>
            <a href="{{ route('userList') }}" class="list-group-item list-group-item-action bg-dark"><i class="fas fa-users me-3"></i>Users</a>
            <a href="#" class="list-group-item list-group-item-action bg-dark"><i class="fas fa-layer-group me-3"></i>Category</a>
            <a href="#" class="list-group-item list-group-item-action bg-dark"><i class="fas fa-box me-3"></i>Product</a>
            <a href="#" class="list-group-item list-group-item-action bg-dark"><i class="fas fa-cog me-3"></i>Settings</a>
            <a href="{{ route('login') }}" class="list-group-item list-group-item-action bg-dark mt-5 text-danger"><i class="fas fa-sign-out-alt me-3"></i>Logout</a>
        </div>
    </div>

    <div id="page-content-wrapper" class="flex-grow-1">
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary btn-sm" id="menu-toggle border-0">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 ms-3 fw-semibold">Overview</h4>
            </div>
        </nav>

        <div class="container-fluid p-4">
                        <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card border-0 shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Total Users</p>
                                <h3 class="fw-bold mb-0">1,250</h3>
                            </div>
                            <div class="icon-box bg-primary text-white bg-opacity-10 text-primary">
                                <i class="fas fa-users" style="color: #3b71ca"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-0 shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Sales</p>
                                <h3 class="fw-bold mb-0">$5,400</h3>
                            </div>
                            <div class="icon-box bg-success bg-opacity-10 text-success">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-0 shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Orders</p>
                                <h3 class="fw-bold mb-0">320</h3>
                            </div>
                            <div class="icon-box bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card border-0 shadow-sm p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Pending</p>
                                <h3 class="fw-bold mb-0">12</h3>
                            </div>
                            <div class="icon-box bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold mb-4">Sales Revenue (Last 7 Days)</h5>
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4">
                        <h5 class="fw-bold mb-4">Recent Users</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr class="text-muted">
                                        <th>Name</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John Doe</td>
                                        <td><span class="badge rounded-pill bg-success">Active</span></td>
                                    </tr>
                                    <tr>
                                        <td>Jane Smith</td>
                                        <td><span class="badge rounded-pill bg-warning">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td>Sam Wilson</td>
                                        <td><span class="badge rounded-pill bg-danger">Blocked</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Toggle Sidebar
    document.getElementById("menu-toggle").addEventListener("click", () => {
        document.getElementById("wrapper").classList.toggle("toggled");
    });

    // Sales Chart Logic
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Revenue',
                data: [400, 600, 500, 900, 700, 1100, 1300],
                borderColor: '#3b71ca',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(59, 113, 202, 0.1)'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

</body>
</html>