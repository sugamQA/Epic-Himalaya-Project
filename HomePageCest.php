<?php

class HomePageCest
{
    public function homepage(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/destination/nepal');
        // $I->see('Welcome to Népal');
        $I->click('//*[@id="navLinks"]/li[1]/div[2]/a[1]');    //destination>> click nepal 
        $I->expect('see destination place');
        $I->click('.card-img-top.activity-image');
        $I->see('Trekking');
        $I->amOnPage('/package/demo');
        $I->see(' Overview');
        $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-4.col-md-12.col-sm > div > div.book-package > a:nth-child(1)');   //bookpackage button
        $I->see('Book This Package');
        $I->fillField('no_of_people','1');
        $I->fillField('name','ajay');
        $I->fillField('country','nep');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','1234567890');
        $I->fillField('arrival_date','04/07/2023');
        $I->fillField('departure_date','05/07/2023');
        $I->fillField('message','test');
        $I->click('.g-recaptcha');
        $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button');      //submit button
        $I->see('HOME');    //BOOKING sUCCESSFULL INFO

        
       


    }

    // tests
    public function NegativeTestForm(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/booking?package=demo');
        $I->see('Book This Package');
        $I->fillField('no_of_people','1');
        $I->fillField('name','ajay');
        $I->fillField('country','nep');
       // $I->fillField('email','ajay@gmail.com');
        $I->fillField('phone','1234567890');
        $I->fillField('arrival_date','04/07/2023');
        $I->fillField('departure_date','05/07/2023');
        $I->fillField('message','test');
        $I->click('.g-recaptcha');
        $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button');      //submit button
        $I->wantTo('unsuccessful bookings');
        $I->see('The email field is required.');    //BOOKING unsUCCESSFULL INFO

    }
    public function Packageinquiry(AcceptanceTester $I){
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');                                                           //click button
        $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-4.col-md-12.col-sm > div > div.book-package > a.enquiry.package-enquiry.inquiry');  
        $I->see('Inquiry about this Package');
        $I->fillField('name','ajaya');
        $I->fillField('country','nepal');
        $I->fillField('email','ajay@gmail.com');
        $I->fillField('subject','demo');
        $I->fillField('message','msg');
        $I->click('.g-recaptcha');
        $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button');    //submit
        $I->wantTo('want to update successfully');
        
        $I->see('message');   //popup

        
    }


    public function PackageinquiryNegative(AcceptanceTester $I){
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');                                                           //click button
        $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-4.col-md-12.col-sm > div > div.book-package > a.enquiry.package-enquiry.inquiry');  
        $I->see('Inquiry about this Package');
        $I->fillField('name','ajaya');
        $I->fillField('country','nepal');
        $I->fillField('email','{]#ajay@gmail.com');
        $I->fillField('subject','demo');
        $I->fillField('message','msg');
        $I->click('.g-recaptcha');
        $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button');    //submit
        $I->wantTo('validation error');
        // $I->see('The email field is required.');
       // $I->see('The country field is required.');
         $I->see('The email must be a valid email address.');
       
}
public function FixDeparture(AcceptanceTester $I)
{
    $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');                              //fix departure date
    $I->see('Fixed Depature');
    $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-8.col-md-12.col-sm > section.package-depature > div > table > tbody > tr > td.book-btn > a');
    $I->wantTo('Fill form');
    $I->fillField('no_of_people','1');
    $I->fillField('name','ajay');
    $I->fillField('country','nep');
    $I->fillField('email','ajay@gmail.com');
    $I->fillField('phone','1234567890');
    $I->fillField('arrival_date','04/06/2023');
    $I->fillField('departure_date','04/08/2023');
    $I->fillField('message','test');
    $I->click('.g-recaptcha');
    $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button'); 
    $I->see('HOME');     //ASSERT SUCCESS MESSAGE



}
public function Learnmore(AcceptanceTester $I){
    $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');                        //learn more button
    $I->see('Learn more');
    $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-4.col-md-12.col-sm > div > section > div.experience--overlay > div > div > a'); 
    $I->wantTo('see learn more page');
    $I->see('We promote local experience');
}


public function FixDepartureNegative(AcceptanceTester $I)
{
    $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');                              //fix departure date n-ve
    $I->see('Fixed Depature');
    $I->click('body > section.package-details.padding-md > div.container > div.row > div.col-lg-8.col-md-12.col-sm > section.package-depature > div > table > tbody > tr > td.book-btn > a');
    $I->wantTo('check negative data');
    $I->fillField('no_of_people','1');
    $I->fillField('name','ajay');
    $I->fillField('country','nep');
   // $I->fillField('email','ajay@gmail.com');
    $I->fillField('phone','1234567890');
    $I->fillField('arrival_date','04/06/2023');
    $I->fillField('departure_date','04/08/2023');
    $I->fillField('message','test');
    $I->click('.g-recaptcha');
    $I->click('body > section.common-form-group > div > form > div.d-flex.justify-content-end > button'); 
    $I->see('The email field is required.');      //ASSERT UUNSUCESSFUL MESSAGE
     // $I->see('The email field is required.');
       // $I->see('The country field is required.');  

}

}