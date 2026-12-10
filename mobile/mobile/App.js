import { StatusBar } from 'expo-status-bar';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { useFonts, Inter_400Regular, Inter_500Medium, Inter_700Bold } from '@expo-google-fonts/inter';
import { AuthProvider, useAuth } from './src/context/AuthContext';
import LoginScreen from './src/screens/LoginScreen.js';
import HomeScreen from './src/screens/HomeSreen.js';
 
function Root() {
  const { user, booting } = useAuth();
  if (booting) return null;
  return user ? <HomeScreen /> : <LoginScreen />;
}
 
export default function App() {
  const [loaded] = useFonts({ Inter_400Regular, Inter_500Medium, Inter_700Bold });
  if (!loaded) return null;
 
  return (
    <SafeAreaProvider>
      <AuthProvider>
        <Root />
        <StatusBar style="dark" />
      </AuthProvider>
    </SafeAreaProvider>
  );
}
 