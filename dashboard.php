<?php
require_once 'src/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IAFinanceCRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4F46E5">
    <!-- Ícones -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
</head>

<body class="bg-gray-50 pb-20">

    <!-- Header -->
    <header class="bg-indigo-600 text-white p-6 rounded-b-3xl shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-indigo-200 text-sm">Bem-vindo(a),</p>
                <h1 class="text-2xl font-bold"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuário'); ?></h1>
            </div>
            <div class="bg-white/20 p-2 rounded-full">
                <span class="material-icons-round">notifications</span>
            </div>
        </div>

        <!-- Card de Balanço -->
        <div class="bg-white text-gray-800 rounded-2xl p-6 shadow-xl">
            <p class="text-gray-500 text-sm mb-1">Balanço Total</p>
            <h2 class="text-3xl font-bold text-gray-900" id="totalBalance">R$ 0,00</h2>
            <div class="mt-4 flex justify-between">
                <div class="flex items-center">
                    <div class="bg-green-100 p-2 rounded-full mr-3">
                        <span class="material-icons-round text-green-600">arrow_upward</span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Receitas</p>
                        <p class="font-semibold text-green-600" id="totalReceitas">R$ 0,00</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="bg-red-100 p-2 rounded-full mr-3">
                        <span class="material-icons-round text-red-600">arrow_downward</span>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Despesas</p>
                        <p class="font-semibold text-red-600" id="totalDespesas">R$ 0,00</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Conteúdo Principal -->
    <main class="px-4 mt-6 space-y-6">

        <!-- Status da Empresa -->
        <div id="statusBadge" class="hidden w-full p-4 rounded-xl text-center font-bold shadow-sm"></div>

        <!-- Atalhos Rápidos -->
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-3">Acesso Rápido</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="receitas.php"
                    class="bg-white p-4 rounded-xl shadow-sm flex flex-col items-center justify-center hover:bg-gray-50 transition">
                    <div class="bg-green-100 p-3 rounded-full mb-2">
                        <span class="material-icons-round text-green-600">add</span>
                    </div>
                    <span class="font-medium text-gray-700">Nova Receita</span>
                </a>
                <a href="despesas.php"
                    class="bg-white p-4 rounded-xl shadow-sm flex flex-col items-center justify-center hover:bg-gray-50 transition">
                    <div class="bg-red-100 p-3 rounded-full mb-2">
                        <span class="material-icons-round text-red-600">remove</span>
                    </div>
                    <span class="font-medium text-gray-700">Nova Despesa</span>
                </a>
            </div>
        </div>

        <!-- Gráfico Simples (Barras CSS) -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Visão Geral</h3>
            <div class="flex items-end space-x-4 h-32" id="chartContainer">
                <!-- Barras serão inseridas via JS -->
            </div>
            <div class="flex justify-between mt-2 text-xs text-gray-400">
                <span>Receitas</span>
                <span>Despesas</span>
            </div>
        </div>

        <!-- Últimos Lançamentos -->
        <div>
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-bold text-gray-800">Últimos Lançamentos</h3>
                <a href="#" class="text-sm text-indigo-600 font-medium">Ver tudo</a>
            </div>
            <div class="space-y-3" id="recentTransactions">
                <!-- Lista via JS -->
                <p class="text-center text-gray-400 py-4">Carregando...</p>
            </div>
        </div>

    </main>

    <!-- Navbar Inferior -->
    <nav
        class="fixed bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-safe shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-50">
        <a href="dashboard.php" class="flex flex-col items-center text-indigo-600">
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
        <?php if (isAdmin()): ?>
            <a href="usuarios.php" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition">
                <span class="material-icons-round">people</span>
                <span class="text-xs mt-1 font-medium">Usuários</span>
            </a>
        <?php endif; ?>
    </nav>

    <script>
        async function loadDashboardData() {
            try {
                const [receitasRes, despesasRes] = await Promise.all([
                    fetch('/api/list_receitas.php'),
                    fetch('/api/list_despesas.php')
                ]);

                const receitas = await receitasRes.json();
                const despesas = await despesasRes.json();

                // Calcular totais
                const totalReceitas = receitas.reduce((acc, item) => acc + parseFloat(item.valor), 0);
                const totalDespesas = despesas.reduce((acc, item) => acc + parseFloat(item.valor), 0);
                const balance = totalReceitas - totalDespesas;

                // Atualizar UI
                document.getElementById('totalReceitas').textContent = `R$ ${totalReceitas.toFixed(2)}`;
                document.getElementById('totalDespesas').textContent = `R$ ${totalDespesas.toFixed(2)}`;
                document.getElementById('totalBalance').textContent = `R$ ${balance.toFixed(2)}`;

                const balanceEl = document.getElementById('totalBalance');
                if (balance >= 0) {
                    balanceEl.classList.add('text-gray-900');
                    balanceEl.classList.remove('text-red-600');
                } else {
                    balanceEl.classList.add('text-red-600');
                    balanceEl.classList.remove('text-gray-900');
                }

                // Badge de Status
                const statusBadge = document.getElementById('statusBadge');
                statusBadge.classList.remove('hidden');
                if (balance >= 0) {
                    statusBadge.textContent = "Empresa Positiva 🚀";
                    statusBadge.className = "w-full p-4 rounded-xl text-center font-bold shadow-sm bg-green-100 text-green-700 border border-green-200";
                } else {
                    statusBadge.textContent = "Empresa no Vermelho ⚠️";
                    statusBadge.className = "w-full p-4 rounded-xl text-center font-bold shadow-sm bg-red-100 text-red-700 border border-red-200";
                }

                // Gráfico Simples
                const maxVal = Math.max(totalReceitas, totalDespesas) || 1;
                const recHeight = (totalReceitas / maxVal) * 100;
                const despHeight = (totalDespesas / maxVal) * 100;

                document.getElementById('chartContainer').innerHTML = `
                    <div class="w-1/2 bg-green-500 rounded-t-lg transition-all duration-1000" style="height: ${recHeight}%"></div>
                    <div class="w-1/2 bg-red-500 rounded-t-lg transition-all duration-1000" style="height: ${despHeight}%"></div>
                `;

                // Últimos Lançamentos (Merge e Sort)
                const allTransactions = [
                    ...receitas.map(r => ({ ...r, type: 'receita' })),
                    ...despesas.map(d => ({ ...d, type: 'despesa' }))
                ].sort((a, b) => new Date(b.data) - new Date(a.data)).slice(0, 5);

                const listContainer = document.getElementById('recentTransactions');
                listContainer.innerHTML = '';

                if (allTransactions.length === 0) {
                    listContainer.innerHTML = '<p class="text-center text-gray-400 py-4">Nenhuma movimentação recente.</p>';
                } else {
                    allTransactions.forEach(t => {
                        const isReceita = t.type === 'receita';
                        const icon = isReceita ? 'arrow_upward' : 'arrow_downward';
                        const colorClass = isReceita ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100';
                        const sign = isReceita ? '+' : '-';

                        const html = `
                            <div class="bg-white p-4 rounded-xl shadow-sm flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="${colorClass} p-2 rounded-full mr-3">
                                        <span class="material-icons-round text-sm">${icon}</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">${t.descricao}</p>
                                        <p class="text-xs text-gray-500">${t.categoria} • ${new Date(t.data).toLocaleDateString('pt-BR')}</p>
                                    </div>
                                </div>
                                <span class="font-bold ${isReceita ? 'text-green-600' : 'text-red-600'}">
                                    ${sign} R$ ${parseFloat(t.valor).toFixed(2)}
                                </span>
                            </div>
                        `;
                        listContainer.innerHTML += html;
                    });
                }

            } catch (error) {
                console.error('Erro ao carregar dados:', error);
            }
        }

        loadDashboardData();
    </script>
</body>

</html>