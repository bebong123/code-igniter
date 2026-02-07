<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Smart Inventory</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --accent: #4f46e5;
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
            background-attachment: fixed;
            min-height: 100vh;
            color: #ffffff;
            padding: 40px 20px;
        }

        /* Layout Components */
        .container { max-width: 1100px; margin: auto; animation: fadeIn 0.8s ease; }
        
        .header { 
            background: rgba(255, 255, 255, 0.05); 
            backdrop-filter: blur(15px);
            padding: 25px 45px; 
            border-radius: 24px;
            border: 1px solid var(--glass-border);
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            margin-bottom: 50px;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 25px;
            margin: 0;
            font-weight: 800;
            font-size: 1.8rem;
        }

        /* Interactive Elements */
        .action-bar { display: flex; gap: 20px; margin-bottom: 40px; }
        
        .btn { 
            padding: 14px 28px; 
            border-radius: 18px; 
            text-decoration: none; 
            font-weight: 700; 
            font-size: 0.9rem; 
            transition: 0.3s; 
            display: inline-flex; 
            align-items: center; 
            gap: 12px;
            border: 1px solid var(--glass-border);
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }
        
        .btn:hover { background: rgba(255, 255, 255, 0.15); transform: translateY(-3px); }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.2);
        }

        /* Glass Table */
        .table-container {
            background: var(--glass);
            backdrop-filter: blur(25px);
            border-radius: 30px;
            border: 1px solid var(--glass-border);
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        table { width: 100%; border-collapse: collapse; }
        th { 
            background: rgba(255, 255, 255, 0.05);
            padding: 25px; 
            text-align: left; 
            color: rgba(255, 255, 255, 0.6); 
            font-weight: 800; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 1px;
            border-bottom: 1px solid var(--glass-border);
        }

        td { padding: 22px 25px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }

        /* Status Badges */
        .badge { 
            padding: 8px 16px; 
            border-radius: 12px; 
            font-size: 0.85rem; 
            font-weight: 700; 
            text-decoration: none; 
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .badge-edit { background: rgba(56, 189, 248, 0.1); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); }
        .badge-delete { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }
        .badge:hover { opacity: 0.8; }

        .price-text { color: #10b981; font-weight: 700; }
        .total-text { color: #f59e0b; font-weight: 700; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.15); color: #34d399; padding: 15px; border-radius: 18px; border: 1px solid rgba(16, 185, 129, 0.2); margin-bottom: 20px; text-align: center; font-weight: 700;">
            <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.15); color: #f87171; padding: 15px; border-radius: 18px; border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 20px; text-align: center; font-weight: 700;">
            <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    </div>

    <div class="container">
        <header class="header">
            <h2 class="header-title">
                <i class="bi bi-box-seam" style="color:#0ea5e9;"></i> 
                Inventory
            </h2>
            <a href="<?= site_url('logout') ?>" class="btn btn-logout">
                <i class="bi bi-power"></i> Logout
            </a>
        </header>

        <div class="action-bar">
            <a href="<?= site_url('menu') ?>" class="btn">
                <i class="bi bi-house-door"></i> Menu
            </a>
            <a href="<?= site_url('add_product') ?>" class="btn">
                <i class="bi bi-plus-circle"></i> Add Product
            </a>
            <a href="<?= site_url('reports') ?>" class="btn">
                <i class="bi bi-bar-chart-line"></i> Reports
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Stock Level</th>
                        <th>Unit Price</th>
                        <th>Total Value</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach($products as $row): ?>
                        <tr>
                            <td style="font-weight:700;"><?= esc($row['name']); ?></td>
                            <td>
                                <span style="background: rgba(255,255,255,0.1); padding: 6px 14px; border-radius: 10px;">
                                    <?= $row['quantity']; ?>
                                </span>
                            </td>
                            <td class="price-text">$<?= number_format($row['price'], 2); ?></td>
                            <td class="total-text">$<?= number_format($row['quantity'] * $row['price'], 2); ?></td>
                            <td>
                                <a href="<?= site_url('edit_product/' . $row['id']); ?>" class="badge badge-edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= site_url('dashboard?delete=' . $row['id']); ?>" 
                                   class="badge badge-delete" 
                                   onclick="return confirm('Archive this product?')">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 60px; color: rgba(255,255,255,0.3);">
                                <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                No products found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>