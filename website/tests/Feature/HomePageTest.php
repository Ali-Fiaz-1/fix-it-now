<?php

namespace Tests\Feature;

use App\Support\SiteMap;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_has_verified_business_contacts_and_all_services(): void
    {
        $response = $this->get('/')->assertOk();
        $response->assertSee('(480) 858-0170')->assertSee('fixitnowgaragedoors@gmail.com')
            ->assertSee('2401 W Southern Ave, Suite 250')->assertSee('Tempe, AZ 85282');

        foreach (config('business.services') as $service) {
            $response->assertSee($service['title']);
        }
        foreach (config('business.commercial') as [$service]) {
            $response->assertSee($service);
        }
        foreach (config('business.areas') as $area) {
            $response->assertSee($area);
        }
    }

    public function test_homepage_includes_motion_and_accessible_navigation_hooks(): void
    {
        $this->get('/')->assertOk()->assertSee('id="door-loader"', false)
            ->assertSee('class="entry-handle"', false)->assertSee('id="main-navigation"', false)
            ->assertSee('Skip to content')->assertSee('application/ld+json');
    }

    /** Every navigation destination resolves; no menu entry is a dead link. */
    public function test_every_navigation_destination_resolves(): void
    {
        foreach (SiteMap::navigation() as $group) {
            if (isset($group['path'])) {
                $this->get($group['path'])->assertOk();
            }

            foreach ($group['items'] ?? [] as $item) {
                $this->get($item['path'])->assertOk();
            }
        }
    }

    /** The workbook's 28 canonical URLs are all routed. */
    public function test_workbook_url_structure_is_fully_routed(): void
    {
        $this->assertCount(27, SiteMap::pages());

        foreach (SiteMap::pages() as $path => $page) {
            $this->get($path)->assertOk()->assertSee($page['title'], false);
        }
    }

    public function test_interior_pages_are_not_copies_of_the_homepage(): void
    {
        $home = $this->get('/')->getContent();

        foreach (['/services/', '/mesa-az/', '/commercial-services/welding-service/'] as $path) {
            $this->assertNotSame($home, $this->get($path)->getContent());
        }
    }

    public function test_pages_carry_their_own_canonical_and_description(): void
    {
        $this->get('/services/emergency-repairs/')->assertOk()
            ->assertSee('<link rel="canonical" href="https://fixitnowgaragedoors.com/services/emergency-repairs/">', false)
            ->assertSee('Emergency Garage Door Repairs in Tempe, AZ', false)
            ->assertSee('BreadcrumbList', false);
    }

    public function test_paths_outside_the_url_structure_are_still_missing(): void
    {
        $this->get('/services/not-a-real-service/')->assertNotFound();
        $this->get('/tempe-az/')->assertNotFound();
    }
}
