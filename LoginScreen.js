import React, { useState } from 'react';
import { 
  View, 
  Text, 
  TextInput, 
  TouchableOpacity, 
  StyleSheet, 
  Alert,
  Image
} from 'react-native';

export default function LoginScreen({ navigation }) {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');

  const handleLogin = async () => {
    try {
      const response = await fetch('https://yourdomain.com/login_user.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
      });

      const result = await response.text();
      if (result.includes('dashboard_casis.php')) {
        // Anda bisa redirect ke halaman lain di React Native
        Alert.alert('Login Berhasil', 'Selamat datang!');
        navigation.navigate('DashboardCasis'); // Ganti sesuai nama screen
      } else {
        Alert.alert('Login Gagal', 'Nama atau password salah!');
      }
    } catch (error) {
      Alert.alert('Kesalahan', 'Terjadi kesalahan saat menghubungkan ke server');
    }
  };

  return (
    <View style={styles.container}>
      {/* Animasi bisa pakai LottieView */}
      <Image 
        source={require('./assets/logo.png')} // Ganti dengan asset Anda
        style={{ width: 100, height: 100, marginBottom: 20 }}
      />

      <Text style={styles.title}>Login Siswa</Text>

      <TextInput
        placeholder="Masukkan Nama"
        value={username}
        onChangeText={setUsername}
        style={styles.input}
      />

      <TextInput
        placeholder="********"
        value={password}
        onChangeText={setPassword}
        secureTextEntry
        style={styles.input}
      />

      <TouchableOpacity style={styles.button} onPress={handleLogin}>
        <Text style={styles.buttonText}>Login</Text>
      </TouchableOpacity>
    </View>
  );
}

// 🎨 Styling
const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#667eea',
    alignItems: 'center',
    justifyContent: 'center',
    padding: 20
  },
  title: {
    fontSize: 26,
    fontWeight: 'bold',
    color: '#fff',
    marginBottom: 20
  },
  input: {
    width: '100%',
    backgroundColor: '#fff',
    borderRadius: 10,
    padding: 15,
    marginBottom: 15,
    fontSize: 16
  },
  button: {
    backgroundColor: '#764ba2',
    padding: 15,
    borderRadius: 10,
    width: '100%',
    alignItems: 'center'
  },
  buttonText: {
    color: '#fff',
    fontWeight: 'bold',
    fontSize: 18
  }
});
