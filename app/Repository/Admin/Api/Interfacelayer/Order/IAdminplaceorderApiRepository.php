<?php

namespace App\Repository\Admin\Api\Interfacelayer\Order;

interface IAdminplaceorderApiRepository
{
    public function adminplaceorder($possetting);
    public function adminholdorderlist();
    public function admingetholdorder();
    public function admindeleteholdorder();
    public function admindeleteholdorderitem();
    public function admindeleteorderitem();
    public function adminsendredeemotp();
    public function adminverifyredeemotp();
    public function adminresendredeemotp();
    public function adminupdateordertransactionid();
}
