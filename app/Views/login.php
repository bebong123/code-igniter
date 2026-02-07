

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Inventory</title>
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #ffffff;
        }

        .glass-panel {
            background: var(--glass);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            padding: 50px 40px; 
            border-radius: 40px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6); 
            width: 100%;
            max-width: 420px; 
            border: 1px solid var(--glass-border);
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .brand-icon {
            width: 70px;
            height: 70px;
            background: var(--accent);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.4);
        }

        h2 { color: #fff; margin: 0 0 8px; font-weight: 800; font-size: 2rem; text-align: center; letter-spacing: -1px; }
        p.desc { color: rgba(255, 255, 255, 0.5); margin-bottom: 40px; font-size: 0.95rem; text-align: center; }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 22px;
        }

        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.3);
            transition: color 0.3s;
        }

        input { 
            width: 100%; 
            padding: 15px 16px 15px 50px; 
            border: 1px solid var(--glass-border); 
            border-radius: 18px; 
            box-sizing: border-box; 
            font-size: 1rem; 
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        input::placeholder { color: rgba(255, 255, 255, 0.2); }

        input:focus { 
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.2);
        }

        input:focus + i { color: var(--accent); }

        button { 
            width: 100%; 
            padding: 18px; 
            background: var(--accent); 
            color: white; 
            border: none; 
            border-radius: 20px; 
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

        button:hover { 
            background: #4338ca;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.4);
        }

        .error { 
            color: #f87171; 
            background: rgba(239, 68, 68, 0.1); 
            padding: 14px; 
            border-radius: 16px; 
            font-size: 0.9rem; 
            margin-bottom: 25px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            text-align: center;
            font-weight: 600;
        }

        .footer { 
            margin-top: 35px; 
            font-size: 0.9rem; 
            color: rgba(255, 255, 255, 0.5); 
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer a { color: #fff; text-decoration: none; font-weight: 800; }
        .footer a:hover { color: var(--accent); }
    </style>
</head>
<body>
    <?php if (session()->getFlashdata('message')): ?>
    <div style="color: #10b981; margin-bottom: 15px;">
        <?= session()->getFlashdata('message') ?>
    </div>
<?php endif; ?>
    <div class="glass-panel">
        <div class="brand-icon">
            <i class="bi bi-shield-lock"></i>
        </div>
        <h2>Welcome Back</h2>
        <p class="desc">System Authentication Required</p>

        <?php if($error): ?>
            <div class="error">
                <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

           <form method="POST" action="<?= site_url('login') ?>">
            <label class="form-label">Username</label>
            <div class="input-wrapper">
                <i class="bi bi-person"></i>
                <input type="text" name="username" placeholder="Enter username" required autofocus>
            </div>
            
            <label class="form-label">Password</label>
            <div class="input-wrapper">
                <i class="bi bi-key"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit">
                Login<i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="footer">
            New here? <a href="register">Create Account</a>
        </div>
    </div>
</body>
</html>