<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - April Setup</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <style>
        .logout-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .logout-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
        }
        .logout-box h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 24px;
        }
        .logout-box p {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .logout-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .logout-btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-home {
            background-color: #667eea;
            color: white;
        }
        .btn-home:hover {
            background-color: #5568d3;
            transform: translateY(-2px);
        }
        .btn-login {
            background-color: #e9ecef;
            color: #333;
        }
        .btn-login:hover {
            background-color: #dee2e6;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-box">
            <h2>✓ Logout Berhasil</h2>
            <p>Anda telah berhasil keluar dari Admin Panel</p>
            <div class="logout-buttons">
                <a href="index.php" class="logout-btn btn-home">← Kembali ke Halaman Utama</a>
                <a href="login.php" class="logout-btn btn-login">Login Lagi</a>
            </div>
        </div>
    </div>
</body>
</html>
