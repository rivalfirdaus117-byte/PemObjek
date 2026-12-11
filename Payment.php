<?php

namespace PemObjek\Marketplace;

interface Paymentinterface {

    public function pay();
}

class Payment implements Paymentinterface {

    public function pay() {
        return "Metode pembayaran.";
    }
}