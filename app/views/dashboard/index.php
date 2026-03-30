<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="inline-flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800"><?php echo HOSPITAL_NAME; ?></h1>
                        <p class="text-xs text-gray-500"><?php echo HOSPITAL_CITY; ?></p>
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="/rehoboth_facturation/dashboard" class="text-gray-800 hover:text-purple-600 font-medium">Tableau de bord</a>
                        <a href="/rehoboth_facturation/patients" class="text-gray-800 hover:text-purple-600 font-medium">Patients</a>
                        <a href="/rehoboth_facturation/invoices" class="text-gray-800 hover:text-purple-600 font-medium">Factures</a>
                    </div>

                    <div class="flex items-center space-x-3">
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-800"><?php echo $_SESSION['full_name'] ?? 'Utilisateur'; ?></p>
                            <p class="text-xs text-gray-500"><?php echo ucfirst($_SESSION['role'] ?? ''); ?></p>
                        </div>
                        <a href="/rehoboth_facturation/logout" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                            Déconnexion
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Welcome section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Bienvenue, <?php echo explode(' ', $_SESSION['full_name'] ?? '')[0]; ?>!</h2>
            <p class="text-gray-600">Voici un aperçu de votre système de gestion de facturation hospitalière.</p>
        </div>

        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Patients</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">--</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20h16c.28 0 .56-.006.84-.015a2 2 0 10-3.957-1.922A7.029 7.029 0 004 20z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Factures</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">--</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Consultations</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">--</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Revenus</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">-- CDF</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Actions rapides</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="/rehoboth_facturation/patients" class="flex items-center p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition group">
                    <div class="bg-blue-100 p-3 rounded-lg group-hover:bg-blue-200 transition">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-800">Ajouter un patient</p>
                        <p class="text-sm text-gray-600">Enregistrer un nouveau patient</p>
                    </div>
                </a>

                <a href="/rehoboth_facturation/invoices" class="flex items-center p-4 border border-green-200 rounded-lg hover:bg-green-50 transition group">
                    <div class="bg-green-100 p-3 rounded-lg group-hover:bg-green-200 transition">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-800">Créer une facture</p>
                        <p class="text-sm text-gray-600">Générer une nouvelle facture</p>
                    </div>
                </a>

                <button class="flex items-center p-4 border border-purple-200 rounded-lg hover:bg-purple-50 transition group">
                    <div class="bg-purple-100 p-3 rounded-lg group-hover:bg-purple-200 transition">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="font-semibold text-gray-800">Voir les rapports</p>
                        <p class="text-sm text-gray-600">Analyser les données</p>
                    </div>
                </button>
            </div>
        </div>

        <!-- Services disponibles -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Services de l'hôpital</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php
                $services = [
                    'Consultation générale',
                    'Consultation spécialisée',
                    'Laboratoire',
                    'Maternité',
                    'Pédiatrie',
                    'Pharmacie',
                    'Urgence',
                    'Chirurgie',
                    'Imagerie',
                    'Dentisterie',
                    'Ophtalmologie',
                    'Hospitalisé'
                ];
                foreach ($services as $service) {
                    echo '<div class="p-4 border border-gray-200 rounded-lg hover:border-purple-500 hover:shadow-md transition">'
                        . '<p class="font-semibold text-gray-800 text-sm">' . $service . '</p>'
                        . '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
