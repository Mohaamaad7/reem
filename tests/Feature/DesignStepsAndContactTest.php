<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DesignStepsAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_design_steps_and_contact_instead_of_surveys(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('خطوات التصميم');
        $response->assertSee('بيانات التواصل');
        $response->assertDontSee('استبيان لجنة الحكم');
        $response->assertDontSee('استبيان المصممين');
    }

    public function test_design_steps_page_loads_with_all_sections_and_models(): void
    {
        $response = $this->get(route('design-steps'));

        $response->assertStatus(200);
        $response->assertSee('خطوات التصميم في الجزء التطبيقي');
        $response->assertSee('التصميم (الأول)');
        $response->assertSee('التصميم (الثاني)');
        $response->assertSee('التصميم (الثالث)');
        $response->assertSee('التصميم (الرابع)');
        $response->assertSee('نماذج من التصميمات المنفذة');
        $response->assertSee('التصميم الزخرفي الثاني عشر على القماش ذو النقشة الزائدة');
    }

    public function test_contact_page_loads_with_team_and_emails(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('د. مشاعل علي الفائز');
        $response->assertSee('أ. ريم علي السعوي');
        $response->assertSee('كلية الفنون والتصاميم - جامعة القصيم');
        $response->assertSee('3462@qu.edu.sa');
        $response->assertSee('441212048@qu.edu.sa');
    }
}
