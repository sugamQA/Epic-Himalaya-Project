<?php

class SettingCest
{
    public function _Before(AcceptanceTester $I)
    {
         $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
    }

    // tests
    public function TestSetting(AcceptanceTester $I)
    {
      
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/settings/edit/1');
        $I->see('Epic himalaya');
        $I->click('.btn.btn-primary');
      //  $I->see('Setting updated.');
      

    }
}
