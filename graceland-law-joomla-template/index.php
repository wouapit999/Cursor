<?php
/**
 * @package     GracelandLaw.Template
 * @copyright   (c) 2025 Graceland Law
 * @license     Proprietary
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

$app    = Factory::getApplication();
$doc    = $app->getDocument();
$params = $app->getTemplate(true)->params;

$brandName   = $params->get('brand_name', 'Graceland Law');
$address     = $params->get('address', 'Opposite Lady L Church Street Limbe');
$phone       = $params->get('phone', '');
$email       = $params->get('email', '');
$accentColor = $params->get('accent_color', '#0b5ed7');
$showTopbar  = (bool) (int) $params->get('show_topbar', 1);

$option = $app->input->getCmd('option', '');
$view   = $app->input->getCmd('view', '');
$layout = $app->input->getCmd('layout', '');
$task   = $app->input->getCmd('task', '');
$itemid = (int) $app->input->getInt('Itemid', 0);

// Load template stylesheet
$doc->getWebAssetManager()
    ->registerAndUseStyle('template.styles', 'templates/' . $this->template . '/css/style.css');

// Inline CSS variables for quick theming
$doc->addStyleDeclaration(':root{ --accent-color: ' . htmlspecialchars($accentColor, ENT_QUOTES, 'UTF-8') . '; }');
?>
<!DOCTYPE html>
<html class="no-js" lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <jdoc:include type="head" />
</head>
<body class="site option-<?php echo htmlspecialchars($option); ?> view-<?php echo htmlspecialchars($view); ?> layout-<?php echo htmlspecialchars($layout); ?> task-<?php echo htmlspecialchars($task); ?> itemid-<?php echo (int) $itemid; ?>">
    <?php if ($showTopbar || $this->countModules('topbar')) : ?>
    <div class="topbar">
        <div class="container">
            <div class="topbar-left">
                <?php if ($address) : ?>
                    <span class="topbar-item address"><?php echo htmlspecialchars($address); ?></span>
                <?php endif; ?>
            </div>
            <div class="topbar-right">
                <?php if ($phone) : ?>
                    <a class="topbar-item phone" href="tel:<?php echo htmlspecialchars(preg_replace('/[^\d\+]/', '', $phone)); ?>"><?php echo htmlspecialchars($phone); ?></a>
                <?php endif; ?>
                <?php if ($email) : ?>
                    <a class="topbar-item email" href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a>
                <?php endif; ?>
                <jdoc:include type="modules" name="topbar" style="none" />
            </div>
        </div>
    </div>
    <?php endif; ?>

    <header class="header" role="banner">
        <div class="container header-inner">
            <div class="brand">
                <a class="brand-link" href="<?php echo htmlspecialchars(Uri::base()); ?>">
                    <img class="logo" src="<?php echo htmlspecialchars(Uri::root() . 'templates/' . $this->template . '/images/logo.svg'); ?>" alt="<?php echo htmlspecialchars($brandName); ?> logo" />
                    <span class="brand-name"><?php echo htmlspecialchars($brandName); ?></span>
                </a>
            </div>
            <nav class="nav" role="navigation" aria-label="Main Navigation">
                <jdoc:include type="modules" name="menu" style="none" />
            </nav>
        </div>
    </header>

    <?php if ($this->countModules('banner')) : ?>
    <section class="banner">
        <div class="container">
            <jdoc:include type="modules" name="banner" style="xhtml" />
        </div>
    </section>
    <?php endif; ?>

    <?php if ($this->countModules('breadcrumbs')) : ?>
    <div class="breadcrumbs">
        <div class="container">
            <jdoc:include type="modules" name="breadcrumbs" style="none" />
        </div>
    </div>
    <?php endif; ?>

    <main class="main" role="main">
        <div class="container layout-grid">
            <?php $hasSidebar = $this->countModules('sidebar-left'); ?>

            <?php if ($hasSidebar) : ?>
            <aside class="sidebar" role="complementary">
                <jdoc:include type="modules" name="sidebar-left" style="xhtml" />
            </aside>
            <?php endif; ?>

            <section class="content<?php echo $hasSidebar ? ' has-sidebar' : ''; ?>">
                <?php if ($this->countModules('main-top')) : ?>
                <div class="main-top">
                    <jdoc:include type="modules" name="main-top" style="xhtml" />
                </div>
                <?php endif; ?>

                <jdoc:include type="message" />
                <jdoc:include type="component" />

                <?php if ($this->countModules('main-bottom')) : ?>
                <div class="main-bottom">
                    <jdoc:include type="modules" name="main-bottom" style="xhtml" />
                </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php if ($this->countModules('bottom-a')) : ?>
    <section class="bottom-a">
        <div class="container">
            <jdoc:include type="modules" name="bottom-a" style="xhtml" />
        </div>
    </section>
    <?php endif; ?>

    <footer class="footer" role="contentinfo">
        <div class="container footer-inner">
            <div class="footer-left">
                <div class="footer-brand">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($brandName); ?></div>
                <?php if ($address) : ?>
                    <div class="footer-item">Address: <?php echo htmlspecialchars($address); ?></div>
                <?php endif; ?>
                <?php if ($phone) : ?>
                    <div class="footer-item">Phone: <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^\d\+]/', '', $phone)); ?>"><?php echo htmlspecialchars($phone); ?></a></div>
                <?php endif; ?>
                <?php if ($email) : ?>
                    <div class="footer-item">Email: <a href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a></div>
                <?php endif; ?>
            </div>
            <div class="footer-right">
                <jdoc:include type="modules" name="footer" style="xhtml" />
            </div>
        </div>
        <jdoc:include type="modules" name="debug" style="none" />
    </footer>

    <jdoc:include type="modules" name="header" style="none" />

    <script>
        document.documentElement.classList.remove('no-js');
    </script>
</body>
</html>