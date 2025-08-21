<?php

class ReviewsCest
{
    public function _before(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->wantTo('Login Successfully');
    }

    // tests
    public function reviewsTest(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/review');
        $I->click('.fa.fa-plus');
        $I->wantTo('Fill form');
        $I->amOnPage('/admin/review/create');
        $I->selectOption('.form-control','73');
        $I->fillField('title','titledemo');
        $I->fillField('name','Test');
      //  $I->fillField('tinymce','description');
        $I->attachFile('photo','sky.jpg');
        $I->fillField('order','1');
        $I->fillField('rating','12');
        $I->click('.custom-control-label');   //active
      //  $I->click('.custom-control-label');  //banned
        $I->click('.btn.btn-primary');
       //$I->see('Page created successfully.');


    }

    public function Editreviews(AcceptanceTester $I){
      $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/review');
      $I->see('Actions');
      $I->wantTo('View Edit Page');
      $I->click('.fa.fa-edit');
      $I->see('Samson Patton');
    }
}
