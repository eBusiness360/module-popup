<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_Popup
 */
declare(strict_types=1);

namespace Maxcode\Popup\Model;

use DateTimeImmutable;
use DateTimeZone;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Store\Model\ScopeInterface;
use Maxcode\Popup\Model\Config\Backend\DateTime as DateBackend;

/**
 * Lecture des réglages Stores > Configuration > Maxcode > Popup, à la portée de la vue de magasin courante.
 */
class Config
{
    private const PATH = 'maxcode_popup/general/';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly TimezoneInterface $timezone
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::PATH . 'enabled', ScopeInterface::SCOPE_STORE);
    }

    public function getBlockIdentifier(): string
    {
        return trim((string) $this->scopeConfig->getValue(self::PATH . 'block_id', ScopeInterface::SCOPE_STORE));
    }

    /**
     * Nom de campagne nettoyé : il entre dans le nom du cookie, donc uniquement des caractères sûrs.
     */
    public function getCampaign(): string
    {
        $campagne = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '',
            (string) $this->scopeConfig->getValue(self::PATH . 'campaign', ScopeInterface::SCOPE_STORE)
        );

        return $campagne !== '' && $campagne !== null ? $campagne : '1';
    }

    public function getDelay(): int
    {
        return max(0, (int) $this->scopeConfig->getValue(self::PATH . 'delay', ScopeInterface::SCOPE_STORE));
    }

    public function getRememberDays(): int
    {
        return max(0, (int) $this->scopeConfig->getValue(self::PATH . 'remember_days', ScopeInterface::SCOPE_STORE));
    }

    /**
     * Sélecteur CSS d'un élément (bandeau de cookies…) qui doit avoir disparu avant l'ouverture. Vide : pas d'attente.
     */
    public function getWaitSelector(): string
    {
        return trim((string) $this->scopeConfig->getValue(self::PATH . 'wait_selector', ScopeInterface::SCOPE_STORE));
    }

    public function getMaxWidth(): int
    {
        $largeur = (int) $this->scopeConfig->getValue(self::PATH . 'max_width', ScopeInterface::SCOPE_STORE);

        return $largeur > 0 ? $largeur : 520;
    }

    /**
     * Début de la période d'affichage, à l'heure de la boutique. Null : pas de date de début.
     * Une date sans heure commence à 00:00.
     */
    public function getStart(): ?DateTimeImmutable
    {
        return $this->readDate('start_date', false);
    }

    /**
     * Fin de la période d'affichage (exclue), à l'heure de la boutique. Null : pas de date de fin.
     * Une date sans heure couvre toute la journée : la popup s'arrête le lendemain à 00:00.
     */
    public function getEnd(): ?DateTimeImmutable
    {
        return $this->readDate('end_date', true);
    }

    private function readDate(string $champ, bool $finDeJournee): ?DateTimeImmutable
    {
        $valeur = trim((string) $this->scopeConfig->getValue(self::PATH . $champ, ScopeInterface::SCOPE_STORE));
        if ($valeur === '' || !preg_match(DateBackend::PATTERN, $valeur, $m)) {
            return null;
        }
        $fuseau = new DateTimeZone($this->timezone->getConfigTimezone(ScopeInterface::SCOPE_STORE) ?: 'UTC');
        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i',
            sprintf('%s-%s-%s %s:%s', $m[1], $m[2], $m[3], $m[4] ?? '00', $m[5] ?? '00'),
            $fuseau
        );
        if ($date === false) {
            return null;
        }

        return ($finDeJournee && !isset($m[4])) ? $date->modify('+1 day') : $date;
    }
}
