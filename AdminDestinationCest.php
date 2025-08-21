<?php

class AdminDestinationCest
{
    // tests
    public function Destinationtest(AcceptanceTester $I)

    { 
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
       $I->amOnPage('http://dev.rewasoft.com.np:2028/admin/destinations');
       $I->see('Add');
       $I->click('.fa.fa-plus');
       $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/destinations/create');
        $I->fillField('name','name');
         $I->fillField('.form-control','taf');
         $I->fillField('seo_title','title');
       $I->fillField('seo_keyword','title');
       $I->fillField('seo_description','desp');
       $I->attachFile('featured_image','sky.jpg');
       $I->fillField('order','1');
      // $I->click('custom-control-label');   //click banned
       $I->click('.custom-control-label');  //click active
       $I->click('.btn.btn-primary');
       //$I->see('Destination created successfully.');
    


       
        
    }
    public function Destinationedit(AcceptanceTester $I)

    { 
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/destinations');
        $I->click('.fa.fa-edit');
        $I->see('Name');
        $I->click('.btn.btn-primary');
      //  $I->see('Destination updated successfully.');
        $I->click('//*[@id="delete_destination"]');
        $I->see('OK');

        

                    }
}
