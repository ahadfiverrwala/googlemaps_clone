<?php
session_start();
include 'db.php';

// Check if user is logged in, if not redirect to landing page
if (!isset($_SESSION['user_id'])) {
    header('Location: landing.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MapExplorer - Ultra Premium Navigation</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=SF+Pro+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-white: #ffffff;
            --off-white: #fafafa;
            --light-grey: #f5f5f7;
            --medium-grey: #e5e5e7;
            --soft-grey: #d2d2d7;
            --accent-blue: #007aff;
            --accent-green: #34c759;
            --pastel-purple: #af52de;
            --pastel-pink: #ff2d92;
            --text-primary: #1d1d1f;
            --text-secondary: #6e6e73;
            --glass-white: rgba(255, 255, 255, 0.8);
            --glass-light: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 16px 64px rgba(0, 0, 0, 0.15);
            --shadow-glow: 0 0 20px rgba(0, 122, 255, 0.3);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'SF Pro Display', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--off-white) 0%, var(--light-grey) 50%, var(--medium-grey) 100%);
            color: var(--text-primary);
            overflow-x: hidden;
            position: relative;
            font-weight: 400;
            letter-spacing: -0.01em;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(52, 199, 89, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(0, 122, 255, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(175, 82, 222, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        
        @keyframes softGlow {
            0%, 100% { 
                box-shadow: var(--shadow-soft), var(--shadow-glow);
            }
            50% { 
                box-shadow: var(--shadow-medium), 0 0 30px rgba(0, 122, 255, 0.4);
            }
        }
        
        @keyframes slideDown {
            from { 
                transform: translateY(-100%); 
                opacity: 0; 
                backdrop-filter: blur(0px);
            }
            to { 
                transform: translateY(0); 
                opacity: 1; 
                backdrop-filter: blur(20px);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .navbar {
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            color: var(--text-primary);
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-soft);
            position: relative;
            z-index: 1000;
            border-bottom: 1px solid var(--glass-border);
            animation: slideDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 600;
            cursor: pointer;
            color: var(--text-primary);
            position: relative;
            z-index: 2;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: -0.02em;
        }
        
        .logo:hover {
            transform: translateY(-1px);
            color: var(--accent-blue);
        }
        
        .logo i {
            margin-right: 12px;
            color: var(--accent-blue);
            font-size: 22px;
            transition: all 0.3s ease;
        }
        
        .logo:hover i {
            transform: rotate(5deg);
            color: var(--accent-green);
        }
        
        .search-container {
            flex-grow: 1;
            margin: 0 32px;
            position: relative;
            z-index: 2;
            max-width: 520px;
        }
        
        .search-box {
            width: 100%;
            padding: 14px 20px 14px 48px;
            border-radius: 16px;
            border: 1.5px solid var(--glass-border);
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            box-shadow: var(--shadow-soft);
            font-size: 15px;
            font-weight: 400;
            outline: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }
        
        .search-box::placeholder {
            color: var(--text-secondary);
            font-weight: 400;
        }
        
        .search-container::before {
            content: '\f002';
            font-family: 'Font Awesome 6 Free';
            font-weight: 400;
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 14px;
            z-index: 3;
            transition: all 0.3s ease;
        }
        
        .search-box:focus {
            border-color: var(--accent-blue);
            box-shadow: var(--shadow-medium), var(--shadow-glow);
            transform: translateY(-1px);
        }
        
        .search-box:focus + .search-container::before,
        .search-container:focus-within::before {
            color: var(--accent-blue);
        }
        
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-medium);
            margin-top: 8px;
            max-height: 320px;
            overflow-y: auto;
            display: none;
            z-index: 1001;
            animation: fadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .search-result-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--glass-border);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            color: var(--text-primary);
            font-weight: 400;
            font-size: 14px;
            letter-spacing: -0.01em;
        }
        
        .search-result-item:hover {
            background: linear-gradient(135deg, rgba(0, 122, 255, 0.08), rgba(52, 199, 89, 0.04));
            transform: translateX(4px);
            border-left: 2px solid var(--accent-blue);
            color: var(--accent-blue);
        }
        
        .search-result-item:last-child {
            border-bottom: none;
            border-radius: 0 0 16px 16px;
        }
        
        .search-result-item:first-child {
            border-radius: 16px 16px 0 0;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2;
            position: relative;
        }
        
        .nav-link {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            padding: 10px 16px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            letter-spacing: -0.01em;
        }
        
        .nav-link:hover {
            background: var(--accent-blue);
            color: var(--primary-white);
            transform: translateY(-1px);
            box-shadow: var(--shadow-soft), var(--shadow-glow);
        }
        
        .nav-link i {
            margin-right: 6px;
            font-size: 12px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            background: var(--glass-light);
            backdrop-filter: blur(20px) saturate(180%);
            padding: 8px 12px;
            border-radius: 16px;
            border: 1px solid var(--glass-border);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 2;
            position: relative;
        }
        
        .user-profile:hover {
            background: var(--accent-green);
            color: var(--primary-white);
            transform: translateY(-1px);
            box-shadow: var(--shadow-soft), 0 0 20px rgba(52, 199, 89, 0.3);
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-green));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 8px;
            color: var(--primary-white);
            font-weight: 600;
            font-size: 14px;
            box-shadow: var(--shadow-soft);
        }
        
        .map-container {
            position: relative;
            height: calc(100vh - 73px);
            width: 100%;
            margin: 0;
            overflow: hidden;
            border-radius: 0;
        }
        
        #map {
            height: 100%;
            width: 100%;
            filter: contrast(1.05) saturate(1.1);
        }
        
        .controls {
            position: absolute;
            top: 24px;
            left: 24px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        .control-btn {
            background: var(--glass-white);
            backdrop-filter: blur(20px) saturate(180%);
            color: var(--text-primary);
            border: 1px solid var(--glass-border);
            padding: 14px 18px;
            border-radius: 16px;
            cursor: pointer;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            letter-spacing: -0.01em;
            box-shadow: var(--shadow-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            min-width: 140px;
        }
        
        .control-btn:hover {
            background: var(--accent-blue);
            color: var(--primary-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium), var(--shadow-glow);
        }
        
        .control-btn:active {
            transform: translateY(0px);
            transition: transform 0.1s ease;
        }
        
        .control-btn i {
            margin-right: 8px;
            font-size: 14px;
        }
        
        .directions-panel {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 300px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            z-index: 999;
            display: none;
        }
        
        .directions-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            outline: none;
        }
        
        .directions-btn {
            background: #4285F4;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            width: 100%;
            transition: background 0.2s;
        }
        
        .directions-btn:hover {
            background: #3367d6;
        }
        
        .route-info {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .route-step {
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
        }
        
        .favorites-panel {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px;
            z-index: 999;
            display: none;
            width: 300px;
        }
        
        .favorite-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .favorite-item:last-child {
            border-bottom: none;
        }
        
        .favorite-name {
            font-weight: 500;
        }
        
        .favorite-address {
            font-size: 12px;
            color: #777;
        }
        
        .delete-favorite {
            color: #ff4444;
            cursor: pointer;
            font-size: 18px;
        }
        
        .zoom-controls {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 999;
            overflow: hidden;
        }
        
        .zoom-btn {
            width: 40px;
            height: 40px;
            background: white;
            border: none;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        
        .zoom-btn:hover {
            background: #f5f5f5;
        }
        
        .zoom-divider {
            height: 1px;
            background: #eee;
        }
        
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            display: none;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4285F4;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .login-prompt {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            width: 300px;
            text-align: center;
            display: none;
        }
        
        .login-prompt h3 {
            margin-bottom: 15px;
        }
        
        .login-btn {
            background: #4285F4;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            margin-right: 10px;
            transition: background 0.2s;
        }
        
        .login-btn:hover {
            background: #3367d6;
        }
        
        .cancel-btn {
            background: #f5f5f5;
            color: #333;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background 0.2s;
        }
        
        .cancel-btn:hover {
            background: #e5e5e5;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 10px;
            }
            
            .search-container {
                margin: 10px 0;
                width: 100%;
            }
            
            .nav-links {
                margin-top: 10px;
                width: 100%;
                justify-content: space-around;
            }
            
            .nav-link {
                margin: 0;
                font-size: 14px;
            }
            
            .directions-panel, .favorites-panel {
                width: 90%;
                left: 5%;
                right: 5%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo" onclick="redirectTo('index.php')">
            <i class="fas fa-map-location-dot"></i>
            MapExplorer
        </div>
        <div class="search-container">
            <input type="text" class="search-box" id="search-input" placeholder="Search locations...">
            <div class="search-results" id="search-results"></div>
        </div>
        <div class="nav-links">
            <a href="#" class="nav-link" id="directions-link">
                <i class="fas fa-route"></i>
                Directions
            </a>
            <a href="#" class="nav-link" id="favorites-link">
                <i class="fas fa-star"></i>
                Favorites
            </a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="user-profile">
                    <span class="nav-link"><?php echo $_SESSION['username']; ?></span>
                    <div class="user-avatar"><?php echo substr($_SESSION['username'], 0, 1); ?></div>
                </div>
                <a href="logout.php" class="nav-link" style="margin-left: 12px;">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            <?php else: ?>
                <a href="login.php" class="nav-link" id="login-link">
                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="map-container">
        <div id="map"></div>
        
        <div class="controls">
            <button class="control-btn" id="current-location-btn">
                <i class="fas fa-crosshairs"></i>
                My Location
            </button>
            <button class="control-btn" id="add-marker-btn">
                <i class="fas fa-map-pin"></i>
                Add Marker
            </button>
        </div>
        
        <div class="directions-panel" id="directions-panel">
            <h3>Get Directions</h3>
            <input type="text" class="directions-input" id="start-input" placeholder="Starting point">
            <input type="text" class="directions-input" id="end-input" placeholder="Destination">
            <button class="directions-btn" id="get-directions-btn">Get Directions</button>
            <div class="route-info" id="route-info"></div>
        </div>
        
        <div class="favorites-panel" id="favorites-panel">
            <h3>Saved Places</h3>
            <div id="favorites-list">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Favorites will be loaded here via JavaScript -->
                    <div class="favorite-item">
                        <div>
                            <div class="favorite-name">Loading favorites...</div>
                        </div>
                    </div>
                <?php else: ?>
                    <p>Please login to see your saved places.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="zoom-controls">
            <button class="zoom-btn" id="zoom-in">+</button>
            <div class="zoom-divider"></div>
            <button class="zoom-btn" id="zoom-out">-</button>
        </div>
    </div>
    
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>
    
    <div class="login-prompt" id="login-prompt">
        <h3>Login Required</h3>
        <p>Please login to save this location</p>
        <button class="login-btn" onclick="redirectTo('login.php')">Login</button>
        <button class="cancel-btn" id="cancel-login">Cancel</button>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Map initialization
        let map = L.map('map').setView([20.5937, 78.9629], 5); // Default view centered on India
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Variables to store markers and routes
        let currentLocationMarker = null;
        let customMarkers = [];
        let routeLayer = null;
        let isAddingMarker = false;
        
        // DOM Elements
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        const directionsLink = document.getElementById('directions-link');
        const directionsPanel = document.getElementById('directions-panel');
        const favoritesLink = document.getElementById('favorites-link');
        const favoritesPanel = document.getElementById('favorites-panel');
        const currentLocationBtn = document.getElementById('current-location-btn');
        const addMarkerBtn = document.getElementById('add-marker-btn');
        const startInput = document.getElementById('start-input');
        const endInput = document.getElementById('end-input');
        const getDirectionsBtn = document.getElementById('get-directions-btn');
        const routeInfo = document.getElementById('route-info');
        const zoomIn = document.getElementById('zoom-in');
        const zoomOut = document.getElementById('zoom-out');
        const loading = document.getElementById('loading');
        const loginPrompt = document.getElementById('login-prompt');
        const cancelLogin = document.getElementById('cancel-login');
        const loginLink = document.getElementById('login-link');
        
        // Function to redirect to another page
        function redirectTo(url) {
            window.location.href = url;
        }
        
        // Get current location
        currentLocationBtn.addEventListener('click', () => {
            loading.style.display = 'flex';
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const { latitude, longitude } = position.coords;
                        
                        // Remove previous marker if exists
                        if (currentLocationMarker) {
                            map.removeLayer(currentLocationMarker);
                        }
                        
                        // Add marker at current location
                        currentLocationMarker = L.marker([latitude, longitude], {
                            icon: L.divIcon({
                                className: 'current-location-marker',
                                html: `<div style="background-color: #4285F4; width: 16px; height: 16px; border-radius: 50%; border: 3px solid white;"></div>`,
                                iconSize: [22, 22],
                                iconAnchor: [11, 11]
                            })
                        }).addTo(map);
                        
                        // Center map on current location
                        map.setView([latitude, longitude], 15);
                        
                        loading.style.display = 'none';
                    },
                    (error) => {
                        console.error('Error getting location:', error);
                        alert('Unable to get your current location. Please check your browser permissions.');
                        loading.style.display = 'none';
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser.');
                loading.style.display = 'none';
            }
        });
        
        // Add custom marker
        addMarkerBtn.addEventListener('click', () => {
            isAddingMarker = !isAddingMarker;
            
            if (isAddingMarker) {
                addMarkerBtn.textContent = 'Cancel';
                addMarkerBtn.style.backgroundColor = '#ff4444';
                map.getContainer().style.cursor = 'crosshair';
            } else {
                addMarkerBtn.textContent = 'Add Marker';
                addMarkerBtn.style.backgroundColor = '#4285F4';
                map.getContainer().style.cursor = '';
            }
        });
        
        // Handle map click for adding markers
        map.on('click', (e) => {
            if (isAddingMarker) {
                const { lat, lng } = e.latlng;
                
                // Create marker
                const marker = L.marker([lat, lng]).addTo(map);
                
                // Add popup with options
                marker.bindPopup(`
                    <div style="text-align: center;">
                        <h3>New Marker</h3>
                        <p>Latitude: ${lat.toFixed(6)}<br>Longitude: ${lng.toFixed(6)}</p>
                        <input type="text" id="marker-name" placeholder="Enter a name for this place" style="width: 100%; margin-bottom: 10px; padding: 5px;">
                        <button id="save-marker" style="background: #4285F4; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Save</button>
                        <button id="remove-marker" style="background: #ff4444; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Remove</button>
                    </div>
                `).openPopup();
                
                // Handle popup events
                setTimeout(() => {
                    document.getElementById('save-marker').addEventListener('click', () => {
                        const name = document.getElementById('marker-name').value.trim();
                        
                        if (name) {
                            // Check if user is logged in
                            <?php if(isset($_SESSION['user_id'])): ?>
                                saveMarkerToDatabase(name, lat, lng);
                                marker.closePopup();
                            <?php else: ?>
                                loginPrompt.style.display = 'block';
                                marker.closePopup();
                            <?php endif; ?>
                        } else {
                            alert('Please enter a name for this place.');
                        }
                    });
                    
                    document.getElementById('remove-marker').addEventListener('click', () => {
                        map.removeLayer(marker);
                    });
                }, 100);
                
                customMarkers.push(marker);
                
                // Reset marker adding mode
                isAddingMarker = false;
                addMarkerBtn.textContent = 'Add Marker';
                addMarkerBtn.style.backgroundColor = '#4285F4';
                map.getContainer().style.cursor = '';
            }
        });
        
        // Function to save marker to database
        function saveMarkerToDatabase(name, lat, lng) {
            loading.style.display = 'flex';
            
            // Create form data
            const formData = new FormData();
            formData.append('name', name);
            formData.append('latitude', lat);
            formData.append('longitude', lng);
            
            // Send AJAX request
            fetch('save_marker.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Location saved successfully!');
                    loadFavorites(); // Reload favorites
                } else {
                    alert('Error saving location: ' + data.message);
                }
                loading.style.display = 'none';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving the location.');
                loading.style.display = 'none';
            });
        }
        
        // Search functionality
        searchInput.addEventListener('input', debounce(() => {
            const query = searchInput.value.trim();
            
            if (query.length < 3) {
                searchResults.style.display = 'none';
                return;
            }
            
            loading.style.display = 'flex';
            
            // Use Nominatim API for geocoding
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`)
                .then(response => response.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    
                    if (data.length === 0) {
                        searchResults.innerHTML = '<div class="search-result-item">No results found</div>';
                    } else {
                        data.forEach(result => {
                            const resultItem = document.createElement('div');
                            resultItem.className = 'search-result-item';
                            resultItem.innerHTML = `
                                <div>${result.display_name}</div>
                            `;
                            
                            resultItem.addEventListener('click', () => {
                                // Center map on result
                                map.setView([result.lat, result.lon], 15);
                                
                                // Add marker
                                const marker = L.marker([result.lat, result.lon]).addTo(map);
                                marker.bindPopup(`
                                    <div style="text-align: center;">
                                        <h3>${result.display_name.split(',')[0]}</h3>
                                        <p>${result.display_name}</p>
                                        <button id="save-search" style="background: #4285F4; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Save</button>
                                        <button id="directions-search" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Directions</button>
                                    </div>
                                `).openPopup();
                                
                                setTimeout(() => {
                                    document.getElementById('save-search').addEventListener('click', () => {
                                        <?php if(isset($_SESSION['user_id'])): ?>
                                            saveMarkerToDatabase(result.display_name.split(',')[0], result.lat, result.lon);
                                        <?php else: ?>
                                            loginPrompt.style.display = 'block';
                                        <?php endif; ?>
                                    });
                                    
                                    document.getElementById('directions-search').addEventListener('click', () => {
                                        directionsPanel.style.display = 'block';
                                        favoritesPanel.style.display = 'none';
                                        endInput.value = result.display_name;
                                    });
                                }, 100);
                                
                                customMarkers.push(marker);
                                
                                // Clear search
                                searchInput.value = result.display_name;
                                searchResults.style.display = 'none';
                            });
                            
                            searchResults.appendChild(resultItem);
                        });
                    }
                    
                    searchResults.style.display = 'block';
                    loading.style.display = 'none';
                })
                .catch(error => {
                    console.error('Error:', error);
                    searchResults.innerHTML = '<div class="search-result-item">Error fetching results</div>';
                    searchResults.style.display = 'block';
                    loading.style.display = 'none';
                });
        }, 500));
        
        // Directions functionality
        directionsLink.addEventListener('click', () => {
            directionsPanel.style.display = directionsPanel.style.display === 'block' ? 'none' : 'block';
            favoritesPanel.style.display = 'none';
        });
        
        getDirectionsBtn.addEventListener('click', () => {
            const start = startInput.value.trim();
            const end = endInput.value.trim();
            
            if (!start || !end) {
                alert('Please enter both starting point and destination.');
                return;
            }
            
            loading.style.display = 'flex';
            
            // Geocode start location
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(start)}&limit=1`)
                .then(response => response.json())
                .then(startData => {
                    if (startData.length === 0) {
                        alert('Starting point not found.');
                        loading.style.display = 'none';
                        return;
                    }
                    
                    // Geocode end location
                    return fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(end)}&limit=1`)
                        .then(response => response.json())
                        .then(endData => {
                            if (endData.length === 0) {
                                alert('Destination not found.');
                                loading.style.display = 'none';
                                return;
                            }
                            
                            const startCoords = [startData[0].lat, startData[0].lon];
                            const endCoords = [endData[0].lat, endData[0].lon];
                            
                            // Get route using OSRM
                            return fetch(`https://router.project-osrm.org/route/v1/driving/${startData[0].lon},${startData[0].lat};${endData[0].lon},${endData[0].lat}?overview=full&geometries=geojson`)
                                .then(response => response.json())
                                .then(routeData => {
                                    // Remove previous route if exists
                                    if (routeLayer) {
                                        map.removeLayer(routeLayer);
                                    }
                                    
                                    // Draw route on map
                                    routeLayer = L.geoJSON(routeData.routes[0].geometry, {
                                        style: {
                                            color: '#4285F4',
                                            weight: 5,
                                            opacity: 0.7
                                        }
                                    }).addTo(map);
                                    
                                    // Fit map to route bounds
                                    map.fitBounds(routeLayer.getBounds());
                                    
                                    // Add markers for start and end
                                    L.marker(startCoords).addTo(map)
                                        .bindPopup(`<b>Start:</b> ${start}`);
                                    
                                    L.marker(endCoords).addTo(map)
                                        .bindPopup(`<b>Destination:</b> ${end}`);
                                    
                                    // Display route info
                                    const distance = (routeData.routes[0].distance / 1000).toFixed(2);
                                    const duration = Math.round(routeData.routes[0].duration / 60);
                                    
                                    routeInfo.innerHTML = `
                                        <div style="margin-bottom: 10px;">
                                            <strong>Distance:</strong> ${distance} km<br>
                                            <strong>Duration:</strong> ${duration} minutes
                                        </div>
                                        <div class="route-step">
                                            <strong>Start:</strong> ${start}
                                        </div>
                                        <div class="route-step">
                                            <strong>End:</strong> ${end}
                                        </div>
                                    `;
                                    
                                    loading.style.display = 'none';
                                })
                                .catch(error => {
                                    console.error('Error getting route:', error);
                                    alert('Error getting directions. Please try again.');
                                    loading.style.display = 'none';
                                });
                        });
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error getting directions. Please try again.');
                    loading.style.display = 'none';
                });
        });
        
        // Favorites functionality
        favoritesLink.addEventListener('click', () => {
            favoritesPanel.style.display = favoritesPanel.style.display === 'block' ? 'none' : 'block';
            directionsPanel.style.display = 'none';
            
            <?php if(isset($_SESSION['user_id'])): ?>
                loadFavorites();
            <?php endif; ?>
        });
        
        function loadFavorites() {
            <?php if(isset($_SESSION['user_id'])): ?>
                loading.style.display = 'flex';
                
                fetch('get_favorites.php')
                    .then(response => response.json())
                    .then(data => {
                        const favoritesList = document.getElementById('favorites-list');
                        favoritesList.innerHTML = '';
                        
                        if (data.length === 0) {
                            favoritesList.innerHTML = '<p>No saved places yet.</p>';
                        } else {
                            data.forEach(favorite => {
                                const favoriteItem = document.createElement('div');
                                favoriteItem.className = 'favorite-item';
                                favoriteItem.innerHTML = `
                                    <div>
                                        <div class="favorite-name">${favorite.name}</div>
                                        <div class="favorite-address">Lat: ${favorite.latitude}, Lng: ${favorite.longitude}</div>
                                    </div>
                                    <div class="delete-favorite" data-id="${favorite.id}">×</div>
                                `;
                                
                                favoriteItem.addEventListener('click', (e) => {
                                    if (e.target.classList.contains('delete-favorite')) {
                                        deleteFavorite(e.target.dataset.id);
                                    } else {
                                        // Center map on favorite
                                        map.setView([favorite.latitude, favorite.longitude], 15);
                                        
                                        // Add marker
                                        const marker = L.marker([favorite.latitude, favorite.longitude]).addTo(map);
                                        marker.bindPopup(`
                                            <div style="text-align: center;">
                                                <h3>${favorite.name}</h3>
                                                <p>Latitude: ${favorite.latitude}<br>Longitude: ${favorite.longitude}</p>
                                                <button id="directions-favorite" style="background: #4CAF50; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Directions</button>
                                            </div>
                                        `).openPopup();
                                        
                                        setTimeout(() => {
                                            document.getElementById('directions-favorite').addEventListener('click', () => {
                                                directionsPanel.style.display = 'block';
                                                favoritesPanel.style.display = 'none';
                                                endInput.value = favorite.name;
                                            });
                                        }, 100);
                                        
                                        customMarkers.push(marker);
                                        favoritesPanel.style.display = 'none';
                                    }
                                });
                                
                                favoritesList.appendChild(favoriteItem);
                            });
                        }
                        
                        loading.style.display = 'none';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('favorites-list').innerHTML = '<p>Error loading favorites.</p>';
                        loading.style.display = 'none';
                    });
            <?php endif; ?>
        }
        
        function deleteFavorite(id) {
            if (confirm('Are you sure you want to delete this saved place?')) {
                loading.style.display = 'flex';
                
                const formData = new FormData();
                formData.append('id', id);
                
                fetch('delete_favorite.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadFavorites();
                    } else {
                        alert('Error deleting favorite: ' + data.message);
                        loading.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the favorite.');
                    loading.style.display = 'none';
                });
            }
        }
        
        // Zoom controls
        zoomIn.addEventListener('click', () => {
            map.setZoom(map.getZoom() + 1);
        });
        
        zoomOut.addEventListener('click', () => {
            map.setZoom(map.getZoom() - 1);
        });
        
        // Login prompt
        cancelLogin.addEventListener('click', () => {
            loginPrompt.style.display = 'none';
        });
        
        if (loginLink) {
            loginLink.addEventListener('click', () => {
                redirectTo('login.php');
            });
        }
        
        // Utility function for debouncing
        function debounce(func, wait = 300) {
            let timeout;
            return function() {
                const context = this;
                const args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    func.apply(context, args);
                }, wait);
            };
        }
        
        // Close search results when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    </script>
</body>
</html>