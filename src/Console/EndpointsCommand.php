<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Registrar\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Registrar endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/health', 'system->health()', ''],
        ['GET', '/whoami', 'system->whoami()', ''],
        ['GET', '/tlds', 'catalog->listTlds()', ''],
        ['POST', '/check', 'catalog->checkDomains()', ''],
        ['POST', '/quote', 'catalog->quote()', ''],
        ['GET', '/whois/{domain}', 'catalog->whois()', ''],
        ['GET', '/locations/states', 'locations->listStates()', ''],
        ['GET', '/locations/wards', 'locations->listWards()', ''],
        ['GET', '/domains', 'domains->listDomains()', ''],
        ['GET', '/domains/{name}', 'domains->getDomain()', ''],
        ['POST', '/domains/{name}/sync', 'domains->syncDomain()', ''],
        ['GET', '/domains/{name}/history', 'domains->getDomainHistory()', ''],
        ['GET', '/domains/{name}/vn-dossier', 'domains->getVnDossier()', ''],
        ['POST', '/domains/register', 'orders->registerDomain()', 'dangerous'],
        ['POST', '/domains/transfer', 'orders->transferDomain()', 'dangerous'],
        ['POST', '/domains/{name}/renew', 'orders->renewDomain()', 'dangerous'],
        ['POST', '/domains/{name}/restore', 'orders->restoreDomain()', 'dangerous'],
        ['POST', '/domains/{name}/delete', 'lifecycle->requestDeleteDomain()', 'dangerous'],
        ['GET', '/domains/{name}/transfer', 'lifecycle->getTransferStatus()', ''],
        ['POST', '/domains/{name}/transfer/{action}', 'lifecycle->transferAction()', 'dangerous'],
        ['GET', '/domains/{name}/statuses', 'lifecycle->getStatuses()', ''],
        ['PUT', '/domains/{name}/statuses', 'lifecycle->updateStatuses()', ''],
        ['POST', '/domains/{name}/restore-report', 'lifecycle->sendRestoreReport()', ''],
        ['GET', '/domains/{name}/nameservers', 'manage->getNameservers()', ''],
        ['PUT', '/domains/{name}/nameservers', 'manage->setNameservers()', ''],
        ['GET', '/domains/{name}/contacts', 'manage->getContacts()', ''],
        ['PUT', '/domains/{name}/contacts', 'manage->setContacts()', ''],
        ['GET', '/domains/{name}/epp-code', 'manage->getEppCode()', ''],
        ['POST', '/domains/{name}/epp-code/send', 'manage->sendEppCode()', ''],
        ['POST', '/domains/{name}/verification/resend', 'manage->resendVerification()', ''],
        ['GET', '/domains/{name}/lock', 'manage->getLock()', ''],
        ['PUT', '/domains/{name}/lock', 'manage->setLock()', ''],
        ['PUT', '/domains/{name}/privacy', 'manage->setPrivacy()', ''],
        ['PUT', '/domains/{name}/autorenew', 'manage->setAutorenew()', ''],
        ['GET', '/domains/{name}/dns', 'dns->getDnsRecords()', ''],
        ['PUT', '/domains/{name}/dns', 'dns->setDnsRecords()', ''],
        ['GET', '/domains/{name}/hosts', 'dns->listHosts()', ''],
        ['POST', '/domains/{name}/hosts', 'dns->createHost()', ''],
        ['POST', '/domains/{name}/hosts/{host}', 'dns->updateHost()', ''],
        ['DELETE', '/domains/{name}/hosts/{host}', 'dns->deleteHost()', ''],
        ['GET', '/domains/{name}/dnssec', 'dns->getDnssec()', ''],
        ['PUT', '/domains/{name}/dnssec', 'dns->setDnssec()', ''],
        ['GET', '/domains/{name}/dnssec/keys', 'dns->getDnssecKeys()', ''],
        ['PUT', '/domains/{name}/dnssec/keys', 'dns->setDnssecKeys()', ''],
        ['GET', '/contacts', 'contacts->listContactObjects()', ''],
        ['POST', '/contacts', 'contacts->createContactObject()', ''],
        ['GET', '/contacts/{id}', 'contacts->getContactObject()', ''],
        ['PUT', '/contacts/{id}', 'contacts->updateContactObject()', ''],
        ['DELETE', '/contacts/{id}', 'contacts->deleteContactObject()', ''],
        ['GET', '/poll', 'poll->pollMessages()', ''],
        ['POST', '/poll/{id}/ack', 'poll->ackPollMessage()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:registrar:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Registrar API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudRegistrar::client()->...');

        return self::SUCCESS;
    }
}
