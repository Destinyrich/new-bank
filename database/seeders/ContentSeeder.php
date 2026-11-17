<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Faq::count()) {
            foreach ([
                ['Is opening an account free?', 'Yes. We do not charge any fee for opening an account.'],
                ['Can I send money to another bank?', 'Yes. Save the recipient as a beneficiary under Transfer → Other banks. The limits, charge and processing time are shown before you confirm.'],
                ['How do I open an account?', 'Click “Open an account” in the top bar, fill in your details and choose a transaction PIN. After sign-up you will be asked for your address and ID once.'],
                ['Do you share my information for advertising?', 'No. We do not give account holder information to any third-party organisation for advertising.'],
                ['How do I take a loan?', 'Open Loans, choose a plan that suits you, click Apply Now and enter the amount. You will see the installment and total repayable before you submit. Our staff review each application.'],
                ['How do I open an FDR?', 'Open FDR plans, choose a plan, click Open FDR and enter the amount. Profit is paid on the schedule shown on the plan, and your principal is returned when you close the FDR after the lock-in period.'],
            ] as $i => [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'sort' => $i + 1]);
            }
        }
        if (! Testimonial::count()) {
            // Sample content: replace these with real customer feedback under Content → Testimonials.
            foreach ([
                ['Carolyn Matthews', 'CTO, TGK', 'I opened my account five years ago and feel safe keeping my funds here. The deposit schemes are really helpful.'],
                ['Selma Luna', 'CEO, FKS', 'Everything is written down: the charges, the dates, the totals. I always know where my money stands.'],
                ['Glenna Manning', 'UI/UX Designer', 'Sending money and topping up my phone abroad takes a minute. Support answered my ticket the same day.'],
            ] as [$n, $r, $q]) {
                Testimonial::create(['name' => $n, 'role' => $r, 'quote' => $q]);
            }
        }
        if (! Branch::count()) {
            // Sample branches: replace with your real ones under Content → Branches.
            foreach ([
                ['Head Office', 'PO Box 223158, Oliver Street East, Victoria 2006, UK', 'headoffice@example.com', '+99 0012 233', 'HO-0001'],
                ['City Centre Branch', '14 Market Square, Victoria 2001, UK', 'city@example.com', '+99 0012 244', 'CC-0102'],
                ['Harbour Branch', '3 Quay Road, Victoria 2010, UK', 'harbour@example.com', '+99 0012 255', 'HB-0203'],
            ] as [$n, $a, $e, $p, $r]) {
                Branch::create(['name' => $n, 'address' => $a, 'email' => $e, 'phone' => $p, 'routing_no' => $r]);
            }
        }

        $pages = [
            'company-policy' => ['Company Policy', '<p>This policy describes how we run accounts and what we expect from account holders. <strong>Replace this placeholder text with your own policy, reviewed by your legal adviser.</strong></p><h2>Accounts</h2><p>Each person may hold one personal account. Information given when opening an account must be accurate and kept up to date.</p><h2>Acceptable use</h2><p>Accounts may not be used for unlawful activity. We may suspend an account while we investigate suspected misuse.</p><h2>Charges and limits</h2><p>Fees, limits and processing times are shown in the product before you confirm a transaction and may be changed with notice.</p>'],
            'privacy-policy' => ['Privacy Policy', '<p>We collect the information needed to provide your account: your name, contact details, address, date of birth, ID number and transaction history. <strong>Replace this placeholder with a privacy policy that meets the laws that apply to you.</strong></p><h2>How we use it</h2><p>To operate your account, to prevent fraud, to meet legal obligations and to contact you about your account.</p><h2>Sharing</h2><p>We do not sell your information. We share it only with service providers who help us run the bank, and with authorities when the law requires.</p><h2>Your rights</h2><p>You can ask to see, correct or delete your personal information, subject to our legal duties to keep certain records. Contact us to make a request.</p>'],
            'terms-of-service' => ['Terms of Service', '<p>By opening an account you agree to these terms. <strong>This is placeholder text: replace it with terms drafted for your business.</strong></p><h2>Your account</h2><p>You are responsible for keeping your password, transaction PIN and verification codes secret, and for activity carried out with them.</p><h2>Transactions</h2><p>Some transactions are completed instantly. Others, such as withdrawals, wire transfers, top ups and loans, are reviewed by our staff and may be declined with a reason.</p><h2>Saving schemes and loans</h2><p>FDR, DPS and loan terms are those shown on the plan when you applied. Late installments may attract the late fee shown in your account.</p>'],
            'cookie-policy' => ['Cookie Policy', '<p>We use a small number of cookies. <strong>Review and adapt this text for your own use.</strong></p><h2>What we use</h2><p><strong>Essential cookies</strong> keep you signed in and protect forms against forgery. <strong>Preference cookies</strong> remember your language and that you have seen the cookie notice.</p><h2>Control</h2><p>You can delete cookies in your browser settings. The site will still work, but you may be signed out more often.</p>'],
        ];
        foreach ($pages as $slug => [$title, $content]) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'content' => $content]);
        }
    }
}
