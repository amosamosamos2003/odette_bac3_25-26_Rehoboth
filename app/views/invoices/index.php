<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des factures - <?php echo HOSPITAL_NAME; ?></title>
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
                    <a href="/rehoboth_facturation/patients" class="text-gray-800 hover:text-purple-600">Patients</a>
                    <a href="/rehoboth_facturation/invoices" class="text-purple-600 font-medium">Factures</a>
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
                <h2 class="text-3xl font-bold text-gray-800">Gestion des factures</h2>
                <p class="text-gray-600">Créez et gérez les factures des patients</p>
            </div>
            <button onclick="openCreateInvoiceModal()" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition">
                + Créer une facture
            </button>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="date" id="dateFrom" placeholder="Du"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                <input type="date" id="dateTo" placeholder="Au"
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Tous les statuts</option>
                    <option value="Émise">Émise</option>
                    <option value="Payée">Payée</option>
                    <option value="Partiellement payée">Partiellement payée</option>
                    <option value="Annulée">Annulée</option>
                </select>
                <button onclick="filterInvoices()" class="bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    Filtrer
                </button>
            </div>
        </div>

        <!-- Invoices table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">N° Facture</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Patient</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Montant total</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Payé</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Reste à payer</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody id="invoicesTable" class="divide-y divide-gray-200">
                    <!-- Les factures seront chargées par JavaScript -->
                </tbody>
            </table>
            <div id="noResults" class="text-center py-8 text-gray-500">Aucune facture trouvée.</div>
        </div>
    </div>

    <!-- Modal Créer facture -->
    <div id="invoiceModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-2xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Créer une nouvelle facture</h3>
                <button onclick="closeModal('invoiceModal')" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="invoiceForm" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Patient</label>
                    <select id="patientSelect" name="patient_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                        <option value="">Sélectionner un patient</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date facture</label>
                        <input type="date" name="invoice_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                        <input type="date" name="due_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Remise (%)</label>
                        <input type="number" name="discount_percentage" value="0" step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Articles</label>
                    <div id="itemsList" class="space-y-3 mb-4 border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex gap-2">
                            <input type="text" placeholder="Description"  class="flex-1 px-3 py-2 border border-gray-300 rounded">
                            <input type="number" placeholder="Quantité" value="1" class="w-24 px-3 py-2 border border-gray-300 rounded">
                            <input type="number" placeholder="Prix" step="0.01" class="w-32 px-3 py-2 border border-gray-300 rounded">
                            <button type="button" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">X</button>
                        </div>
                    </div>
                    <button type="button" onclick="addInvoiceItem()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                        + Ajouter article
                    </button>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 text-white py-2 rounded-lg hover:shadow-lg transition">
                        Créer facture
                    </button>
                    <button type="button" onclick="closeModal('invoiceModal')" class="flex-1 bg-gray-300 text-gray-800 py-2 rounded-lg hover:bg-gray-400 transition">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateInvoiceModal() {
            loadPatientsList();
            document.getElementById('invoiceModal').style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function addInvoiceItem() {
            const itemsList = document.getElementById('itemsList');
            const newItem = document.createElement('div');
            newItem.className = 'flex gap-2';
            newItem.innerHTML = `
                <input type="text" placeholder="Description" class="flex-1 px-3 py-2 border border-gray-300 rounded">
                <input type="number" placeholder="Quantité" value="1" class="w-24 px-3 py-2 border border-gray-300 rounded">
                <input type="number" placeholder="Prix" step="0.01" class="w-32 px-3 py-2 border border-gray-300 rounded">
                <button type="button" onclick="this.parentElement.remove()" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">X</button>
            `;
            itemsList.appendChild(newItem);
        }

        function loadPatientsList() {
            fetch('<?php echo APP_URL; ?>api/patients/list')
                .then(r => r.json())
                .then(data => {
                    const select = document.getElementById('patientSelect');
                    if (data.data) {
                        data.data.forEach(p => {
                            const option = document.createElement('option');
                            option.value = p.id;
                            option.textContent = `${p.full_name} (${p.patient_number})`;
                            select.appendChild(option);
                        });
                    }
                });
        }

        // Charger les factures
        function loadInvoices() {
            fetch('<?php echo APP_URL; ?>api/invoices/list')
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('invoicesTable');
                    const noResults = document.getElementById('noResults');
                    
                    if (data.data && data.data.length > 0) {
                        tbody.innerHTML = data.data.map(inv => {
                            const statusColors = {
                                'Payée': 'bg-green-100 text-green-800',
                                'Partiellement payée': 'bg-yellow-100 text-yellow-800',
                                'Émise': 'bg-blue-100 text-blue-800',
                                'Annulée': 'bg-red-100 text-red-800'
                            };
                            return `
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-3 text-sm font-medium text-gray-800">${inv.invoice_number}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">${inv.patient_name}</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">${new Date(inv.invoice_date).toLocaleDateString('fr-FR')}</td>
                                    <td class="px-6 py-3 text-sm font-semibold text-gray-800">${parseFloat(inv.total_amount).toFixed(2)} CDF</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">${parseFloat(inv.amount_paid || 0).toFixed(2)} CDF</td>
                                    <td class="px-6 py-3 text-sm text-gray-700">${parseFloat(inv.amount_due || 0).toFixed(2)} CDF</td>
                                    <td class="px-6 py-3 text-sm">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold ${statusColors[inv.status] || 'bg-gray-100 text-gray-800'}">
                                            ${inv.status}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm">
                                        <button class="text-blue-600 hover:text-blue-700 mr-3">Voir</button>
                                        <button class="text-green-600 hover:text-green-700">PDF</button>
                                    </td>
                                </tr>
                            `;
                        }).join('');
                        noResults.style.display = 'none';
                    } else {
                        tbody.innerHTML = '';
                        noResults.style.display = 'block';
                    }
                });
        }

        function filterInvoices() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const status = document.getElementById('statusFilter').value;

            let url = '<?php echo APP_URL; ?>api/invoices/list';
            const params = new URLSearchParams();
            if (dateFrom) params.append('date_from', dateFrom);
            if (dateTo) params.append('date_to', dateTo);
            if (status) params.append('status', status);

            if (params.toString()) url += '?' + params.toString();

            fetch(url)
                .then(r => r.json())
                .then(data => {
                    const tbody = document.getElementById('invoicesTable');
                    const noResults = document.getElementById('noResults');
                    if (data.data && data.data.length > 0) {
                        loadInvoices(); // Rechargement
                    } else {
                        tbody.innerHTML = '';
                        noResults.style.display = 'block';
                    }
                });
        }

        // Soumettre le formulaire
        document.getElementById('invoiceForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            alert('Facture créée (fonction complète à implémenter)');
            closeModal('invoiceModal');
            loadInvoices();
        });

        // Charger les factures au démarrage
        loadInvoices();
    </script>
</body>
</html>
