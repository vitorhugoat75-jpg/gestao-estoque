<header class="header" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <a href="index.php" title="Gestão Estoque Império" class="logo">
        <img src="img/iconeImperio.png" alt="Gestão Estoque Império" style="width: 150px; height: auto; display: block;">
    </a>
    <?php if (basename($_SERVER['PHP_SELF']) !== 'Vermais.php'): ?>
        <nav class="header-nav" style="display: flex; align-items: center; gap: 20px;">
            <div class="search-container">
                <form action="Vermais.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="busca" placeholder="Digite o nome da ração..." required style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; width: 250px;">
                <button type="submit" class="btn-search" style="border: none; cursor: pointer; text-decoration: none; color: #000000; font-weight: bold; background: #ecf6e9; padding: 10px; border-radius: 5px; font-size: inherit; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">Buscar</button>

                </form>
            </div>

        <ul style="display: flex; list-style: none; gap: 15px; margin: 0; padding: 0;">
            
            <li>
                <a href="index.php#produtos-secao" title="Início" style="text-decoration: none; color: #000000; font-weight: bold; background: #ecf6e9; padding: 10px; border-radius: 5px; font-size: inherit; display: inline-block; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">Início</a>
            </li>

            <li>
                <a href="index.php#produtos-secao" title="Estoque" style="text-decoration: none; color: #000000; font-weight: bold; background: #ecf6e9; padding: 10px; border-radius: 5px; font-size: inherit; display: inline-block; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">Estoque</a>
            </li>

            <li>
                <a href="index.php#produtos-secao" title="Produtos" style="text-decoration: none; color: #000000; font-weight: bold; background: #ecf6e9; padding: 10px; border-radius: 5px; font-size: inherit; display: inline-block; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">Produtos</a>
            </li>

            <li>
                <a href="paginas/404.php" title="Fornecedor" style="text-decoration: none; color: #000000; font-weight: bold; background: #ecf6e9; padding: 10px; border-radius: 5px; font-size: inherit; display: inline-block; transition: all 0.1s;" onmouseover="this.style.background='#3a9f35'; this.style.color='#ecf6e9'" onmouseout="this.style.background='#ecf6e9'; this.style.color='#000000'">Fornecedor</a>
            </li>
        </ul>


        </nav>
    <?php endif; ?>
</header>

