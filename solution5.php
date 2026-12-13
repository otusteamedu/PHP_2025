<?php
class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer[]
     */
    function smallerNumbersThanCurrent($nums) {

        $sorted = $nums;
        sort($sorted);
        $indexes = array_flip($sorted);
        $counts = [];

        $eachNumCount = array_count_values($nums);

        foreach ($nums as $num)
        {
            $numCount = $eachNumCount[$num];
            $counts[] = $indexes[$num]-($numCount-1);
        }


        return $counts;
    }
}
