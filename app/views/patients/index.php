<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des patients - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <h1 class="text-xl font-bold text-gray-800"><?php echo HOSPITAL_NAME; ?></h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="/rehoboth_facturation/dashboard" class="text-gray-800 hover:text-purple-600">Tableau de bord</a>
                    <a href="/rehoboth_facturation/patients" class="text-purple-600 font-medium">Patients</a>
                    <a href="/rehoboth_facturation/invoices" class="text-gray-800 hover:text-purple-600">Factures</a>
                    <a href="/rehoboth_facturation/logout" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Gestion des patients</h2>
                <p class="text-gray-600">Gérez les informations des patients</p>
            </div>
            <button onclick="openAddPatientModal()" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                + Ajouter un patient
            </button>
        </div>

        <!-- Search bar -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex gap-4">
                <input type="text" id="searchInput" placeholder="Rechercher par nom, ID ou téléphone..." 
                       class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                <button onclick="searchPatients()" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    Rechercher
                </button>
            </div>
        </div>

        <!-- Patients table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">N° Patient</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">nom complet</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Téléphone</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Assurance</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody id="patientsTable" class="divide-y divide-gray-200">
                    <!-- Les patients seront chargés par JavaScript -->
                </tbody>
            </table>
            <div id="noResults" class="text-center py-8 text-gray-500">Aucun patient trouvé. Commencez par ajouter un patient.</div>
        </div>
    </div>

    <!-- Modal Ajouter/Éditer patient -->
    <div id="patientModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 flex justify-between items-center">
                <h3 id="modalTitle" class="text-xl font-bold text-white">Ajouter un patient</h3>
                <button onclick="closeModal('patientModal')" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="patientForm" class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prénom</label>
                        <input type="text" name="first_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                        <input type="text" name="last_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de naissance</label>
                        <input type="date" name="date_of_birth" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Genre</label>
                        <select name="gender" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">Sélectionner</option>
                            <option value="M">Homme</option>
                            <option value="F">Femme</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
                    <input type="text" name="address" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
                        <input type="text" name="city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assurance</label>
                        <input type="text" name="insurance_provider" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 text-white py-2 rounded-lg hover:shadow-lg transition">
                        Enregistrer patient
                    </button>
                    <button type="button" onclick="closeModal('patientModal')" class="flex-1 bg-gray-300 text-gray-800 py-2 rounded-lg hover:bg-gray-400 transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddPatientModal() {
            document.getElementById('patientModal').style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        // Charger les patients
        function loadPatients() {
            fetch('<?php echo APP_URL; ?>api/patients/list')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('patientsTable');
                    const noResults = document.getElementById('noResults');
                    
                    if (data.data && data.data.length > 0) {
                        tbody.innerHTML = data.data.map(p => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm font-medium text-gray-800">${p.patient_number}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.full_name}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.phone || '-'}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.email || '-'}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.insurance_provider || '-'}</td>
                                <td class="px-6 py-3 text-sm">
                                    <button class="text-blue-600 hover:text-blue-700 mr-3">Voir</button>
                                    <button class="text-green-600 hover:text-green-700">Éditer</button>
                                </td>
                            </tr>
                        `).join('');
                        noResults.style.display = 'none';
                    } else {
                        tbody.innerHTML = '';
                        noResults.style.display = 'block';
                    }
                });
        }

        // Soumettre le formulaire
        document.getElementById('patientForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            try {
                const response = await fetch('<?php echo APP_URL; ?>api/patients/create', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                if (result.status === 'success') {
                    closeModal('patientModal');
                    document.getElementById('patientForm').reset();
                    loadPatients();
                    alert('Patient créé avec succès!');
                } else {
                    alert('Erreur: ' + result.message);
                }
            } catch (error) {
                alert('Erreur: ' + error.message);
            }
        });

        // Rechercher
        function searchPatients() {
            const keyword = document.getElementById('searchInput').value;
            if (!keyword) {
                loadPatients();
                return;
            }

            fetch(`<?php echo APP_URL; ?>api/patients/search?q=${encodeURIComponent(keyword)}`)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('patientsTable');
                    const noResults = document.getElementById('noResults');
                    
                    if (data.data && data.data.length > 0) {
                        tbody.innerHTML = data.data.map(p => `
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 text-sm font-medium text-gray-800">${p.patient_number}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.full_name}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.phone || '-'}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">${p.email || '-'}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">-</td>
                                <td class="px-6 py-3 text-sm">
                                    <button class="text-blue-600 hover:text-blue-700 mr-3">Voir</button>
                                    <button class="text-green-600 hover:text-green-700">Éditer</button>
                                </td>
                            </tr>
                        `).join('');
                        noResults.style.display = 'none';
                    } else {
                        tbody.innerHTML = '';
                        noResults.style.display = 'block';
                    }
                });
        }

        // Charger les patients au démarrage
        loadPatients();
    </script>
</body>
</html>
