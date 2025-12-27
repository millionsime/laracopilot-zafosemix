<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\QRCode;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;
use Illuminate\Support\Str;
use PDF;

class QRCodeController extends Controller
{
    public function index()
    {
        $qrCodes = QRCode::with('product')->withCount('scans')->paginate(10);
        return view('admin.qr-codes.index', compact('qrCodes'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.qr-codes.create', compact('products'));
    }

    public function generate(Request $request)
    {
        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',
            'batch_number' => 'required|string',
            'quantity' => 'required|integer|min:1|max:1000',
        ]);

        $product = Product::find($validatedData['product_id']);

        for ($i = 0; $i < $validatedData['quantity']; $i++) {
            $token = Str::random(32);
            $serialNumber = 'BARAKA-' . strtoupper(Str::random(8));

            $qrCode = QRCode::create([
                'product_id' => $product->id,
                'batch_number' => $validatedData['batch_number'],
                'token' => $token,
                'serial_number' => $serialNumber,
                'status' => 'unused',
            ]);

            // Generate QR code image
            $qrCodeImage = QrCodeGenerator::size(200)
                ->generate(route('verify', ['token' => $token]));

            // Save QR code image to storage
            $qrCodePath = 'qrcodes/' . $qrCode->id . '.svg';
            file_put_contents(storage_path('app/public/' . $qrCodePath), $qrCodeImage);

            $qrCode->update(['qr_code_path' => $qrCodePath]);
        }

        return redirect()->route('admin.qr-codes.index')
            ->with('success', 'Successfully generated ' . $validatedData['quantity'] . ' QR codes.');
    }

    public function export(Request $request)
    {
        $qrCode = QRCode::with('product')->findOrFail($request->qr_code_id);

        // Generate PDF with QR code
        $pdf = PDF::loadView('admin.qr-codes.export', compact('qrCode'));

        return $pdf->download('qr-code-' . $qrCode->serial_number . '.pdf');
    }

    public function analytics()
    {
        $qrCodes = QRCode::with('product')->withCount('scans')->get();

        $totalScans = $qrCodes->sum('scans_count');
        $averageScans = $qrCodes->count() > 0 ? $totalScans / $qrCodes->count() : 0;

        $mostScanned = $qrCodes->sortByDesc('scans_count')->take(5);
        $leastScanned = $qrCodes->sortBy('scans_count')->take(5);

        return view('admin.qr-codes.analytics', compact(
            'qrCodes',
            'totalScans',
            'averageScans',
            'mostScanned',
            'leastScanned'
        ));
    }
}