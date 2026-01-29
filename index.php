<?php
session_start();

// Simple router
$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Remove query string and trim slashes
$path = strtok($request, '?');
$path = trim($path, '/');

// API routing
if (strpos($path, 'api/') === 0) {
    $route = substr($path, 4); // Remove 'api/' prefix
    
    switch ($route) {
        case 'register.php':
            if ($method === 'POST') {
                require 'api/register.php';
            }
            break;
            
        case 'login.php':
            if ($method === 'POST') {
                require 'api/login.php';
            }
            break;
            
        case 'add_content.php':
            if ($method === 'POST') {
                require 'api/add_content.php';
            }
            break;
            
        case 'update_content.php':
            if ($method === 'POST') {
                require 'api/update_content.php';
            }
            break;
            
        case 'delete_content.php':
            if ($method === 'POST') {
                require 'api/delete_content.php';
            }
            break;
            
        case 'list_content.php':
            if ($method === 'GET') {
                require 'api/list_content.php';
            }
            break;
            
        case 'stream.php':
            if ($method === 'GET') {
                require 'api/stream.php';
            }
            break;
            
        default:
            header("HTTP/1.0 404 Not Found");
            echo json_encode(["error" => "Endpoint not found"]);
            break;
    }
    exit;
}

// Frontend HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>streaming platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .auth-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .auth-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: transform 0.2s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .auth-btn:hover {
            transform: translateY(-2px);
        }
        
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 16px;
            color: #666;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: #667eea;
            border-bottom: 3px solid #667eea;
            margin-bottom: -2px;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }
        
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border 0.3s;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: transform 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
        }
        
        .content-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .content-item {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        .content-item h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .content-item p {
            color: #666;
            margin-bottom: 15px;
        }
        
        .message {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .user-info {
            background: white;
            padding: 15px 25px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .user-info.show {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logout-btn {
            background: #dc3545;
            padding: 10px 25px;
            font-size: 14px;
        }
        
        .back-btn {
            background: #6c757d;
            padding: 10px 25px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .hidden {
            display: none !important;
        }
        
        .welcome-text {
            font-size: 18px;
            color: #333;
        }
        
        .welcome-text strong {
            color: #667eea;
        }
        
        .edit-btn {
            background: #ffc107;
            color: #000;
            padding: 8px 15px;
            margin-right: 10px;
        }
        
        .delete-btn {
            background: #dc3545;
            padding: 8px 15px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #000;
        }
        
        .cancel-btn {
            background: #6c757d;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 streaming platform</h1>
            <p>Manage and stream your video content</p>
        </div>
        
        <!-- Authentication Buttons (shown when not logged in) -->
        <div id="authButtons" class="auth-buttons">
            <button class="auth-btn" onclick="showLogin()">Login</button>
            <button class="auth-btn" onclick="showRegister()">Register</button>
        </div>
        
        <!-- User Info Bar (shown when logged in) -->
        <div class="user-info" id="userInfo">
            <div class="welcome-text">
                <strong>Welcome!</strong> <span id="userName"></span> (<span id="userRole"></span>)
            </div>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
        
        <div class="card">
            <div id="message" class="message"></div>
            
            <!-- Login Form -->
            <div id="loginSection" class="tab-content">
                <button class="back-btn" onclick="showAuthButtons()">← Back</button>
                <h2>Login to Your Account</h2>
                <br>
                <form onsubmit="handleLogin(event)">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit">Login</button>
                </form>
            </div>
            
            <!-- Register Form -->
            <div id="registerSection" class="tab-content">
                <button class="back-btn" onclick="showAuthButtons()">← Back</button>
                <h2>Create New Account</h2>
                <br>
                <form onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit">Register</button>
                </form>
            </div>
            
            <!-- Main Content Area (shown when logged in) -->
            <div id="mainContent" class="tab-content">
                <div class="tabs">
                    <button class="tab active" onclick="switchTab('content')">View Content</button>
                    <button class="tab" onclick="switchTab('add')">Add Content</button>
                    <button class="tab" onclick="switchTab('edit')">Edit Content</button>
                </div>
                
                <!-- Content List Tab -->
                <div id="content" class="tab-content active">
                    <h2>Available Content</h2>
                    <button onclick="loadContent()">Refresh List</button>
                    <div id="contentList" class="content-list"></div>
                </div>
                
                <!-- Add Content Tab -->
                <div id="add" class="tab-content">
                    <h2>Add New Content</h2>
                    <form onsubmit="handleAddContent(event)">
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label>File Path</label>
                            <input type="text" name="file_path" placeholder="/path/to/video.mp4" required>
                        </div>
                        <button type="submit">Add Content</button>
                    </form>
                </div>
                
                <!-- Edit Content Tab -->
                <div id="edit" class="tab-content">
                    <h2>Edit Content</h2>
                    <button onclick="loadEditContent()">Refresh List</button>
                    <div id="editContentList" class="content-list"></div>
                    
                    <!-- Edit Form Modal -->
                    <div id="editModal" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeEditModal()">&times;</span>
                            <h2>Update Content</h2>
                            <form id="editForm" onsubmit="handleUpdateContent(event)">
                                <input type="hidden" id="edit_id" name="id">
                                <div class="form-group">
                                    <label>Title</label>
                                    <input type="text" id="edit_title" name="title" required>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea id="edit_description" name="description" rows="4"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>File Path</label>
                                    <input type="text" id="edit_file_path" name="file_path" required>
                                </div>
                                <button type="submit">Update Content</button>
                                <button type="button" class="cancel-btn" onclick="closeEditModal()">Cancel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let authToken = localStorage.getItem('authToken');
        let currentUser = JSON.parse(localStorage.getItem('userData') || '{}');
        
        // Initialize page state
        function initializePage() {
            // Reload token on init
            authToken = localStorage.getItem('authToken');
            currentUser = JSON.parse(localStorage.getItem('userData') || '{}');
            
            console.log('Auth token on init:', authToken);
            console.log('Current user:', currentUser);
            
            if (authToken) {
                // User is logged in
                document.getElementById('authButtons').classList.add('hidden');
                document.getElementById('userInfo').classList.add('show');
                document.getElementById('mainContent').classList.add('active');
                document.getElementById('loginSection').classList.remove('active');
                document.getElementById('registerSection').classList.remove('active');
                
                document.getElementById('userName').textContent = currentUser.email || 'User';
                document.getElementById('userRole').textContent = currentUser.role || 'user';
                
                loadContent();
            } else {
                // User is not logged in
                document.getElementById('authButtons').classList.remove('hidden');
                document.getElementById('userInfo').classList.remove('show');
                document.getElementById('mainContent').classList.remove('active');
            }
        }
        
        function showLogin() {
            document.getElementById('authButtons').classList.add('hidden');
            document.getElementById('loginSection').classList.add('active');
            document.getElementById('registerSection').classList.remove('active');
        }
        
        function showRegister() {
            document.getElementById('authButtons').classList.add('hidden');
            document.getElementById('registerSection').classList.add('active');
            document.getElementById('loginSection').classList.remove('active');
        }
        
        function showAuthButtons() {
            document.getElementById('authButtons').classList.remove('hidden');
            document.getElementById('loginSection').classList.remove('active');
            document.getElementById('registerSection').classList.remove('active');
        }
        
        function switchTab(tabName) {
            document.querySelectorAll('#mainContent .tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('#mainContent .tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(tabName).classList.add('active');
            
            if (tabName === 'content') {
                loadContent();
            } else if (tabName === 'edit') {
                loadEditContent();
            }
        }
        
        function showMessage(message, type) {
            const msgEl = document.getElementById('message');
            msgEl.textContent = message;
            msgEl.className = `message ${type}`;
            msgEl.style.display = 'block';
            setTimeout(() => msgEl.style.display = 'none', 5000);
        }
        
        async function handleRegister(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.error) {
                    showMessage(result.error, 'error');
                } else {
                    showMessage(result.message + ' - Redirecting to login...', 'success');
                    e.target.reset();
                    setTimeout(() => {
                        showLogin();
                    }, 2000);
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Registration failed: ' + error.message, 'error');
            }
        }
        
        async function handleLogin(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.error) {
                    showMessage(result.error, 'error');
                } else {
                    const token = btoa('user_id:' + Date.now());
                    localStorage.setItem('authToken', token);
                    localStorage.setItem('userData', JSON.stringify({email: data.email, role: result.role}));
                    
                    showMessage(result.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Login failed: ' + error.message, 'error');
            }
        }
        
        async function handleAddContent(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Reload token from storage
            authToken = localStorage.getItem('authToken');
            
            console.log('=== ADD CONTENT DEBUG ===');
            console.log('Auth token:', authToken);
            console.log('Token exists:', !!authToken);
            console.log('Sending data:', data);
            
            if (!authToken) {
                showMessage('Please login first - No token in localStorage', 'error');
                return;
            }
            
            // Add token to request body as a workaround for hosts that strip Authorization header
            data._token = authToken;
            
            const headers = {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${authToken}`,
                'X-Auth-Token': authToken
            };
            
            console.log('Headers being sent:', headers);
            console.log('Body being sent:', data);
            
            try {
                const response = await fetch('api/add_content.php', {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify(data)
                });
                
                console.log('Response status:', response.status);
                
                const text = await response.text();
                console.log('Response text:', text);
                
                let result;
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    showMessage('Server error: Invalid response - ' + text, 'error');
                    return;
                }
                
                console.log('Parsed result:', result);
                
                if (result.error) {
                    showMessage(result.error, 'error');
                    if (result.debug) {
                        console.log('Server debug info:', result.debug);
                    }
                } else {
                    showMessage(result.message, 'success');
                    e.target.reset();
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Failed to add content: ' + error.message, 'error');
            }
        }
        
        async function loadContent() {
            try {
                const response = await fetch('api/list_content.php');
                const content = await response.json();
                
                const listEl = document.getElementById('contentList');
                
                if (content.length === 0) {
                    listEl.innerHTML = '<p>No content available</p>';
                    return;
                }
                
                listEl.innerHTML = content.map(item => `
                    <div class="content-item">
                        <h3>${item.title}</h3>
                        <p>${item.description || 'No description'}</p>
                        <button onclick="playContent(${item.id})">▶ Play</button>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Error:', error);
                showMessage('Failed to load content: ' + error.message, 'error');
            }
        }
        
        async function loadEditContent() {
            try {
                const response = await fetch('api/list_content.php');
                const content = await response.json();
                
                const listEl = document.getElementById('editContentList');
                
                if (content.length === 0) {
                    listEl.innerHTML = '<p>No content available</p>';
                    return;
                }
                
                listEl.innerHTML = content.map(item => `
                    <div class="content-item">
                        <h3>${item.title}</h3>
                        <p>${item.description || 'No description'}</p>
                        <div>
                            <button class="edit-btn" onclick="openEditModal(${item.id}, '${item.title.replace(/'/g, "\\'")}', '${(item.description || '').replace(/'/g, "\\'")}')">✏️ Edit</button>
                            <button class="delete-btn" onclick="deleteContent(${item.id})">🗑️ Delete</button>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Error:', error);
                showMessage('Failed to load content: ' + error.message, 'error');
            }
        }
        
        function openEditModal(id, title, description) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_file_path').value = '';
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('editForm').reset();
        }
        
        async function handleUpdateContent(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Reload token from storage
            authToken = localStorage.getItem('authToken');
            
            if (!authToken) {
                showMessage('Please login first', 'error');
                return;
            }
            
            // Add token to body
            data._token = authToken;
            
            try {
                const response = await fetch('api/update_content.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${authToken}`,
                        'X-Auth-Token': authToken
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.error) {
                    showMessage(result.error, 'error');
                } else {
                    showMessage(result.message, 'success');
                    closeEditModal();
                    loadEditContent();
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Failed to update content: ' + error.message, 'error');
            }
        }
        
        async function deleteContent(id) {
            if (!confirm('Are you sure you want to delete this content?')) {
                return;
            }
            
            // Reload token from storage
            authToken = localStorage.getItem('authToken');
            
            if (!authToken) {
                showMessage('Please login first', 'error');
                return;
            }
            
            try {
                const response = await fetch('api/delete_content.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${authToken}`,
                        'X-Auth-Token': authToken
                    },
                    body: JSON.stringify({ 
                        id: id,
                        _token: authToken 
                    })
                });
                
                const result = await response.json();
                
                if (result.error) {
                    showMessage(result.error, 'error');
                } else {
                    showMessage(result.message, 'success');
                    loadEditContent();
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Failed to delete content: ' + error.message, 'error');
            }
        }
        
        function playContent(id) {
            if (!authToken) {
                showMessage('Please login to stream content', 'error');
                return;
            }
            window.open(`api/stream.php?id=${id}`, '_blank');
        }
        
        function logout() {
            localStorage.removeItem('authToken');
            localStorage.removeItem('userData');
            location.reload();
        }
        
        // Initialize on page load
        initializePage();
    </script>
</body>
</html>