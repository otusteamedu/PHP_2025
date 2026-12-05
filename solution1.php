<?php

class Solution
{

    /**
     * @param Integer[] $nums
     * @param Integer $target
     *
     * @return Integer[]
     */
    function twoSum($nums, $target)
    {
        $diffs = [];

        for ($i = 0; $i < count($nums); $i++) {
            $currentNumber = $nums[$i];

            if (isset($diffs[$currentNumber])) {
                return [$diffs[$currentNumber], $i];
            }

            $diff = $target - $currentNumber;

            $diffs[$diff] = $i;
        }

        return [];
    }
}
