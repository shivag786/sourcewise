<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

/**
 * Starter articles for the blog. Safe to run more than once: posts are matched by slug and updated.
 * php artisan db:seed --class=BlogSeeder
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $post) {
            Blog::updateOrCreate(['slug' => $post['slug']], $post + ['author' => 'Sourcewise team', 'is_active' => true]);
        }
    }

    private function posts(): array
    {
        return [
            [
                'slug'             => 'offshore-staffing-vs-outsourcing',
                'title'            => 'Offshore staffing vs outsourcing: what’s the difference?',
                'category'         => 'Guides',
                'image'            => '4.jfif',
                'alt'              => 'Two colleagues in conversation',
                'published_at'     => '2026-08-12 09:00:00',
                'meta_title'       => 'Offshore Staffing vs Outsourcing: The Difference Explained',
                'meta_description' => 'Outsourcing hands a task to a shared team. Offshore staffing gives you a dedicated professional who works only for you. Here is how to choose.',
                'excerpt'          => 'Both get work done overseas, but they work very differently. One hands a task to a shared team; the other gives you a dedicated person who works only for you. Here’s how to tell which one your business needs.',
                'body'             => <<<'HTML'
<p>When UK business owners first look at overseas hiring, two terms come up again and again: <strong>outsourcing</strong> and <strong>offshore staffing</strong>. They sound similar, and some providers use them interchangeably. They are not the same thing, and choosing the wrong one is the most common reason overseas hiring disappoints.</p>

<h2>Outsourcing: you buy an outcome</h2>
<p>With outsourcing, you hand a task or process to another company. They decide who does the work, how it’s done and how many people are involved. You get the output, usually priced per task, per hour or per project.</p>
<p>The people working on your account are often shared across several clients. They work in the provider’s systems, follow the provider’s processes and may change from week to week.</p>
<p>Outsourcing works well for:</p>
<ul>
    <li>One-off projects with a clear finish line, such as building a website or migrating data</li>
    <li>High-volume, standardised work where who does it matters less than the price per unit</li>
    <li>Tasks you never want to think about again</li>
</ul>

<h2>Offshore staffing: you add a person to your team</h2>
<p>With offshore staffing, you get a named professional who works <strong>only for you</strong>. You interview them, you choose them and you direct their work day to day, exactly as you would an employee in your office. They use your email, your Slack or Teams, your CRM and your accounting software.</p>
<p>The staffing company employs them locally and takes care of everything around the job: payroll, HR, office space, equipment, IT security and attendance. You get one monthly invoice.</p>
<p>Offshore staffing works well for:</p>
<ul>
    <li>Ongoing roles you’d otherwise hire for in the UK, such as a bookkeeper, developer or customer support agent</li>
    <li>Work that needs knowledge of your business, clients and tone of voice</li>
    <li>Teams that want to grow capacity without the cost and admin of another UK hire</li>
</ul>

<h2>The differences that matter day to day</h2>
<table>
    <thead><tr><th></th><th>Outsourcing</th><th>Offshore staffing</th></tr></thead>
    <tbody>
        <tr><td><strong>Who does the work</strong></td><td>Whoever the provider assigns</td><td>A person you interviewed and chose</td></tr>
        <tr><td><strong>Shared with other clients?</strong></td><td>Often</td><td>No, they work only for you</td></tr>
        <tr><td><strong>Who manages the work</strong></td><td>The provider</td><td>You</td></tr>
        <tr><td><strong>Systems used</strong></td><td>Usually the provider’s</td><td>Yours</td></tr>
        <tr><td><strong>Knowledge stays with</strong></td><td>The provider</td><td>Your team</td></tr>
        <tr><td><strong>Pricing</strong></td><td>Per task, hour or project</td><td>Fixed monthly fee</td></tr>
    </tbody>
</table>

<h2>Why the difference matters</h2>
<p>The biggest risk with outsourcing ongoing work is that knowledge never builds up. Every time the person on your account changes, you explain your processes again. Quality varies, and fixing problems means going through an account manager rather than talking to the person doing the work.</p>
<p>With a dedicated professional, the opposite happens. Six months in, they know your clients, your shortcuts and your standards. They become part of the team, join your meetings and take ownership of their work.</p>

<blockquote>A simple test: if you’d be happy for a different person to do the work every week, outsource it. If you want someone who learns your business and gets better over time, hire a dedicated professional.</blockquote>

<h2>How Sourcewise works</h2>
<p>Sourcewise provides offshore staffing, not outsourcing. You tell us the role, we send you a shortlist of three pre-screened candidates, and you run the interviews. The person you pick works only for you, on UK hours, inside your systems. We employ, equip and manage them in India, and you receive one monthly invoice in pounds sterling from our UK company.</p>
<p>If you’re not sure which model suits a role, <a href="/#get-started">tell us about it</a>. We’ll give you an honest answer, even if that answer is “outsource it”.</p>
HTML,
            ],
            [
                'slug'             => 'true-cost-of-hiring-an-employee-in-the-uk',
                'title'            => 'The true cost of hiring an employee in the UK (it’s not just the salary)',
                'category'         => 'Costs',
                'image'            => '3.jfif',
                'alt'              => 'Team working at desks in a bright office',
                'published_at'     => '2026-09-03 09:00:00',
                'meta_title'       => 'The True Cost of Hiring an Employee in the UK',
                'meta_description' => 'Employer National Insurance, pension, recruitment, equipment, office space and holiday cover: what a UK hire really costs, with a worked example.',
                'excerpt'          => 'A £35,000 salary costs your business far more than £35,000. Employer National Insurance, pension contributions, recruitment fees, equipment and desk space all add up. Here’s a worked example.',
                'body'             => <<<'HTML'
<p>When you budget for a new hire, the salary is the number everyone focuses on. But the salary is only the starting point. By the time the person is sitting at a desk, working on a laptop and being paid through payroll, the real cost to your business is considerably higher.</p>
<p>Here are the costs to plan for, with a worked example at the end.</p>

<h2>1. Employer National Insurance</h2>
<p>On top of the salary, employers pay Class 1 secondary National Insurance contributions. For the 2025/26 tax year the rate is <strong>15%</strong> on earnings above the secondary threshold of <strong>£5,000 a year</strong>.</p>
<p>Some small businesses can reduce their bill with the Employment Allowance, so check whether you qualify. Rates and thresholds change, so always confirm the current figures on GOV.UK before you budget.</p>

<h2>2. Workplace pension</h2>
<p>Under auto-enrolment, employers must contribute at least <strong>3%</strong> of an eligible employee’s qualifying earnings into a workplace pension. For 2025/26, qualifying earnings are the band between <strong>£6,240 and £50,270</strong> a year. Many employers pay more than the minimum to attract good people.</p>

<h2>3. Recruitment</h2>
<p>Recruitment agencies typically charge a placement fee based on a percentage of first-year salary. Even if you recruit directly, there are job board fees and, more significantly, the hours you and your team spend writing adverts, screening CVs and interviewing.</p>

<h2>4. Equipment and software</h2>
<p>A laptop, monitor, headset and phone, plus licences for Microsoft 365 or Google Workspace, your CRM, accounting software and security tools. Most of these are recurring costs, not one-offs.</p>

<h2>5. Office space</h2>
<p>If the role is office-based, each desk carries a share of rent, business rates, utilities, cleaning and insurance. In London and other major cities, this can be one of the largest costs after salary.</p>

<h2>6. Holiday and absence</h2>
<p>Full-time employees are entitled to 5.6 weeks of paid holiday a year, including bank holidays. When someone is on leave or off sick, the work either waits or someone else covers it. That cover is a real cost even when it doesn’t appear on an invoice.</p>

<h2>7. Management and admin</h2>
<p>Payroll, HR paperwork, contracts, appraisals and compliance all take time, whether that’s your own time or an HR provider’s fees.</p>

<h2>A worked example: £35,000 salary</h2>
<p>Here are just the two statutory costs for an employee on £35,000 a year, using 2025/26 rates:</p>
<table>
    <tbody>
        <tr><td>Salary</td><td>£35,000</td></tr>
        <tr><td>Employer NI: 15% × (£35,000 − £5,000)</td><td>£4,500</td></tr>
        <tr><td>Pension (3% minimum): 3% × (£35,000 − £6,240)</td><td>£863</td></tr>
        <tr><td><strong>Total before any other costs</strong></td><td><strong>£40,363 (about £3,364 a month)</strong></td></tr>
    </tbody>
</table>
<p>That’s more than £5,000 a year on top of the salary before you’ve paid for recruitment, a laptop, a desk, software or holiday cover. Add those, and the true annual cost of a £35,000 hire is often well over £45,000.</p>
<p>You can try your own numbers with the cost calculator on our <a href="/#calc">home page</a>.</p>

<h2>How offshore staffing changes the maths</h2>
<p>With Sourcewise, you pay one fixed monthly fee that covers the professional’s salary, payroll, HR, a managed laptop, office space and IT security. There’s no placement fee, no deposit and no UK employer NI or pension to pay, because the professional is employed by Sourcewise in India.</p>
<p>You still get a dedicated person who works only for you, on UK hours, in your systems. And if they’re not the right fit in the first 30 days, we replace them at no cost.</p>
<p><a href="/#get-started">Tell us the role</a> and we’ll send you three matching profiles and your monthly price.</p>
HTML,
            ],
            [
                'slug'             => 'how-to-hire-an-offshore-bookkeeper',
                'title'            => 'How to hire an offshore bookkeeper for your UK business',
                'category'         => 'Finance & Accounting',
                'image'            => '1.jfif',
                'alt'              => 'Laptop and notebook on a desk for finance work',
                'published_at'     => '2026-10-08 09:00:00',
                'meta_title'       => 'How to Hire an Offshore Bookkeeper for a UK Business',
                'meta_description' => 'What an offshore bookkeeper can handle, the skills to test for, how to keep sign-off with your accountant, and how to set them up for success.',
                'excerpt'          => 'An experienced offshore bookkeeper can take care of daily bookkeeping, reconciliations and month-end in Xero, QuickBooks or Sage. Here’s what to look for, what to test and how to set them up well.',
                'body'             => <<<'HTML'
<p>Bookkeeping is one of the most popular roles UK businesses fill offshore, and for good reason. The work is rules-based, it happens in cloud software, and it needs to be done consistently every single day. A good bookkeeper who knows UK practice can keep your books clean, free up your finance team and make month-end far less painful.</p>

<h2>What an offshore bookkeeper can handle</h2>
<ul>
    <li>Entering and coding purchase and sales invoices</li>
    <li>Daily bank reconciliations</li>
    <li>Accounts payable: supplier statements, payment runs for approval</li>
    <li>Accounts receivable: raising invoices, chasing overdue payments, credit control</li>
    <li>Expense claims and receipt matching in tools like Dext or Hubdoc</li>
    <li>Month-end tasks: accruals, prepayments, journals and reports</li>
    <li>Preparing VAT return workings for review</li>
    <li>Payroll support and management reporting</li>
</ul>

<h2>What should stay with your UK accountant</h2>
<p>An offshore bookkeeper does the preparation. Final sign-off should stay with your accountant or finance lead in the UK. That includes submitting VAT returns to HMRC, signing off year-end accounts and corporation tax returns, and approving payments.</p>
<p>This split is a strength, not a limitation: your accountant spends their time reviewing and advising rather than keying in data.</p>

<h2>Skills to test for</h2>
<p>When you interview candidates, look beyond general accounting knowledge. Ask about:</p>
<ul>
    <li><strong>Your software.</strong> Hands-on experience with Xero, QuickBooks or Sage, ideally the same one you use. Ask them to describe how they’d handle a bank reconciliation that doesn’t balance.</li>
    <li><strong>UK specifics.</strong> VAT schemes, Making Tax Digital, UK payroll terms and how UK invoices and credit notes are structured.</li>
    <li><strong>Accuracy.</strong> A short practical test, such as coding ten sample invoices, tells you more than any CV.</li>
    <li><strong>Written English.</strong> Credit control and supplier queries mean emailing your customers and suppliers directly.</li>
</ul>
<p>At Sourcewise, every candidate on your shortlist has already been screened on role-specific skills tests, English and communication, so your interviews can focus on fit.</p>

<h2>Setting them up for success</h2>
<h3>Give them their own logins</h3>
<p>Create a named user in your accounting software with the permissions the role needs, and nothing more. Never share a login. Separate accounts keep an audit trail and make access easy to remove later.</p>
<h3>Write down your processes</h3>
<p>Your chart of accounts, coding rules for common suppliers, approval limits and month-end checklist. Even a simple shared document saves weeks of back-and-forth.</p>
<h3>Start with a review period</h3>
<p>For the first few weeks, have your accountant review their work closely. Once you’re confident in the quality, move to spot checks.</p>
<h3>Agree a daily rhythm</h3>
<p>A short check-in each morning, a shared task list and a clear way to raise queries. Because Sourcewise professionals work UK hours, questions get answered the same day.</p>

<h2>What about data security?</h2>
<p>Financial data is sensitive, so ask any provider how they protect it. Sourcewise signs a UK GDPR Data Processing Agreement as standard. Every team member signs an NDA and IP assignment, works on a managed company laptop with download and copy controls, and accesses your systems through MFA and VPN.</p>

<h2>Ready to hire?</h2>
<p>Tell us which software you use and what you need help with. Within five working days you’ll have a shortlist of three bookkeepers to interview, with no placement fee and nothing to sign until you’ve found the right person. <a href="/#get-started">Get started here</a>.</p>
HTML,
            ],
            [
                'slug'             => 'uk-gdpr-offshore-teams-checklist',
                'title'            => 'UK GDPR and offshore teams: a practical checklist',
                'category'         => 'Security & Compliance',
                'image'            => '5.jfif',
                'alt'              => 'Hands typing on a laptop',
                'published_at'     => '2026-11-05 09:00:00',
                'meta_title'       => 'UK GDPR and Offshore Teams: A Practical Checklist',
                'meta_description' => 'Data processing agreements, international transfers, access controls and breach notification: what to put in place before an offshore team touches personal data.',
                'excerpt'          => 'Working with an offshore team doesn’t mean compromising on data protection. Here’s what UK GDPR expects, and the checklist we recommend before anyone outside the UK accesses personal data.',
                'body'             => <<<'HTML'
<p>One of the first questions UK businesses ask about offshore staffing is: “Is this allowed under UK GDPR?” The short answer is yes. UK GDPR doesn’t stop you working with people outside the UK. It sets out how you must protect personal data when you do.</p>
<p>This checklist covers the main points. It’s general guidance, not legal advice, so speak to your data protection lead or solicitor about your specific situation.</p>

<h2>1. A Data Processing Agreement</h2>
<p>When another company handles personal data on your behalf, it’s acting as your <strong>processor</strong>, and UK GDPR requires a written contract between you. That contract should cover:</p>
<ul>
    <li>What data is processed, why and for how long</li>
    <li>That the processor only acts on your documented instructions</li>
    <li>Confidentiality commitments from everyone with access</li>
    <li>The security measures in place</li>
    <li>How data is returned or deleted when the contract ends</li>
    <li>Help with data subject requests and breach notification</li>
</ul>
<p><strong>Ask:</strong> does the provider sign a DPA as standard, or do you have to push for one?</p>

<h2>2. A lawful basis for the international transfer</h2>
<p>Sending personal data, or giving remote access to it, from the UK to another country is a “restricted transfer”. Where the destination country doesn’t have UK adequacy regulations, which is currently the case for India, you need appropriate safeguards. For most businesses that means the ICO’s <strong>International Data Transfer Agreement (IDTA)</strong> or the <strong>UK Addendum</strong> to the EU Standard Contractual Clauses, along with a transfer risk assessment.</p>
<p><strong>Ask:</strong> which transfer mechanism does the provider use, and is it built into their contract?</p>

<h2>3. Confidentiality and IP from every individual</h2>
<p>A company-level agreement is important, but the people doing the work should also be personally bound. Every team member should sign a non-disclosure agreement, and an IP assignment so that everything they create for you belongs to you.</p>

<h2>4. Least-privilege access</h2>
<p>Give each person access to the systems and data they need for their role, and nothing more. In practice:</p>
<ul>
    <li>Named user accounts, never shared logins</li>
    <li>Multi-factor authentication (MFA) on every system</li>
    <li>Access through a VPN or secure gateway</li>
    <li>Permissions reviewed regularly and removed promptly when someone leaves</li>
</ul>

<h2>5. Managed, secured devices</h2>
<p>Personal laptops are the weak point in many remote setups. Work should be done on company-managed devices with up-to-date security software, disk encryption and controls on downloads, USB storage and copying data out.</p>

<h2>6. Direct employment, not sub-contracting</h2>
<p>Know exactly who has access to your data. If a provider uses freelancers or sub-contractors, each additional party is another link in the chain. Directly employed staff are covered by the provider’s own policies, training and disciplinary procedures.</p>

<h2>7. A clear breach process</h2>
<p>Under UK GDPR, a controller must report certain personal data breaches to the ICO within 72 hours of becoming aware of them. You can only meet that deadline if your processor tells you quickly. Make sure your contract sets a firm notification timescale and a named contact.</p>

<h2>How Sourcewise handles this</h2>
<p>Every point above is standard with Sourcewise:</p>
<ul>
    <li>UK GDPR Data Processing Agreement with transfer terms, signed as standard</li>
    <li>NDA and IP assignment signed by every team member</li>
    <li>MFA and VPN access to only the systems they need</li>
    <li>Managed company laptops with download and copy controls</li>
    <li>A 72-hour breach notice commitment written into your contract</li>
    <li>No sub-contractors: your team is employed directly by Sourcewise</li>
</ul>
<p>Want to see our security documents before you commit? <a href="/#get-started">Get in touch</a> and we’ll share them.</p>
HTML,
            ],
            [
                'slug'             => 'managing-an-offshore-team-habits-that-work',
                'title'            => 'Managing an offshore team: 7 habits that make it work',
                'category'         => 'Management',
                'image'            => '6.jfif',
                'alt'              => 'Team meeting in a glass-walled room',
                'published_at'     => '2026-11-19 09:00:00',
                'meta_title'       => 'Managing an Offshore Team: 7 Habits That Work',
                'meta_description' => 'Practical habits for managing offshore team members: onboarding, daily check-ins, clear priorities, documentation, feedback and treating them as part of the team.',
                'excerpt'          => 'The businesses that get the most from offshore professionals aren’t doing anything complicated. They manage them like any other team member, with a few habits that make remote work run smoothly.',
                'body'             => <<<'HTML'
<p>When an offshore hire works brilliantly, it rarely comes down to luck. And when it doesn’t, the cause is usually the same: the new person was treated as a supplier rather than a colleague. Here are seven habits we see in the UK businesses that get the most from their offshore team members.</p>

<h2>1. Onboard them like a UK hire</h2>
<p>Introduce them to the team, explain how the business makes money, who your key clients are and what good work looks like. Give them the same welcome pack, logins and first-week plan you’d give someone joining your office. The context you give in week one pays back for months.</p>

<h2>2. Hold a short daily check-in</h2>
<p>Ten or fifteen minutes on a video call at the start of the day. What did you finish yesterday? What are you working on today? Is anything blocking you? It keeps work moving, surfaces questions early and builds the relationship faster than any amount of email.</p>
<p>Because Sourcewise professionals work UK business hours, this fits naturally into your normal morning.</p>

<h2>3. Make priorities visible</h2>
<p>Use a shared task board, whether that’s Trello, Asana, Jira, Monday or a simple spreadsheet. When priorities change, change them on the board. A remote team member can’t overhear that the plan changed in a corridor conversation.</p>

<h2>4. Write things down once</h2>
<p>Every time you explain a process, record it: a short document, a checklist or a screen recording. Over a few weeks you’ll build a playbook that makes your new hire more independent, and makes the next hire even easier to onboard.</p>

<h2>5. Give feedback early and specifically</h2>
<p>Don’t save it for a quarterly review. If a piece of work isn’t quite right, say so the same day and explain what you expected. Most people, wherever they’re based, would rather be corrected early than find out later that they’ve been doing something wrong for weeks.</p>
<p>Equally, say when something was done well. Recognition matters just as much to someone working remotely.</p>

<h2>6. Include them in the team</h2>
<p>Invite them to team meetings, add them to the team chat, include them in announcements and celebrate their wins. People who feel part of the team take ownership. People who feel like an outside resource do what they’re asked and nothing more.</p>

<h2>7. Separate the work from the admin</h2>
<p>Your job is to direct the work. Payroll, attendance, equipment, IT problems and HR issues shouldn’t land on your desk. That’s the point of working with a staffing partner.</p>
<p>With Sourcewise, you set priorities and review work. We handle payroll, HR, equipment, attendance and wellbeing, and your account manager is on hand if anything needs fixing.</p>

<h2>One more thing: give it a fair start</h2>
<p>Any new hire needs a few weeks to get up to speed, wherever they’re based. Judge progress at the end of the first month, not the first week. And if it genuinely isn’t working, Sourcewise replaces them at no cost in the first 30 days.</p>
<p>Thinking about your first offshore hire? <a href="/#how">See how it works</a> or <a href="/#get-started">tell us about the role</a>.</p>
HTML,
            ],
            [
                'slug'             => 'first-30-days-with-an-offshore-developer',
                'title'            => 'From shortlist to first sprint: your first 30 days with an offshore developer',
                'category'         => 'Software Engineering',
                'image'            => '2.jfif',
                'alt'              => 'Code on a screen',
                'published_at'     => '2026-12-03 09:00:00',
                'meta_title'       => 'Your First 30 Days With an Offshore Developer',
                'meta_description' => 'A week-by-week plan for hiring and onboarding an offshore developer: the discovery call, shortlist, interviews, access, first tickets and first sprint.',
                'excerpt'          => 'What actually happens between “we need another developer” and a new team member shipping code? Here’s the timeline, week by week, and how to make the first month count.',
                'body'             => <<<'HTML'
<p>Hiring a developer in the UK can take months: writing the advert, sifting CVs, several interview rounds and then a notice period. Hiring a dedicated offshore developer is much faster, but speed only helps if the person settles in well. Here’s what the process looks like with Sourcewise, and how to make the first month productive.</p>

<h2>Before day one: finding the right person</h2>
<h3>Discovery call (day 0)</h3>
<p>A 20-minute call about the role. Be specific: your stack (for example Laravel and Vue, or .NET and React), the kind of work (new features, maintenance, integrations, testing), the tools you use (GitHub, Jira, Slack) and the seniority you need.</p>
<h3>Role brief (days 1–2)</h3>
<p>We turn the call into a job specification and agree your fixed monthly price, so there are no surprises later.</p>
<h3>Shortlist of three (within 5 working days)</h3>
<p>You receive three candidates who have already passed skills tests, an English assessment and a communication screen.</p>
<h3>Interview and choose (weeks 1–2)</h3>
<p>You run the interviews your way. Many teams include a short technical exercise or a pairing session on a realistic problem. Nothing is signed until you’re sure you’ve found the right person.</p>

<h2>Getting ready to start</h2>
<p>While the start date is being confirmed, prepare the essentials so your new developer isn’t waiting around in week one:</p>
<ul>
    <li>Accounts for email, Slack or Teams, GitHub or GitLab, Jira and any cloud consoles they need</li>
    <li>Repository access with least-privilege permissions; production access can come later</li>
    <li>A README that gets the project running locally, or a person ready to walk them through it</li>
    <li>Three or four small, well-defined starter tickets</li>
</ul>
<p>Sourcewise provides a managed company laptop, office space and secure MFA and VPN access, so you don’t need to ship hardware or worry about their setup.</p>

<h2>Week one: environment and first commit</h2>
<p>The goal for week one is simple: get the project running locally and merge a first small change. A bug fix, a copy change or a small test is perfect. It proves the whole path works, from local setup through code review to deployment.</p>
<p>Pair them with a buddy on your team for the first week. An hour a day of screen sharing answers questions that would otherwise take days by message.</p>

<h2>Weeks two and three: real tickets</h2>
<p>Move on to genuine backlog items of increasing size. Include them in stand-ups, sprint planning and code reviews, both receiving reviews and giving them. Reviewing others’ code is one of the fastest ways to learn a codebase and its conventions.</p>

<h2>Week four: first full sprint</h2>
<p>By the end of the first month, your developer should be taking tickets from the sprint like everyone else. Use the retrospective to ask what slowed them down. The answer usually points to a gap in documentation or access that will help every future hire.</p>

<h2>What if it isn’t working?</h2>
<p>Say so early. Most issues come from unclear expectations and are easily fixed. If the fit really isn’t right, Sourcewise replaces your developer at no cost within the first 30 days. After that, the contract is rolling monthly, so you’re never locked in.</p>

<h2>Ready to add a developer?</h2>
<p>We place backend, frontend, full-stack, QA and DevOps engineers who join your sprints, your Slack and your code reviews, on UK hours. <a href="/#get-started">Tell us about your stack</a> and see a shortlist within five working days.</p>
HTML,
            ],
        ];
    }
}
