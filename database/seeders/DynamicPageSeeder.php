<?php

namespace Database\Seeders;

use App\Models\DynamicPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DynamicPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DynamicPage::insert([
            [
                "page_title" => "Privacy And Policy",
                "page_slug" => "privacy-and-policy",
                "page_content" => '<h1>Privacy And Policy</h1> <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum, incidunt impedit labore assumenda obcaecati laborum vero sequi magni, perspiciatis odio eos! Assumenda eos eveniet officiis mollitia nam in. Repudiandae repellat mollitia, odit voluptatem accusantium consequuntur autem dolores modi? Officia dolores magnam hic, molestias tempora iure sunt deserunt quae, quos, repellendus molestiae corporis. Facilis quas iure incidunt sapiente assumenda beatae repellat nam vitae sequi qui velit delectus, dignissimos facere soluta aliquid ducimus nesciunt! Repellat quisquam eaque natus officia totam a odio ratione, error in aperiam vero officiis perferendis id rerum eum nemo ipsa sunt, iure voluptatibus assumenda repellendus quasi amet accusamus.
                </p>',
                'created_at' => now(),
            ],
            [
                "page_title" => "Terms And Conditions",
                "page_slug" => "terms-and-conditions",
                "page_content" =>
                "<h1>Terms of Service</h1>
                    <p>Welcome to Job Minds, your AI-powered resume and job assistant. By using our mobile app or website, you agree to the following terms:</p>

                    <h1>What We Offer</h1>
                    <p>Job Minds provides tools to build resumes, write cover letters, improve LinkedIn profiles, prep for interviews, and match job listings.</p>

                    <h1>Accounts</h1>
                    <p>Keep yo ur login secure. Don't misuse the app or upload harmful content.</p>

                    <h1>Plans & Payments</h1>
                    <p>Free plan includes 1 resume & 1 cover letter. Paid plans offer more access. Payments via Stripe or PayPal.</p>

                    <h1>Content Rights</h1>
                    <p>You own what you upload. We own our templates and tools. We use your data only to improve the service.</p>

                    <h1>Privacy</h1>
                    <p>We protect your data. See our Privacy Policy for details.</p>

                    <h1>Termination</h1>
                    <p>We may suspend accounts for violations. You can delete your account anytime.</p>

                    <h1>No Guarantees</h1>
                    <p>We don't promise job offers. The service is provided “as is.”</p>

                    <h1>Liability</h1>
                    <p>We're not responsible for indirect or accidental damages</p>

                    <h1>Law</h1>
                    <p>These terms follow the laws of [Insert Jurisdiction].</p>

                    <h1>Updates</h1>
                    <p>We may change these terms. We'll notify you if updates are significant.</p>

                    <h1>Contact</h1>
                    <p>support@jobminds.com</p>
                    <p>Thanks for using <br>Job Minds</b></p>
                ",
                'created_at' => now(),
            ],
        ]);
    }
}
