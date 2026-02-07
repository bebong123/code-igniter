

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Report — Smart System</title>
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

        .report-container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: var(--glass);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            padding: 50px; 
            border-radius: 40px; 
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            border: 1px solid var(--glass-border);
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header { 
            text-align: center; 
            margin-bottom: 40px; 
        }
        
        .header h2 { font-weight: 800; font-size: 2.2rem; margin: 0; letter-spacing: -1.5px; }
        .header p { color: rgba(255, 255, 255, 0.5); margin-top: 8px; font-weight: 600; font-size: 0.95rem; }

        .top-action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn {
            text-decoration: none;
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.08);
            padding: 12px 20px;
            border-radius: 14px;
            border: 1px solid var(--glass-border);
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .btn-print { background: #0ea5e9; border: none; cursor: pointer; }
        .btn-print:hover { background: #0284c7; box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3); }

        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
            margin-bottom: 40px; 
        }

        .stat-card { 
            text-align: center; 
            padding: 25px; 
            background: rgba(255, 255, 255, 0.05); 
            border-radius: 24px; 
            border: 1px solid var(--glass-border); 
        }

        .stat-card h3 { margin: 0; color: rgba(255, 255, 255, 0.5); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; }
        .stat-card p { margin: 12px 0 0; font-size: 1.8rem; font-weight: 800; color: white; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { 
            background: rgba(255, 255, 255, 0.05); 
            color: rgba(255, 255, 255, 0.7); 
            padding: 18px; 
            text-align: left; 
            font-size: 0.75rem; 
            font-weight: 800; 
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--glass-border);
        }
        td { padding: 18px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-size: 0.95rem; }
        
        .low-stock { color: #f87171; font-weight: 800; background: rgba(239, 68, 68, 0.1); padding: 5px 12px; border-radius: 10px; font-size: 0.75rem; border: 1px solid rgba(239, 68, 68, 0.2); }
        .status-ok { color: #34d399; font-weight: 800; font-size: 0.75rem; background: rgba(16, 185, 129, 0.1); padding: 5px 12px; border-radius: 10px; border: 1px solid rgba(16, 185, 129, 0.2); }

        @media print { 
            body { background: white !important; color: black !important; padding: 0; }
            .report-container { background: white; box-shadow: none; border: none; padding: 0; width: 100%; max-width: 100%; }
            .btn, .top-action-bar { display: none !important; }
            .stat-card { border: 1px solid #ddd; color: black; background: white; }
            .stat-card p, .stat-card h3 { color: black; }
            th { background: #f0f0f0 !important; color: black; border-bottom: 2px solid black; }
            td { border-bottom: 1px solid #ddd; color: black !important; }
        }
    </style>
</head>
<body>

<div class="report-container">
    <div class="header">
        <h2>Inventory Report</h2>
        <p><i class="bi bi-calendar3 me-2"></i>Valuation Data • <?php echo date('F d, Y'); ?></p>
    </div>

    <div class="top-action-bar">
        <a href="<?= site_url('menu') ?>"class="btn"><i class="bi bi-arrow-left"></i> Return to Menu</a>
        <button onclick="window.print()" class="btn btn-print"><i class="bi bi-printer"></i> Print Detailed Report</button>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Unique Products</h3>
            <p><?php echo $summary['total_products'] ?? 0; ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Stock</h3>
            <p><?php echo $summary['total_items'] ?? 0; ?></p>
        </div>
        <div class="stat-card">
            <h3>Net Valuation</h3>
            <p style="color: #f59e0b;">$<?php echo number_format($summary['total_value'] ?? 0, 2); ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
    <?php if (!empty($products) && count($products) > 0): ?>
        <?php foreach($products as $row): 
            $subtotal = $row['quantity'] * $row['price'];
            $isLow = $row['quantity'] < 5;
        ?>
        <tr>
            <td style="font-weight:700;"><?= htmlspecialchars($row['name']); ?></td>
            <td>
                <span style="background: rgba(255,255,255,0.08); padding: 4px 10px; border-radius: 8px;">
                    <?= $row['quantity']; ?>
                </span>
            </td>
            <td>$<?= number_format($row['price'], 2); ?></td>
            <td style="font-weight:700; color: #0ea5e9;">$<?= number_format($subtotal, 2); ?></td>
            <td>
                <?php if($isLow): ?>
                    <span class="low-stock"><i class="bi bi-exclamation-triangle"></i> Low Stock</span>
                <?php else: ?>
                    <span class="status-ok"><i class="bi bi-check2-circle"></i> Healthy</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" style="text-align:center; padding: 40px; color: rgba(255,255,255,0.3);">
                No records found.
            </td>
        </tr>
    <?php endif; ?>
</tbody>
    </table>
</div>

</body>
</html>