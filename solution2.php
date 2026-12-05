<?php
class Solution {

    /**
     * @param Integer[] $nums
     * @return Integer[]
     */
    function frequencySort($nums) {
        $frequencies = [];

        arsort($nums);

        foreach($nums as $num)
        {
            $frequencies[$num]++;
        }

        asort($frequencies);

        $answer = [];

        foreach($frequencies as $k=>$freq)
        {
            for ($z=0; $z<$freq; $z++) $answer[] = $k;
        }

        return $answer;
    }
}
