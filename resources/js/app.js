/**
 * Theme handling: "light", "dark" or "system" (default), stored per browser.
 * Alpine is bundled with Livewire, so only the theme helper lives here.
 */
import { Passkeys } from '@laravel/passkeys';

window.Passkeys = Passkeys;

const media = window.matchMedia('(prefers-color-scheme: dark)');

function storedTheme() {
    try {
        return localStorage.getItem('theme') ?? 'system';
    } catch {
        return 'system';
    }
}

function applyTheme(theme = storedTheme()) {
    const isDark = theme === 'dark' || (theme === 'system' && media.matches);
    document.documentElement.classList.toggle('dark', isDark);
}

window.setTheme = (theme) => {
    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Storage can be unavailable (private mode); the choice then lasts for this page only.
    }
    applyTheme(theme);
};

window.currentTheme = storedTheme;

media.addEventListener('change', () => applyTheme());
document.addEventListener('livewire:navigated', () => applyTheme());
