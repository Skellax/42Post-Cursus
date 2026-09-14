import 'package:flutter/material.dart';
import '../models/user.dart';

class HeaderInfo extends StatelessWidget {
  final User user;

  const HeaderInfo({super.key, required this.user});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(16.0),
      decoration: BoxDecoration(
        // opacity: 0.9, // BoxDecoration does not have an opacity property. Use Colors.blue.shade200.withOpacity(0.9) instead.
        color: Colors.blue.shade100.withOpacity(0.2),
        borderRadius: BorderRadius.circular(12.0),
      ),
      child: Row(
        children: [
          CircleAvatar(
            radius: 40.0,
            backgroundImage: NetworkImage(user.imageUrl),
          ),
          //Infos 
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Padding(
                  padding: const EdgeInsets.only(left: 10.0),
                  child: Text(
                    "Login: ${user.login}",
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 14.0,
                      fontWeight: FontWeight.bold,
                      color: Colors.blue.shade900,
                    ),
                  ),
                ),
                const SizedBox(height: 4.0),
                Padding(
                  padding: const EdgeInsets.only(left: 10.0),
                  child: Text(
                    "Email: ${user.email}",
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 12.0,
                      color: Colors.blue.shade900,
                    ),
                  ),
                ),
                const SizedBox(height: 4.0),
                Padding(
                  padding: const EdgeInsets.only(left: 10.0),
                  child: Text(
                    "Location: ${user.location}",
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 12.0,
                      color: Colors.blue.shade900,
                    ),
                  ),
                ),
                const SizedBox(height: 4.0),
                Padding(
                  padding: const EdgeInsets.only(left: 10.0),
                  child: Text(
                    "Wallet: ${user.wallet}₳",
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 12.0,
                      color: Colors.blue.shade900,
                    ),
                  ),
                ),
                const SizedBox(height: 10.0),
                Padding(
                  padding: const EdgeInsets.only(left: 10.0),
                  child: Text(
                    "Level ${user.level.toStringAsFixed(0)}",
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: TextStyle(
                      fontSize: 12.0,
                      color: Colors.blue.shade900,
                    ),
                  ),
                ),
                const SizedBox(height: 16.0),
                Builder(
                  builder: (context) {
                    double level = user.level;
                    double progress = level - level.floor();
                    return ClipRRect(
                      child: Stack(
                        alignment: Alignment.center,
                        children: [
                          LinearProgressIndicator(
                            value: progress,
                            semanticsLabel: 'Level Progress',
                            semanticsValue: '${(progress * 100).toStringAsFixed(1)}%',
                            minHeight: 18.0,
                            backgroundColor: Colors.grey.shade300,
                            valueColor:  AlwaysStoppedAnimation<Color>(Colors.blue.shade200),
                          ),
                          Text(
                            '${(progress * 100).toStringAsFixed(1)}%',
                            style: TextStyle(
                              color: Colors.blue.shade900,
                              fontWeight: FontWeight.bold,
                              
                            ),
                            
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}