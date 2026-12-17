<?php

namespace skynettechnologies\craftskynetaccessibilityscanner;

use Craft;
use craft\base\Plugin;
use craft\base\Model;
use skynettechnologies\craftskynetaccessibilityscanner\models\Settings;

class CraftSkynetAccessibilityScanner extends Plugin
{
    public static $plugin;

    public string $schemaVersion = '2.0.0';

    public bool $hasCpSettings = true;

    public bool $hasCpSection = false;

    public function init(): void
    {
        parent::init();

        self::$plugin = $this;
    }

    protected function createSettingsModel(): ?Model
    {
        return new Settings();
    }

    protected function settingsHtml(): ?string
    {
        \skynettechnologies\craftskynetaccessibilityscanner\assetbundles\AdminSettingsAsset::register(
            Craft::$app->getView()
        );

        $phpFile = __DIR__ . '/templates/scanning.php';

        if (file_exists($phpFile)) {
            ob_start();

            include $phpFile;

            $output = ob_get_clean();

            return Craft::$app->view->renderTemplate(
                'craft-skynet-accessibility-scanner/template',
                [
                    'content' => $output
                ]
            );
        }

        return '';
    }
}