@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4f0f9 100%);
    }
    
    .dashboard-container {
        background-color: rgba(255, 255, 255, 0.85);
        padding: 25px;
        border-radius: 15px;
        backdrop-filter: blur(8px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-top: 20px;
    }
    
    .stat-card {
        border-radius: 12px;
        transition: all 0.3s ease;
        border: none;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        height: 100%;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, 0.12);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    /* Couleurs des icônes */
    .bg-client {
        background: linear-gradient(45deg, #6f42c1, #8e44ad);
    }
    
    .bg-stock {
        background: linear-gradient(45deg, #20c997, #1abc9c);
    }
    
    .bg-primary {
        background: linear-gradient(45deg, #3498db, #2980b9);
    }
    
    .bg-success {
        background: linear-gradient(45deg, #2ecc71, #27ae60);
    }
    
    .bg-info {
        background: linear-gradient(45deg, #17a2b8, #2c3e50);
    }
    
    .bg-warning {
        background: linear-gradient(45deg, #f39c12, #e67e22);
    }
    
    .bg-danger {
        background: linear-gradient(45deg, #e74c3c, #c0392b);
    }
    
    .chart-container {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .action-card {
        border-radius: 12px;
        transition: all 0.3s ease;
        border: none;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        height: 100%;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    
    .action-card:hover {
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .action-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(42, 127, 58, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2a7f3a;
        font-size: 1.3rem;
        margin: 0 auto 10px;
    }
    
    .section-title {
        position: relative;
        padding-bottom: 12px;
        margin-bottom: 25px;
        color: #2c3e50;
        font-weight: 600;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 4px;
        background: linear-gradient(90deg, #2a7f3a, #27ae60);
        border-radius: 2px;
    }
    
    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
    }
</style>

<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Tableau de bord Admin</h2>
        <div>
            <a href="{{ route('admin.rapports.global') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-pdf me-2"></i> Générer rapport
            </a>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="row g-4 mb-4">
        <!-- Graphique principal -->
        <div class="col-lg-8">
            <div class="chart-container">
                <canvas id="mainChart"></canvas>
            </div>
        </div>
        
        <!-- Top Stats -->
        <div class="col-lg-4">
            <div class="row g-3 h-100">
                <!-- Membres -->
                <div class="col-md-6 col-lg-12">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-primary me-3">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">Membres</h6>
                                    <h3 class="stat-value mb-0">{{ $totalMembres }}</h3>
                                    <small class="text-success">
                                        <i class="bi bi-arrow-up"></i> 12% vs mois dernier
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Projets -->
                <div class="col-md-6 col-lg-12">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-success me-3">
                                    <i class="bi bi-folder-check"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">Projets</h6>
                                    <h3 class="stat-value mb-0">{{ $projetsValidés + $projetsSoumis }}</h3>
                                    <small class="text-success">
                                        <i class="bi bi-arrow-up"></i> 18% vs mois dernier
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row -->
    <div class="row g-4 mb-4">
        <!-- Graphique circulaire -->
        <div class="col-lg-4">
            <div class="chart-container">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        
        <!-- Mini stats -->
        <div class="col-lg-8">
            <div class="row g-3">
                <!-- Investisseurs -->
                <div class="col-md-6">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-info me-3">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">Investisseurs</h6>
                                    <h3 class="stat-value mb-0">{{ $totalInvestisseurs }}</h3>
                                    <small class="text-success">
                                        <i class="bi bi-arrow-up"></i> 5%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Clients (icône rétablie) -->
                <div class="col-md-6">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-client me-3">
                                    <i class="bi bi-cart-check"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">Clients</h6>
                                    <h3 class="stat-value mb-0">{{ $totalClients }}</h3>
                                    <small class="text-success">
                                        <i class="bi bi-arrow-up"></i> 18%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Stock (icône rétablie) -->
                <div class="col-md-6">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-stock me-3">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">Stock</h6>
                                    <h3 class="stat-value mb-0">{{ $stockTotal }}</h3>
                                    <small class="text-success">
                                        <i class="bi bi-arrow-up"></i> 7%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- En Attente -->
                <div class="col-md-6">
                    <div class="stat-card card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-warning me-3">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold">En Attente</h6>
                                    <h3 class="stat-value mb-0">{{ $enAttente }}</h3>
                                    <small class="text-danger">
                                        <i class="bi bi-arrow-down"></i> 3%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mb-4 border-0" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(5px);">
        <div class="card-body">
            <h5 class="card-title d-flex align-items-center">
                <i class="bi bi-lightning-fill text-warning me-2"></i>
                Actions rapides
            </h5>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="#" class="action-card card h-100 text-decoration-none">
                        <div class="card-body text-center py-4">
                            <div class="action-icon">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <h6 class="mt-2 mb-0">Ajouter utilisateur</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="action-card card h-100 text-decoration-none">
                        <div class="card-body text-center py-4">
                            <div class="action-icon">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <h6 class="mt-2 mb-0">Gérer stock</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="action-card card h-100 text-decoration-none">
                        <div class="card-body text-center py-4">
                            <div class="action-icon">
                                <i class="bi bi-file-earmark-plus"></i>
                            </div>
                            <h6 class="mt-2 mb-0">Nouveau projet</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="action-card card h-100 text-decoration-none">
                        <div class="card-body text-center py-4">
                            <div class="action-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h6 class="mt-2 mb-0">Statistiques</h6>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Graphique principal (line/bar)
    const mainCtx = document.getElementById('mainChart').getContext('2d');
    const mainChart = new Chart(mainCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil'],
            datasets: [{
                label: 'Nouveaux membres',
                data: [12, 19, 15, 27, 34, 42, 38],
                backgroundColor: 'rgba(42, 127, 58, 0.8)',
                borderColor: 'rgba(42, 127, 58, 1)',
                borderWidth: 1,
                borderRadius: 5
            }, {
                label: 'Projets soumis',
                data: [8, 12, 16, 14, 19, 22, 25],
                backgroundColor: 'rgba(108, 117, 125, 0.8)',
                borderColor: 'rgba(108, 117, 125, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Activité mensuelle',
                    font: {
                        size: 16,
                        weight: '600'
                    },
                    color: '#2c3e50'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Graphique circulaire
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    const pieChart = new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Membres', 'Investisseurs', 'Clients', 'Administrateurs'],
            datasets: [{
                data: [{{ $totalMembres }}, {{ $totalInvestisseurs }}, {{ $totalClients }}, 3],
                backgroundColor: [
                    'rgba(42, 127, 58, 0.8)',
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(111, 66, 193, 0.8)',
                    'rgba(214, 51, 132, 0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        color: '#2c3e50'
                    }
                },
                title: {
                    display: true,
                    text: 'Répartition utilisateurs',
                    font: {
                        size: 16,
                        weight: '600'
                    },
                    color: '#2c3e50'
                }
            },
            cutout: '70%'
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
