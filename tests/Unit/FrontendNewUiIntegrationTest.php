<?php

namespace Tests\Unit;

use App\Http\Controllers\frontend\HomeController;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class FrontendNewUiIntegrationTest extends TestCase
{
    public function test_all_new_ui_routes_are_registered_and_sitemap_view_renders(): void
    {
        $expectedRoutes = [
            'index',
            'about.us',
            'contact',
            'contact.store',
            'szorzo.ai',
            'products',
            'telecom.services',
            'enterprice.formation',
            'enterprise.digitalization',
            'marketing.service',
            'org.capacity.ass',
            'enterprise.learning.solution',
            'opt.infra.off',
            'strategic.advisory',
            'it.infrastructure',
            'data.center.design',
            'data.center.managed.service',
            'cyber.security',
            'certificate.compliance',
            'hardware.software',
            'site.map',
            'careers',
            'careers.list',
            'tech.services',
        ];

        foreach ($expectedRoutes as $routeName) {
            $this->assertTrue(Route::has($routeName), "Missing route: {$routeName}");
        }

        $controller = new HomeController();
        $siteMapView = $controller->siteMap();
        $html = $siteMapView->render();

        $this->assertStringContainsString('Products', $html);
        $this->assertStringContainsString('Enterprise Digitalization', $html);
        $this->assertStringContainsString('frontend/css/styles.css', $html);

        $pageControllerSource = file_get_contents(app_path('Http/Controllers/backend/PageController.php'));
        $this->assertStringContainsString("route('products')", $pageControllerSource);
        $this->assertStringContainsString("route('enterprise.digitalization')", $pageControllerSource);
        $this->assertStringContainsString("route('site.map')", $pageControllerSource);
    }

    public function test_all_frontend_views_render_with_seo_preserved_new_assets_and_zero_missing_files(): void
    {
        $views = [
            'frontend.index',
            'frontend.about',
            'frontend.contact',
            'frontend.szorzo-ai',
            'frontend.products',
            'frontend.telecom-services',
            'frontend.services.enterprice',
            'frontend.services.enterprise-digitalization',
            'frontend.services.marketing',
            'frontend.services.organization',
            'frontend.services.enterprise-learning-solution',
            'frontend.services.operations',
            'frontend.services.merger.strategic',
            'frontend.services.it.it-infrastructure',
            'frontend.services.it.data-center-design',
            'frontend.services.it.data-center-managed-service',
            'frontend.services.it.cyber-security',
            'frontend.services.it.certificate-compliance',
            'frontend.services.it.hardware-software',
            'frontend.careers',
            'frontend.careers-list',
            'frontend.tech-services',
        ];

        foreach ($views as $viewName) {
            $html = view($viewName)->render();

            // Master SEO tags must remain intact
            $this->assertStringContainsString('name="description"', $html, "{$viewName} missing meta description");
            $this->assertStringContainsString('name="keywords"', $html, "{$viewName} missing meta keywords");
            $this->assertStringContainsString('rel="canonical"', $html, "{$viewName} missing canonical");
            $this->assertStringContainsString('property="og:title"', $html, "{$viewName} missing og:title");
            $this->assertStringContainsString('name="twitter:card"', $html, "{$viewName} missing twitter:card");
            $this->assertStringContainsString('G-3GR0JSC9LC', $html, "{$viewName} missing gtag");
            $this->assertStringContainsString('application/ld+json', $html, "{$viewName} missing JSON-LD schema");

            // New UI CSS/JS present and legacy CSS excluded
            $this->assertStringContainsString('frontend/css/styles.css', $html, "{$viewName} missing styles.css");
            $this->assertStringContainsString('frontend/js/main.js', $html, "{$viewName} missing main.js");
            $this->assertStringNotContainsString('frontend/css/bootstrap.min.css', $html, "{$viewName} still loads legacy bootstrap.min.css");
            $this->assertStringNotContainsString('frontend/css/custom.css', $html, "{$viewName} still loads legacy custom.css");

            // Header menu matches new UI navigation
            $this->assertStringContainsString('GCC Services', $html);
            $this->assertStringContainsString('IT Services', $html);
            $this->assertStringContainsString('Products', $html);
            $this->assertStringContainsString('Enterprise Digitalization', $html);

            // No leftover static .html hrefs or raw assets/ references
            $this->assertDoesNotMatchRegularExpression('/href=["\'][^"\']*\.html(?:#[^"\']*)?["\']/i', $html, "{$viewName} has stale .html href");
            $this->assertDoesNotMatchRegularExpression('/(?:src|href)=["\']assets\//i', $html, "{$viewName} has unconverted assets/ reference");
            $this->assertStringNotContainsString('style=\"', $html, "{$viewName} has escaped style quotes");

            // Every referenced frontend/* asset resolves in public/
            if (preg_match_all('/(?:src|href)=["\']https?:\/\/[^"\'\s]+\/(frontend\/[^"\'\s?]+)["\']/i', $html, $matches)) {
                foreach (array_unique($matches[1]) as $relativeAssetPath) {
                    $this->assertFileExists(public_path($relativeAssetPath), "{$viewName} references missing public asset: {$relativeAssetPath}");
                }
            }
        }
    }

    public function test_products_portal_js_images_and_contact_form_integration_are_valid(): void
    {
        $productsHtml = view('frontend.products')->render();
        foreach ([
            '7fdedc8cf72838a5.png',
            'portal-investors.png',
            'portal-employers.png',
            'portal-talent.png',
            '67de1e1967890983.png',
        ] as $portalImg) {
            $this->assertStringContainsString($portalImg, $productsHtml);
            $this->assertFileExists(public_path('frontend/images/new-ui/' . $portalImg));
        }

        $contactHtml = view('frontend.contact')->render();
        $this->assertStringContainsString('id="szorzo-contact-form"', $contactHtml);
        $this->assertStringContainsString('data-laravel-submit="true"', $contactHtml);
        $this->assertStringContainsString(route('contact.store'), $contactHtml);
        $this->assertStringContainsString('+91 990 141 9393', $contactHtml);
        $this->assertStringContainsString('business@szorzo.com', $contactHtml);

        $indexHtml = view('frontend.index')->render();
        $this->assertStringContainsString('330f0f23e5b95076.png', $indexHtml);
        $this->assertStringContainsString('hero-home__rhyno', $indexHtml);
        $this->assertFileExists(public_path('frontend/images/new-ui/330f0f23e5b95076.png'));
    }
}
