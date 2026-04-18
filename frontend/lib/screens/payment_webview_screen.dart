import 'package:flutter/material.dart';
import 'package:webview_flutter/webview_flutter.dart';

class PaymentWebviewScreen extends StatelessWidget {
  final String paymentUrl;

  // GANTI DOMAIN INI dengan domain aman dan unik untuk intercepting.
  // Pastikan ini SAMA PERSIS dengan callback URL di Laravel PaymentController.
  static const String successCallbackUrl =
      'https://your-app-callback.com/payment/success';
  static const String errorCallbackUrl =
      'https://your-app-callback.com/payment/error';

  const PaymentWebviewScreen({Key? key, required this.paymentUrl})
    : super(key: key);

  @override
  Widget build(BuildContext context) {
    final WebViewController controller = WebViewController()
      ..setJavaScriptMode(JavaScriptMode.unrestricted)
      ..setNavigationDelegate(
        NavigationDelegate(
          onNavigationRequest: (NavigationRequest request) {
            final url = request.url;

            // Cek jika URL adalah Callback Sukses
            if (url.startsWith(successCallbackUrl)) {
              Navigator.pop(context, 'success');
              return NavigationDecision.prevent;
            }

            // Cek jika URL adalah Callback Gagal/Error
            if (url.startsWith(errorCallbackUrl)) {
              Navigator.pop(context, 'failed');
              return NavigationDecision.prevent;
            }

            return NavigationDecision.navigate;
          },

          onPageStarted: (String url) {
            // Redundansi keamanan: Jika Midtrans redirect terlalu cepat
            if (url.startsWith(successCallbackUrl)) {
              Navigator.pop(context, 'success');
            } else if (url.startsWith(errorCallbackUrl)) {
              Navigator.pop(context, 'failed');
            }
          },
        ),
      )
      ..loadRequest(Uri.parse(paymentUrl));

    return Scaffold(
      appBar: AppBar(title: const Text('Pembayaran')),
      body: WebViewWidget(controller: controller),
    );
  }
}
