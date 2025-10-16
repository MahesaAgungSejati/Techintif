<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class Auth implements FilterInterface
{

    //-------- WITH JWT --------//
    public function before(RequestInterface $request, $arguments = null)
    {
        $key = getenv('JWT_SECRET');
        $header = $request->getHeader("Authorization");
        $token = null;

        // Ambil token dari header
        if (!empty($header)) {
            if (preg_match('/Bearer\s(\S+)/', $header->getValue(), $matches)) {
                $token = $matches[1];
            }
        }

        // Jika token tidak ada, kembalikan respon error
        if (is_null($token) || empty($token)) {
            return service('response')->setJSON(['error' => 'Access denied, token required'])->setStatusCode(401);
        }

        try {
            // Decode token JWT
            $decoded = JWT::decode($token, new Key($key, 'HS256'));

            // Anda bisa menyimpan informasi pengguna dari token
            $request->userData = $decoded;
        } catch (Exception $ex) {
            // Token tidak valid atau sudah kadaluwarsa
            return service('response')->setJSON(['error' => 'Access denied, invalid token'])->setStatusCode(401);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak diperlukan tindakan setelah permintaan
    }
}
