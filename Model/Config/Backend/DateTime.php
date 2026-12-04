<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_Popup
 */
declare(strict_types=1);

namespace Maxcode\Popup\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;

/**
 * Date de début ou de fin de la popup : « AAAA-MM-JJ » ou « AAAA-MM-JJ HH:MM », à l'heure du fuseau de la boutique.
 * Vide = pas de limite. Refuse une date mal formée ou impossible (31 février…) plutôt que de l'ignorer en silence.
 */
class DateTime extends Value
{
    public const PATTERN = '/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?$/';

    public function beforeSave()
    {
        $valeur = trim((string) $this->getValue());
        $this->setValue($valeur);
        if ($valeur === '') {
            return parent::beforeSave();
        }
        if (!preg_match(self::PATTERN, $valeur, $m)
            || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])
            || (isset($m[4]) && ((int) $m[4] > 23 || (int) $m[5] > 59))
        ) {
            throw new LocalizedException(
                __('Popup: "%1" is not a valid date. Use YYYY-MM-DD or YYYY-MM-DD HH:MM, for example 2026-12-18 12:00.', $valeur)
            );
        }
        $this->setValue(str_replace('T', ' ', $valeur));

        return parent::beforeSave();
    }
}
