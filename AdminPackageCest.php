<?php

class AdminPackageCest
{
    public function AddPackage(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages');
        $I->see('Demo');
       $I->click('.btn.btn-dark');
       $I->see('Destination');
       $I->selectOption('destination_id','');
       $I->selectOption('activity_id','None');
       $I->fillField('name','tes');
       $I->fillField('country','npl');
       $I->fillField('altitude','3000');
       $I->fillField('grade','2nd');
       $I->fillField('duration','2');
       $I->fillField('seasons','spring');
       $I->fillField('max_size','10');
       $I->fillField('transportation','bus');
       $I->fillField('accomodation','test');
       $I->fillField('price','3000');
       $I->fillField('local_exp_title','titletest');
     //  $I->fillField('//*[@id="tinymce"]','test');
      $I->fillField('script','english');
      $I->fillField('order','10');
      $I->attachFile('featured_image','sky.jpg');
      $I->attachFile('map_image','sky.jpg');
      $I->attachFile('document','format.docx');
      $I->fillField('difficulty','hard');
      $I->fillField('seo_title','title');
      $I->fillField('seo_keyword','key');
      $I->fillField('seo_description','desp');
      $I->click('.custom-control-label');     //Status Active
      //$I->click('.custom-control-label');    //banned
      $I->click('.custom-control-label');  //yes
     // $I->click('.custom-control-label');    //NO  Package Sustainability
     $I->click('.custom-control-label');  //yes
     // $I->click('.custom-control-label');    //NO  best selling package
     $I->click('.custom-control-label');  //yes
    // $I->click('.custom-control-label');  //No  Booking package Now
    $I->click('.btn.btn-primary');
   // $I->see('Package created successfully.');
     

    




    }

    // tests
    public function SearchPackage(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages');
        $I->fillField('search_package','Package');
        $I->see('3');
        $I->click('.fa.fa-list');
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/public/admin/packages/74/itineraries');
        $I->see('Package List');
        $I->fillField('day','2');
        $I->fillField('title','package');
        $I->fillField('max_altitude','5000');
       // $I->fillField('duration','10');
        $I->fillField('order','2');
        $I->click('.btn.btn-primary');
        // $I->see('The day field is required.');
        // $I->see('The title field is required.');
        // $I->see('The max altitude field is required.');
      //  $I->see('The duration field is required.');


        $I->amOnPage('http://dev.rewasoft.com.np:2028/admin/packages');         
        $I->click('.fa.fa-image');
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages/74/galleries');
        $I->see('Featured Image');
        $I->attachFile('featured_image','sky.jpg');
        $I->fillField('order','2');
        $I->click('.btn.btn-primary');
       // $I->see('Gallery created successfully.');
       // $I->see('The featured image field is required.');


     
        

      
    }
    public function PackageDeparture(AcceptanceTester $I)
    {
          //for Departure
          $admin_Cest  = new adminCest();
          $admin_Cest->AdminLogin($I);
       $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages');
       $I->click('.fa.fa-plane-departure');
       $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages/74/departures');
       $I->see('Start Date Departure');
       $I->fillField('start_departure','2023-04-12');
       $I->fillField('duration','10');
       $I->fillField('country','nepl');
       $I->fillField('level','5');
       $I->fillField('price','3000');
       $I->click('.custom-control-label');     //Status Active
       //$I->click('.custom-control-label'); 
       $I->see('12 Apr, 2023');  //date 

    }
    public function PackageEdit(AcceptanceTester $I){
        $admin_Cest  = new adminCest();
        $admin_Cest->AdminLogin($I);
     $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages');
     $I->click('.fa.fa-edit');
     $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages/edit/74');
     $I->see('Trip Notes');
     $I->click('.btn.btn-primary');
     $I->click('.custom-control-label');     //Status Active
     //$I->click('.custom-control-label');    //banned
     $I->click('.custom-control-label');  //yes
    // $I->click('.custom-control-label');    //NO  Package Sustainability
    $I->click('.custom-control-label');  //yes
    // $I->click('.custom-control-label');    //NO  best selling package
    $I->click('.custom-control-label');  //yes
    $I->click('.custom-control-label');  //No  Booking package Now
    $I->click('.btn.btn-primary');  
   // $I->see('Package updated successfully.');
}
public function PackageDelete(AcceptanceTester $I){
    $admin_Cest  = new adminCest();
    $admin_Cest->AdminLogin($I);
     $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/packages');
    $I->click('.fa.fa-trash-alt');
     $I->see('OK');


}

}
