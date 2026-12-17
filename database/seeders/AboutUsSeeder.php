<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class AboutUsSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => '/about-us/'],
            [
                'title' => 'About RS Orange Tech',
                'template' => 'about',
                'status' => 'published',
                'excerpt' => 'RS Orange Tech Private Limited (est. 2025, Noida Extension, India) unites software engineers with individual development backgrounds dating back to 2017 to deliver custom web software, AI automation, e-commerce, and white-label engineering globally.',
                'content' => '
<div class="about-grid">
    <div class="about-card">
        <h3>Company Incorporation &amp; Team Background</h3>
        <p>RS Orange Tech Private Limited (CIN: U62012UP2025PTC222598) was formally incorporated in 2025 in Uttar Pradesh, India. Rather than blurring corporate age with team history, we clearly note that our incorporated company brings together engineers and technical leads whose individual hands-on engineering backgrounds span since 2017 across PHP, Laravel, Node.js, React, Magento, WordPress, mobile apps, and AI integrations.</p>
    </div>
    <div class="about-card">
        <h3>Engineering Philosophy &amp; Focus</h3>
        <p>We partner with international businesses, funded startups, and digital agencies that want maintainable architectures, direct engineer communication, and verified technical craftsmanship without agency bloat.</p>
    </div>
</div>
',
                'meta_title' => 'About RS Orange Tech | International Software Engineering Partner (India)',
                'meta_description' => 'Learn about RS Orange Tech Private Limited (incorporated 2025 in India), our developers’ engineering background, remote international delivery model, NDA confidentiality, and IP ownership standards.',
            ]
        );
    }
}
