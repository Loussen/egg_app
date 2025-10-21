<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Egg Clicker Game')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Arial', sans-serif;
        }
        .game-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        .coin-display {
            background: linear-gradient(45deg, #FFD700, #FFA500);
            color: #333;
            border-radius: 15px;
            padding: 10px 20px;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }
        .egg-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
            transition: transform 0.1s ease;
        }
        .egg-container:hover {
            transform: scale(1.05);
        }
        .egg-container:active {
            transform: scale(0.95);
        }
        .egg-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(45deg, #FFB6C1, #FFC0CB);
            border: 3px solid #FF69B4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #FF1493;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }
        .egg-broken {
            background: linear-gradient(45deg, #8B4513, #A0522D);
            border-color: #654321;
            color: #FFFFFF;
        }
        .egg-locked {
            opacity: 0.5;
            filter: grayscale(100%);
        }
        .progress-bar {
            background: linear-gradient(90deg, #4CAF50, #45a049);
            border-radius: 10px;
            height: 8px;
            transition: width 0.3s ease;
        }
        .unlock-btn {
            background: linear-gradient(45deg, #FF6B6B, #FF8E53);
            border: none;
            border-radius: 25px;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .unlock-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(45deg, #4CAF50, #45a049);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        .notification.show {
            transform: translateX(0);
        }
        .egg-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .egg-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-8">
                <div class="game-container p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="text-center flex-grow-1 mb-0">
                            <i class="fas fa-egg text-warning"></i> Egg Clicker Game
                        </h1>
                        <div class="coin-display">
                            <i class="fas fa-coins"></i>
                            <span id="user-coins">{{ $user->coins ?? 0 }}</span> Coins
                        </div>
                    </div>
                    
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <div id="notification" class="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-text"></span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Show notification
        function showNotification(message) {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notification-text');
            
            notificationText.textContent = message;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Update coin display
        function updateCoins(coins) {
            document.getElementById('user-coins').textContent = coins;
        }
    </script>
    
    @yield('scripts')
</body>
</html>
