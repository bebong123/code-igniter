
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Smart Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --accent: #10b981; /* Emerald Green */
            --glass: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.2);
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0;
            background: 
                radial-gradient(at 0% 100%, hsla(140,40%,15%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 100%, hsla(339,49%,25%,1) 0, transparent 50%);
            background-color: #111827;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #ffffff;
        }

        .reg-panel {
            background: var(--glass);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            padding: 45px 40px; 
            border-radius: 40px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6); 
            width: 100%;
            max-width: 420px; 
            border: 1px solid var(--glass-border);
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: var(--accent);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        h2 { color: #fff; margin: 0 0 8px; font-weight: 800; font-size: 1.9rem; text-align: center; letter-spacing: -1px; }
        p.subtitle { color: rgba(255, 255, 255, 0.5); margin-bottom: 35px; font-size: 0.95rem; text-align: center; }

        .input-group { text-align: left; margin-bottom: 20px; }
        
        label { 
            display: block; 
            font-size: 0.75rem; 
            font-weight: 800; 
            color: rgba(255, 255, 255, 0.7); 
            text-transform: uppercase; 
            letter-spacing: 1px;
            margin-bottom: 8px;
            margin-left: 5px;
        }

        .input-wrapper { position: relative; }
        
        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.3);
        }

        input { 
            width: 100%; 
            padding: 14px 16px 14px 50px; 
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--glass-border);
            border-radius: 18px; 
            box-sizing: border-box; 
            font-size: 0.95rem; 
            color: white;
            transition: all 0.3s ease;
        }

        input:focus { 
            outline: none;
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        input:focus + i { color: var(--accent); }

        button { 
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

        button:hover { 
            background: #059669;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }

        .alert { 
            padding: 14px; 
            border-radius: 16px; 
            font-size: 0.9rem; 
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
        }
        .alert-error { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }
        .alert-success { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }

        .footer { 
            margin-top: 30px; 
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

<div class="reg-panel">
    <div class="brand-icon">
        <i class="bi bi-person-plus-fill"></i>
    </div>
    <h2>Create Account</h2>
    <p class="subtitle">Join the Smart Inventory network</p>

    <?php echo $message; ?>

   <form method="POST" action="<?= site_url('register') ?>">
        <div class="input-group">
            <label>Username</label>
            <div class="input-wrapper">
                <i class="bi bi-person"></i>
                <input type="text" name="username" placeholder="Choose a username" required>
            </div>
        </div>
        
        <div class="input-group">
            <label>Password</label>
            <div class="input-wrapper">
                <i class="bi bi-shield-lock"></i>
                <input type="password" name="password" placeholder="Min. 8 characters" required>
            </div>
        </div>

        <div class="input-group">
            <label>Confirm Password</label>
            <div class="input-wrapper">
                <i class="bi bi-check-all"></i>
                <input type="password" name="confirm_password" placeholder="Repeat password" required>
            </div>
        </div>

        <button type="submit">
            Register Operator <i class="bi bi-arrow-right-short"></i>
        </button>
    </form>

    <div class="footer">
        Already registered? <a href="login">Sign In</a>
    </div>
</div>

</body>
</html>