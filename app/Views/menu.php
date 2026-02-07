


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Menu — Smart Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --accent: #4f46e5;
            /* Ultra-transparent glass white */
            --glass: rgba(255, 255, 255, 0.15); 
            --item-glass: rgba(255, 255, 255, 0.1);
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0;
            background: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-color: #111827;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #ffffff;
        }

        .dashboard-panel {
            background: var(--glass);
            /* Deep blur is essential for semi-transparent cards */
            backdrop-filter: blur(30px) saturate(150%);
            -webkit-backdrop-filter: blur(30px) saturate(150%);
            
            width: 95%;
            max-width: 760px;
            padding: 60px 45px;
            border-radius: 40px;
            
            /* Defined border makes the glass edge visible */
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); 
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2 { color: #fff; margin: 0 0 12px; font-weight: 800; font-size: 2.4rem; letter-spacing: -1.5px; }
        p.subtitle { color: rgba(255, 255, 255, 0.6); margin-bottom: 50px; font-size: 1rem; max-width: 450px; margin: 0 auto 50px; }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 20px;
            background: var(--item-glass);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .menu-item:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--item-color);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .icon-box {
            width: 75px;
            height: 75px;
            background: var(--item-bg);
            color: var(--item-color);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin-bottom: 22px;
            transition: all 0.3s;
        }

        /* Hover Effect for Icons */
        .menu-item:hover .icon-box {
            background: var(--item-color);
            color: #fff;
            transform: scale(1.1);
        }

        .menu-item span { font-weight: 800; color: #fff; font-size: 1.15rem; margin-bottom: 6px; }
        .menu-item p { font-size: 0.85rem; color: rgba(255, 255, 255, 0.5); margin: 0; font-weight: 500; }

        .logout-container { margin-top: 55px; padding-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.1); }
        .logout-link { color: rgba(255,255,255,0.6); text-decoration: none; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 10px; padding: 12px 24px; border-radius: 50px; transition: all 0.3s; }
        .logout-link:hover { color: #ef4444; background: rgba(239, 68, 68, 0.1); }

        /* Synchronized Colors and Items */
        .inv-card { --item-color: #0ea5e9; --item-bg: rgba(14, 165, 233, 0.15); }
        .add-card { --item-color: #10b981; --item-bg: rgba(16, 185, 129, 0.15); }
        .rep-card { --item-color: #f59e0b; --item-bg: rgba(245, 158, 11, 0.15); }
    </style>
</head>
<body>

<div class="dashboard-panel">
    <div class="brand-pill"><i class="bi bi-grid-fill me-2"></i> Command Center</div>
    
    <h2>Smart Inventory</h2>
    <p class="subtitle">Efficiently manage your stock, track products, and generate analytical reports in real-time.</p>
    
    <div class="menu-grid">
    <a href="<?= site_url('dashboard') ?>" class="menu-item inv-card">
        <div class="icon-box"><i class="bi bi-box-seam"></i></div>
        <span>Inventory</span>
        <p>Live stock monitoring</p>
    </a>

    <a href="<?= site_url('add_product') ?>" class="menu-item add-card">
        <div class="icon-box"><i class="bi bi-plus-circle"></i></div>
        <span>Products</span>
        <p>Register new items</p>
    </a>

    <a href="<?= site_url('reports') ?>" class="menu-item rep-card">
        <div class="icon-box"><i class="bi bi-bar-chart-line"></i></div>
        <span>Report</span>
        <p>Generate value reports</p>
    </a>
</div>

<div class="logout-container">
    <a href="<?= site_url('logout') ?>" class="logout-link">
        <i class="bi bi-power"></i> Terminate Session
    </a>
</div>

</body>
</html>