import { StatusBar } from 'expo-status-bar';
import Constants from 'expo-constants';
import * as SecureStore from 'expo-secure-store';
import React, { useEffect, useState } from 'react';
import {
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';

type User = {
  id: number;
  username: string;
  fullName: string;
  role: string;
};

type Module = {
  key: string;
  access: 'view' | 'manage';
};

type DashboardData = {
  user: User;
  currency: 'UGX';
  stats: Record<string, number>;
  modules: Module[];
};

type LoginResponse = {
  token: string;
  user: User;
};

const SERVER_KEY = 'hrpms_server_url';
const TOKEN_KEY = 'hrpms_mobile_token';
const MODULE_LABELS: Record<string, { title: string; detail: string }> = {
  staff: { title: 'Staff directory', detail: 'People and personnel records' },
  departments: { title: 'Departments', detail: 'School units and cost centres' },
  payroll: { title: 'Payroll', detail: 'Payroll and pay records' },
  leave: { title: 'Leave', detail: 'Leave applications and review' },
  vacancies: { title: 'Recruitment', detail: 'Vacancies and hiring activity' },
  reports: { title: 'Reports', detail: 'Operational summaries' },
};
const METRIC_LABELS: Record<string, string> = {
  staff: 'Staff on record',
  departments: 'Departments',
  leave_requests: 'Leave requests',
  vacancies: 'Open vacancies',
  monthly_payroll: 'Monthly payroll',
};

function getDefaultServerUrl(): string {
  const hostUri = Constants.expoConfig?.hostUri;
  const host = hostUri?.split(':')[0];
  return host ? `http://${host}/SHRPMS` : '';
}

function normalizeServerUrl(value: string): string {
  const trimmed = value.trim().replace(/\/+$/, '');
  return trimmed.endsWith('/public/api/index.php') ? trimmed : `${trimmed}/public/api/index.php`;
}

function formatMetric(key: string, value: number): string {
  if (key === 'monthly_payroll') {
    return `UGX ${Number(value).toLocaleString('en-UG', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`;
  }
  return Number(value).toLocaleString('en-UG');
}

export default function App() {
  const [serverUrl, setServerUrl] = useState(getDefaultServerUrl);
  const [identifier, setIdentifier] = useState('');
  const [password, setPassword] = useState('');
  const [token, setToken] = useState('');
  const [dashboard, setDashboard] = useState<DashboardData | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    let mounted = true;
    async function restoreSession() {
      const [savedServer, savedToken] = await Promise.all([
        SecureStore.getItemAsync(SERVER_KEY),
        SecureStore.getItemAsync(TOKEN_KEY),
      ]);
      if (!mounted) return;
      if (savedServer) setServerUrl(savedServer);
      if (savedToken) {
        setToken(savedToken);
        await loadDashboard(savedServer ?? serverUrl, savedToken, mounted);
      }
    }
    void restoreSession();
    return () => { mounted = false; };
  }, []);

  async function loadDashboard(server: string, accessToken: string, mounted = true) {
    const response = await fetch(`${normalizeServerUrl(server)}?action=dashboard`, {
      headers: { Authorization: `Bearer ${accessToken}`, Accept: 'application/json' },
    });
    const result = await response.json();
    if (!response.ok) {
      if (response.status === 401) await SecureStore.deleteItemAsync(TOKEN_KEY);
      throw new Error(result.error ?? 'Unable to load your dashboard.');
    }
    if (mounted) setDashboard(result as DashboardData);
  }

  async function signIn() {
    setError('');
    setLoading(true);
    const server = serverUrl.trim().replace(/\/+$/, '');
    try {
      const response = await fetch(`${normalizeServerUrl(server)}?action=login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ identifier: identifier.trim(), password }),
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error ?? 'Sign in failed.');
      const login = result as LoginResponse;
      await Promise.all([
        SecureStore.setItemAsync(SERVER_KEY, server),
        SecureStore.setItemAsync(TOKEN_KEY, login.token),
      ]);
      setToken(login.token);
      await loadDashboard(server, login.token);
    } catch (cause) {
      const message = cause instanceof Error ? cause.message : 'Could not connect to HRPMS.';
      const isConnectionFailure = /network request failed|connectexception|failed to connect|timed out/i.test(message);
      setError(isConnectionFailure
        ? `Can’t reach ${normalizeServerUrl(server)}. Keep both devices on the same Wi-Fi and allow Apache through Windows Firewall on the active network profile (TCP 80). Managed PCs may need an administrator to update firewall policy.`
        : message);
    } finally {
      setLoading(false);
    }
  }

  async function signOut() {
    const server = serverUrl;
    const accessToken = token;
    setLoading(true);
    try {
      await fetch(`${normalizeServerUrl(server)}?action=logout`, {
        method: 'DELETE',
        headers: { Authorization: `Bearer ${accessToken}` },
      });
    } catch {
      // Clear local credentials even when the server is unreachable.
    }
    await SecureStore.deleteItemAsync(TOKEN_KEY);
    setToken('');
    setDashboard(null);
    setPassword('');
    setLoading(false);
  }

  const loggedIn = Boolean(token && dashboard);

  return (
    <View style={styles.screen}>
      <StatusBar style="light" />
      <View style={styles.topRule} />
      {loggedIn && dashboard ? (
        <ScrollView contentContainerStyle={styles.dashboardContent}>
          <View style={styles.appBar}>
            <View style={styles.brandRow}>
              <View style={styles.brandMark}><Text style={styles.brandMarkText}>H</Text></View>
              <View>
                <Text style={styles.brandName}>HRPMS</Text>
                <Text style={styles.brandCaption}>SCHOOL OPERATIONS</Text>
              </View>
            </View>
            <Pressable onPress={signOut} accessibilityRole="button" style={styles.logoutButton}>
              <Text style={styles.logoutText}>Sign out</Text>
            </Pressable>
          </View>

          <View style={styles.welcome}>
            <Text style={styles.kicker}>{dashboard.user.role.toUpperCase()} WORKSPACE</Text>
            <Text style={styles.welcomeTitle}>Good day, {dashboard.user.fullName.split(' ')[0]}</Text>
            <Text style={styles.welcomeCopy}>Your school operations, at a glance.</Text>
            <View style={styles.welcomeRule} />
          </View>

          <View style={styles.sectionHeader}>
            <Text style={styles.sectionTitle}>Overview</Text>
            <Text style={styles.sectionMeta}>LIVE SUMMARY</Text>
          </View>
          <View style={styles.metricGrid}>
            {Object.entries(dashboard.stats).map(([key, value], index) => (
              <View key={key} style={[styles.metricCard, index % 2 === 1 && styles.metricCardAlt]}>
                <Text style={styles.metricLabel}>{METRIC_LABELS[key] ?? key.replaceAll('_', ' ')}</Text>
                <Text adjustsFontSizeToFit numberOfLines={1} style={styles.metricValue}>{formatMetric(key, value)}</Text>
                <View style={styles.metricRule} />
              </View>
            ))}
          </View>

          <View style={[styles.sectionHeader, styles.workHeader]}>
            <Text style={styles.sectionTitle}>Your work areas</Text>
            <Text style={styles.sectionMeta}>{dashboard.modules.length} AVAILABLE</Text>
          </View>
          <View style={styles.moduleList}>
            {dashboard.modules.map((module, index) => {
              const details = MODULE_LABELS[module.key] ?? { title: module.key, detail: 'School workspace' };
              return (
                <View key={module.key} style={styles.moduleRow}>
                  <View style={[styles.moduleNumber, index % 2 === 0 ? styles.moduleNumberGreen : styles.moduleNumberGold]}>
                    <Text style={styles.moduleNumberText}>{String(index + 1).padStart(2, '0')}</Text>
                  </View>
                  <View style={styles.moduleCopy}>
                    <Text style={styles.moduleTitle}>{details.title}</Text>
                    <Text style={styles.moduleDetail}>{details.detail}</Text>
                  </View>
                  <Text style={styles.accessPill}>{module.access === 'manage' ? 'MANAGE' : 'VIEW'}</Text>
                  <Text style={styles.moduleArrow}>›</Text>
                </View>
              );
            })}
          </View>
          <Text style={styles.footerNote}>HRPMS · UGX · Secure mobile session</Text>
        </ScrollView>
      ) : (
        <KeyboardAvoidingView behavior={Platform.OS === 'ios' ? 'padding' : undefined} style={styles.loginContainer}>
          <ScrollView contentContainerStyle={styles.loginContent} keyboardShouldPersistTaps="handled">
            <View style={styles.loginBrand}>
              <View style={styles.brandMarkLarge}><Text style={styles.brandMarkLargeText}>H</Text></View>
              <Text style={styles.brandNameLarge}>HRPMS</Text>
              <Text style={styles.loginSubtitle}>SCHOOL PEOPLE & PAYROLL</Text>
            </View>
            <View style={styles.loginHeading}>
              <Text style={styles.loginEyebrow}>MOBILE ACCESS</Text>
              <Text style={styles.loginTitle}>Welcome back.</Text>
              <Text style={styles.loginDescription}>Sign in to your role-based school workspace.</Text>
            </View>
            <View style={styles.form}>
              <Text style={styles.inputLabel}>SERVER ADDRESS</Text>
              <TextInput
                autoCapitalize="none"
                autoCorrect={false}
                keyboardType="url"
                onChangeText={setServerUrl}
                placeholder="http://192.168.1.10/SHRPMS"
                placeholderTextColor="#89968f"
                style={styles.input}
                value={serverUrl}
              />
              <Text style={styles.inputHint}>Auto-detected from the Expo QR code. Change it if Apache runs on another computer.</Text>
              <Text style={[styles.inputLabel, styles.passwordLabel]}>USERNAME OR EMAIL</Text>
              <TextInput
                autoCapitalize="none"
                autoCorrect={false}
                onChangeText={setIdentifier}
                placeholder="Username or email"
                placeholderTextColor="#89968f"
                style={styles.input}
                value={identifier}
              />
              <Text style={[styles.inputLabel, styles.passwordLabel]}>PASSWORD</Text>
              <TextInput
                onChangeText={setPassword}
                onSubmitEditing={signIn}
                placeholder="Your password"
                placeholderTextColor="#89968f"
                secureTextEntry
                style={styles.input}
                value={password}
              />
              {error ? <Text accessibilityRole="alert" style={styles.errorText}>{error}</Text> : null}
              <Pressable disabled={loading || !identifier || !password || !serverUrl} onPress={signIn} style={({ pressed }) => [styles.signInButton, pressed && styles.signInPressed, (loading || !identifier || !password) && styles.signInDisabled]}>
                {loading ? <ActivityIndicator color="#fff" /> : <Text style={styles.signInText}>Sign in <Text style={styles.signInArrow}>→</Text></Text>}
              </Pressable>
            </View>
            <Text style={styles.loginFooter}>Use the same account as your HRPMS web portal.</Text>
          </ScrollView>
        </KeyboardAvoidingView>
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  screen: { flex: 1, backgroundColor: '#f4f6f2' },
  topRule: { height: 8, backgroundColor: '#c28b48' },
  loginContainer: { flex: 1 },
  loginContent: { flexGrow: 1, paddingHorizontal: 26, paddingTop: 35, paddingBottom: 28 },
  loginBrand: { alignItems: 'center', marginBottom: 36 },
  brandMark: { width: 38, height: 38, alignItems: 'center', justifyContent: 'center', backgroundColor: '#d6e8df', borderRadius: 8 },
  brandMarkText: { color: '#1c5649', fontSize: 21, fontWeight: '800' },
  brandMarkLarge: { width: 56, height: 56, alignItems: 'center', justifyContent: 'center', backgroundColor: '#1c5649', borderRadius: 13, marginBottom: 12 },
  brandMarkLargeText: { color: '#eff7ef', fontSize: 30, fontWeight: '800' },
  brandName: { color: '#f7fbf7', fontSize: 15, fontWeight: '800', letterSpacing: 1 },
  brandNameLarge: { color: '#1f382f', fontSize: 20, fontWeight: '800', letterSpacing: 2 },
  brandCaption: { color: '#b5c6bc', fontSize: 8, fontWeight: '700', letterSpacing: 1 },
  loginSubtitle: { marginTop: 5, color: '#75867b', fontSize: 9, fontWeight: '700', letterSpacing: 1.4 },
  loginHeading: { marginBottom: 25 },
  loginEyebrow: { marginBottom: 9, color: '#9b6d36', fontSize: 10, fontWeight: '800', letterSpacing: 1.5 },
  loginTitle: { color: '#1d332b', fontSize: 30, fontWeight: '700', letterSpacing: 0 },
  loginDescription: { marginTop: 8, color: '#69776f', fontSize: 14, lineHeight: 21 },
  form: { padding: 20, backgroundColor: '#fff', borderColor: '#e1e7e0', borderWidth: 1, borderRadius: 8 },
  inputLabel: { marginBottom: 8, color: '#5f6d65', fontSize: 9, fontWeight: '800', letterSpacing: 1 },
  input: { height: 49, paddingHorizontal: 13, color: '#20362d', backgroundColor: '#fbfcfa', borderColor: '#dfe6df', borderWidth: 1, borderRadius: 5, fontSize: 14 },
  inputHint: { marginTop: 7, color: '#7e8a82', fontSize: 11 },
  passwordLabel: { marginTop: 19 },
  errorText: { marginTop: 14, color: '#a63e34', fontSize: 12, lineHeight: 18 },
  signInButton: { height: 51, alignItems: 'center', justifyContent: 'center', marginTop: 22, paddingHorizontal: 15, backgroundColor: '#205d4f', borderRadius: 5 },
  signInPressed: { backgroundColor: '#16483d' },
  signInDisabled: { opacity: 0.54 },
  signInText: { color: '#fff', fontSize: 14, fontWeight: '700' },
  signInArrow: { fontSize: 18 },
  loginFooter: { marginTop: 22, color: '#7b8880', textAlign: 'center', fontSize: 11 },
  dashboardContent: { paddingHorizontal: 20, paddingBottom: 28 },
  appBar: { height: 72, flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', borderBottomColor: '#e0e7df', borderBottomWidth: 1 },
  brandRow: { flexDirection: 'row', alignItems: 'center', gap: 10 },
  logoutButton: { paddingVertical: 9, paddingHorizontal: 12, borderColor: '#d9e1d9', borderWidth: 1, borderRadius: 4 },
  logoutText: { color: '#53645a', fontSize: 11, fontWeight: '700' },
  welcome: { position: 'relative', marginTop: 20, padding: 23, overflow: 'hidden', backgroundColor: '#1b4e43', borderRadius: 8 },
  kicker: { color: '#c5d8cd', fontSize: 9, fontWeight: '800', letterSpacing: 1.2 },
  welcomeTitle: { marginTop: 12, color: '#f4f7f2', fontSize: 25, fontWeight: '600' },
  welcomeCopy: { marginTop: 6, color: '#c4d1c9', fontSize: 12 },
  welcomeRule: { width: 52, height: 3, marginTop: 19, backgroundColor: '#d3a05d', borderRadius: 3 },
  sectionHeader: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginTop: 28, marginBottom: 12 },
  sectionTitle: { color: '#23382f', fontSize: 16, fontWeight: '700' },
  sectionMeta: { color: '#87948b', fontSize: 8, fontWeight: '800', letterSpacing: 1 },
  metricGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 9 },
  metricCard: { width: '48%', minHeight: 109, justifyContent: 'center', padding: 14, backgroundColor: '#fff', borderColor: '#e1e7e0', borderWidth: 1, borderTopColor: '#367866', borderTopWidth: 3, borderRadius: 6 },
  metricCardAlt: { borderTopColor: '#c28b48' },
  metricLabel: { color: '#738178', fontSize: 10, fontWeight: '600' },
  metricValue: { marginTop: 12, color: '#23382f', fontSize: 21, fontWeight: '700' },
  metricRule: { width: 24, height: 2, marginTop: 10, backgroundColor: '#dce5dc' },
  workHeader: { marginTop: 30 },
  moduleList: { backgroundColor: '#fff', borderColor: '#e1e7e0', borderWidth: 1, borderRadius: 6 },
  moduleRow: { minHeight: 75, flexDirection: 'row', alignItems: 'center', paddingHorizontal: 12, borderBottomColor: '#edf0ec', borderBottomWidth: 1 },
  moduleNumber: { width: 34, height: 34, alignItems: 'center', justifyContent: 'center', borderRadius: 6 },
  moduleNumberGreen: { backgroundColor: '#e0eee6' },
  moduleNumberGold: { backgroundColor: '#f3e9da' },
  moduleNumberText: { color: '#315d4d', fontSize: 9, fontWeight: '800' },
  moduleCopy: { flex: 1, marginLeft: 11 },
  moduleTitle: { color: '#273b31', fontSize: 12, fontWeight: '700' },
  moduleDetail: { marginTop: 4, color: '#839087', fontSize: 9 },
  accessPill: { color: '#718178', fontSize: 7, fontWeight: '800', letterSpacing: 0.6 },
  moduleArrow: { marginLeft: 8, color: '#a77a43', fontSize: 21 },
  footerNote: { marginTop: 23, color: '#97a198', textAlign: 'center', fontSize: 9, letterSpacing: 0.4 },
});
