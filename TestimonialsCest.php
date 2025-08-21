<?php

class TestimonialsCest
{
    public function _before(AcceptanceTester $I)
    {
       
    }

    // tests
    public function Testimonials(AcceptanceTester $I)


    {
        $admin_cest  = new adminCest();
        $admin_cest->AdminLogin($I);
        $I->amOnUrl('http://dev.rewasoft.com.np:2028/admin/testimonials');
         
            // $I->see('Testimonials');
        $I->click('.btn.btn-dark');
        $I->wantTo('Fill Testimonials Form');
        $I->fillField('name','tes');
        $I->fillField('country','npl');
       // $I->fillField('.mce-content-body','test');
        $I->attachFile('featured_image','sky.jpg');
        $I->click('.btn.btn-primary');
      //  wait:3;
      //$I->waitForJS("return $.active == 0;", 60);
      //$I->waitForText('foo', 30); // secs
     // $I->see('Testimonial created successfully.');
    
  
        


    }
}
