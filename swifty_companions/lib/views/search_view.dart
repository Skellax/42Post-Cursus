import 'package:flutter/material.dart';
import '../api/auth_call.dart';
import '../models/tokens_auth.dart';
import '../services/local_service.dart';
import 'detail_view.dart';

class SearchView extends StatefulWidget {
  final AuthService authService;
  final AuthTokens tokens;

  const SearchView({
  super.key, 
  required this.authService, 
  required this.tokens});

  @override
  SearchViewState createState() => SearchViewState();
}

class SearchViewState extends State<SearchView> {
  final TextEditingController searchController = TextEditingController();
  final LocalService _localService = LocalService();
  late AuthTokens _tokens;
  String? _errorMessage;
  String? _infoMessage;
  bool _isSearching = false;

  @override
  void initState() {
    super.initState();
    _tokens = widget.tokens;
  }


  Future<String> _ensureToken() async {
    if (_tokens.isAccessTokenExpired) {
      try {
        _tokens = await widget.authService.refresh();
      } catch (e) {
        throw Exception('Failed to refresh token: $e');
      }
    }
    return _tokens.accessToken;
  }

  

  Future<void> _searchUser() async {
    final login = searchController.text.trim();
    if (login.isEmpty) {
      setState(() {
        _errorMessage = 'Please enter a login .';
      });
      return;
    }

    setState(() {
      _isSearching = true;
      _errorMessage = null;
    });

    String? token;
    try {
      token = await _ensureToken();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _isSearching = false;
        _errorMessage = 'Authentication failed: $e';
      });
      return;
    }

    final user = await _localService.fetchUser(login, token: token);
    if (!mounted) return;

    if (user == null) {
      setState(() {
        _isSearching = false;
        _errorMessage = 'User not found.';
      });
    } else {
      setState(() {
        _isSearching = false;
        _errorMessage = null;
      });
      if (!mounted) return;
      Navigator.push(
        context,
        MaterialPageRoute(
          builder: (context) => DetailView(user: user, token: _tokens.accessToken),
        ),
      );
    }
  }

  @override
  void dispose() {
    searchController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) { 
    return Scaffold(
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              Colors.grey.shade100,
              Colors.blue.shade400,
            ],
          ),
        ),
        child: Center(
          child: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Column(
              
              children: [
                const Padding(padding: EdgeInsets.only(bottom: 16.0)),
                Text(
                  'Swifty',
                  style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                    fontFamily: 'FutureTech',
                    color: Colors.blue.shade900,
                    fontWeight: FontWeight.bold,
                    fontSize: 34,   
                  ),
                ),
                Text(
                  'Companions',
                  style: Theme.of(context).textTheme.headlineSmall?.copyWith(
                    fontFamily: 'FutureTech',
                    color: Colors.blue.shade700,
                    fontWeight: FontWeight.bold,
                    fontSize: 34,   
                  ),
                ),
                const SizedBox(height: 64.0),
                TextField(
                  style:  TextStyle(
                    color: Colors.blue.shade900,
                    fontFamily: 'Roboto',
                  ),
                  controller: searchController,
                  decoration: InputDecoration(
                    labelText: 'Enter login',
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12.0),
                      borderSide: BorderSide(
                        color: Colors.blue.shade700,
                        width: 2.0,
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 16.0),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.blue.shade700,
                    foregroundColor: Colors.white,
                  ),
                  onPressed: _isSearching ? null : _searchUser,
                  child: _isSearching
                      ? const CircularProgressIndicator()
                      : const Text('Search'),
                ),
                if (_errorMessage != null) ...[
                  const SizedBox(height: 16.0),
                  Text(
                    _errorMessage!,
                    style: const TextStyle(color: Colors.red),
                  ),
                ],
                const SizedBox(height: 8.0),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.blue.shade700,
                    foregroundColor: Colors.white,
                  ),
                  onPressed: () {
                    setState(() {
                      _tokens = AuthTokens(
                        accessToken: _tokens.accessToken,
                        refreshToken: _tokens.refreshToken,
                        accessTokenExpiration: DateTime.now().subtract(const Duration(seconds: 1)), // Expire the token
                      );
                      _infoMessage = 'Token manually expired for testing.';
                    });
                    print ("Token expire manuellement");
                  },
                  child: const Text('Simulate Token Expiration'),
                ),
                if (_infoMessage != null) ...[
                  const SizedBox(height: 16.0),
                  Text(
                    _infoMessage!,
                    style: const TextStyle(color: Colors.green),
                  ),
                ],   
              ],
            ),
          ),
        ),
      ),
    );
  }
}