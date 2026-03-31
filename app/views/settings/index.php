<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres - <?php echo HOSPITAL_NAME; ?></title>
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
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Administration</h3>
                    
                    <a href="/rehoboth_facturation/settings" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-600 font-medium bg-purple-50 border-l-4 border-purple-600">
                        <i class="fas fa-cog w-5"></i>
                        <span>Paramètres</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <div class="p-8">
                <!-- Header -->
                <div class="mb-8">
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">
                        <i class="fas fa-cog text-purple-600 mr-3"></i>Paramètres
                    </h2>
                    <p class="text-gray-600">Configurez les paramètres de votre hôpital</p>
                </div>

                <!-- Settings Tabs -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="flex border-b border-gray-200">
                        <button class="px-6 py-4 font-medium text-purple-600 border-b-2 border-purple-600 focus:outline-none" onclick="showTab('general')">
                            <i class="fas fa-building mr-2"></i> Général
                        </button>
                        <button class="px-6 py-4 font-medium text-gray-600 hover:text-gray-800 focus:outline-none transition" onclick="showTab('billing')">
                            <i class="fas fa-receipt mr-2"></i> Facturation
                        </button>
                        <button class="px-6 py-4 font-medium text-gray-600 hover:text-gray-800 focus:outline-none transition" onclick="showTab('email')">
                            <i class="fas fa-envelope mr-2"></i> Email
                        </button>
                        <button class="px-6 py-4 font-medium text-gray-600 hover:text-gray-800 focus:outline-none transition" onclick="showTab('system')">
                            <i class="fas fa-server mr-2"></i> Système
                        </button>
                    </div>

                    <!-- General Settings -->
                    <div id="general-tab" class="p-8">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Paramètres Généraux</h3>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom de l'établissement</label>
                                    <input type="text" value="<?php echo HOSPITAL_NAME; ?>" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
                                    <input type="text" value="<?php echo HOSPITAL_CITY; ?>" readonly class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email principal</label>
                                    <input type="email" placeholder="contact@hopital.cd" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                                    <input type="tel" placeholder="+243..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                                <input type="text" placeholder="Adresse complète" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                            <div class="flex justify-end pt-6 border-t border-gray-200">
                                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Billing Settings -->
                    <div id="billing-tab" class="p-8 hidden">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Paramètres de Facturation</h3>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Devise</label>
                                    <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option selected>CDF (Franc congolais)</option>
                                        <option>USD (Dollar)</option>
                                        <option>EUR (Euro)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Format des factures</label>
                                    <input type="text" value="FACT-{YEAR}-{MONTH}-{SEQUENCE}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Condition de paiement (jours)</label>
                                    <input type="number" value="30" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="flex items-center space-x-2 mt-6">
                                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300">
                                        <span class="text-sm font-medium text-gray-700">Activer les pénalités de retard</span>
                                    </label>
                                </div>
                            </div>
                            <div class="flex justify-end pt-6 border-t border-gray-200">
                                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Email Settings -->
                    <div id="email-tab" class="p-8 hidden">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Paramètres Email</h3>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Serveur SMTP</label>
                                    <input type="text" placeholder="smtp.gmail.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Port</label>
                                    <input type="number" value="587" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Utilisateur/Email</label>
                                    <input type="email" placeholder="votre-email@gmail.com" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                                    <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                            </div>
                            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                <button type="button" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                                    Tester la connexion
                                </button>
                                <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                                    Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- System Settings -->
                    <div id="system-tab" class="p-8 hidden">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Paramètres Système</h3>
                        <div class="space-y-6">
                            <div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Informations du Système</h4>
                                <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Version de l'application:</span>
                                        <span class="font-medium text-gray-800">1.0.0</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Version de PHP:</span>
                                        <span class="font-medium text-gray-800"><?php echo phpversion(); ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Espace disque disponible:</span>
                                        <span class="font-medium text-gray-800">--</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Dernière sauvegarde:</span>
                                        <span class="font-medium text-gray-800">--</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-lg font-semibold text-gray-800 mb-4">Actions</h4>
                                <div class="space-y-2">
                                    <button class="w-full px-6 py-3 border border-blue-300 text-blue-600 rounded-lg hover:bg-blue-50 transition font-medium text-left">
                                        <i class="fas fa-download mr-2"></i> Télécharger une sauvegarde
                                    </button>
                                    <button class="w-full px-6 py-3 border border-orange-300 text-orange-600 rounded-lg hover:bg-orange-50 transition font-medium text-left">
                                        <i class="fas fa-refresh mr-2"></i> Nettoyer les caches
                                    </button>
                                    <button class="w-full px-6 py-3 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition font-medium text-left">
                                        <i class="fas fa-warning mr-2"></i> Réinitialiser le système
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('[id$="-tab"]').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Show selected tab
            const selectedTab = document.getElementById(tabName + '-tab');
            if (selectedTab) {
                selectedTab.classList.remove('hidden');
            }
            
            // Update button styles
            document.querySelectorAll('button[onclick*="showTab"]').forEach(btn => {
                btn.classList.remove('text-purple-600', 'border-b-2', 'border-purple-600');
                btn.classList.add('text-gray-600');
            });
            
            event.target.closest('button').classList.remove('text-gray-600');
            event.target.closest('button').classList.add('text-purple-600', 'border-b-2', 'border-purple-600');
        }
    </script>
</body>
</html>
