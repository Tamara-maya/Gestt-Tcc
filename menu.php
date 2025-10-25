<?php
// /c:/xampp/htdocs/get/menu.php
$title = 'GESTT - Menu';
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="css/menu.css">
    <title><?= htmlspecialchars($title) ?></title>

</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">GESTT</div>

            <nav class="nav" role="navigation">
                <a href="menu.php" class="item active"><i>🏠</i><span>MENU.</span></a>
                <a href="#" class="item"><i>📈</i><span>MOVIMENTO</span></a>
                <a href="#" class="item"><i>📋</i><span>METAS</span></a>
                <a href="#" class="item"><i>👤</i><span>CONTA</span></a>
                <a href="#" class="item"><i>⚙️</i><span>CATEGORIAS</span></a>
            </nav>

            <div class="promo" aria-hidden="true">
                <strong>AVALIAÇÃO</strong>
                <p style="opacity:.85;margin-top:10px;font-size:12px">QUER CONHECER MAIS SOBRE NÓS ENTRE NO LINK ABAIXO...</p>
                <div style="margin-top:12px;opacity:.9">› › ›</div>
            </div>
        </aside>

        <main class="main">
            <div class="topbar">
                <div class="left-title">Dashboard</div>
                <div class="top-controls">
                    <div class="icon" title="Mensagens">💬</div>
                    <div class="icon" title="Notificações">🔔</div>

                    <div class="profile-dropdown">
                        <button class="profile-btn" id="profileBtn">
                            <div class="profile-avatar">A</div>
                            <span class="profile-name">Arlei Júnior</span>
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="dropdown-menu" id="dropdownMenu">
                            <a href="#" class="dropdown-item">
                                <span class="item-icon">👤</span>
                                <span>Meu perfil</span>
                            </a>
                            <a href="#" class="dropdown-item">
                                <span class="item-icon">⚙️</span>
                                <span>Configurações</span>
                            </a>
                            <a href="#" class="dropdown-item">
                                <span class="item-icon">🚪</span>
                                <span>Sair</span>
                            </a>
                        </div>
                    </div>
                    <script>
                        document.getElementById('profileBtn').addEventListener('click', function(e) {
                            e.stopPropagation();
                            document.getElementById('dropdownMenu').classList.toggle('show');
                        });

                        document.addEventListener('click', function() {
                            document.getElementById('dropdownMenu').classList.remove('show');
                        });
                    </script>
                </div>
            </div>

            <section class="cards" aria-label="Conteúdo principal">


                <div class="summary-cards" role="region" aria-label="Visão geral">
                    <article class="summary-card">
                        <div class="meta">
                            <span class="label">Saldo atual</span>
                            <span class="value">R$ 0,00</span>
                        </div>
                        <div class="sc-icon sc-blue" aria-hidden="true">🏦</div>
                    </article>

                    <article class="summary-card" onclick="window.location.href='receitas.php'" style="cursor: pointer;">
                        <div class="meta">
                            <span class="label">Receitas</span>
                            <span class="value">R$ 0,00</span>
                        </div>
                        <div class="sc-icon sc-green" aria-hidden="true">⬆</div>
                    </article>

                    <article class="summary-card">
                        <div class="meta">
                            <span class="label">Despesas</span>
                            <span class="value">R$ 0,00</span>
                        </div>
                        <div class="sc-icon sc-red" aria-hidden="true">⬇</div>
                    </article>


                </div>
                <div class="financial-control-card">
                    <div class="calendar-section">
                        <div class="year-selector">
                            <button class="year-nav-btn" id="prevYear" aria-label="Ano anterior">‹</button>
                            <button class="current-year-btn" id="currentYearBtn">
                                <span id="currentMonthYear">Out 2025</span>
                                <span class="dropdown-arrow-year">▼</span>
                            </button>
                            <button class="year-nav-btn" id="nextYear" aria-label="Próximo ano">›</button>
                        </div>
                        
                        <div class="months-grid" id="monthsGrid" style="display: none;">
                            <button class="month-btn" data-month="0">Jan</button>
                            <button class="month-btn" data-month="1">Fev</button>
                            <button class="month-btn" data-month="2">Mar</button>
                            <button class="month-btn" data-month="3">Abr</button>
                            <button class="month-btn" data-month="4">Mai</button>
                            <button class="month-btn" data-month="5">Jun</button>
                            <button class="month-btn" data-month="6">Jul</button>
                            <button class="month-btn" data-month="7">Ago</button>
                            <button class="month-btn" data-month="8">Set</button>
                            <button class="month-btn" data-month="9">Out</button>
                            <button class="month-btn" data-month="10">Nov</button>
                            <button class="month-btn" data-month="11">Dez</button>
                        </div>
                    </div>

                    <div class="transactions-section">
                        <div class="table-container">
                            <table class="transactions-table">
                                <thead>
                                    <tr>
                                        <th>Situação</th>
                                        <th>Data <span class="sort-icon">↓</span></th>
                                        <th>Descrição</th>
                                        <th>Categoria</th>
                                        <th>Conta</th>
                                        <th>Valor</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="transactionsBody">
                                    <!-- Dados serão inseridos via JS -->
                                </tbody>
                            </table>
                        </div>

                        <div class="balance-footer">
                            <span class="balance-label">Saldo Previsto Final do Dia</span>
                            <span class="balance-value" id="balanceValue">R$ 0,00</span>
                        </div>

                        <div class="pagination-controls">
                            <span class="pagination-info">Linhas por página:</span>
                            <select class="per-page-select" id="perPageSelect">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50" selected>50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="pagination-info" id="paginationInfo">1-3 de 3</span>
                            <div class="pagination-buttons">
                                <button class="pagination-btn" id="firstPage" aria-label="Primeira página">⟨⟨</button>
                                <button class="pagination-btn" id="prevPage" aria-label="Página anterior">‹</button>
                                <button class="pagination-btn" id="nextPage" aria-label="Próxima página">›</button>
                                <button class="pagination-btn" id="lastPage" aria-label="Última página">⟩⟩</button>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                .financial-control-card {
                    background: white;
                    border-radius: 16px;
                    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
                    margin-top: 24px;
                    overflow: hidden;
                }

                .calendar-section {
                    padding: 32px 32px 24px;
                    border-bottom: 1px solid #e9ecef;
                }

                .year-selector {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 20px;
                    margin-bottom: 24px;
                }

                .year-nav-btn {
                    background: transparent;
                    border: 2px solid #7b2ff7;
                    color: #7b2ff7;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    font-size: 20px;
                    cursor: pointer;
                    transition: all 0.3s ease;
                }

                .year-nav-btn:hover {
                    background: #7b2ff7;
                    color: white;
                }

                .current-year-btn {
                    background: white;
                    border: 2px solid #7b2ff7;
                    color: #7b2ff7;
                    padding: 10px 24px;
                    border-radius: 24px;
                    font-size: 18px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    font-family: 'Poppins', sans-serif;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    min-width: 140px;
                    justify-content: center;
                }

                .current-year-btn:hover {
                    background: #7b2ff7;
                    color: white;
                }

                .dropdown-arrow-year {
                    font-size: 12px;
                    transition: transform 0.3s ease;
                }

                .current-year-btn.open .dropdown-arrow-year {
                    transform: rotate(180deg);
                }

                .months-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(70px, 1fr));
                    gap: 12px;
                    max-width: 900px;
                    margin: 0 auto;
                    margin-top: 16px;
                    animation: slideDown 0.3s ease;
                }

                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .month-btn {
                    background: white;
                    border: 2px solid #e9ecef;
                    color: #555;
                    padding: 12px 16px;
                    border-radius: 24px;
                    font-size: 14px;
                    font-weight: 500;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    font-family: 'Poppins', sans-serif;
                }

                .month-btn:hover {
                    border-color: #7b2ff7;
                    color: #7b2ff7;
                    transform: translateY(-2px);
                }

                .month-btn.active {
                    background: #7b2ff7;
                    border-color: #7b2ff7;
                    color: white;
                }

                .transactions-section {
                    padding: 0;
                }

                .table-container {
                    overflow-x: auto;
                }

                .transactions-table {
                    width: 100%;
                    border-collapse: collapse;
                }

                .transactions-table thead {
                    background: #f8f9fa;
                }

                .transactions-table th {
                    padding: 16px 20px;
                    text-align: left;
                    font-size: 13px;
                    font-weight: 600;
                    color: #333;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }

                .sort-icon {
                    margin-left: 4px;
                    font-size: 12px;
                }

                .transactions-table td {
                    padding: 18px 20px;
                    border-bottom: 1px solid #f0f0f0;
                    font-size: 14px;
                    color: #555;
                }

                .status-icon {
                    width: 24px;
                    height: 24px;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 14px;
                }

                .status-icon.completed {
                    background: #27ae60;
                    color: white;
                }

                .status-icon.pending {
                    background: #f39c12;
                    color: white;
                }

                .category-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                }

                .category-icon {
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 16px;
                }

                .category-icon.food {
                    background: #ffe5e5;
                    color: #e74c3c;
                }

                .category-icon.bonus {
                    background: #f0e5ff;
                    color: #7b2ff7;
                }

                .value-positive {
                    color: #27ae60;
                    font-weight: 600;
                }

                .value-negative {
                    color: #e74c3c;
                    font-weight: 600;
                }

                .action-btns {
                    display: flex;
                    gap: 8px;
                }

                .action-btn {
                    background: transparent;
                    border: none;
                    color: #999;
                    cursor: pointer;
                    font-size: 16px;
                    padding: 4px 8px;
                    transition: color 0.3s ease;
                }

                .action-btn:hover {
                    color: #7b2ff7;
                }

                .balance-footer {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 20px 32px;
                    background: #f8f9fa;
                    border-top: 2px solid #e9ecef;
                }

                .balance-label {
                    font-size: 14px;
                    font-weight: 600;
                    color: #555;
                }

                .balance-value {
                    font-size: 18px;
                    font-weight: 700;
                    color: #27ae60;
                }

                .pagination-controls {
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;
                    gap: 16px;
                    padding: 16px 32px;
                    border-top: 1px solid #e9ecef;
                }

                .pagination-info {
                    font-size: 13px;
                    color: #666;
                }

                .per-page-select {
                    padding: 6px 12px;
                    border: 1px solid #e0e0e0;
                    border-radius: 6px;
                    font-size: 13px;
                    cursor: pointer;
                    font-family: 'Poppins', sans-serif;
                }

                .pagination-buttons {
                    display: flex;
                    gap: 4px;
                }

                .pagination-btn {
                    background: transparent;
                    border: none;
                    color: #999;
                    cursor: pointer;
                    font-size: 16px;
                    padding: 6px 10px;
                    transition: color 0.3s ease;
                }

                .pagination-btn:hover:not(:disabled) {
                    color: #7b2ff7;
                }

                .pagination-btn:disabled {
                    opacity: 0.3;
                    cursor: not-allowed;
                }

                @media (max-width: 768px) {
                    .calendar-section {
                        padding: 20px 16px;
                    }

                    .months-grid {
                        grid-template-columns: repeat(4, 1fr);
                        gap: 8px;
                    }

                    .month-btn {
                        padding: 10px 12px;
                        font-size: 13px;
                    }

                    .transactions-table th,
                    .transactions-table td {
                        padding: 12px 10px;
                        font-size: 12px;
                    }

                    .balance-footer,
                    .pagination-controls {
                        padding: 16px;
                        flex-wrap: wrap;
                    }

                    .table-container {
                        overflow-x: scroll;
                    }

                    .transactions-table {
                        min-width: 800px;
                    }
                }

                @media (max-width: 480px) {
                    .months-grid {
                        grid-template-columns: repeat(3, 1fr);
                    }

                    .pagination-controls {
                        font-size: 11px;
                    }
                }
                </style>

                <script>
                const transactionsData = [
                    {
                        status: 'completed',
                        date: '24/10/2025',
                        description: 'Alimentação',
                        category: { name: 'Alimentação', icon: '🍔', color: 'food' },
                        account: 'Carteira',
                        value: -200.00,
                        id: 1
                    },
                    {
                        status: 'completed',
                        date: '24/10/2025',
                        description: 'Bonificação',
                        category: { name: 'Bonificação', icon: '⭐', color: 'bonus' },
                        account: 'Carteira',
                        value: 1500.00,
                        id: 2
                    }
                ];

                const monthNames = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                let currentYear = 2025;
                let currentMonth = 9;

                function updateMonthYearDisplay() {
                    document.getElementById('currentMonthYear').textContent = `${monthNames[currentMonth]} ${currentYear}`;
                }

                document.addEventListener('DOMContentLoaded', function() {
                    initializeCalendar();
                    renderTransactions();
                    setupEventListeners();
                });

                function initializeCalendar() {
                    updateMonthYearDisplay();
                    const monthButtons = document.querySelectorAll('.month-btn');
                    monthButtons[currentMonth].classList.add('active');
                }

                function renderTransactions() {
                    const tbody = document.getElementById('transactionsBody');
                    let balance = 0;
                    
                    let html = '';
                    transactionsData.forEach(transaction => {
                        balance += transaction.value;
                        const statusClass = transaction.status === 'completed' ? 'completed' : 'pending';
                        const valueClass = transaction.value >= 0 ? 'value-positive' : 'value-negative';
                        const valueFormatted = `R$ ${Math.abs(transaction.value).toFixed(2).replace('.', ',')}`;
                        
                        html += `
                            <tr>
                                <td><div class="status-icon ${statusClass}">✓</div></td>
                                <td>${transaction.date}</td>
                                <td>${transaction.description}</td>
                                <td>
                                    <div class="category-badge">
                                        <div class="category-icon ${transaction.category.color}">${transaction.category.icon}</div>
                                        <span>${transaction.category.name}</span>
                                    </div>
                                </td>
                                <td>${transaction.account}</td>
                                <td class="${valueClass}">${valueFormatted}</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="action-btn" title="Editar">✏️</button>
                                        <button class="action-btn" title="Anexar">📎</button>
                                        <button class="action-btn" title="Excluir">🗑️</button>
                                        <button class="action-btn" title="Mais">⋮</button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                    
                    tbody.innerHTML = html;
                    document.getElementById('balanceValue').textContent = `R$ ${balance.toFixed(2).replace('.', ',')}`;
                    document.getElementById('balanceValue').className = balance >= 0 ? 'balance-value value-positive' : 'balance-value value-negative';
                }

                function setupEventListeners() {
                    const yearBtn = document.getElementById('currentYearBtn');
                    const monthsGrid = document.getElementById('monthsGrid');

                    // Toggle do dropdown de meses
                    yearBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const isOpen = monthsGrid.style.display === 'grid';
                        monthsGrid.style.display = isOpen ? 'none' : 'grid';
                        yearBtn.classList.toggle('open');
                    });

                    // Fechar ao clicar fora
                    document.addEventListener('click', function() {
                        monthsGrid.style.display = 'none';
                        yearBtn.classList.remove('open');
                    });

                    // Navegação de ano
                    document.getElementById('prevYear').addEventListener('click', function() {
                        currentYear--;
                        updateMonthYearDisplay();
                    });

                    document.getElementById('nextYear').addEventListener('click', function() {
                        currentYear++;
                        updateMonthYearDisplay();
                    });

                    // Seleção de mês
                    document.querySelectorAll('.month-btn').forEach(btn => {
                        btn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            document.querySelectorAll('.month-btn').forEach(b => b.classList.remove('active'));
                            this.classList.add('active');
                            currentMonth = parseInt(this.dataset.month);
                            updateMonthYearDisplay();
                            monthsGrid.style.display = 'none';
                            yearBtn.classList.remove('open');
                        });
                    });

                    // Paginação
                    document.getElementById('prevPage').disabled = true;
                    document.getElementById('firstPage').disabled = true;
                }
                </script>


                <div id="placeholder" style="margin-top:22px;color:rgba(255,255,255,0.9)"></div>
            </section>
        </main>
    </div>

    <script>
        // pequeno comportamento: alterna ativo no menu
        document.querySelectorAll('.nav .item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.nav .item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>

</html>