@extends('layouts.admin.app')

@section('title', 'E-com')

@section('content')

<div class="container py-5">
    <h2 class="fw-bold mb-4">Dashboard Administrateur</h2>

    <!-- Statistiques principales -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="p-4 bg-primary text-white rounded shadow">
                <h5>Total Commandes</h5>
                <h2>{{ $totalOrders}}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 bg-success text-white rounded shadow">
                <h5>Ventes Totales</h5>
                <h2>{{ number_format($totalSales, 0, ',', ' ') }} FCFA</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 bg-warning text-dark rounded shadow">
                <h5>Commandes Aujourd’hui</h5>
                <h2>{{ $todayOrders }}</h2>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="bg-white shadow p-4 rounded">
                <h5 class="mb-3">Évolution des ventes (6 derniers mois)</h5>
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-white shadow p-4 rounded">
                <h5 class="mb-3">Statuts des Commandes</h5>
                <canvas id="statusChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Commandes récentes -->
    <div class="bg-white shadow p-4 rounded my-5">
        <h5 class="mb-3">Dernières Commandes</h5>
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->client_name ?? 'Non défini' }}</td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @if($order->status == 'Livrée')
                                <span class="badge bg-success">{{ $order->status }}</span>
                            @elseif($order->status == 'En cours')
                                <span class="badge bg-info text-dark">{{ $order->status }}</span>
                            @elseif($order->status == 'En attente')
                                <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                            @else
                                <span class="badge bg-danger">{{ $order->status }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Ventes mensuelles
    const salesChart = new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [{
                label: 'Ventes (FCFA)',
                data: @json($monthlySalesData),
                borderWidth: 3,
                borderColor: '#0d6efd',
                fill: false,
            }]
        }
    });

    // Statuts des commandes
    const statusChart = new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json(array_keys($statusCounts)),
            datasets: [{
                data: @json(array_values($statusCounts)),
                backgroundColor: ['#198754','#0dcaf0','#ffc107','#dc3545']
            }]
        }
    });
</script>
@endsection



