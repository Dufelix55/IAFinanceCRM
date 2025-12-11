<?php
require_once 'src/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
</head>

<body class="bg-gray-50 pb-20">

    <header class="bg-green-600 text-white p-6 rounded-b-3xl shadow-lg sticky top-0 z-10">
        <div class="flex justify-between items-center">
            <h1 class="text-xl font-bold">Minhas Receitas</h1>
            <a href="dashboard.php" class="bg-white/20 p-2 rounded-full">
                <span class="material-icons-round">arrow_back</span>
            </a>
        </div>
    </header>

    <main class="px-4 mt-6">

        <!-- Formulário de Adição -->
        <div class="bg-white p-6 rounded-xl shadow-sm mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Nova Receita</h2>
            <form id="receitaForm" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase">Descrição</label>
                    <input type="text" name="descricao" required
                        class="w-full border-b border-gray-300 py-2 focus:outline-none focus:border-green-500 transition">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Valor (R$)</label>
                        <input type="number" step="0.01" name="valor" required
                            class="w-full border-b border-gray-300 py-2 focus:outline-none focus:border-green-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase">Data</label>
                        <input type="date" name="data" required
                            class="w-full border-b border-gray-300 py-2 focus:outline-none focus:border-green-500 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 uppercase">Categoria</label>
                    <select name="categoria"
                        class="w-full border-b border-gray-300 py-2 focus:outline-none focus:border-green-500 transition bg-transparent">
                        <option value="Vendas">Vendas</option>
                        <option value="Serviços">Serviços</option>
                        <option value="Salário">Salário</option>
                        <option value="Investimentos">Investimentos</option>
                        <option value="Outros">Outros</option>
                    </select>
                </div>
                <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-lg font-bold shadow-md hover:bg-green-700 transition transform active:scale-95">
                    Adicionar Receita
                </button>
            </form>
        </div>

        <!-- Lista de Receitas -->
        <h3 class="text-lg font-bold text-gray-800 mb-3">Histórico</h3>
        <div id="receitasList" class="space-y-3">
            <!-- Items via JS -->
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
        <a href="receitas.php" class="flex flex-col items-center text-green-600">
            <span class="material-icons-round">attach_money</span>
            <span class="text-xs mt-1 font-medium">Receitas</span>
        </a>
        <a href="despesas.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
            <span class="material-icons-round">money_off</span>
            <span class="text-xs mt-1 font-medium">Despesas</span>
        </a>
        <?php if (isAdmin()): ?>
            <a href="usuarios.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
                <span class="material-icons-round">people</span>
                <span class="text-xs mt-1 font-medium">Usuários</span>
            </a>
        <?php endif; ?>
    </nav>

    <script>
        const form = document.getElementById('receitaForm');
        const list = document.getElementById('receitasList');

        async function loadReceitas() {
            const res = await fetch('/api/list_receitas.php');
            const data = await res.json();

            list.innerHTML = '';
            if (data.length === 0) {
                list.innerHTML = '<p class="text-center text-gray-400 py-4">Nenhuma receita encontrada.</p>';
                return;
            }

            data.forEach(item => {
                const html = `
                    <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800">${item.descricao}</p>
                            <p class="text-xs text-gray-500">${item.categoria} • ${new Date(item.data).toLocaleDateString('pt-BR')}</p>
                        </div>
                        <div class="flex items-center">
                            <span class="font-bold text-green-600 mr-3">R$ ${parseFloat(item.valor).toFixed(2)}</span>
                            <button onclick="deleteReceita(${item.id})" class="text-gray-300 hover:text-red-500 transition">
                                <span class="material-icons-round text-sm">delete</span>
                            </button>
                        </div>
                    </div>
                `;
                list.innerHTML += html;
            });
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            try {
                const res = await fetch('/api/create_receita.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                if (res.ok) {
                    form.reset();
                    loadReceitas();
                    alert('Receita adicionada!');
                } else {
                    alert('Erro ao adicionar receita');
                }
            } catch (err) {
                console.error(err);
            }
        });

        async function deleteReceita(id) {
            if (!confirm('Excluir esta receita?')) return;

            try {
                const res = await fetch('/api/delete_receita.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id })
                });
                if (res.ok) loadReceitas();
            } catch (err) {
                console.error(err);
            }
        }

        loadReceitas();
    </script>
</body>

</html>