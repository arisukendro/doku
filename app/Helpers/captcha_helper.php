<?php

function generateCaptcha()
{
    $a = rand(1, 10);
    $b = rand(1, 10);

    session()->set('captcha', [
        'a' => $a,
        'b' => $b,
        'result' => $a + $b
    ]);
}
