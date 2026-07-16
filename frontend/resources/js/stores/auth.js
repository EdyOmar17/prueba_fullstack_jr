import { defineStore } from 'pinia';
import api from '@/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('user')) || null,
        token: localStorage.getItem('token') || null,
    }),
    getters: {
        isAuthenticated: (state) => !!state.token,
    },
    actions: {
        async login(credentials) {
            try {
                const response = await api.post('/login', credentials);
                this.token = response.data.authorization.token;
                this.user = response.data.user;
                
                localStorage.setItem('token', this.token);
                localStorage.setItem('user', JSON.stringify(this.user));
                
                return true;
            } catch (error) {
                console.error("Login Error:", error);
                throw error;
            }
        },
        async logout() {
            try {
                await api.post('/logout');
            } catch (error) {
                console.error("Logout Error:", error);
            } finally {
                this.logoutLocally();
            }
        },
        logoutLocally() {
            this.user = null;
            this.token = null;
            localStorage.removeItem('user');
            localStorage.removeItem('token');
            // Redirect will be handled by components/router
            window.location.href = '/login';
        }
    }
});
