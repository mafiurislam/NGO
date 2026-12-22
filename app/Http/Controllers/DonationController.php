<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\SocialLink;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function __construct()
    {
        try {
            View::share('settings', WebsiteSetting::first());
            View::share('socialLinks', SocialLink::where('is_active', true)->get());
        } catch (\Throwable) {
            View::share('settings', null);
            View::share('socialLinks', collect());
        }
    }

    public function index()
    {
        return view('public.donation');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_name' => 'required|string|max:255',
            'mobile' => 'required|regex:/^[6-9]\d{9}$/',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'amount' => 'required|numeric|min:10|max:1000000',
            'payment_method' => 'nullable|string|max:100',
            'purpose' => 'nullable|string|max:255',
        ], [
            'mobile.regex' => __('Please enter a valid 10-digit Indian mobile number.'),
        ]);

        $validated['payment_method'] = $validated['payment_method'] ?? 'QR Code / Bank Transfer';
        $txnId = 'DON-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        $orderId = null;

        // If Razorpay keys are configured and Razorpay is chosen, create an official Razorpay Order
        $keyId = config('services.razorpay.key_id') ?: env('RAZORPAY_KEY_ID');
        $keySecret = config('services.razorpay.key_secret') ?: env('RAZORPAY_KEY_SECRET');

        if ($validated['payment_method'] === 'Razorpay' && $keyId && $keySecret) {
            try {
                $response = Http::withBasicAuth($keyId, $keySecret)
                    ->timeout(10)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount' => (int) round($validated['amount'] * 100),
                        'currency' => 'INR',
                        'receipt' => $txnId,
                        'notes' => [
                            'donor_name' => $validated['donor_name'],
                            'mobile' => $validated['mobile'],
                        ],
                    ]);
                if ($response->successful()) {
                    $orderId = $response->json('id');
                }
            } catch (\Throwable $e) {
                Log::warning('Razorpay order creation failed: ' . $e->getMessage());
            }
        }

        // Do not mark as successful until payment gateway / verification confirms it
        $donation = Donation::create(array_merge($validated, [
            'transaction_id' => $txnId,
            'razorpay_order_id' => $orderId,
            'status' => 'pending',
        ]));

        return redirect()->route('donation.status', $donation->transaction_id);
    }

    public function verifyRazorpay(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:donations,transaction_id',
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $donation = Donation::where('transaction_id', $request->transaction_id)->firstOrFail();
        $secret = config('services.razorpay.key_secret') ?: env('RAZORPAY_KEY_SECRET');

        if (!$secret) {
            return back()->with('error', __('Payment gateway secret key is not configured.'));
        }

        $generatedSignature = hash_hmac('sha256', $request->razorpay_order_id . '|' . $request->razorpay_payment_id, $secret);
        if (!hash_equals($generatedSignature, $request->razorpay_signature)) {
            $donation->update(['status' => 'failed']);
            return back()->with('error', __('Payment signature verification failed.'));
        }

        $donation->update([
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_order_id' => $request->razorpay_order_id,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('donation.status', $donation->transaction_id)->with('success', __('Thank you! Your donation has been verified.'));
    }

    public function submitReference(Request $request, $txnId)
    {
        $request->validate([
            'payment_screenshot' => 'required_without:payment_reference|nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'payment_reference' => 'nullable|string|max:100',
        ], [
            'payment_screenshot.required_without' => __('Please upload your payment screenshot or enter a transaction reference number.'),
        ]);

        $donation = Donation::where('transaction_id', $txnId)->where('status', 'pending')->firstOrFail();
        $updateData = [];

        if ($request->filled('payment_reference')) {
            $updateData['razorpay_payment_id'] = 'UTR: ' . trim($request->payment_reference);
        }

        if ($request->hasFile('payment_screenshot')) {
            $updateData['payment_screenshot'] = $request->file('payment_screenshot')->store('donations/proofs', 'public');
        }

        $donation->update($updateData);

        return back()->with('success', __('Thank you! Your donation screenshot has been submitted successfully. Our team will verify it and issue your official receipt.'));
    }

    public function lookup(Request $request)
    {
        $request->validate(['transaction_id' => 'required|string|max:50']);
        $donation = Donation::where('transaction_id', trim($request->transaction_id))->first();
        if (!$donation) {
            return back()->with('error', __('No donation record found for Transaction ID: :id', ['id' => $request->transaction_id]));
        }
        return redirect()->route('donation.status', $donation->transaction_id);
    }

    public function status($txnId)
    {
        $donation = Donation::where('transaction_id', $txnId)->firstOrFail();
        $razorpayKeyId = config('services.razorpay.key_id') ?: env('RAZORPAY_KEY_ID');
        return view('public.donation-status', compact('donation', 'razorpayKeyId'));
    }

    public function receipt($txnId)
    {
        $donation = Donation::where('transaction_id', $txnId)->where('status', 'paid')->firstOrFail();
        return view('public.donation-receipt', compact('donation'));
    }
}
