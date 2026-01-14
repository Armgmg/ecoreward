# 📱 Flutter/Mobile Implementation Guide

## Integrasi API EcoRewards dengan Flutter

---

## 1. Setup Dependencies

Tambahkan ke `pubspec.yaml`:

```yaml
dependencies:
  flutter:
    sdk: flutter
  http: ^1.1.0
  dio: ^5.3.0
  image_picker: ^1.0.0
  shared_preferences: ^2.2.0
  provider: ^6.0.0
```

---

## 2. API Service Class

Buat file `lib/services/api_service.dart`:

```dart
import 'package:http/http.dart' as http;
import 'package:image_picker/image_picker.dart';
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  static const String baseUrl = 'http://192.168.1.X:8000/api';
  String? _token;

  // Initialize with saved token
  Future<void> initToken() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString('auth_token');
  }

  // ============ AUTH ============

  /// Register new user
  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/register'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        }),
      );

      if (response.statusCode == 201 || response.statusCode == 200) {
        final data = jsonDecode(response.body);
        _token = data['data']['token'];
        
        // Save token
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', _token!);
        
        return data;
      } else {
        throw Exception('Register failed: ${response.body}');
      }
    } catch (e) {
      rethrow;
    }
  }

  /// Login user
  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/login'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'email': email,
          'password': password,
        }),
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        _token = data['data']['token'];
        
        // Save token
        final prefs = await SharedPreferences.getInstance();
        await prefs.setString('auth_token', _token!);
        
        return data;
      } else {
        throw Exception('Login failed: ${response.body}');
      }
    } catch (e) {
      rethrow;
    }
  }

  /// Get current user
  Future<Map<String, dynamic>> getCurrentUser() async {
    return await _getRequest('/me');
  }

  /// Logout
  Future<bool> logout() async {
    try {
      await _postRequest('/logout', {});
      _token = null;
      
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove('auth_token');
      
      return true;
    } catch (e) {
      return false;
    }
  }

  // ============ SCAN SAMPAH ============

  /// Upload scan sampah
  Future<Map<String, dynamic>> uploadScan({
    required XFile imageFile,
    Map<String, dynamic>? detectedItems,
  }) async {
    try {
      var request = http.MultipartRequest(
        'POST',
        Uri.parse('$baseUrl/scan'),
      );

      // Add headers
      request.headers['Authorization'] = 'Bearer $_token';

      // Add image file
      request.files.add(
        await http.MultipartFile.fromPath(
          'image',
          imageFile.path,
        ),
      );

      // Add detected items if available
      if (detectedItems != null) {
        request.fields['detected_items'] = jsonEncode(detectedItems);
      }

      final response = await request.send();
      final responseBody = await response.stream.bytesToString();

      if (response.statusCode == 201) {
        return jsonDecode(responseBody);
      } else {
        throw Exception('Upload failed: $responseBody');
      }
    } catch (e) {
      rethrow;
    }
  }

  /// Get all user scans
  Future<Map<String, dynamic>> getUserScans() async {
    return await _getRequest('/scans');
  }

  /// Get specific scan detail
  Future<Map<String, dynamic>> getScanDetail(int scanId) async {
    return await _getRequest('/scan/$scanId');
  }

  // ============ POINTS ============

  /// Get user points
  Future<Map<String, dynamic>> getPoints() async {
    return await _getRequest('/points');
  }

  // ============ HISTORY ============

  /// Get transaction and scan history
  Future<Map<String, dynamic>> getHistory() async {
    return await _getRequest('/history');
  }

  // ============ REWARDS ============

  /// Get available rewards
  Future<Map<String, dynamic>> getRewards() async {
    return await _getRequest('/rewards');
  }

  /// Redeem reward
  Future<Map<String, dynamic>> redeemReward(int rewardId) async {
    return await _postRequest('/redeem', {'reward_id': rewardId});
  }

  // ============ HELPER METHODS ============

  Future<Map<String, dynamic>> _getRequest(String endpoint) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl$endpoint'),
        headers: {
          'Authorization': 'Bearer $_token',
          'Content-Type': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        return jsonDecode(response.body);
      } else if (response.statusCode == 401) {
        throw Exception('Unauthorized');
      } else {
        throw Exception('Request failed: ${response.body}');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<Map<String, dynamic>> _postRequest(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl$endpoint'),
        headers: {
          'Authorization': 'Bearer $_token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(body),
      );

      if (response.statusCode == 200 || response.statusCode == 201) {
        return jsonDecode(response.body);
      } else if (response.statusCode == 401) {
        throw Exception('Unauthorized');
      } else {
        throw Exception('Request failed: ${response.body}');
      }
    } catch (e) {
      rethrow;
    }
  }
}
```

---

## 3. Auth Provider

Buat file `lib/providers/auth_provider.dart`:

