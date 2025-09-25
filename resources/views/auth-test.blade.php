<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth API Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .section { margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .form-group { margin: 10px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .response { margin: 10px 0; padding: 10px; border: 1px solid #ccc; border-radius: 4px; background: #f9f9f9; white-space: pre-wrap; min-height: 60px; }
        .token-display { background: #e9ecef; padding: 10px; border-radius: 4px; word-break: break-all; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #c82333; }
        .btn-refresh { background: #28a745; }
        .btn-refresh:hover { background: #218838; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Auth API Tester</h1>

        <div class="section">
            <h2>Register</h2>
            <div class="form-group">
                <label>Name:</label>
                <input type="text" id="register-name" value="Test User">
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="register-email" value="test@example.com">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" id="register-password" value="password123">
            </div>
            <div class="form-group">
                <label>Confirm Password:</label>
                <input type="password" id="register-password-confirmation" value="password123">
            </div>
            <button onclick="register()">Register</button>
            <div class="response" id="register-response"></div>
        </div>

        <div class="section">
            <h2>Login</h2>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="login-email" value="test@example.com">
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" id="login-password" value="password123">
            </div>
            <button onclick="login()">Login</button>
            <div class="response" id="login-response"></div>
        </div>

        <div class="section">
            <h2>Current Token</h2>
            <div class="token-display" id="current-token">No token set</div>
            <button onclick="clearToken()">Clear Token</button>
        </div>

        <div class="section">
            <h2>Get Me (Requires Token)</h2>
            <button onclick="getMe()">Get Me</button>
            <div class="response" id="me-response"></div>
        </div>

        <div class="section">
            <h2>Logout (Requires Token)</h2>
            <button onclick="logout()">Logout</button>
            <div class="response" id="logout-response"></div>
        </div>

        <div class="section">
            <h2>Forgot Password</h2>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="forgot-email" value="test@example.com">
            </div>
            <button onclick="forgotPassword()">Send Reset Link</button>
            <div class="response" id="forgot-response"></div>
        </div>

        <div class="section">
            <h2>Reset Password</h2>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" id="reset-email" value="test@example.com">
            </div>
            <div class="form-group">
                <label>Token:</label>
                <input type="text" id="reset-token" placeholder="Reset token from email">
            </div>
            <div class="form-group">
                <label>New Password:</label>
                <input type="password" id="reset-password" value="newpassword123">
            </div>
            <div class="form-group">
                <label>Confirm New Password:</label>
                <input type="password" id="reset-password-confirmation" value="newpassword123">
            </div>
            <button onclick="resetPassword()">Reset Password</button>
            <div class="response" id="reset-response"></div>
        </div>

        <div class="section">
            <h2>Users Management (Requires Token)</h2>
            <button class="btn-refresh" onclick="loadUsers()">Load Users</button>
            <div id="users-table-container">
                <p>Click "Load Users" to see all registered users</p>
            </div>
        </div>
    </div>

    <script>
        let currentToken = null;

        function updateTokenDisplay() {
            const tokenEl = document.getElementById('current-token');
            tokenEl.textContent = currentToken ? currentToken : 'No token set';
        }

        function clearToken() {
            currentToken = null;
            updateTokenDisplay();
        }

        async function makeRequest(url, method = 'GET', data = null, useAuth = false) {
            const config = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            };

            if (useAuth && currentToken) {
                config.headers['Authorization'] = `Bearer ${currentToken}`;
            }

            if (data) {
                config.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, config);
                const result = await response.json();
                return { status: response.status, data: result };
            } catch (error) {
                return { status: 0, data: { error: error.message } };
            }
        }

        async function register() {
            const data = {
                name: document.getElementById('register-name').value,
                email: document.getElementById('register-email').value,
                password: document.getElementById('register-password').value,
                password_confirmation: document.getElementById('register-password-confirmation').value
            };

            const result = await makeRequest('/api/auth/register', 'POST', data);
            document.getElementById('register-response').textContent = JSON.stringify(result, null, 2);

            if (result.status === 201 && result.data.token) {
                currentToken = result.data.token;
                updateTokenDisplay();
            }
        }

        async function login() {
            const data = {
                email: document.getElementById('login-email').value,
                password: document.getElementById('login-password').value
            };

            const result = await makeRequest('/api/auth/login', 'POST', data);
            document.getElementById('login-response').textContent = JSON.stringify(result, null, 2);

            if (result.status === 200 && result.data.token) {
                currentToken = result.data.token;
                updateTokenDisplay();
            }
        }

        async function getMe() {
            const result = await makeRequest('/api/auth/me', 'GET', null, true);
            document.getElementById('me-response').textContent = JSON.stringify(result, null, 2);
        }

        async function logout() {
            const result = await makeRequest('/api/auth/logout', 'POST', null, true);
            document.getElementById('logout-response').textContent = JSON.stringify(result, null, 2);

            if (result.status === 200) {
                currentToken = null;
                updateTokenDisplay();
            }
        }

        async function forgotPassword() {
            const data = {
                email: document.getElementById('forgot-email').value
            };

            const result = await makeRequest('/api/auth/forgot-password', 'POST', data);
            document.getElementById('forgot-response').textContent = JSON.stringify(result, null, 2);
        }

        async function resetPassword() {
            const data = {
                email: document.getElementById('reset-email').value,
                token: document.getElementById('reset-token').value,
                password: document.getElementById('reset-password').value,
                password_confirmation: document.getElementById('reset-password-confirmation').value
            };

            const result = await makeRequest('/api/auth/reset-password', 'POST', data);
            document.getElementById('reset-response').textContent = JSON.stringify(result, null, 2);
        }

        async function loadUsers() {
            const result = await makeRequest('/api/auth/users', 'GET', null, true);

            if (result.status === 200 && result.data.users) {
                displayUsersTable(result.data.users);
            } else {
                document.getElementById('users-table-container').innerHTML =
                    `<div class="response">Error loading users: ${JSON.stringify(result, null, 2)}</div>`;
            }
        }

        function displayUsersTable(users) {
            if (users.length === 0) {
                document.getElementById('users-table-container').innerHTML = '<p>No users found</p>';
                return;
            }

            let tableHtml = `
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            users.forEach(user => {
                const createdAt = new Date(user.created_at).toLocaleString();
                const updatedAt = new Date(user.updated_at).toLocaleString();

                tableHtml += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${createdAt}</td>
                        <td>${updatedAt}</td>
                        <td>
                            <button class="btn-danger" onclick="deleteUser(${user.id}, '${user.name}')">
                                Delete
                            </button>
                        </td>
                    </tr>
                `;
            });

            tableHtml += `
                    </tbody>
                </table>
            `;

            document.getElementById('users-table-container').innerHTML = tableHtml;
        }

        async function deleteUser(userId, userName) {
            if (!confirm(`Are you sure you want to delete user "${userName}"?`)) {
                return;
            }

            const result = await makeRequest(`/api/auth/users/${userId}`, 'DELETE', null, true);

            if (result.status === 200) {
                alert('User deleted successfully');
                loadUsers(); // Reload the table
            } else {
                alert(`Error deleting user: ${result.data.message || 'Unknown error'}`);
            }
        }
    </script>
</body>
</html>