<?php

class inquiryCest
{
    public function inquiry(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/inquiry');
        $I->see('Inquiry about this Package');
        $I->wantTo('fill inquiry form');
        $I->fillField('name','test');
        $I->fillField('email','test@gmail.com');
        $I->fillField('inquiry','hell');
        $I->fillField('message','message');
        $I->click('.g-recaptcha');
        $I->click('body > section.general-enquiry > div > div > div.col-lg-8.col-md-12.col-sm > section > div > form > div.d-flex.justify-content-end > button');
      //  $I->see('validation error');
    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {

    
    }
}
