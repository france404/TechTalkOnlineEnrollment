<?php

namespace App\Services;

use Illuminate\Http\Request;

class LoginCaptcha
{
    public const SESSION_A = 'login_captcha_a';

    public const SESSION_B = 'login_captcha_b';

    public const SESSION_ANSWER = 'login_captcha_answer';

    /**
     * Generate a new math challenge and store it in the session.
     *
     * @return array{a: int, b: int}
     */
    public function regenerate(Request $request): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);

        $request->session()->put(self::SESSION_A, $a);
        $request->session()->put(self::SESSION_B, $b);
        $request->session()->put(self::SESSION_ANSWER, $a + $b);

        return ['a' => $a, 'b' => $b];
    }

    /**
     * @return array{a: int, b: int}
     */
    public function operands(Request $request): array
    {
        $a = $request->session()->get(self::SESSION_A);
        $b = $request->session()->get(self::SESSION_B);

        if (! is_int($a) || ! is_int($b)) {
            return $this->regenerate($request);
        }

        return ['a' => $a, 'b' => $b];
    }

    public function matches(Request $request, mixed $answer): bool
    {
        $expected = $request->session()->get(self::SESSION_ANSWER);

        if ($expected === null) {
            return false;
        }

        return (int) $answer === (int) $expected;
    }

    public function forget(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_A,
            self::SESSION_B,
            self::SESSION_ANSWER,
        ]);
    }
}
