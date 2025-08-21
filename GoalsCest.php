<?php

class GoalsCest
{
    public function SGoal(AcceptanceTester $I)
    {
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/sustainable-goals');
        $I->see('Tourism for hunger elimination');
        $I->click('body > section.goal > div > div > div > div:nth-child(1) > div > div.card-body > div > a');   //learn more
        $I->wantTo('see detail');
       // $I->see('Sustainable goals');

        

    }

    // tests
    public function tryToTest(AcceptanceTester $I)
    {
    }
}
