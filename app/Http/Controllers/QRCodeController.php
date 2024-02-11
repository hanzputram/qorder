<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRCodeController extends Controller
{
    public function showForm()
    {
        return view('qrgenerator');
    }

  public function generateQRCode(Request $request)
    {
        // Validate the form data (e.g., URL)
        $request->validate([
            'url' => 'required|url', // Ensure the URL is valid
        ]);

        // Get the URL from the form submission
        $url = $request->input('url');

        // Generate the QR code
        $qrCode = QrCode::size(300)->generate($url);

        // Convert the QR code to base64 format
        $base64QRCode = base64_encode($qrCode);

        // Return the base64-encoded QR code
        return response()->json(['qrCode' => $base64QRCode]);
    }
}
