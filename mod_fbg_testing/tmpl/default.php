<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;

$doc = JFactory::getDocument();

?>

<div class="mod-fbg-testing">
    <h3>Testverktyg</h3>

    <?php if ($userData): ?>
        <div class="user-info">
            <h4>Användaruppgifter</h4>
            <dl class="dl-horizontal">
                <dt>Namn:</dt>
                <dd><?php echo htmlspecialchars($userData->name); ?></dd>

                <dt>E-post:</dt>
                <dd><?php echo htmlspecialchars($userData->email); ?></dd>

                <dt>Mobilnummer:</dt>
                <dd><?php echo htmlspecialchars($userData->mobile ?: 'Ej angivet'); ?></dd>

                <dt>Användarnamn:</dt>
                <dd><?php echo htmlspecialchars($userData->username); ?></dd>

                <dt>Användar-ID:</dt>
                <dd><?php echo htmlspecialchars($userData->id); ?></dd>
            </dl>
        </div>
    <?php else: ?>
        <p class="alert alert-info">Du måste vara inloggad för att se användaruppgifter.</p>
    <?php endif; ?>
</div>