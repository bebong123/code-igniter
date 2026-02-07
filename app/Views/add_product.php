

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Smart Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --accent: #10b981; /* Green accent for "Adding/Creation" */
            --glass: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.2);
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

        .form-panel {
            background: var(--glass);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            padding: 50px 40px;
            border-radius: 40px;
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        h2 { 
            font-weight: 800; 
            font-size: 2.1rem; 
            letter-spacing: -1.5px; 
            text-align: center; 
            margin: 0 0 10px;
        }

        .subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
            margin-bottom: 35px;
        }

        .input-group { margin-bottom: 22px; }
        
        label { 
            display: block; 
            font-size: 0.75rem; 
            font-weight: 800; 
            color: rgba(255, 255, 255, 0.6); 
            text-transform: uppercase; 
            letter-spacing: 1.2px;
            margin-bottom: 10px;
            margin-left: 5px;
        }

        input { 
            width: 100%; 
            padding: 15px 20px; 
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 18px; 
            box-sizing: border-box; 
            font-size: 1rem; 
            color: white;
            transition: all 0.3s ease;
        }

        input::placeholder { color: rgba(255, 255, 255, 0.2); }

        input:focus { 
            outline: none;
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .btn-save { 
            width: 100%; 
            padding: 16px; 
            background: var(--accent); 
            color: white; 
            border: none; 
            border-radius: 18px; 
            cursor: pointer; 
            font-weight: 800; 
            font-size: 1rem;
            margin-top: 10px;
            transition: all 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-save:hover { 
            background: #059669;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        }

        .alert { 
            padding: 15px; 
            border-radius: 18px; 
            font-size: 0.9rem; 
            margin-bottom: 25px; 
            text-align: center;
            font-weight: 700;
        }
        .alert-success { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
        .alert-error { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }

        .nav-links { 
            margin-top: 35px; 
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
        }

        .nav-links a { 
            text-decoration: none; 
            color: rgba(255, 255, 255, 0.5); 
            font-size: 0.8rem; 
            font-weight: 700; 
            display: flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .nav-links a:hover { color: #fff; }
    </style>
</head>
<body>

<div class="form-panel">
    <h2>Add New Item</h2>
    <p class="subtitle">Enter product specifications to update stock.</p>
    
    <?= $message ?? '' ?>

    <form action="<?= site_url('add_product') ?>" method="POST">
        <div class="input-group">
            <label><i class="bi bi-tag"></i> Product Name</label>
            <input type="text" name="name" placeholder="e.g. MacBook Pro M3" required>
        </div>
        
        <div class="input-group">
            <label><i class="bi bi-stack"></i> Initial Quantity</label>
            <input type="number" name="qty" placeholder="0" min="0" required>
        </div>
        
        <div class="input-group">
            <label><i class="bi bi-currency-dollar"></i> Unit Price ($)</label>
            <input type="number" step="0.01" name="price" placeholder="0.00" min="0" required>
        </div>
        
        <button type="submit" class="btn-save">
            <i class="bi bi-plus-circle-fill"></i> Add to Inventory
        </button>
    </form>

    <div class="nav-links">
        <a href="<?= site_url('menu') ?>"><i class="bi bi-house-door"></i> Menu</a>
        <a href="<?= site_url('dashboard') ?>"><i class="bi bi-box-seam"></i> View Stock</a>
    </div>
</div>

</body>
</html>