<?php

//tow_ponits
//find two nombers that sum is equal to target

class two_points
{

    public array $list;
    public int $target;

    public function __construct($data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function findTarget()
    {

        //defined the points
        $left = 0;
        $rigth = count($this->list) - 1;

        //loop
        while ($left < $rigth) {

            $total = $this->list[$left] + $this->list[$rigth];//sum

            if ($total == $this->target) {
                return "pair fount: " . $left . " and " . $rigth;
                //dont found
            } elseif ($total < $this->target) {
                $left++;
            } elseif ($total > $this->target) {
                $rigth--;
            }


        }

        return "pair dont found";


    }

}

$pair = new two_points(["list" => [1, 2, 3, 4, 5, 6, 6, 5, 4, 6, 7], "target" => 9]);
var_dump($pair->findTarget());