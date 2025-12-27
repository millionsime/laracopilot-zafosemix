<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\QRCode;
use App\Models\QRScan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $productCount = Product::count();
        $qrCodeCount = QRCode::count();
        $scanCount = QRScan::count();
        $suspiciousCount = QRCode::where('status', 'suspicious')->count();

        $recentScans = QRScan::with('qrCode.product')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $suspiciousActivity = QRCode::with('product')
            ->withCount('scans')
            ->where('status', 'suspicious')
            ->orderBy('scans_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'productCount',
            'qrCodeCount',
            'scanCount',
            'suspiciousCount',
            'recentScans',
            'suspiciousActivity'
        ));
    }
}