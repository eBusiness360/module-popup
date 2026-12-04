<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_Popup
 */
declare(strict_types=1);

namespace Maxcode\Popup\ViewModel;

use Magento\Cms\Block\Block as CmsBlock;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\View\LayoutInterface;
use Maxcode\Popup\Model\Config;

/**
 * Données du gabarit popup.phtml : réglages et contenu du bloc CMS de la vue de magasin courante.
 */
class Popup implements ArgumentInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly LayoutInterface $layout
    ) {
    }

    /**
     * Début de la période en millisecondes Unix pour le script (0 = pas de limite). Le contrôle se fait aussi dans le
     * navigateur, car la page peut sortir d'un cache (page complète, Varnish) bien après sa génération.
     */
    public function getStartMs(): int
    {
        $debut = $this->config->getStart();

        return $debut !== null ? $debut->getTimestamp() * 1000 : 0;
    }

    /**
     * Fin de la période en millisecondes Unix pour le script (0 = pas de limite).
     */
    public function getEndMs(): int
    {
        $fin = $this->config->getEnd();

        return $fin !== null ? $fin->getTimestamp() * 1000 : 0;
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    /**
     * Contenu du bloc CMS (directives résolues, vue de magasin courante). Vide si le réglage est coupé, si le
     * bloc n'existe pas, est désactivé ou n'est pas rattaché à cette vue : la popup ne s'affiche alors pas.
     */
    public function getContentHtml(): string
    {
        $identifiant = $this->config->getBlockIdentifier();
        if (!$this->config->isEnabled() || $identifiant === '') {
            return '';
        }
        /* Période terminée : plus rien dans la page. Avant le début, le contenu est rendu quand même (la page peut rester en
           cache jusqu'à l'heure de début) et c'est le script qui attend la date. */
        $fin = $this->config->getEnd();
        if ($fin !== null && time() >= $fin->getTimestamp()) {
            return '';
        }

        return trim($this->layout->createBlock(CmsBlock::class)->setBlockId($identifiant)->toHtml());
    }
}
