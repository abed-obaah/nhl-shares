<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Approval;

class KycController extends Controller
{
    /**
     * Display the KYC submission page.
     */
    public function index()
    {
        $user = Auth::user();
        return view('kyc.index', compact('user'));
    }

    /**
     * Store the submitted KYC document.
     */
    public function store(Request $request)
    {
        $request->validate([
            'document' => 'required|image|mimes:jpeg,png,jpg,pdf|max:5120',
        ]);

        $user = Auth::user();

        if ($request->hasFile('document')) {
            // Delete old document if exists
            if ($user->kyc_document_path) {
                Storage::delete($user->kyc_document_path);
            }

            $path = $request->file('document')->store('kyc', 'public');

            $user->update([
                'kyc_status' => 'pending',
                'kyc_document_path' => $path,
                'kyc_submitted_at' => now(),
            ]);

            // Create Approval record for the admin approvals center
            Approval::updateOrCreate(
                ['user_id' => $user->id, 'type' => 'user_verification', 'status' => 'pending'],
                [
                    'details' => [
                        'document_path' => $path,
                        'submitted_at' => now(),
                    ]
                ]
            );

            // Log Activity
            try {
                \App\Models\Activity::create([
                    'user_id' => $user->id,
                    'type' => 'kyc',
                    'action' => 'Identity Verification Submitted',
                    'description' => 'You submitted documentation for identity verification.',
                    'icon' => 'id-card',
                    'color' => 'text-blue-400',
                    'bg_color' => 'bg-blue-400/10',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to log KYC activity: ' . $e->getMessage());
            }

            return back()->with('success', 'Your identification document has been submitted and is pending review.');
        }

        return back()->with('error', 'Failed to upload document.');
    }
}
