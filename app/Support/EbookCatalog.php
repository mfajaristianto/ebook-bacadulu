<?php

namespace App\Support;

use Carbon\Carbon;

class EbookCatalog
{
    public static function demoUser(): array
    {
        return [
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'password_hash' => '$2y$12$YQY4lez2el2/oszb.tSWOuf0Z6Q7XNoQRLXphGxrYuLF09zhYgfX6',
        ];
    }

    public static function findUserByEmail(string $email): ?array
    {
        $user = self::demoUser();

        if (strtolower(trim($email)) !== strtolower(trim($user['email']))) {
            return null;
        }

        return $user;
    }

    public static function allForUser(string $email): array
    {
        $user = self::findUserByEmail($email);

        if (! $user) {
            return [];
        }

        return [
            [
                'id' => 1,
                'title' => 'E-Book Premium: Dasar Digital Marketing',
                'token' => 'ebook-budi-001',
                'expired_date' => Carbon::now()->addDays(30),
                'cover' => asset('storage/books/buku-1/page-1.svg'),
            ],
            [
                'id' => 2,
                'title' => 'E-Book Premium: Strategi Penjualan Online',
                'token' => 'ebook-budi-002',
                'expired_date' => Carbon::now()->addDays(60),
                'cover' => asset('storage/books/buku-1/page-2.svg'),
            ],
        ];
    }

    public static function findByToken(string $token): ?array
    {
        foreach (self::allForUser(self::demoUser()['email']) as $book) {
            if ($book['token'] === trim($token)) {
                return $book;
            }
        }

        return null;
    }
}
