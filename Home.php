<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return $this->encrypt();
    }
    public function encrypt()
    {
        return view('vigenere_form', [
            'mode' => 'encrypt',
            'result' => '',
            'text' => '',
            'key' => ''
        ]);
    }

    public function encryptProcess()
    {
        $text = $this->request->getPost('text');
        $key  = $this->request->getPost('key');

        if (!$key) {
            return redirect()->back()->with('error', 'Key tidak boleh kosong');
        }

        $result = $this->vigenereEncrypt($text, $key);

        return view('vigenere_form', [
            'mode' => 'encrypt',
            'result' => $result,
            'text' => $text,
            'key' => $key
        ]);
    }
    public function decrypt()
    {
        return view('vigenere_form', [
            'mode' => 'decrypt',
            'result' => '',
            'text' => '',
            'key' => ''
        ]);
    }

    public function decryptProcess()
    {
        $text = $this->request->getPost('text');
        $key  = $this->request->getPost('key');

        if (!$key) {
            return redirect()->back()->with('error', 'Key tidak boleh kosong');
        }

        $result = $this->vigenereDecrypt($text, $key);

        return view('vigenere_form', [
            'mode' => 'decrypt',
            'result' => $result,
            'text' => $text,
            'key' => $key
        ]);
    }
    private function vigenereEncrypt($text, $key)
    {
        $result = '';
        $key = strtoupper($key);
        $keyLen = strlen($key);
        $j = 0;

        for ($i = 0; $i < strlen($text); $i++) {
            $c = $text[$i];

            if (ctype_alpha($c)) {
                $offset = ctype_upper($c) ? 65 : 97;
                $p = ord($c) - $offset;
                $k = ord($key[$j % $keyLen]) - 65;

                $result .= chr((($p + $k) % 26) + $offset);
                $j++;
            } else {
                $result .= $c;
            }
        }

        return $result;
    }

    private function vigenereDecrypt($text, $key)
    {
        $result = '';
        $key = strtoupper($key);
        $keyLen = strlen($key);
        $j = 0;

        for ($i = 0; $i < strlen($text); $i++) {
            $c = $text[$i];

            if (ctype_alpha($c)) {
                $offset = ctype_upper($c) ? 65 : 97;
                $p = ord($c) - $offset;
                $k = ord($key[$j % $keyLen]) - 65;

                $result .= chr((($p - $k + 26) % 26) + $offset);
                $j++;
            } else {
                $result .= $c;
            }
        }

        return $result;
    }
}