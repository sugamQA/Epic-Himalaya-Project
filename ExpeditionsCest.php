<?php

class ExpeditionsCest
{
    public function Expeditions(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/expidition');                   //available package
     
       $I->click('body > section.destination-details.available-package-info > div.similar-package.available-package > div > div > div > div > a');
       $I->see('Introduction');
    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
