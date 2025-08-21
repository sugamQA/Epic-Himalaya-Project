<?php

class AdminActivitiesCest
{
    public function _before(AcceptanceTester $I)
    {
         $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {

        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/activities');
        $I->click('.btn.btn-dark');
        $I->wantTo('fill form');
        $I->selectOption('destination_id','11');
        $I->selectOption('parent','0');
        $I->fillField('name','test');
       // $I->fillField('tinymce','test');
       $I->fillField('seo_title','title');
       $I->fillField('seo_keyword','test');
       $I->fillField('seo_description','des');
       $I->attachFile('featured_image','sky.jpg');
         $I->attachFile('icon','sky.jpg');
       $I->fillField('order','2');
       $I->click('.custom-control-label');     //Status Active
      //$I->click('.custom-control-label');    //banned
      $I->click('.btn.btn-primary');
      //$I->see('.alert.alert-success.alert-dismissible');  // 
    

    }
    public function Edit(AcceptanceTester $I)
    {
        $I->amOnPage('http://dev.rewasoft.com.np:2028/admin/activities');
      //  $I->see('Sds');
       // $I->click('.fa.fa-edit');
       // $I->see('Sds');

    }
}
