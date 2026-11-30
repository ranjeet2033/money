<?php

namespace App\Http\Controllers;

use App\Models\CallbackRequest;
use Illuminate\Http\Request;

class CallbackRequestController extends Controller
{
    /**
     * Store a new callback request from the landing page.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|regex:/^[0-9]{10}$/',
            'service' => 'required|string',
        ], [
            'name.required' => 'Please enter your full name.',
            'name.max' => 'The name is too long.',
            'phone.required' => 'Please enter your mobile number.',
            'phone.regex' => 'Please enter a valid 10-digit mobile number (e.g. 9876543210).',
            'service.required' => 'Please select a service.',
        ]);

        $notes = null;
        if ($request->filled('city') || $request->filled('message')) {
            $notesArr = [];
            if ($request->filled('city')) {
                $notesArr[] = "City: " . $request->input('city');
            }
            if ($request->filled('message')) {
                $notesArr[] = "Message: " . $request->input('message');
            }
            $notes = implode(" | ", $notesArr);
        }

        $callback = CallbackRequest::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'service' => $validated['service'],
            'status' => 'pending',
            'notes' => $notes,
        ]);

        defer(function () use ($callback) {
            try {
                $adminEmail = env('ADMIN_EMAIL', config('mail.from.address'));
                if ($adminEmail) {
                    \Illuminate\Support\Facades\Mail::to($adminEmail)->send(
                        new \App\Mail\AdminNotificationMail('Callback Request', $callback->toArray())
                    );
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send admin notification email: ' . $e->getMessage());
            }
        });

        // Generate WhatsApp message for instant delivery to 7217645059
        $waNumber = '917217645059';
        $serviceName = ucwords(str_replace(['-', '_'], ' ', $validated['service']));
        $cityName = $request->input('city');
        $msgText = $request->input('message');

        $waText = "Namaste Foundida Team,\n"
            . "I would like to enquire about your services.\n\n"
            . "📌 *Lead Details:*\n"
            . "👤 *Name:* " . $validated['name'] . "\n"
            . "📱 *Phone:* +91 " . $validated['phone'] . "\n"
            . "💼 *Service:* " . $serviceName . "\n";
        if ($cityName) {
            $waText .= "📍 *City/State:* " . $cityName . "\n";
        }
        if ($msgText) {
            $waText .= "💬 *Message:* " . $msgText . "\n";
        }
        $waText .= "\nPlease share pricing, timeline, and details.";

        $waUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode($waText);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your request has been received. Redirecting to WhatsApp...',
                'whatsapp_url' => $waUrl,
            ]);
        }

        return redirect()->away($waUrl)
            ->withInput()
            ->with('callback_success', 'Thank you! Your request has been received. Our experts will contact you shortly.')
            ->with('whatsapp_url', $waUrl);
    }

    /**
     * Display a listing of the callback requests in the admin panel.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        
        $query = CallbackRequest::query();
        
        if ($status && in_array($status, ['pending', 'contacted', 'canceled'])) {
            $query->where('status', $status);
        }
        
        $callbacks = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.callbacks.index', compact('callbacks'));
    }

    /**
     * Update the status of a specific callback request.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,contacted,canceled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $callback = CallbackRequest::findOrFail($id);
        $callback->update([
            'status' => $request->status,
            'notes' => $request->notes ?? $callback->notes,
        ]);

        return redirect()->back()->with('success', 'Callback status updated successfully.');
    }

    /**
     * Delete a callback request.
     */
    public function destroy($id)
    {
        $callback = CallbackRequest::findOrFail($id);
        $callback->delete();

        return redirect()->back()->with('success', 'Callback request deleted successfully.');
    }
}
