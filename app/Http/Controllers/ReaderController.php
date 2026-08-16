<?php

namespace App\Http\Controllers;

use App\Support\EbookCatalog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function show(string $token, Request $request)
    {
        $email = $request->session()->get('pembeli_email');

        if (! $email) {
            return redirect()->route('login');
        }

        $book = $this->validateToken($token);

        if (! $book) {
            return response()->view('errors.403', [
                'message' => 'Token tidak valid atau masa aktif e-book sudah berakhir.',
            ], 403);
        }

        $viewer = EbookCatalog::findUserByEmail($email);

        if (! $viewer) {
            return response()->view('errors.403', [
                'message' => 'Akun Anda tidak terdaftar sebagai pembeli valid.',
            ], 403);
        }

        return view('reader', [
            'pembeli' => [
                'nama' => $viewer['nama'],
                'email' => $viewer['email'],
            ],
            'book' => $book,
        ]);
    }

    public function validateToken(string $token): ?array
    {
        $token = trim($token);

        if ($token === '') {
            return null;
        }

        $book = EbookCatalog::findByToken($token);

        if (! $book) {
            return null;
        }

        if (! $this->isTokenActive($book['expired_date'])) {
            return null;
        }

        return $book;
    }

    public function isTokenActive(Carbon|string|null $expiredDate): bool
    {
        if (! $expiredDate) {
            return true;
        }

        $date = $expiredDate instanceof Carbon ? $expiredDate : Carbon::parse($expiredDate);

        return now()->lessThanOrEqualTo($date);
    }
}