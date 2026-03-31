<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookza Admin | Eternal Vault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Jost:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { 
            --gold: #d4af37; 
            --dark-bg: #050505; 
            --sidebar-bg: #0a0a0a; 
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body { 
            background-color: var(--dark-bg); 
            font-family: 'Jost', sans-serif; 
            color: #fff; 
            overflow-x: hidden;
        }
        
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(212, 175, 55, 0.1);
            transition: var(--transition);
            z-index: 1100;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            margin-left: 280px;
            transition: var(--transition);
            min-height: 100vh;
            position: relative;
        }

        .mobile-nav {
            display: none;
            background: var(--sidebar-bg);
            padding: 15px 25px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1200;
        }

        .sidebar-brand {
            padding: 40px 20px;
            font-family: 'Cinzel', serif;
            color: var(--gold);
            font-size: 1.6rem;
            text-align: center;
            letter-spacing: 5px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.05);
        }

        .admin-nav { padding: 20px 0; flex-grow: 1; }

        .nav-item-admin {
            padding: 14px 30px;
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.5);
            text-decoration: none !important;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: var(--transition);
            position: relative;
        }

        .nav-item-admin i { font-size: 1.2rem; transition: var(--transition); }

        .nav-item-admin:hover, .nav-item-admin.active {
            color: var(--gold);
            background: rgba(212, 175, 55, 0.03);
        }

        .nav-item-admin::after {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--gold);
            transform: scaleY(0);
            transition: var(--transition);
        }

        .nav-item-admin:hover::after, .nav-item-admin.active::after {
            transform: scaleY(1);
        }

        .nav-item-admin:hover i { transform: translateX(5px); color: var(--gold); }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); } 
            .sidebar.active { transform: translateX(0); box-shadow: 20px 0 50px rgba(0,0,0,0.8); }
            .main-content { margin-left: 0; }
            .mobile-nav { display: flex; }
            
            /* Overlay when sidebar is open */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.7);
                backdrop-filter: blur(4px);
                z-index: 1050;
            }
            .sidebar-overlay.active { display: block; }
        }

        .logout-link { margin-top: auto; border-top: 1px solid rgba(255,0,0,0.1); }
        .logout-link:hover { background: rgba(255, 0, 0, 0.05); }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="overlay"></div>

    <div class="mobile-nav">
        <span style="font-family: 'Cinzel', serif; color: var(--gold); letter-spacing: 2px;">BOOKZA</span>
        <button class="btn text-white p-0" id="sidebarToggle">
            <i class="bi bi-text-right fs-1" style="color: var(--gold);"></i>
        </button>
    </div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">BOOKZA</div>
        <nav class="admin-nav">
            <a href="dashboard.php" class="nav-item-admin"><i class="bi bi-grid-1x2 me-3"></i> Dashboard</a>
            <a href="add_book.php" class="nav-item-admin"><i class="bi bi-plus-lg me-3"></i> Add Product</a>
            <a href="books_gallary.php" class="nav-item-admin"><i class="bi bi-collection me-3"></i> Inventory</a>
            <a href="categories.php" class="nav-item-admin"><i class="bi bi-tags me-3"></i> Categories</a>
            <a href="orders.php" class="nav-item-admin"><i class="bi bi-receipt me-3"></i> Orders</a>
            <a href="manage_promos.php" class="nav-item-admin"> <i class="bi bi-ticket-perforated me-3"></i>   Promos</a>
            <a href="messages.php" class="nav-item-admin"><i class="bi bi-chat-left-dots me-3"></i> Messages</a>
            
            <a href="../pages/logout.php" class="nav-item-admin text-danger logout-link">
                <i class="bi bi-door-open me-3"></i> Exit System
            </a>
        </nav>
    </aside>

    <main class="main-content">

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        toggleBtn.onclick = () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        };

        overlay.onclick = () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        };

        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-item-admin').forEach(link => {
            if(currentPath.includes(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    </script>