<?php

namespace PemObjek\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

class Qris implements Paymentinterface {
    
    public function pay() {
        return "bayar QRIS ";
    }
  
}