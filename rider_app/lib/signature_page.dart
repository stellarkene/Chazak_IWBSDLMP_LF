import 'package:flutter/material.dart';
import 'package:signature/signature.dart';
import 'api.dart';

class SignaturePage extends StatefulWidget {
  final int deliveryId;
  final Map<String, dynamic> payload;

  const SignaturePage({super.key, required this.deliveryId, required this.payload});

  @override
  State<SignaturePage> createState() => _SignaturePageState();
}

class _SignaturePageState extends State<SignaturePage> {
  final _controller = SignatureController(
    penStrokeWidth: 3,
    penColor: Colors.black,
    exportBackgroundColor: Colors.white,
  );
  bool _sending = false;

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  void _snack(String msg) =>
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(msg)));

  Future<void> _submit() async {
    if (_controller.isEmpty) {
      _snack('Receiver must sign first');
      return;
    }
    setState(() => _sending = true);
    try {
      final bytes = await _controller.toPngBytes();
      await uploadSignature(widget.deliveryId, bytes!);
      if (!mounted) return;
      _snack('Delivery completed');
      Navigator.pop(context);
    } catch (e) {
      if (mounted) _snack(errorMessage(e));
    } finally {
      if (mounted) setState(() => _sending = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final p = widget.payload;
    return Scaffold(
      appBar: AppBar(title: const Text('Receiver signature')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          children: [
            Text('${p['product_name']} (${p['product_code']})',
                style: Theme.of(context).textTheme.titleMedium),
            Text('${p['municipality']}, ${p['city']}'),
            const SizedBox(height: 16),
            Expanded(
              child: Container(
                decoration: BoxDecoration(border: Border.all()),
                child: Signature(controller: _controller, backgroundColor: Colors.white),
              ),
            ),
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: _controller.clear,
                    child: const Text('Clear'),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: FilledButton(
                    onPressed: _sending ? null : _submit,
                    child: Text(_sending ? 'Sending...' : 'Submit'),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}