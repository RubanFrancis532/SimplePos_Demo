<?php

namespace App\Repository\Admin\Api\Interfacelayer\Order;

interface IOrderhistoryApiRepository
{
    public function individualhistory();

    public function adminoverallorderhistory();

    public function showorderbyuuid();

    public function salecancel();

    public function salecancelmasterlist();

}
