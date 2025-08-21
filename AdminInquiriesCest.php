<?php

class AdminInquiriesCest
{
 
    public function ViewAdmininquiry(AcceptanceTester $I)
    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/inquiries');
       $I->see('Package');
       // $I->wantTo('view Inquiry');
        $I->click('.fa.fa-eye'); 
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/inquiries/show/79');
        $I->see('Package:');
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/inquiries');
        $I->click('.fa.fa-trash-alt');
        $I->see('OK');
    }
}
