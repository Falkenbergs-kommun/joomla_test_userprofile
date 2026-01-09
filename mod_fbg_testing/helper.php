<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

class ModFbgTestingHelper
{
    /**
     * Hämtar aktuell användares data
     *
     * @return object|null Användardata eller null om ej inloggad
     */
    public static function getUserData()
    {
        $user = Factory::getUser();

        // Kontrollera om användaren är inloggad
        if ($user->guest) {
            return null;
        }

        $userData = new stdClass();
        $userData->name = $user->name;
        $userData->email = $user->email;
        $userData->username = $user->username;
        $userData->id = $user->id;

        // Hämta mobilnummer från user_profiles
        $userData->mobile = self::getUserProfileValue($user->id, 'profile.mobil');

        return $userData;
    }

    /**
     * Hämtar ett specifikt profilfält för en användare
     *
     * @param int $userId Användar-ID
     * @param string $profileKey Profilnyckel (t.ex. 'profile.mobil')
     * @return string Profilvärde eller tom sträng
     */
    public static function getUserProfileValue($userId, $profileKey)
    {
        $db = Factory::getDbo();
        $query = $db->getQuery(true);

        $query->select($db->quoteName('profile_value'))
            ->from($db->quoteName('#__user_profiles'))
            ->where($db->quoteName('user_id') . ' = ' . (int) $userId)
            ->where($db->quoteName('profile_key') . ' = ' . $db->quote($profileKey));

        $db->setQuery($query);

        try {
            $result = $db->loadResult();
            return $result ? $result : '';
        } catch (Exception) {
            return '';
        }
    }
}
