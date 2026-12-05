<?php
class Solution {

    /**
     * @param Integer[] $nums1
     * @param Integer[] $nums2
     * @return Integer[]
     */
    function intersection($nums1, $nums2) {
        $answer = [];

        $nums2 = array_flip($nums2);
        $nums1 = array_unique($nums1);

        foreach($nums1 as $num1)
        {
            if (isset($nums2[$num1])) $answer[] = $num1;
        }

        return $answer;
    }
}
