import React, { createContext, useContext, useState, useEffect } from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { darkColors, lightColors, setGlobalTheme, activeThemeName } from '../theme/colors';

const STORAGE_KEY_THEME = '@akuntansi_theme';

const defaultThemeContext = {
  theme: 'light',
  isDark: false,
  colors: lightColors,
  setTheme: async () => {},
  toggleTheme: async () => {},
};

const ThemeContext = createContext(defaultThemeContext);

export function ThemeProvider({ children }) {
  const [theme, setThemeState] = useState(activeThemeName || 'light');

  useEffect(() => {
    AsyncStorage.getItem(STORAGE_KEY_THEME).then((saved) => {
      if (saved === 'light' || saved === 'dark') {
        setThemeState(saved);
        setGlobalTheme(saved);
      } else {
        setThemeState('light');
        setGlobalTheme('light');
      }
    });
  }, []);

  const setTheme = async (newTheme) => {
    if (newTheme !== 'light' && newTheme !== 'dark') return;
    setThemeState(newTheme);
    setGlobalTheme(newTheme);
    await AsyncStorage.setItem(STORAGE_KEY_THEME, newTheme);
  };

  const toggleTheme = async () => {
    const next = theme === 'dark' ? 'light' : 'dark';
    await setTheme(next);
  };

  const activeColors = theme === 'light' ? lightColors : darkColors;

  return (
    <ThemeContext.Provider
      value={{
        theme,
        isDark: theme === 'dark',
        colors: activeColors,
        setTheme,
        toggleTheme,
      }}
    >
      {children}
    </ThemeContext.Provider>
  );
}

export function useTheme() {
  const ctx = useContext(ThemeContext);
  return ctx || defaultThemeContext;
}
