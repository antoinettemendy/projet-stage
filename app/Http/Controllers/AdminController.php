<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;


class AdminController extends Controller
{
    public function index()

    {
        // Nombre total de commandes
        $totalOrders = Commande::count();

        // Ventes totales
        $totalSales = Commande::sum('total');

        // Commandes du jour
        $todayOrders = Commande::whereDate('created_at', today())->count();

        // Evolution des ventes par mois (derniers 6 mois)
        $monthlySalesData = [];
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M');
            $monthlySalesData[] = Commande::whereYear('created_at', $month->year)
                                        ->whereMonth('created_at', $month->month)
                                        ->sum('total');
        }

        // Statuts des commandes
        $statusCounts = [
            'Livrée' => Commande::where('status', 'Livrée')->count(),
            'En cours' => Commande::where('status', 'En cours')->count(),
            'En attente' => Commande::where('status', 'En attente')->count(),
            'Annulée' => Commande::where('status', 'Annulée')->count(),
        ];

        // Dernières commandes
        $recentOrders = Commande::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalSales',
            'todayOrders',
            'months',
            'monthlySalesData',
            'statusCounts',
            'recentOrders'
        ));
    }
}
