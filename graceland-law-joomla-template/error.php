<?php
/**
 * @package     GracelandLaw.Template
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <jdoc:include type="head" />
</head>
<body class="site error-page">
    <main class="container">
        <h1><?php echo Text::_('JERROR_AN_ERROR_HAS_OCCURRED'); ?></h1>
        <jdoc:include type="message" />
        <jdoc:include type="component" />
        <p><a href="<?php echo htmlspecialchars(Uri::base()); ?>">&larr; <?php echo Text::_('JTOOLBAR_BACK'); ?></a></p>
    </main>
</body>
</html>