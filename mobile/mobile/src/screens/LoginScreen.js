import { useRef, useState } from 'react';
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
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { useAuth } from '../context/AuthContext';
import { colors, fonts, space } from '../theme';

function messageFor(error) {
  const status = error?.response?.status;
  if (status === 400 || status === 401) return 'Email, username, atau kata sandi salah. Periksa lalu coba lagi.';
  if (!error?.response) return 'Tidak ada koneksi. Periksa jaringan Anda lalu coba lagi.';
  return 'Server sedang bermasalah. Coba lagi beberapa saat.';
}

function Field({ label, invalid, right, inputRef, ...props }) {
  const [focused, setFocused] = useState(false);
  const lineColor = invalid ? colors.red : focused ? colors.ink : colors.rule;
  return (
    <View style={styles.field}>
      <Text style={styles.label}>{label}</Text>
      <View style={[styles.inputRow, { borderBottomColor: lineColor, borderBottomWidth: focused || invalid ? 2 : 1 }]}>
        <TextInput
          ref={inputRef}
          style={styles.input}
          selectionColor={colors.ink}
          onFocus={() => setFocused(true)}
          onBlur={() => setFocused(false)}
          {...props}
        />
        {right}
      </View>
    </View>
  );
}

export default function LoginScreen() {
  const { signIn } = useAuth();
  const insets = useSafeAreaInsets();
  const passwordRef = useRef(null);

  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [reveal, setReveal] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const submit = async () => {
    if (loading) return;
    if (!username.trim() || !password) {
      setError('Isi email atau username dan kata sandi.');
      return;
    }
    setError('');
    setLoading(true);
    try {
      await signIn(username.trim(), password);
    } catch (e) {
      setError(messageFor(e));
      setLoading(false);
    }
  };

  return (
    <KeyboardAvoidingView style={styles.flex} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <ScrollView
        contentContainerStyle={[styles.container, { paddingTop: insets.top + 64, paddingBottom: insets.bottom + 32 }]}
        keyboardShouldPersistTaps="handled"
      >
        <Text style={styles.title} accessibilityRole="header">
          Masuk
        </Text>
        <Text style={styles.subtitle}>Gunakan akun Anda untuk melanjutkan.</Text>

        <View style={styles.form}>
          <Field
            label="Email atau username"
            value={username}
            onChangeText={setUsername}
            invalid={!!error}
            autoCapitalize="none"
            autoCorrect={false}
            autoComplete="username"
            textContentType="username"
            returnKeyType="next"
            onSubmitEditing={() => passwordRef.current?.focus()}
          />
          <Field
            label="Kata sandi"
            inputRef={passwordRef}
            value={password}
            onChangeText={setPassword}
            invalid={!!error}
            secureTextEntry={!reveal}
            autoCapitalize="none"
            autoComplete="current-password"
            textContentType="password"
            returnKeyType="go"
            onSubmitEditing={submit}
            right={
              <Pressable onPress={() => setReveal((v) => !v)} hitSlop={12} accessibilityRole="button">
                <Text style={styles.toggle}>{reveal ? 'Sembunyikan' : 'Lihat'}</Text>
              </Pressable>
            }
          />

          {!!error && (
            <Text style={styles.error} accessibilityLiveRegion="polite">
              {error}
            </Text>
          )}
        </View>

        <Pressable
          onPress={submit}
          disabled={loading}
          accessibilityRole="button"
          style={({ pressed }) => [styles.button, pressed && styles.buttonPressed, loading && styles.buttonLoading]}
        >
          {loading ? <ActivityIndicator color={colors.paper} /> : <Text style={styles.buttonText}>Masuk</Text>}
        </Pressable>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  flex: { flex: 1, backgroundColor: colors.paper },
  container: { flexGrow: 1, paddingHorizontal: space.page },
  title: {
    fontFamily: fonts.bold,
    fontSize: 64,
    lineHeight: 64,
    letterSpacing: -3,
    color: colors.ink,
  },
  subtitle: {
    fontFamily: fonts.regular,
    fontSize: 16,
    lineHeight: 24,
    color: colors.grey,
    marginTop: 16,
    maxWidth: 280,
  },
  form: { marginTop: 56, marginBottom: 40 },
  field: { marginBottom: space.gap },
  label: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink, marginBottom: 4 },
  inputRow: { flexDirection: 'row', alignItems: 'center', minHeight: 48 },
  input: {
    flex: 1,
    fontFamily: fonts.regular,
    fontSize: 18,
    color: colors.ink,
    paddingVertical: 8,
    paddingHorizontal: 0,
    outlineStyle: 'none',
  },
  toggle: { fontFamily: fonts.medium, fontSize: 13, color: colors.ink, textDecorationLine: 'underline' },
  error: { fontFamily: fonts.medium, fontSize: 14, lineHeight: 20, color: colors.red, marginTop: -8 },
  button: {
    backgroundColor: colors.ink,
    height: 56,
    alignItems: 'center',
    justifyContent: 'center',
  },
  buttonPressed: { backgroundColor: colors.red },
  buttonLoading: { opacity: 0.7 },
  buttonText: { fontFamily: fonts.medium, fontSize: 16, color: colors.paper },
});