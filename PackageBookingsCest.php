<?php

class PackageBookingsCest
{
    public function _before(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
    }

    // tests
    public function Package(AcceptanceTester $I)
    {   $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/dashboard');
        $I->click('.mm-active');
        $I->see('Package Booking');
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/bookings');
        $I->click('.fa.fa-eye');
        $I->see('Demo');
        $I->click('.fa.fa-trash-alt');   //delete
      //  $I->acceptPopup();

    }
}
