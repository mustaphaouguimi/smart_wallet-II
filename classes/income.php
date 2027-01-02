<?php
declare(strict_types=1);
require 'transaction.php';
class income extends transaction{
    public function getSignedAmount():flaot {
        return $this ->amount;
    }

}