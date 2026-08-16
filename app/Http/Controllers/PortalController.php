<?php

namespace App\Http\Controllers;

use App\Support\EbookCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(Request $request): View
    {
        $email = $request->session()->get('pembeli_email');
        $nama = $request->session()->get('pembeli_name');

        if (! $email || ! $nama) {
            return view('auth.login');
        }

        $ebooks = EbookCatalog::allForUser($email);

        return view('portal.index', [
            'pembeli' => [
                'nama' => $nama,
                'email' => $email,
            ],
            'ebooks' => $ebooks,
        ]);
    }
}
