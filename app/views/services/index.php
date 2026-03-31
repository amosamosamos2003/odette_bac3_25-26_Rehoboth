<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Services - <?php echo HOSPITAL_NAME; ?></title>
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

                    <a href="/rehoboth_facturation/services" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-600 font-medium bg-purple-50 border-l-4 border-purple-600">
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
                            <i class="fas fa-clinic-medical text-purple-600 mr-3"></i>Gestion des Services
                        </h2>
                        <p class="text-gray-600">Gérez les services et spécialités de l'hôpital</p>
                    </div>
                    <button class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg hover:shadow-lg transition font-medium" onclick="document.getElementById('addServiceModal').classList.remove('hidden')">
                        <i class="fas fa-plus-circle mr-2"></i> Ajouter un service
                    </button>
                </div>

                <!-- Services Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Service Card Template -->
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-l-4 border-blue-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Consultation Générale</h3>
                                <p class="text-sm text-gray-500 mt-1">Département</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>

                        <p class="text-gray-600 text-sm mb-4">Description du service (à implémenter)</p>

                        <div class="flex items-center space-x-4 mb-4">
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Actif</span>
                            <span class="text-xs text-gray-500">Chef: --</span>
                        </div>

                        <div class="flex space-x-2">
                            <button class="flex-1 px-3 py-2 border border-purple-300 text-purple-600 rounded-lg hover:bg-purple-50 transition font-medium text-sm">
                                <i class="fas fa-edit mr-1"></i> Éditer
                            </button>
                            <button class="px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-l-4 border-green-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Consultation Spécialisée</h3>
                                <p class="text-sm text-gray-500 mt-1">Département</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>

                        <p class="text-gray-600 text-sm mb-4">Description du service (à implémenter)</p>

                        <div class="flex items-center space-x-4 mb-4">
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Actif</span>
                            <span class="text-xs text-gray-500">Chef: --</span>
                        </div>

                        <div class="flex space-x-2">
                            <button class="flex-1 px-3 py-2 border border-purple-300 text-purple-600 rounded-lg hover:bg-purple-50 transition font-medium text-sm">
                                <i class="fas fa-edit mr-1"></i> Éditer
                            </button>
                            <button class="px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition p-6 border-l-4 border-orange-500">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Laboratoire</h3>
                                <p class="text-sm text-gray-500 mt-1">Département</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>

                        <p class="text-gray-600 text-sm mb-4">Description du service (à implémenter)</p>

                        <div class="flex items-center space-x-4 mb-4">
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">Actif</span>
                            <span class="text-xs text-gray-500">Chef: --</span>
                        </div>

                        <div class="flex space-x-2">
                            <button class="flex-1 px-3 py-2 border border-purple-300 text-purple-600 rounded-lg hover:bg-purple-50 transition font-medium text-sm">
                                <i class="fas fa-edit mr-1"></i> Éditer
                            </button>
                            <button class="px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Service Modal -->
    <div id="addServiceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Ajouter un service</h3>
                <button onclick="document.getElementById('addServiceModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form class="px-6 py-4 space-y-4" onsubmit="return handleAddService(event)">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom du service</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Chef de département</label>
                    <select name="department_head_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Sélectionner un chef</option>
                        <option value="">-- Utilisateurs --</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="document.getElementById('addServiceModal').classList.add('hidden')" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Créer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleAddService(event) {
            event.preventDefault();
            alert('Cette fonctionnalité sera implémentée très bientôt');
            document.getElementById('addServiceModal').classList.add('hidden');
            return false;
        }
    </script>
</body>
</html>
