<?php

class adminCest
{
    public function AdminLogin(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/login');
        $I->see('Welcome back,');
        $I->fillField('email','rewasoft@gmail.com');
        $I->fillField('password','123456789');
        $I->click('.btn.btn-primary.btn-lg');
        $I->see('Dashboard');
    }

    // tests
    public function AdminLoginInvalid(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/login');
        $I->see('Welcome back,');
        $I->fillField('email','rewasoft@gmail.com');
        $I->fillField('password','12345');
        $I->click('.btn.btn-primary.btn-lg');
        $I->wantTo('expect invalid Credentials');
        $I->see('The provided credentials do not match our records.');
        // $I->see('The email field is required.');
        //$I->see('The password field is required.');
        // $I->see('The email must be a valid email address.');
        
    }
}
