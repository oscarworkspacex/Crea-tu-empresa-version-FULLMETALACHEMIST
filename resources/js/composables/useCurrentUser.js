const _user = window.__APP_USER__ && typeof window.__APP_USER__ === 'object'
    ? window.__APP_USER__
    : {};

export function useCurrentUser() {
    return {
        user: _user,
        name: _user.name || '',
        email: _user.email || '',
        avatar: _user.avatar || null,
        role: _user.role || 'user',
        isAuthenticated: !!_user.id,
        initial: (_user.name?.[0] || 'U').toUpperCase(),
    };
}
