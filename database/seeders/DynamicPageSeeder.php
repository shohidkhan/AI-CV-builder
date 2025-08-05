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
                "page_title" => "Help & Support",
                "page_slug" => "help-&-support",
                "page_content" => '<h1>Help & Support</h1>

                    <p>If you need assistance or have any questions, youve come to the right place. Below you will find helpful information regarding common issues, FAQs, and ways to contact our support team.</p>

                    <div class="faq-section">
                    <br>
                        <h2>Frequently Asked Questions (FAQ)</h2>

                        <div class="faq-item">
                            <p class="faq-question">How can I reset my password?</p>
                            <p class="faq-answer">To reset your password, go to the login page and click on "Forgot Password". You will receive an email with instructions on how to reset your password.</p>
                        </div>

                        <div class="faq-item">
                            <p class="faq-question">How do I update my account information?</p>
                            <p class="faq-answer">To update your account details, log into your account and navigate to the "Profile" or "Account Settings" page. From there, you can edit your information.</p>
                        </div>

                        <div class="faq-item">
                            <p class="faq-question">What should I do if I encounter a technical issue?</p>
                            <p class="faq-answer">If you experience any technical issues, please try clearing your browser cache or using a different device. If the issue persists, contact our support team for further assistance.</p>
                        </div>
                    </div>

                    <div class="contact-info">

                        <br>
                        <h2>Contact Our Support Team</h2>
                        <p>If you need further assistance or have any specific questions, feel free to get in touch with us. Our support team is here to help!</p>

                        <br>
                        <h3>Email Support</h3>
                        <p>If you prefer to reach us via email, please send your inquiry to: <a href="mailto:support@example.com">support@example.com</a></p>

                        <br>
                        <h3>Phone Support</h3>
                        <p>You can also contact us by phone at: <strong>(123) 456-7890</strong> (Available Monday - Friday, 9 AM - 5 PM).</p>

                        <br>
                        <h3>Live Chat</h3>
                        <p>For immediate assistance, you can start a live chat by clicking the chat icon at the bottom-right of the screen.</p>
                    </div>

                    <div class="support-options">
                        <br>
                        <h2>Other Support Options</h2>
                        <ul>
                            <li><strong>Community Forum:</strong> Visit our <a href="https://forum.example.com">community forum</a> to ask questions and get help from other users.</li>
                            <li><strong>Knowledge Base:</strong> Check out our <a href="https://help.example.com">knowledge base</a> for articles and troubleshooting guides.</li>
                        </ul>
                    </div>',
            ],
            [
                "page_title" => "Privacy Policy",
                "page_slug" => "privacy-policy",
                "page_content" => '<h1>Privacy Policy</h1>

                    <p>Last updated: January 7, 2025</p>

                    <br>
                    <h2>Introduction</h2>
                    <p>Welcome to our Privacy Policy page. Your privacy is of paramount importance to us. This policy outlines the types of personal information that we collect and how we use, disclose, and protect it.</p>

                    <br>
                    <h2>Information We Collect</h2>
                    <p>We collect various types of personal information in connection with the services we provide, including:</p>
                    <ul>
                        <li><strong>Personal Identifiable Information:</strong> Name, email address, phone number, etc.</li>
                        <li><strong>Usage Data:</strong> Information about how you use our website or services.</li>
                        <li><strong>Cookies and Tracking Technologies:</strong> We use cookies to enhance user experience and track site usage.</li>
                    </ul>

                    <br>
                    <h2>How We Use Your Information</h2>
                    <p>Your personal data may be used for the following purposes:</p>
                    <ul>
                        <li>To provide, maintain, and improve our services.</li>
                        <li>To communicate with you, including sending updates or promotional materials.</li>
                        <li>To comply with legal obligations and resolve disputes.</li>
                    </ul>

                    <br>
                    <h2>How We Protect Your Information</h2>
                    <p>We use reasonable physical, technical, and administrative safeguards to protect your personal information. However, no method of electronic transmission or storage is 100% secure, so we cannot guarantee its absolute security.</p>

                    <br>
                    <h2>Sharing Your Information</h2>
                    <p>We may share your personal data in the following situations:</p>
                    <ul>
                        <li><strong>With service providers:</strong> To perform functions such as hosting, data analysis, and marketing support.</li>
                        <li><strong>For legal reasons:</strong> If required by law or to protect our legal rights.</li>
                        <li><strong>Business transfers:</strong> If we undergo a merger, acquisition, or sale of assets, your data may be transferred as part of that process.</li>
                    </ul>

                    <br>
                    <h2>Cookies and Tracking Technologies</h2>
                    <p>We use cookies and similar tracking technologies to monitor site activity and personalize your experience. You can choose to disable cookies through your browser settings, but this may affect the functionality of our website.</p>

                    <br>
                    <h2>Your Data Protection Rights</h2>
                    <p>You have the following rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Access:</strong> You have the right to request a copy of the personal data we hold about you.</li>
                        <li><strong>Correction:</strong> You can request that we correct any inaccurate or incomplete information.</li>
                        <li><strong>Deletion:</strong> You can request that we delete your personal data, subject to certain conditions.</li>
                        <li><strong>Objection:</strong> You can object to the processing of your data for certain purposes, such as direct marketing.</li>
                    </ul>

                    <br>
                    <h2>Childrens Privacy</h2>
                    <p>Our services are not intended for children under the age of 13. We do not knowingly collect personal information from children. If we learn that we have inadvertently collected information from a child under 13, we will take steps to delete such data.</p>

                    <br>
                    <h2>Changes to This Privacy Policy</h2>
                    <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated "Last updated" date. We encourage you to review this page periodically for any changes.</p>

                    <br>
                    <h2>Contact Us</h2>
                    <p>If you have any questions or concerns regarding this Privacy Policy, please contact us at:</p>
                    <p>Email: <a href="mailto:support@example.com">support@example.com</a></p>
                    <p>Address: 123 Example Street, City, Country</p>',
            ],
            [
                "page_title" => "Terms & Conditions",
                "page_slug" => "terms-&-conditions",
                "page_content" => '<h1>Terms & Conditions</h1>

                <p>Last updated: January 7, 2025</p>

                <p>Welcome to our website! These Terms & Conditions govern your access to and use of the services provided by [Your Company Name], including all information, tools, and services available through our website. Please read these terms carefully before using our website. By accessing or using our website, you agree to comply with and be bound by these Terms & Conditions.</p>

                <br>
                <h2>1. Acceptance of Terms</h2>
                <p>By accessing and using this website, you agree to be bound by these Terms & Conditions, as well as any additional terms, policies, and guidelines incorporated by reference. If you do not agree with these terms, you should not use this website.</p>

                <br>
                <h2>2. Changes to Terms</h2>
                <p>We reserve the right to modify or update these Terms & Conditions at any time. Any changes will be posted on this page, and the "Last updated" date will be revised accordingly. You are encouraged to review these terms periodically for updates. Your continued use of the website after any changes signifies your acceptance of the updated terms.</p>

                <br>
                <h2>3. Use of Website</h2>
                <p>By using this website, you agree to use it only for lawful purposes and in a manner that does not infringe on the rights of others or restrict their use of the website. You may not engage in any conduct that could damage, disable, or impair the website or interfere with other users access to the site.</p>

                <br>
                <h2>4. User Accounts</h2>
                <p>In order to access certain features of the website, you may be required to create a user account. You agree to provide accurate, current, and complete information during the registration process and to update your information as needed. You are responsible for maintaining the confidentiality of your account information and are fully responsible for all activities that occur under your account.</p>

                <br>
                <h2>5. Intellectual Property</h2>
                <p>The content of this website, including but not limited to text, images, graphics, logos, and software, is protected by copyright, trademark, and other intellectual property laws. You may not use, copy, or distribute any content from this website without express permission from the owner.</p>

                <br>
                <h2>6. Prohibited Conduct</h2>
                <p>You agree not to engage in any of the following prohibited activities:</p>
                <ul>
                    <li>Uploading or transmitting harmful or illegal content.</li>
                    <li>Attempting to gain unauthorized access to the website or its associated systems.</li>
                    <li>Using the website to harass, abuse, or harm other users.</li>
                    <li>Engaging in fraudulent or deceptive practices.</li>
                </ul>

                <br>
                <h2>7. Privacy</h2>
                <p>Your use of the website is also governed by our <a href="/privacy-policy">Privacy Policy</a>, which describes how we collect, use, and protect your personal information. Please review our Privacy Policy to understand how we handle your data.</p>

                <br>
                <h2>8. Disclaimers</h2>
                <p>The website and all content, materials, and services provided on the website are offered "as is" and "as available," without any warranties of any kind, either express or implied. We do not guarantee the accuracy, completeness, or reliability of the websites content, and we are not responsible for any errors, omissions, or interruptions in the service.</p>

                <br>
                <h2>9. Limitation of Liability</h2>
                <p>To the fullest extent permitted by law, [Your Company Name] and its affiliates will not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the website, even if we have been advised of the possibility of such damages.</p>

                <br>
                <h2>10. Indemnification</h2>
                <p>You agree to indemnify, defend, and hold harmless [Your Company Name] and its affiliates from any and all claims, damages, liabilities, costs, and expenses arising from your use of the website, violation of these Terms & Conditions, or infringement of the rights of third parties.</p>

                <br>
                <h2>11. Governing Law</h2>
                <p>These Terms & Conditions are governed by and construed in accordance with the laws of [Your Country or State]. Any disputes arising out of or relating to these terms will be subject to the exclusive jurisdiction of the courts located in [Your City/State/Country].</p>

                <br>
                <h2>12. Termination</h2>
                <p>We reserve the right to suspend or terminate your access to the website at our sole discretion if we believe you have violated these Terms & Conditions or engaged in inappropriate conduct. Upon termination, all provisions of these terms that by their nature should survive termination will remain in effect.</p>

                <br>
                <h2>13. Contact Information</h2>
                <p>If you have any questions about these Terms & Conditions, please contact us at:</p>
                <p>Email: <a href="mailto:support@example.com">support@example.com</a></p>
                <p>Address: 123 Example Street, City, Country</p>',
            ],
        ]);
    }
}
