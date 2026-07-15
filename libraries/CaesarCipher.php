<?php
// libraries/CaesarCipher.php
class CaesarCipher {
    private $key = 3;
    private $alphabet = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];

    public function encrypt($text) {
        $text = strtoupper($text);
        $result = '';
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $pos = array_search($char, $this->alphabet);
                $newPos = ($pos + $this->key) % 26;
                $result .= $this->alphabet[$newPos];
            } else if (ctype_digit($char)) {
                $result .= (($char + $this->key) % 10);
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    public function decrypt($text) {
        $text = strtoupper($text);
        $result = '';
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $pos = array_search($char, $this->alphabet);
                $newPos = ($pos - $this->key + 26) % 26;
                $result .= $this->alphabet[$newPos];
            } else if (ctype_digit($char)) {
                $result .= (($char - $this->key + 10) % 10);
            } else {
                $result .= $char;
            }
        }
        return $result;
    }
}
?>