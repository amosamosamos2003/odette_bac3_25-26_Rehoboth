<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Paiements - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

                    <a href="/rehoboth_facturation/payments" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-600 font-medium bg-purple-50 border-l-4 border-purple-600">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Paiements</span>
                    </a>

                    <a href="/rehoboth_facturation/reports" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-purple-50">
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
                            <i class="fas fa-credit-card text-green-600 mr-3"></i>Gestion des Paiements
                        </h2>
                        <p class="text-gray-600">Gérez les paiements et les reçus</p>
                    </div>
                    <button class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:shadow-lg transition font-medium" onclick="alert('Enregistrer un paiement')">
                        <i class="fas fa-plus-circle mr-2"></i> Enregistrer un paiement
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-green-500">
                        <p class="text-gray-600 text-sm font-medium mb-2">Total des Paiements</p>
                        <p class="text-4xl font-bold text-green-600">-- CDF</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-blue-500">
                        <p class="text-gray-600 text-sm font-medium mb-2">Paiements Heute</p>
                        <p class="text-4xl font-bold text-blue-600">-- CDF</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-orange-500">
                        <p class="text-gray-600 text-sm font-medium mb-2">Factures en Attente</p>
                        <p class="text-4xl font-bold text-orange-600">--</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-red-500">
                        <p class="text-gray-600 text-sm font-medium mb-2">Montants à Percevoir</p>
                        <p class="text-4xl font-bold text-red-600">-- CDF</p>
                    </div>
                </div>

                <!-- Placeholder -->
                <div class="bg-white rounded-xl shadow-md p-8 text-center">
                    <i class="fas fa-credit-card text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Module de Paiements</h3>
                    <p class="text-gray-600">Ce module sera implémenté très prochainement avec gestion complète des paiements, reçus et rapprochement bancaire.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
