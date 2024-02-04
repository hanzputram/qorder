<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRController extends Controller
{

    public function view()
    {

        return view('qrgenerator');

    }

    public function generateQRCode(Request $request)
    {
        $url = $request->input('url', 'https://example.com'); // You can customize the URL here

        return response(QrCode::size(300)->generate($url))->header('Content-Type', 'image/png');
    }
}
