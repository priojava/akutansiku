// =====================================================================
// THEME COLOR DEFINITIONS (DARK & LIGHT THEMES)
// =====================================================================

export const darkColors = {
  // Deep Premium Dark Theme (Slate/Navy Palette)
  background: '#0A0E17',
  backgroundElevated: '#0F1626',
  surface: '#141D2F',
  surfaceCard: '#1A253C',
  surfaceCardHover: '#22304E',
  surfaceBorder: '#283654',
  surfaceBorderLight: '#3B4D73',
  surfaceHighlight: '#263553',
  inputBg: '#0D1424',
  inputBorder: '#283654',
  inputFocusBorder: '#6366F1',

  // Primary & Accents
  primary: '#6366F1',       // Vibrant Indigo
  primaryLight: '#818CF8',
  primaryDark: '#4F46E5',
  primaryGlow: 'rgba(99, 102, 241, 0.35)',
  accentPurple: '#A855F7',
  accentCyan: '#06B6D4',
  
  // Financial Semantics
  income: '#10B981',        // Emerald
  incomeLight: 'rgba(16, 185, 129, 0.15)',
  incomeBorder: 'rgba(16, 185, 129, 0.3)',
  expense: '#F43F5E',       // Rose / Crimson
  expenseLight: 'rgba(244, 63, 94, 0.15)',
  expenseBorder: 'rgba(244, 63, 94, 0.3)',
  transfer: '#F59E0B',      // Amber
  transferLight: 'rgba(245, 158, 11, 0.15)',
  journal: '#38BDF8',       // Sky Blue
  journalLight: 'rgba(56, 189, 248, 0.15)',

  // Accounting Report Categories
  asset: '#06B6D4',         // Cyan
  liability: '#F59E0B',     // Amber
  equity: '#8B5CF6',        // Violet
  revenue: '#10B981',       // Emerald
  cost: '#EF4444',          // Red
  
  // Text & Typography
  textPrimary: '#F8FAFC',
  textSecondary: '#94A3B8',
  textMuted: '#64748B',
  textSubtle: '#475569',
  textInverse: '#0B0F19',
  
  // Platform & Badges
  iosBadge: '#38BDF8',
  androidBadge: '#4ADE80',
  
  // States
  success: '#10B981',
  warning: '#F59E0B',
  danger: '#EF4444',
  info: '#38BDF8',
};

export const lightColors = {
  // Clean Premium Light Theme (Modern Snow/Slate Palette)
  background: '#F8FAFC',
  backgroundElevated: '#FFFFFF',
  surface: '#FFFFFF',
  surfaceCard: '#FFFFFF',
  surfaceCardHover: '#F1F5F9',
  surfaceBorder: '#E2E8F0',
  surfaceBorderLight: '#CBD5E1',
  surfaceHighlight: '#F1F5F9',
  inputBg: '#F8FAFC',
  inputBorder: '#CBD5E1',
  inputFocusBorder: '#4F46E5',

  // Primary & Accents
  primary: '#4F46E5',       // Deep Indigo
  primaryLight: '#6366F1',
  primaryDark: '#3730A3',
  primaryGlow: 'rgba(79, 70, 229, 0.2)',
  accentPurple: '#9333EA',
  accentCyan: '#0891B2',
  
  // Financial Semantics
  income: '#059669',        // Emerald Green
  incomeLight: 'rgba(5, 150, 105, 0.12)',
  incomeBorder: 'rgba(5, 150, 105, 0.3)',
  expense: '#E11D48',       // Rose Red
  expenseLight: 'rgba(225, 29, 72, 0.12)',
  expenseBorder: 'rgba(225, 29, 72, 0.3)',
  transfer: '#D97706',      // Warm Amber
  transferLight: 'rgba(217, 119, 6, 0.12)',
  journal: '#0284C7',       // Sky Blue
  journalLight: 'rgba(2, 132, 199, 0.12)',

  // Accounting Report Categories
  asset: '#0891B2',
  liability: '#D97706',
  equity: '#7C3AED',
  revenue: '#059669',
  cost: '#DC2626',
  
  // Text & Typography
  textPrimary: '#0F172A',   // Slate 900
  textSecondary: '#475569', // Slate 600
  textMuted: '#64748B',     // Slate 500
  textSubtle: '#94A3B8',    // Slate 400
  textInverse: '#FFFFFF',
  
  // Platform & Badges
  iosBadge: '#0284C7',
  androidBadge: '#16A34A',
  
  // States
  success: '#059669',
  warning: '#D97706',
  danger: '#DC2626',
  info: '#0284C7',
};

// Global active theme mutable state (default: light theme)
export let activeThemeName = 'light';
export const activeThemeColors = { ...lightColors };

export function setGlobalTheme(themeName) {
  activeThemeName = themeName;
  const source = themeName === 'dark' ? darkColors : lightColors;
  Object.assign(activeThemeColors, source);
}

// Transparent Proxy so all existing `colors.key` usages reflect the current theme!
export const colors = new Proxy(lightColors, {
  get(target, prop) {
    if (prop in activeThemeColors) {
      return activeThemeColors[prop];
    }
    return target[prop];
  },
});

export default colors;
