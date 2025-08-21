<?php

class AddAdminCest
{
    public function _Before(AcceptanceTester $I)
    {
      $admin_Cest  = new adminCest();
      $admin_Cest->AdminLogin($I);

    }

    // tests
    public function TestAddAdmin(AcceptanceTester $I)
    {
     
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/admins');
        $I->see('Rewa Soft');
        $I->click('.fa.fa-plus');
       $I->amOnPage('http://dev.rewasoft.com.np:2028/admin/admins/create');
        
        $I->fillField('name','Admin001');
        $I->fillField('email','Admin001@gmail.com');
        $I->fillField('password','123456');
        $I->fillField('password_confirmation','123456');
        $I->attachFile('profile_image','sky.jpg');
        $I->click('.custom-control-label');
      //  $I->click('.custom-control-label'); //banned
      $I->click('.btn.btn-primary');
    }
}
