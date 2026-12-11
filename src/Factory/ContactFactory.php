<?php

namespace App\Factory;

use App\Entity\Contact;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Contact>
 */
final class ContactFactory extends PersistentObjectFactory
{
    private ?\Transliterator $transliterator;

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
        $this->transliterator = \Transliterator::create('Any-Lower; Latin-ASCII');
    }

    #[\Override]
    public static function class(): string
    {
        return Contact::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $firstName = self::faker()->firstName;
        $lastName = self::faker()->lastName;
        $cleanFirstName = $this->normalizeName($firstName);
        $cleanLastName = $this->normalizeName($lastName);
        $domain = self::faker()->safeEmailDomain();

        return [
            'email' => "{$cleanFirstName}.{$cleanLastName}@{$domain}",
            'firstname' => $firstName,
            'lastname' => $lastName,
            'phone' => self::faker()->numerify('0# ## ## ## ##'),
        ];
    }

    protected function normalizeName(string $name): string
    {
        $cleanName = $this->transliterator->transliterate($name);

        return preg_replace('/[^a-z0-9]+/i', '-', $cleanName);
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Contact $contact): void {})
        ;
    }
}
