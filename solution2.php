<?php
class Solution {

    private const MIN_VALUE = -100;
    private const MAX_VALUE = 100;

    /**
     * @param Integer[] $nums
     * @return Integer[]
     */
    function frequencySort($nums)
    {
        $n = count($nums);

        $counts = array_fill(0, self::MAX_VALUE - self::MIN_VALUE + 1, 0);
        foreach ($nums as $num) {
            $counts[$num - self::MIN_VALUE]++;
        }

        $valuesByFrequency = array_fill(1, $n, []);
        for ($value = self::MAX_VALUE; $value >= self::MIN_VALUE; $value--) {
            $freq = $counts[$value - self::MIN_VALUE];

            if ($freq > 0) {
                $valuesByFrequency[$freq][] = $value;
            }
        }

        $answer = [];
        for ($freq = 1; $freq <= $n; $freq++) {
            foreach ($valuesByFrequency[$freq] as $value) {
                for ($i = 0; $i < $freq; $i++) {
                    $answer[] = $value;
                }
            }
        }

        return $answer;
    }
}
