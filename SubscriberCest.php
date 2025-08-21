<?php

class SubscriberCest
{
    public function SubscriberDelete(AcceptanceTester $I)
    {
        $admin_Cest  = new adminCest();
        $admin_Cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/subscribes');
        $I->see('Email');
        $I->click('.fa.fa-trash-alt');    //Delete
        $I->see('OK');
       
    }

    // tests
   
      

    }
