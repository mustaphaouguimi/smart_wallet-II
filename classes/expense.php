<?php
declare(strict_types=1);
require 'transaction.php';
class expense extends transaction{
    public function getSignedAmount():faot{
        return -$this ->amount;
    }
}
