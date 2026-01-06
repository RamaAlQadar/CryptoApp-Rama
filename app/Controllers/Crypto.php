<?php

namespace App\Controllers;

use App\Models\HistoryModel;

class Crypto extends BaseController
{
    public function index()
    {
        return view('home');
    }

    // Generate public & private key
    public function generateKey()
    {
        $opensslConfig = "C:/xampp/apache/conf/openssl/openssl.cnf";

        if (!file_exists($opensslConfig)) {
            return "Error: File openssl.cnf tidak ditemukan di: " . $opensslConfig;
        }

        $config = [
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
            "config"           => $opensslConfig
        ];

        $res = openssl_pkey_new($config);

        if ($res === false) {
            return "Gagal membuat keypair. Cek kembali file openssl.cnf";
        }

        openssl_pkey_export($res, $privateKey, null, $config);
        $keyDetails = openssl_pkey_get_details($res);
        $publicKey = $keyDetails['key'];

        $keysPath = WRITEPATH . 'keys/';
        if (!is_dir($keysPath)) {
            mkdir($keysPath, 0777, true);
        }

        file_put_contents($keysPath . 'private.pem', $privateKey);
        file_put_contents($keysPath . 'public.pem', $publicKey);

        return view('key_success');
    }

    // ENCRYPT
    public function encrypt()
    {
        $text = $this->request->getPost('text');

        $publicKeyPath = WRITEPATH . 'keys/public.pem';
        if (!file_exists($publicKeyPath)) {
            return "Public key tidak ditemukan. Harap generate key dulu.";
        }

        $publicKey = file_get_contents($publicKeyPath);
        openssl_public_encrypt($text, $encrypted, $publicKey);
        $cipher = base64_encode($encrypted);

        // Simpan history ke database
        $history = new HistoryModel();
        $history->insert([
            'input_text'  => $text,
            'output_text' => $cipher,
            'type'        => 'encrypt',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return view('encrypt_result', ['cipher' => $cipher]);
    }

    // DECRYPT
    public function decrypt()
    {
        $cipher = $this->request->getPost('cipher');
        $cipher_decoded = base64_decode($cipher);

        $privateKeyPath = WRITEPATH . 'keys/private.pem';
        if (!file_exists($privateKeyPath)) {
            return "Private key tidak ditemukan. Harap generate key dulu.";
        }

        $privateKey = file_get_contents($privateKeyPath);
        openssl_private_decrypt($cipher_decoded, $decrypted, $privateKey);

        // Simpan history ke database
        $history = new HistoryModel();
        $history->insert([
            'input_text'  => $cipher,
            'output_text' => $decrypted,
            'type'        => 'decrypt',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return view('decrypt_result', ['text' => $decrypted]);
    }
}

