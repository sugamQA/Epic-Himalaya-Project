<?php

class FooterpageCest
{
    public function Email(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');
      //  $I->see('Our Newsletter');
        $I->fillField('email','ajay@gmail.com');
        $I->click('#subscribeForm > button');
      //  $I->wantTo('Expect Subscribe successfully.');
       // $I->see('subscribe_mgs');
      
    
    }

    // 
    public function Negativetest(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/package/demo');
        $I->see('Our Newsletter');
        $I->fillField('email','ajay111@gmail.com');
        $I->click('#subscribeForm > button');
        $I->wantTo("Want to display email is already used");
       // $I->see('.alert.alert-danger');

        
    }
}
