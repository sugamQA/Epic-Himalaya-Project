<?php

class PagesCest
{
    public function _before(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
    }

    // tests
    public function Pages(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/public/admin/pages');
        $I->click('body > div > div.app-main > div.app-main__outer > div.app-main__inner > div.app-page-title.app-page-title-simple > div > div.page-title-actions > a');
        $I->wantTo('fill form');
        $I->selectOption('.form-control','26');
        $I->fillField('title','test');
        $I->fillField('template','temo');
        // $I->fillField('template','temp');
        // $I->fillField('#tinymce','test');
        $I->fillField('seo_title','title');
        $I->fillField('seo_description','desp');
        $I->attachFile('featured_image','sky.jpg');
        $I->fillField('order','2');
       $I->click('.custom-control-label');     //Status Active
     //  $I->click('.custom-control-label');    //banned
      
        $I->click('.custom-control-label');   //page on menu ON
        $I->click('.custom-control-label');     //page on menu Yes
        
        $I->click('.custom-control-label');    //   Top menu No
      //  $I->click('.custom-control-label');    //Top menuu yes
        
        $I->click('.custom-control-label');    //Quick link NO
      //  $I->click('.custom-control-label');    //Yes
        $I->click('.btn.btn-primary');
        //$I->see('Page created successfully.');
    }

    public function EditPage(AcceptanceTester $I){
      $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/pages');
      $I->see('Actions');
      $I->wantTo('View Edit Page');
      $I->click('.fa.fa-edit');
      $I->see('Parent');

    }
    public function DeletePage(AcceptanceTester $I){
      $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/pages');
      $I->see('Actions');
      $I->click('.fa.fa-trash-alt');
      $I->wantTo('Delete Confirm BOx');
      $I->see('OK');
}
}
