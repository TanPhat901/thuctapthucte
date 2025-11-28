<?php

class ZalopayController
{
    public function create_order()
    {
        require_once(__DIR__ . '/../../../public/zalopay/create_order.php');
    }

    public function callback()
    {
        require_once(__DIR__ . '/../../../public/zalopay/callback.php');
    }
}
