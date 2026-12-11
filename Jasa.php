<?php

namespace PemObjek\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use PemObjek\Marketplace\Produk;
use PemObjek\Marketplace\Payment;

class Jasa {
    
    use Produk;
    
    public function payment(Paymentinterface $payment) {
        return $payment->pay();

    }
}