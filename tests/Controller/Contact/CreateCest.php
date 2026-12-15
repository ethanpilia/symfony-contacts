<?php

namespace App\Tests\Controller\Contact;

use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

class CreateCest
{
    public function formIsEmptyBeforeCreating(ControllerTester $I): void
    {
        $user = UserFactory::createOne(['roles' => ['ROLE_USER']]);
        $I->amLoggedInAs($user);
        $I->amOnPage('/contact/create');
        $I->seeInTitle("Création d'un nouveau contact");
        $I->see("Création d'un nouveau contact", 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $i): void
    {
        $i->amOnPage('/contact/create');
        $i->seeCurrentRouteIs('app_login');
    }

}
