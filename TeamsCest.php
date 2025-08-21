<?php

class TeamsCest
{
    public function _before(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
      
    }

    // tests
    public function Teams(AcceptanceTester $I)
    {
       $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/teams');
       $I->see('Teams'); 
       $I->click('.btn.btn-dark');
       $I->wantTo('fill form');
       $I->fillField('name','name');
       $I->fillField('post','123');
    //$I->fillField('','hello');
      $I->attachFile('featured_image','sky.jpg');
       $I->click('.btn.btn-primary');
      // $I->see('The featured image field is required.');
     // $I->see('Call to undefined');



    }
}
