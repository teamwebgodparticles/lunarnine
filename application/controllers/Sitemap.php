<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sitemap extends CI_Controller
{

    public function index()
    {
        header("Content-Type: text/xml;charset=UTF-8");

        $base = base_url();

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Load Home controller
        require_once(APPPATH . 'controllers/welcome.php');

        $class = new ReflectionClass('Welcome');
        $methods = $class->getMethods(ReflectionMethod::IS_PUBLIC);

        foreach ($methods as $method) {

            $name = $method->name;

            // Skip unwanted methods
            if (in_array($name, ['__construct', 'index'])) continue;

            echo '<url>';
            echo '<loc>' . $base . $name . '</loc>';
            echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.8</priority>';
            echo '</url>';
        }

        // Add homepage
        echo '<url>';
        echo '<loc>' . $base . '</loc>';
        echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
        echo '<changefreq>weekly</changefreq>';
        echo '<priority>1.0</priority>';
        echo '</url>';

        echo '</urlset>';
    }
}
