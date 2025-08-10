<?php
/**
 * @package     GracelandLaw.Template
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;

$brandName = $this->params->get('brand_name', 'Graceland Law');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <jdoc:include type="head" />
    <link rel="stylesheet" href="<?php echo htmlspecialchars(Uri::base() . 'templates/' . $this->template . '/css/style.css'); ?>">
</head>
<body class="site offline-page">
    <main class="container offline">
        <div class="brand">
            <img class="logo" src="<?php echo htmlspecialchars(Uri::root() . 'templates/' . $this->template . '/images/logo.svg'); ?>" alt="<?php echo htmlspecialchars($brandName); ?> logo" />
            <h1><?php echo htmlspecialchars($brandName); ?></h1>
        </div>
        <div class="message">
            <jdoc:include type="message" />
            <jdoc:include type="component" />
        </div>
        <form action="<?php echo htmlspecialchars(Uri::base()); ?>" method="post" id="form-login">
            <fieldset>
                <p><?php echo Text::_('JGLOBAL_PASSWORD'); ?></p>
                <input name="password" type="password" class="inputbox" size="18" />
                <input type="submit" name="Submit" class="button" value="<?php echo Text::_('JLOGIN'); ?>" />
                <input type="hidden" name="option" value="com_users" />
                <input type="hidden" name="task" value="user.login" />
                <?php echo HTMLHelper::_('form.token'); ?>
            </fieldset>
        </form>
    </main>
</body>
</html>