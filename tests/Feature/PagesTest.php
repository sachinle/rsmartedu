<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'EXPERIENTIAL LEARNING'],
            'arts & science' => ['/rsmart-intellect-arts-science', '36 Months'],
            'engineering' => ['/rsmart-intellect-engineering', '48 Months'],
            'management' => ['/rsmart-intellect-management', '24 Months'],
            'admission' => ['/admission-2026-27', 'Admission'],
            'contact' => ['/contact-us', 'Contact Us'],
            'privacy policy' => ['/privacy-policy', 'privacy'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $uri, string $expectedText): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee($expectedText, false);
    }

    #[DataProvider('pages')]
    public function test_page_loads_nothing_from_the_old_wordpress_site(string $uri): void
    {
        $html = $this->get($uri)->getContent();

        $this->assertDoesNotMatchRegularExpression('#(src|href|action)=["\'](https?:)?//(www\.)?rsmartedu\.in#i', $html);
        $this->assertDoesNotMatchRegularExpression('#wp-content|wp-includes#i', $html);
        $this->assertStringNotContainsString('googletagmanager', $html);
        $this->assertStringNotContainsString('nopaperforms', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $html);
    }

    /**
     * @return array<string, array{0: string, 1: int}>
     */
    public static function programmePages(): array
    {
        return [
            'arts & science' => ['/rsmart-intellect-arts-science', 1217],
            'engineering' => ['/rsmart-intellect-engineering', 1652],
            'management' => ['/rsmart-intellect-management', 1724],
        ];
    }

    #[DataProvider('programmePages')]
    public function test_programme_page_loads_its_rebuilt_styles_and_tab_scripts(string $uri, int $postId): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('css/programmes/programme.css', false)
            ->assertSee("css/essential-addons/eael-{$postId}.css", false)
            ->assertSee("js/essential-addons/eael-{$postId}.js", false);

        foreach (['css/programmes/programme.css', "css/essential-addons/eael-{$postId}.css", "js/essential-addons/eael-{$postId}.js"] as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_unknown_page_is_not_found(): void
    {
        $this->get('/rsmart-intellect-unknown')->assertNotFound();
    }

    public function test_menu_marks_the_current_page(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertSee('class="ekit-menu-nav-link active menu-link" aria-current="page">Contact Us</a>', false);
    }
}
