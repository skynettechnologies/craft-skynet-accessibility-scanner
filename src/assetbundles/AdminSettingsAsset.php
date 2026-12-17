<?php

namespace skynettechnologies\craftskynetaccessibilityscanner\assetbundles;

use craft\web\AssetBundle;
use craft\web\assets\cp\CpAsset;

class AdminSettingsAsset extends AssetBundle
{
    public function init()
    {
        // Set the path where your resources are located
        $this->sourcePath = "@skynettechnologies/craftskynetaccessibilityscanner/resources";

        // Define the CSS files to be included   
        $this->css = [
            'css/bootstrap.min.css',
            'css/scanning-and-monitoring-app.css',
        ];

        // Define the dependencies
        $this->depends = [
            CpAsset::class, // Ensures Craft's Control Panel styles and scripts are loaded
        ];

        parent::init();
    }
}
