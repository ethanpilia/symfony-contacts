<?php

declare(strict_types=1);

namespace App\Tests\Controller\Contact;

use App\Factory\ContactFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function contactListContainsRightNumberOfContacts(ControllerTester $i): void
    {
        ContactFactory::createMany(5);

        $i->amOnPage('/contact');
        $i->seeResponseCodeIs(200);
        $i->seeInTitle('Liste des contacts');
        $i->see('Liste des contacts');
        $i->seeNumberOfElements('ul.contacts li a', 5);
    }

    public function clickOnFirstContact(ControllerTester $i): void
    {
        $joe = ContactFactory::createOne([
            'firstname' => 'Joe',
            'lastname' => 'Aaaaaaaaaaaaaaa',
        ]);
        ContactFactory::createMany(5);

        $i->amOnPage('/contact');
        $i->click('Aaaaaaaaaaaaaaa Joe');
        $i->seeResponseCodeIsSuccessful();
        $i->seeCurrentRouteIs('app_contact_show', ['id' => (string) $joe->getId()]);
    }

    public function controlContact(ControllerTester $i): void
    {
        $ContactSequence = ContactFactory::createSequence([
            [
                'firstname' => 'Eugène',
                'lastname' => 'Aaaaaaa',
            ],
            [
                'firstname' => 'Tom',
                'lastname' => 'Cccccc',
            ],
            [
                'firstname' => 'Sammy',
                'lastname' => 'Bbbbbb',
            ],
            [
                'firstname' => 'Logan',
                'lastname' => 'Eeeeeee',
            ],
            [
                'firstname' => 'Jean',
                'lastname' => 'Aaaaaaa',
            ],
        ]
        );
        $i->amOnPage('/contact');
        $ContactList = $i->grabMultiple('ul.contacts li a');
        $i->assertSame([
            'Aaaaaaa Eugène',
            'Aaaaaaa Jean',
            'Bbbbbb Sammy',
            'Cccccc Tom',
            'Eeeeeee Logan',
        ], $ContactList);
    }

    public function searchFormCanBeFilledAndSent(ControllerTester $i): void
    {
        $i->amOnPage('/contact');
        $i->seeResponseCodeIsSuccessful();
        $i->fillField('search', 'foo');
        $i->click('Rechercher');
        $i->seeCurrentRouteIs('app_contact');
        $i->seeInCurrentUrl('search=foo');
    }

    public function searchResultRestrictsContactList(ControllerTester $i): void
    {
        ContactFactory::createMany(5);
        ContactFactory::createSequence([
            [
                'firstname' => 'Eugène',
                'lastname' => 'Aaaa',
            ],
            [
                'firstname' => 'Aaaa',
                'lastname' => 'Martin',
            ],
            [
                'firstname' => 'Aaaa',
                'lastname' => 'Aaaa',
            ],
        ]);
        $i->amOnPage('/contact?search=Aaaa');
        $i->seeResponseCodeIsSuccessful();
        $i->assertSame(['Aaaa Aaaa', 'Aaaa Eugène', 'Martin Aaaa'], $i->grabMultiple('ul.contacts li a'));
        $i->seeInField('search', 'Aaaa');
    }
}
