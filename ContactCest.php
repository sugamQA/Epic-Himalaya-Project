<?php

class ContactCest
{
    public function Contactus(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/contact');
        $I->see('CONTACT INFORMATION');
        $I->wantTo('Fill Form');
        $I->fillField('name','test');
        $I->fillField('email','test@gmail.com');
        $I->fillField('phone','1234567890');
        $I->fillField('message','test');
        $I->click('.g-recaptcha');
        $I->click('body > section.contact-us > div > div > div:nth-child(2) > div > div > form > div.d-flex.justify-content-start > button');
        $I->wantTo('user want to submit form');
     //   $I->see('Thank you for your inquiry. We will get back as soon as possible.');
    }

    // tests
    public function NegativeTest(AcceptanceTester $I)
    {

        $I->amOnUrl('http://dev.rewasoft.com.np:2028/contact');
        $I->see('CONTACT INFORMATION');
        $I->wantTo('Fill Form');
        $I->fillField('name','test');
        $I->fillField('email','{#]test@gmail.com');
        $I->fillField('phone','1234567890');
        $I->fillField('message','test');
        $I->click('.g-recaptcha');
        $I->click('body > section.contact-us > div > div > div:nth-child(2) > div > div > form > div.d-flex.justify-content-start > button');
        $I->wantTo('validation error');
     //   $I->see('The phone field is required.');
    // $I->see('The email field is required.');
        $I->see('The email must be a valid email address.');
    
    }
}
