<?php
declare(strict_types=1);

// 3. クラス Calculator
class Calculator
{
    // 文字列で渡された数値を足し、その合計を整数で返すメソッド
    public function add(string $x, string $y): int
    {
        // ここに実装
        return (int)$x + (int)$y;

    }
}

echo (new Calculator())->add("10", "20");