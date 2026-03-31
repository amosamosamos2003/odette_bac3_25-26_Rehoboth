<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        .sidebar { transition: transform 0.3s ease-in-out; }
        .sidebar.hidden { transform: translateX(-100%); }
        .menu-item { transition: all 0.3s ease; }
        .menu-item:hover { transform: translateX(5px); }
        .active-menu { background-color: rgba(139, 92, 246, 0.2); border-left: 4px solid #8b5cf6; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation Responsive -->
    <nav class="bg-gradient-to-r from-purple-600 to-purple-800 shadow-lg sticky top-0 z-50">
        <div class="px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <button id="toggleSidebar" class="p-2 rounded-lg hover:bg-purple-700 text-white">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="flex items-center space-x-3">
                        <div class="inline-flex items-center justify-center w-10 h-10 bg-white rounded-lg shadow-md">
                            <i class="fas fa-hospital text-purple-600 text-lg"></i>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-lg font-bold text-white"><?php echo HOSPITAL_NAME; ?></h1>
                            <p class="text-xs text-purple-200"><?php echo HOSPITAL_CITY; ?></p>
                        </div>
                    </div>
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
        <aside id="sidebar" class="sidebar w-64 bg-white shadow-lg overflow-y-auto">
            <nav class="mt-6 px-4">
                <!-- Tableau de bord -->
                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Principal</h3>
                    <a href="/rehoboth_facturation/dashboard" class="menu-item active-menu flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-600 font-medium">
                        <i class="fas fa-home w-5"></i>
                        <span>Tableau de bord</span>
                    </a>
                </div>

                <!-- Gestion -->
                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Gestion</h3>
                    
                    <a href="/rehoboth_facturation/patients" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-users w-5"></i>
                        <span>Patients</span>
                        <span class="ml-auto text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded"><!-- Count --></span>
                    </a>

                    <a href="/rehoboth_facturation/users" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-user-tie w-5"></i>
                        <span>Utilisateurs</span>
                        <span class="ml-auto text-xs bg-green-100 text-green-800 px-2 py-1 rounded"><!-- Count --></span>
                    </a>

                    <a href="/rehoboth_facturation/services" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-clinic-medical w-5"></i>
                        <span>Services</span>
                        <span class="ml-auto text-xs bg-orange-100 text-orange-800 px-2 py-1 rounded"><!-- Count --></span>
                    </a>

                    <a href="/rehoboth_facturation/hospitalizations" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-bed w-5"></i>
                        <span>Hospitalisations</span>
                        <span class="ml-auto text-xs bg-red-100 text-red-800 px-2 py-1 rounded"><!-- Count --></span>
                    </a>
                </div>

                <!-- Finances -->
                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Finances</h3>
                    
                    <a href="/rehoboth_facturation/invoices" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-file-invoice w-5"></i>
                        <span>Factures</span>
                        <span class="ml-auto text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded"><!-- Count --></span>
                    </a>

                    <a href="/rehoboth_facturation/payments" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Paiements</span>
                    </a>

                    <a href="/rehoboth_facturation/reports" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Rapports</span>
                    </a>
                </div>

                <!-- Administration -->
                <div class="mb-6">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Administration</h3>
                    
                    <a href="/rehoboth_facturation/settings" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-cog w-5"></i>
                        <span>Paramètres</span>
                    </a>

                    <a href="/rehoboth_facturation/logs" class="menu-item flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-history w-5"></i>
                        <span>Journaux</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <div class="p-8">
                <!-- Welcome Section -->
                <div class="mb-8">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-4xl font-bold text-gray-800 mb-2">
                                Bienvenue, <?php echo explode(' ', $_SESSION['full_name'] ?? 'Utilisateur')[0]; ?>! 👋
                            </h2>
                            <p class="text-gray-600">
                                <?php echo date('l, d F Y', strtotime('now')); ?> - Gestion centralisée de votre hôpital
                            </p>
                        </div>
                        <button class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:shadow-lg transition font-medium">
                            <i class="fas fa-file-pdf mr-2"></i> Exporter Rapport
                        </button>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Patients Card -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Patients Actifs</p>
                                <p class="text-4xl font-bold text-blue-600">--</p>
                                <p class="text-xs text-gray-500 mt-2">Depuis le début</p>
                            </div>
                            <div class="bg-blue-100 p-4 rounded-lg">
                                <i class="fas fa-users text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Invoices Card -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-t-4 border-green-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Factures Générées</p>
                                <p class="text-4xl font-bold text-green-600">--</p>
                                <p class="text-xs text-gray-500 mt-2">Nombre total</p>
                            </div>
                            <div class="bg-green-100 p-4 rounded-lg">
                                <i class="fas fa-file-invoice text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Consultations Card -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-t-4 border-purple-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Consultations</p>
                                <p class="text-4xl font-bold text-purple-600">--</p>
                                <p class="text-xs text-gray-500 mt-2">Ce mois</p>
                            </div>
                            <div class="bg-purple-100 p-4 rounded-lg">
                                <i class="fas fa-stethoscope text-2xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue Card -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-t-4 border-orange-500">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-600 text-sm font-medium mb-2">Revenus</p>
                                <p class="text-4xl font-bold text-orange-600">-- CDF</p>
                                <p class="text-xs text-gray-500 mt-2">Ce mois</p>
                            </div>
                            <div class="bg-orange-100 p-4 rounded-lg">
                                <i class="fas fa-coins text-2xl text-orange-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <div class="lg:col-span-3">
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-bolt text-yellow-500 mr-2"></i> Actions Rapides
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                                <a href="/rehoboth_facturation/patients" class="group flex flex-col items-center p-4 rounded-lg border-2 border-blue-200 hover:border-blue-500 hover:bg-blue-50 transition">
                                    <div class="bg-blue-100 p-3 rounded-lg mb-2 group-hover:bg-blue-200 transition">
                                        <i class="fas fa-user-plus text-blue-600 text-xl"></i>
                                    </div>
                                    <span class="text-sm text-center font-medium text-gray-800">Ajouter Patient</span>
                                </a>

                                <a href="/rehoboth_facturation/invoices" class="group flex flex-col items-center p-4 rounded-lg border-2 border-green-200 hover:border-green-500 hover:bg-green-50 transition">
                                    <div class="bg-green-100 p-3 rounded-lg mb-2 group-hover:bg-green-200 transition">
                                        <i class="fas fa-file-circle-plus text-green-600 text-xl"></i>
                                    </div>
                                    <span class="text-sm text-center font-medium text-gray-800">Créer Facture</span>
                                </a>

                                <a href="/rehoboth_facturation/users" class="group flex flex-col items-center p-4 rounded-lg border-2 border-purple-200 hover:border-purple-500 hover:bg-purple-50 transition">
                                    <div class="bg-purple-100 p-3 rounded-lg mb-2 group-hover:bg-purple-200 transition">
                                        <i class="fas fa-users-gear text-purple-600 text-xl"></i>
                                    </div>
                                    <span class="text-sm text-center font-medium text-gray-800">Gérer Users</span>
                                </a>

                                <a href="/rehoboth_facturation/services" class="group flex flex-col items-center p-4 rounded-lg border-2 border-orange-200 hover:border-orange-500 hover:bg-orange-50 transition">
                                    <div class="bg-orange-100 p-3 rounded-lg mb-2 group-hover:bg-orange-200 transition">
                                        <i class="fas fa-hospital text-orange-600 text-xl"></i>
                                    </div>
                                    <span class="text-sm text-center font-medium text-gray-800">Services</span>
                                </a>

                                <a href="/rehoboth_facturation/reports" class="group flex flex-col items-center p-4 rounded-lg border-2 border-red-200 hover:border-red-500 hover:bg-red-50 transition">
                                    <div class="bg-red-100 p-3 rounded-lg mb-2 group-hover:bg-red-200 transition">
                                        <i class="fas fa-chart-line text-red-600 text-xl"></i>
                                    </div>
                                    <span class="text-sm text-center font-medium text-gray-800">Rapports</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Services Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Available Services -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-hospital text-blue-600 mr-2"></i> Services de l'Hôpital
                        </h3>
                        <div class="space-y-2 max-h-80 overflow-y-auto">
                            <?php
                            $services = [
                                ['name' => 'Consultation Générale', 'icon' => 'fa-heartbeat', 'color' => 'bg-blue-50 border-blue-200'],
                                ['name' => 'Consultation Spécialisée', 'icon' => 'fa-stethoscope', 'color' => 'bg-purple-50 border-purple-200'],
                                ['name' => 'Laboratoire', 'icon' => 'fa-flask', 'color' => 'bg-green-50 border-green-200'],
                                ['name' => 'Maternité', 'icon' => 'fa-baby', 'color' => 'bg-pink-50 border-pink-200'],
                                ['name' => 'Pédiatrie', 'icon' => 'fa-child', 'color' => 'bg-yellow-50 border-yellow-200'],
                                ['name' => 'Imagerie Médicale', 'icon' => 'fa-x-ray', 'color' => 'bg-gray-50 border-gray-200'],
                                ['name' => 'Urgence', 'icon' => 'fa-ambulance', 'color' => 'bg-red-50 border-red-200'],
                                ['name' => 'Chirurgie', 'icon' => 'fa-syringe', 'color' => 'bg-orange-50 border-orange-200'],
                            ];
                            foreach ($services as $service) {
                                echo '<div class="p-4 border-2 ' . $service['color'] . ' rounded-lg hover:shadow-md transition cursor-pointer">'
                                    . '<div class="flex items-center space-x-3">'
                                    . '<i class="fas ' . $service['icon'] . ' text-lg w-6"></i>'
                                    . '<span class="font-medium text-gray-800">' . $service['name'] . '</span>'
                                    . '</div>'
                                    . '</div>';
                            }
                            ?>
                        </div>
                        <a href="/rehoboth_facturation/services" class="mt-4 inline-block text-purple-600 hover:text-purple-700 font-medium">
                            Voir tous les services <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <i class="fas fa-history text-orange-600 mr-2"></i> Activité Récente
                        </h3>
                        <div class="space-y-4 max-h-80 overflow-y-auto">
                            <div class="flex items-center space-x-4 pb-4 border-b">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-plus text-blue-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">Patient ajouté</p>
                                    <p class="text-xs text-gray-500">Aujourd'hui à 10:30</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 pb-4 border-b">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-file-invoice text-green-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">Facture générée</p>
                                    <p class="text-xs text-gray-500">Hier à 14:20</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 pb-4 border-b">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users text-purple-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">Utilisateur créé</p>
                                    <p class="text-xs text-gray-500">Il y a 3 jours</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 pb-4">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-bed text-orange-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800">Hospitalisation enregistrée</p>
                                    <p class="text-xs text-gray-500">Il y a 5 jours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Sidebar Toggle Script -->
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');
        });

        // Close sidebar on mobile when navigating
        const menuItems = document.querySelectorAll('.menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('hidden');
                }
            });
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('hidden');
            }
        });

        // Hide sidebar on mobile by default
        if (window.innerWidth < 768) {
            sidebar.classList.add('hidden');
        }
    </script>
</body>
</html>
