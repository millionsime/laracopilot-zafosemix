<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\QrScan;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verify($token)
    {
        $qrCode = QrCode::where('token', $token)->first();

        if (!$qrCode) {
            return view('verification.invalid');
        }

        $batch = $qrCode->batch;
        $product = $batch->product;

        // Check if this is the first scan
        $isFirstScan = $qrCode->scans()->count() === 0;

        // Record the scan
        $scan = QrScan::create([
            'qr_code_id' => $qrCode->id,
            'scan_time' => now(),
            'location' => $this->getApproximateLocation(),
            'scan_count' => 1,
        ]);

        // Update QR code status
        if ($isFirstScan) {
            $qrCode->update(['status' => 'verified']);
        } else {
            $qrCode->update(['status' => 'suspicious']);
        }

        return view('verification.result', compact('qrCode', 'batch', 'product', 'isFirstScan'));
    }

    protected function getApproximateLocation()
    {
        // In a real application, you would use a geolocation service
        // This is a simplified example
        $locations = [
            'New York, USA',
            'London, UK',
            'Tokyo, Japan',
            'Sydney, Australia',
            'Berlin, Germany',
        ];

        return $locations[array_rand($locations)];
    }
}