<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Registrar\RegistrarClient.
 *
 * @property-read \HiTechCloud\Registrar\Resources\SystemResource $system
 * @property-read \HiTechCloud\Registrar\Resources\CatalogResource $catalog
 * @property-read \HiTechCloud\Registrar\Resources\LocationsResource $locations
 * @property-read \HiTechCloud\Registrar\Resources\DomainsResource $domains
 * @property-read \HiTechCloud\Registrar\Resources\OrdersResource $orders
 * @property-read \HiTechCloud\Registrar\Resources\LifecycleResource $lifecycle
 * @property-read \HiTechCloud\Registrar\Resources\ManageResource $manage
 * @property-read \HiTechCloud\Registrar\Resources\DnsResource $dns
 * @property-read \HiTechCloud\Registrar\Resources\ContactsResource $contacts
 * @property-read \HiTechCloud\Registrar\Resources\PollResource $poll
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Registrar\RegistrarClient
 */
final class Registrar extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-registrar';
    }

    /** The underlying client, for resource access: Registrar::client()->system->... */
    public static function client(): \HiTechCloud\Registrar\RegistrarClient
    {
        /** @var \HiTechCloud\Registrar\RegistrarClient */
        return static::getFacadeRoot();
    }
}
