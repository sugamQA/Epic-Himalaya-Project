<?php

class NewsEventsCest
{
    public function _before(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
    }

    // tests
    public function NewsEvents(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/news_event');
        $I->click('.fa.fa-plus');
        $I->amOnPage('/admin/news_event/create');
        $I->fillField('title','test');
        $I->fillField('author','author');
      //  $I->fillField('.mce-content-body ','desp');
        $I->attachFile('photo','sky.jpg');
        $I->fillField('order','1');
        $I->click('.custom-control-label');   //active
        //  $I->click('.custom-control-label');  //banned
          $I->click('.btn.btn-primary');
        //  $I->see('Page created successfully.');


    }
    public function Editnews(AcceptanceTester $I){
      $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/news_event');
      $I->see('Actions');
      $I->wantTo('View Edit Page');
      $I->click('.fa.fa-edit');
      $I->see('Ayushman scored hattrick');

}

public function Deletenews(AcceptanceTester $I){
  $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/news_event');
  $I->see('Actions');
  $I->click('.fa.fa-trash-alt');
  $I->wantTo('want to delete');
  $I->see('OK');
}
}