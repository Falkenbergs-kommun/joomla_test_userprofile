<?php
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

require_once __DIR__ . '/helper.php';

$debug = (bool) $params->get('debug', 0);
$cacheTime = $debug ? 0 : 1800;

// Hämta användardata
$userData = ModFbgTestingHelper::getUserData();

require ModuleHelper::getLayoutPath('mod_fbg_testing', $params->get('layout', 'default'));