```dart
import 'package:flutter/material.dart';
import '../services/api_service.dart';

class AuthProvider with ChangeNotifier {
  final ApiService _apiService = ApiService();
  
  bool _isLoading = false;
  String? _token;
  Map<String, dynamic>? _user;
  String? _errorMessage;

  bool get isLoading => _isLoading;
  bool get isAuthenticated => _token != null;
  Map<String, dynamic>? get user => _user;
  String? get errorMessage => _errorMessage;

  AuthProvider() {
    _initToken();
  }

  Future<void> _initToken() async {
    await _apiService.initToken();
    notifyListeners();
  }

  Future<bool> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      _isLoading = true;
      _errorMessage = null;
      notifyListeners();

      final response = await _apiService.register(
        name: name,
        email: email,
        password: password,
        passwordConfirmation: passwordConfirmation,
      );

      _token = response['data']['token'];
      _user = response['data']['user'];
      
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<bool> login({
    required String email,
    required String password,
  }) async {
    try {
      _isLoading = true;
      _errorMessage = null;
      notifyListeners();

      final response = await _apiService.login(
        email: email,
        password: password,
      );

      _token = response['data']['token'];
      _user = response['data']['user'];
      
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<bool> logout() async {
    try {
      _isLoading = true;
      notifyListeners();

      await _apiService.logout();
      
      _token = null;
      _user = null;
      
      _isLoading = false;
      notifyListeners();
      return true;
    } catch (e) {
      _errorMessage = e.toString();
      _isLoading = false;
      notifyListeners();
      return false;
    }
  }

  Future<void> getCurrentUser() async {
    try {
      final response = await _apiService.getCurrentUser();
      _user = response['data'];
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString();
      notifyListeners();
    }
  }
}
```

---

## 4. Scan Upload Implementation

Buat file `lib/screens/scan_screen.dart`:

```dart
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:provider/provider.dart';
import '../services/api_service.dart';
import '../providers/auth_provider.dart';

class ScanScreen extends StatefulWidget {
  @override
  State<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends State<ScanScreen> {
  final ImagePicker _imagePicker = ImagePicker();
  final ApiService _apiService = ApiService();
  
  bool _isLoading = false;
  XFile? _selectedImage;

  @override
  void initState() {
    super.initState();
    _apiService.initToken();
  }

  Future<void> _pickImage() async {
    try {
      final image = await _imagePicker.pickImage(
        source: ImageSource.camera,
        imageQuality: 85,
      );

      if (image != null) {
        setState(() => _selectedImage = image);
      }
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }

  Future<void> _uploadScan() async {
    if (_selectedImage == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Silakan pilih gambar terlebih dahulu')),
      );
      return;
    }

    try {
      setState(() => _isLoading = true);

      final response = await _apiService.uploadScan(
        imageFile: _selectedImage!,
        detectedItems: {
          'items': [
            {'type': 'plastik', 'weight': 0.5},
          ]
        },
      );

      setState(() => _isLoading = false);

      if (response['success']) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(response['message'])),
        );
        
        setState(() => _selectedImage = null);
      }
    } catch (e) {
      setState(() => _isLoading = false);
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('Error: $e')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('📸 Scan Sampah'),
        backgroundColor: Colors.green[700],
      ),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            if (_selectedImage != null)
              Image.file(
                File(_selectedImage!.path),
                height: 300,
                fit: BoxFit.cover,
              )
            else
              Container(
                height: 300,
                decoration: BoxDecoration(
                  border: Border.all(color: Colors.grey),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: const Center(
                  child: Text('Belum ada gambar dipilih'),
                ),
              ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: _pickImage,
              icon: const Icon(Icons.camera),
              label: const Text('Ambil Foto'),
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.green[700],
                padding: const EdgeInsets.symmetric(vertical: 16),
              ),
            ),
            const SizedBox(height: 16),
            ElevatedButton.icon(
              onPressed: _isLoading ? null : _uploadScan,
              icon: const Icon(Icons.cloud_upload),
              label: _isLoading
                  ? const SizedBox(
                      height: 20,
                      width: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                      ),
                    )
                  : const Text('Upload Scan'),
              style: ElevatedButton.styleFrom(
                backgroundColor: Colors.blue[700],
                padding: const EdgeInsets.symmetric(vertical: 16),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
```

---

## 5. Example Usage di Main App

```dart
void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  runApp(
    MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
      ],
      child: const MyApp(),
    ),
  );
}

class MyApp extends StatelessWidget {
  const MyApp({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'EcoRewards',
      theme: ThemeData(primarySwatch: Colors.green),
      home: Consumer<AuthProvider>(
        builder: (context, auth, _) {
          return auth.isAuthenticated 
            ? const HomeScreen()
            : const LoginScreen();
        },
      ),
    );
  }
}
```

---

## 6. Tips & Best Practices

✅ **DO:**
- Save token ke SharedPreferences untuk persistent login
- Handle error responses dengan baik
- Validate image size sebelum upload
- Show loading indicator saat request
- Compress image sebelum upload untuk hemat bandwidth
- Use proper error handling dengan try-catch

❌ **DON'T:**
- Store sensitive data di plain text
- Upload image tanpa compression
- Ignore error responses
- Make API calls di UI thread tanpa async/await
- Hardcode API base URL (gunakan environment variables)

---

## 7. CORS Configuration (untuk development)

Jika mendapat CORS error, pastikan Android emulator bisa akses PC:

**Android Emulator:**
```
API Base URL: http://10.0.2.2:8000/api
```

**iOS Simulator:**
```
API Base URL: http://localhost:8000/api
```

**Device Real:**
```
API Base URL: http://192.168.1.X:8000/api  // Ganti X dengan IP PC Anda
```

Cek IP PC dengan command: `ipconfig` (Windows) atau `ifconfig` (Linux/Mac)

---

Last Updated: January 4, 2026
