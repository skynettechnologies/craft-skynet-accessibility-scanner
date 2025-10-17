<?php

namespace skynettechnologies\craftskynetaccessibilityscanner;

use Craft;
use craft\base\Plugin;

class CraftSkynetAccessibilityScanner extends Plugin
{
  public static $plugin;
  public string $schemaVersion = '2.0.0';
  public bool $hasCpSettings = true;
  public bool $hasCpSection = false;

  public function init()
  {
    parent::init();
    self::$plugin = $this;
  }

  protected function settingsHtml(): string
  {
    \skynettechnologies\craftskynetaccessibilityscanner\assetbundles\AdminSettingsAsset::register(Craft::$app->getView());

    // Path to your PHP file
    $phpFile = __DIR__ . '/templates/scanning.php';

    if (file_exists($phpFile)) {
      // Capture the output of the PHP file
      ob_start();
      include $phpFile;
      $output = ob_get_clean();

      // Render the CP layout with your PHP content
      return Craft::$app->view->renderTemplate(
        "craft-skynet-accessibility-scanner/template",
        ['content' => $output]
      );
    }

  }
}
