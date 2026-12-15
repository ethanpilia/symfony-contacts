<?php

namespace App\Tests\Controller\Contact;

use App\Factory\ContactFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;
use Codeception\Util\HttpCode;

class UpdateCest
{
    public function formShowsContactDataBeforeUpdating(ControllerTester $I): void
    {
        ContactFactory::createOne([
            'firstname' => 'Homer',
            'lastname' => 'Simpson',
        ]);
        $admin = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($admin);

        $I->amOnPage('/contact/1/update');
        $I->seeInTitle('Édition de Simpson, Homer');
        $I->see('Édition de Simpson, Homer', 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $i): void
    {
        $contact = ContactFactory::createOne();
        $i->amOnPage("/contact/{$contact->getId()}/update");
        $i->seeCurrentRouteIs('app_login');
    }

    public function accessIsRestrictedToAdminUsers(ControllerTester $i): void
    {
        $contact = ContactFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_USER']]);
        $i->amLoggedInAs($user);
        $i->amOnPage("/contact/{$contact->getId()}/update");
        $i->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }
}
