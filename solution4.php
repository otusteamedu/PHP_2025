<?php
class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer
     */
    function findMaxK($nums) {

        $flipped = array_flip($nums);

        $max = -1;

        foreach($nums as $num)
        {
            if ($num > $max && isset($flipped[$num*-1])) $max = $num;
        }

        return $max;
    }
}
