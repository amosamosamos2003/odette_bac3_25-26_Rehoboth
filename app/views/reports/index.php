<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports & Statistiques - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-purple-600 to-purple-800 shadow-lg sticky top-0 z-50">
        <div class="px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <a href="/rehoboth_facturation/dashboard" class="flex items-center space-x-3">
                        <div class="inline-flex items-center justify-center w-10 h-10 bg-white rounded-lg shadow-md">
                            <i class="fas fa-hospital text-purple-600 text-lg"></i>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-lg font-bold text-white"><?php echo HOSPITAL_NAME; ?></h1>
                            <p class="text-xs text-purple-200"><?php echo HOSPITAL_CITY; ?></p>
                        </div>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="hidden sm:flex flex-col items-end text-white">
                        <p class="text-sm font-semibold"><?php echo $_SESSION['full_name'] ?? 'Utilisateur'; ?></p>
                        <p class="text-xs text-purple-200"><?php echo ucfirst($_SESSION['role'] ?? ''); ?></p>
                    </div>
                    <a href="/rehoboth_facturation/logout" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg transition text-sm font-medium">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg overflow-y-auto">
            <nav class="mt-6 px-4">
                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Principal</h3>
                    <a href="/rehoboth_facturation/dashboard" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-home w-5"></i>
                        <span>Tableau de bord</span>
                    </a>
                </div>

                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Gestion</h3>
                    
                    <a href="/rehoboth_facturation/patients" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-users w-5"></i>
                        <span>Patients</span>
                    </a>

                    <a href="/rehoboth_facturation/users" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-user-tie w-5"></i>
                        <span>Utilisateurs</span>
                    </a>

                    <a href="/rehoboth_facturation/services" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-clinic-medical w-5"></i>
                        <span>Services</span>
                    </a>

                    <a href="/rehoboth_facturation/hospitalizations" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-bed w-5"></i>
                        <span>Hospitalisations</span>
                    </a>
                </div>

                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Finances</h3>
                    
                    <a href="/rehoboth_facturation/invoices" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-file-invoice w-5"></i>
                        <span>Factures</span>
                    </a>

                    <a href="/rehoboth_facturation/payments" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Paiements</span>
                    </a>

                    <a href="/rehoboth_facturation/reports" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-600 font-medium bg-purple-50 border-l-4 border-purple-600">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Rapports</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h2 class="text-4xl font-bold text-gray-800 mb-2">
                            <i class="fas fa-chart-line text-blue-600 mr-3"></i>Rapports & Statistiques
                        </h2>
                        <p class="text-gray-600">Analysez la performance globale de l'hôpital</p>
                    </div>
                    <div class="flex space-x-2">
                        <input type="date" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <input type="date" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button class="px-6 py-2 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:shadow-lg transition font-medium">
                            <i class="fas fa-filter mr-2"></i> Filtrer
                        </button>
                    </div>
                </div>

                <!-- Report Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Revenue Report -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-chart-pie text-green-600 mr-2"></i> Revenus par Service
                        </h3>
                        <div class="h-64">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>

                    <!-- Consultation Report -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-chart-bar text-blue-600 mr-2"></i> Consultations par Mois
                        </h3>
                        <div class="h-64">
                            <canvas id="consultationChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Detailed Reports -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Patient Stats -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-users text-purple-600 mr-2"></i> Statistiques Patients
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Total patients</span>
                                <span class="font-bold text-lg">--</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Nouveaux ce mois</span>
                                <span class="font-bold text-lg">--</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Patients actifs</span>
                                <span class="font-bold text-lg">--</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Taux de fidélité</span>
                                <span class="font-bold text-lg">-- %</span>
                            </div>
                        </div>
                    </div>

                    <!-- Invoice Stats -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-file-invoice text-orange-600 mr-2"></i> Statistiques Factures
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Factures générées</span>
                                <span class="font-bold text-lg">--</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Factures payées</span>
                                <span class="font-bold text-lg">--</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Montant total CDF</span>
                                <span class="font-bold text-lg">-- CDF</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Taux de paiement</span>
                                <span class="font-bold text-lg">-- %</span>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Stats -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            <i class="fas fa-star text-yellow-600 mr-2"></i> Performance Globale
                        </h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Taux d'occupation</span>
                                <span class="font-bold text-lg">-- %</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Durée moyenne hospitalisation</span>
                                <span class="font-bold text-lg">-- jours</span>
                            </div>
                            <div class="flex justify-between items-center pb-3 border-b">
                                <span class="text-gray-600">Satisfaction patients</span>
                                <span class="font-bold text-lg">-- stars</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Rendement financier</span>
                                <span class="font-bold text-lg">-- %</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sample charts
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'doughnut',
            data: {
                labels: ['Consultation', 'Laboratoire', 'Imagerie', 'Chirurgie', 'Autres'],
                datasets: [{
                    data: [30, 25, 20, 15, 10],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const consultationCtx = document.getElementById('consultationChart').getContext('2d');
        const consultationChart = new Chart(consultationCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
                datasets: [{
                    label: 'Consultations',
                    data: [65, 59, 80, 81, 56, 55],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
