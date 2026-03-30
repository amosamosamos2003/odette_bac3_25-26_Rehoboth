<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?php echo HOSPITAL_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-2xl p-8">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800"><?php echo HOSPITAL_NAME; ?></h1>
                <p class="text-gray-600 text-sm mt-1">Système de Gestion de Facturation</p>
            </div>

            <!-- Form -->
            <form id="loginForm" class="space-y-4">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Identifiant</label>
                    <input type="text" id="username" name="username" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" 
                           placeholder="Entrez votre identifiant" required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition" 
                           placeholder="Entrez votre mot de passe" required>
                </div>

                <!-- Error/Success Messages -->
                <div id="alertMessage" style="display: none;" class="p-3 rounded-lg text-sm"></div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold py-2 rounded-lg hover:shadow-lg transition transform hover:scale-105">
                    Se connecter
                </button>
            </form>

            <!-- Footer -->
            <p class="text-center text-gray-600 text-xs mt-6">
                © 2024 <?php echo HOSPITAL_NAME; ?>. Tous les droits réservés.
            </p>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const alertDiv = document.getElementById('alertMessage');

            try {
                const response = await fetch('<?php echo APP_URL; ?>api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    alertDiv.className = 'p-3 rounded-lg text-sm bg-green-100 text-green-700 border border-green-300';
                    alertDiv.textContent = 'Connexion réussie. Redirection...';
                    alertDiv.style.display = 'block';
                    
                    setTimeout(() => {
                        window.location.href = '<?php echo APP_URL; ?>dashboard';
                    }, 1500);
                } else {
                    alertDiv.className = 'p-3 rounded-lg text-sm bg-red-100 text-red-700 border border-red-300';
                    alertDiv.textContent = data.message || 'Erreur de connexion';
                    alertDiv.style.display = 'block';
                }
            } catch (error) {
                alertDiv.className = 'p-3 rounded-lg text-sm bg-red-100 text-red-700 border border-red-300';
                alertDiv.textContent = 'Erreur réseau. Veuillez réessayer.';
                alertDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>
