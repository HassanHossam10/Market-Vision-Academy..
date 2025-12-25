const SESSION_KEY = 'market_vision_session';
const Auth = {
    async apiCall(endpoint, data) {
        const API_BASE_URL = 'http://localhost/market-vision-backend/';
        try {
            console.log(`Sending request to: ${API_BASE_URL}${endpoint}`);
            const response = await fetch(`${API_BASE_URL}${endpoint}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });
            if (!response.ok) {
                const text = await response.text();
                console.error('Server Response Error:', text);
                throw new Error(`Server Error: ${response.status} ${response.statusText}`);
            }
            const json = await response.json();
            return json;
        } catch (error) {
            console.error('API Connection Error:', error);
            return {
                success: false,
                message: `Connection Failed. Ensure XAMPP is running and the folder 'market-vision-backend' exists in htdocs. (${error.message})`
            };
        }
    },
    async register(fullName, email, password) {
        return await this.apiCall('register.php', {
            full_name: fullName,
            email: email,
            password: password
        });
    },
    async login(email, password) {
        const result = await this.apiCall('login.php', {
            email,
            password
        });
        if (result.success && result.user) {
            this.setSession(result.user);
        }
        return result;
    },
    logout: function () {
        localStorage.removeItem(SESSION_KEY);
        window.location.href = 'index.html';
    },
    setSession: function (user) {
        localStorage.setItem(SESSION_KEY, JSON.stringify(user));
    },
    getSession: function () {
        const session = localStorage.getItem(SESSION_KEY);
        return session ? JSON.parse(session) : null;
    },
    checkAuth: function () {
        const user = this.getSession();
        if (!user) {
            return null;
        }
        return user;
    },
    async getPendingUsers() {
        return await this.apiCall('admin.php', { action: 'get_pending' });
    },
    async getAllUsers() {
        return await this.apiCall('admin.php', { action: 'get_all' });
    },
    async activateUser(email) {
        const result = await this.apiCall('admin.php', {
            action: 'activate',
            email: email
        });
        return result.success;
    },
    async deleteUser(email) {
        const result = await this.apiCall('admin.php', {
            action: 'delete',
            email: email
        });
        return result.success;
    }
};
window.Auth = Auth;
