<?php

declare(strict_types=1);

namespace App\Tests\Controller\Contact;

use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function contactListContainsRightNumberOfContacts(ControllerTester $i): void
    {
        $i->amOnPage('/contact');
        $i->seeResponseCodeIs(200);
        $i->seeInTitle('Liste des contacts');
        $i->see('Liste des contacts');
        $i->seeNumberOfElements('ul li a', 195);
        $i->click('Andre Sébastien');
        $i->seeCurrentRouteIs('app_contact_show');
    }
}
