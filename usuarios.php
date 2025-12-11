<?php
require_once 'src/auth.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
</head>

<body class="bg-gray-50 pb-20">

    <header class="bg-gray-800 text-white p-6 rounded-b-3xl shadow-lg sticky top-0 z-10">
        <div class="flex justify-between items-center">
            <h1 class="text-xl font-bold">Gestão de Usuários</h1>
            <a href="dashboard.php" class="bg-white/20 p-2 rounded-full">
                <span class="material-icons-round">arrow_back</span>
            </a>
        </div>
    </header>

    <main class="px-4 mt-6">

        <div class="bg-white p-6 rounded-xl shadow-sm mb-6">
            <p class="text-gray-600 text-sm">Área restrita para administradores. Visualize todos os usuários cadastrados
                no sistema.</p>
        </div>

        <h3 class="text-lg font-bold text-gray-800 mb-3">Usuários Cadastrados</h3>
        <div id="usersList" class="space-y-3">
            <p class="text-center text-gray-400">Carregando...</p>
        </div>

    </main>

    <!-- Navbar Inferior -->
    <nav
        class="fixed bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-safe shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-50">
        <a href="dashboard.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
            <span class="material-icons-round">dashboard</span>
            <span class="text-xs mt-1 font-medium">Home</span>
        </a>
        <a href="receitas.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
            <span class="material-icons-round">attach_money</span>
            <span class="text-xs mt-1 font-medium">Receitas</span>
        </a>
        <a href="despesas.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
            <span class="material-icons-round">money_off</span>
            <span class="text-xs mt-1 font-medium">Despesas</span>
        </a>
        <a href="usuarios.php" class="flex flex-col items-center text-gray-800">
            <span class="material-icons-round">people</span>
            <span class="text-xs mt-1 font-medium">Usuários</span>
        </a>
    </nav>

    <script>
        async function loadUsers() {
            try {
                const res = await fetch('/api/list_usuarios.php');
                const data = await res.json();

                const list = document.getElementById('usersList');
                list.innerHTML = '';

                if (data.length === 0) {
                    list.innerHTML = '<p class="text-center text-gray-400 py-4">Nenhum usuário encontrado.</p>';
                    return;
                }

                data.forEach(user => {
                    const roleBadge = user.role === 'admin'
                        ? '<span class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full font-bold">Admin</span>'
                        : '<span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">User</span>';

                    const html = `
                        <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center">
                            <div class="flex items-center">
                                <div class="bg-gray-200 p-2 rounded-full mr-3">
                                    <span class="material-icons-round text-gray-500">person</span>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">${user.nome}</p>
                                    <p class="text-xs text-gray-500">${user.email}</p>
                                </div>
                            </div>
                            <div>
                                ${roleBadge}
                            </div>
                        </div>
                    `;
                    list.innerHTML += html;
                });
            } catch (err) {
                console.error(err);
                alert('Erro ao carregar usuários. Verifique se você é admin.');
            }
        }

        loadUsers();
    </script>
</body>

</html>