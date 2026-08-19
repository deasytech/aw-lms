<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\CourseContent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NigerianTaxLaw2026Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeds "The New Nigerian Tax Law 2026" course with:
     * - The Course record
     * - 8 Modules
     * - 1 Lesson per module (Option A: one lesson per module)
     * - CourseContent for each section: lesson_overview, learning_objective,
     *   lecture_note, practical_example, learner_task, key_takeaway,
     *   quiz_question, video_idea
     * - For Module 7 (FAQ): uses faq type
     * - For Module 8 (Definitions): uses definition type
     */
    public function run(): void
    {
        // Find or create an admin user to be the course creator
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::whereIn('role', ['instructor', 'admin'])->first();
        }
        if (!$admin) {
            $admin = User::first();
        }
        if (!$admin) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        // ─────────────────────────────────────────────────────────
        // 1. CREATE THE COURSE
        // ─────────────────────────────────────────────────────────
        $course = Course::create([
            'title'               => 'The New Nigerian Tax Law 2026',
            'slug'                => 'the-new-nigerian-tax-law-2026',
            'description'         => $this->courseDescription(),
            'price'               => 0,
            'currency'            => 'NGN',
            'is_free'             => true,
            'status'              => 'published',
            'created_by'          => $admin->id,
            'category'            => 'Online Courses',
            'delivery_type'       => 'E Learning',
            'sub_category'        => 'Tax and Finance Course',
            'learning_option'     => ['Instructional Videos', 'Slides'],
            'level'               => 'Beginner',
            'language'            => 'English',
            'duration'            => '8 modules, self-paced',
            'instructor_name'     => 'Albert & Wand Faculty',
            'rating'              => 4.5,
            'students_count'      => 0,
            'lessons_count'       => 8,
            'has_curriculum'      => true,
            'curriculum'          => '<ul>
<li><strong>Module 1:</strong> Introduction to the New Nigerian Tax Law — Overview of the reform pillars, scope, and implementation context.</li>
<li><strong>Module 2:</strong> Key Changes Individuals Should Know — Personal income tax changes, exemptions, reliefs, and residency.</li>
<li><strong>Module 3:</strong> Key Changes Businesses and SMEs Should Know — Company taxation, small-company relief, and Development Levy.</li>
<li><strong>Module 4:</strong> VAT, Invoicing, and Compliance Changes — VAT treatment, e-invoicing, fiscalisation, and invoice discipline.</li>
<li><strong>Module 5:</strong> What Employers, HR, and Payroll Teams Should Do — PAYE, payroll readiness, benefits, and employee communication.</li>
<li><strong>Module 6:</strong> What Taxpayers Should Do Next — Action planning, readiness stages, tax risk registers, and stakeholder communication.</li>
<li><strong>Module 7:</strong> Frequently Asked Questions — Answers to 10 common practical questions about the reforms.</li>
<li><strong>Module 8:</strong> References, Definitions, and Contact Pointers — Key terms, source references, and verification guidance.</li>
</ul>',
            'international_certificate' => false,
            'content' => [
                ['title' => 'Course Introduction', 'description' => $this->courseIntroContent()],
                ['title' => 'Course Map', 'description' => $this->courseMapContent()],
            ],
        ]);

        $this->command->info("Created course: {$course->title} (ID: {$course->id})");

        // ─────────────────────────────────────────────────────────
        // 2. CREATE MODULES, LESSONS, AND CONTENT
        // ─────────────────────────────────────────────────────────

        // Each module entry: [title, order, lesson_title, lesson_description,
        //   content_sections => [ [type, title, content, order], ... ]]

        $modules = $this->getModuleDefinitions();

        foreach ($modules as $moduleIndex => $moduleDef) {
            $order = $moduleIndex + 1;

            // Create the module
            $module = CourseModule::create([
                'course_id' => $course->id,
                'title'     => $moduleDef['title'],
                'order'     => $order,
            ]);

            // Create module details (the module's overview content)
            if (!empty($moduleDef['details'])) {
                foreach ($moduleDef['details'] as $index => $detail) {
                    CourseContent::create([
                        'contentable_id'   => $module->id,
                        'contentable_type' => CourseModule::class,
                        'type'             => 'lesson_overview',
                        'title'            => $detail['title'],
                        'content'          => $detail['content'],
                        'order'            => $index + 1,
                        'is_active'        => true,
                    ]);
                }
            }

            // Create one lesson per module
            $lesson = Lesson::create([
                'course_module_id' => $module->id,
                'title'            => $moduleDef['lesson_title'] ?? "Module {$order}: {$moduleDef['title']}",
                'description'      => $moduleDef['lesson_description'] ?? '',
                'order'            => 1,
                'is_free'          => $order <= 2, // first two modules free
                'duration'         => 30,
                'video_url'        => '',
            ]);

            // Create course content for each section
            if (!empty($moduleDef['sections'])) {
                foreach ($moduleDef['sections'] as $section) {
                    CourseContent::create([
                        'contentable_id'   => $lesson->id,
                        'contentable_type' => Lesson::class,
                        'type'             => $section['type'],
                        'title'            => $section['title'],
                        'content'          => $section['content'],
                        'order'            => $section['order'],
                        'is_active'        => true,
                    ]);
                }
            }

            $moduleTitle = $moduleDef['title'];
            $sectionCount = count($moduleDef['sections']);
            $this->command->info("  Created Module {$order}: {$moduleTitle} ({$sectionCount} content sections)");
        }

        $this->command->info('Nigerian Tax Law 2026 course seeding completed!');
    }

    // ─────────────────────────────────────────────────────────
    // COURSE DESCRIPTION (stored in course.description field)
    // ─────────────────────────────────────────────────────────

    private function courseDescription(): string
    {
        return <<<'HTML'
<h2>About These Notes</h2>
<p>Welcome to <strong>The New Nigerian Tax Law 2026: Expanded Electronic Lecture Notes</strong>. These notes have been prepared as a detailed learner-facing companion to a structured online course on the new Nigerian tax reforms expected to shape tax administration, payroll, compliance, and taxpayer behaviour from 2026 onward.</p>

<h3>Important Note and Scope</h3>
<p>These materials are written for education, awareness, and operational planning. They draw from publicly available explanatory materials from professional advisory publications and official reform summaries. Because tax implementation can evolve through commencement notices, regulations, circulars, guidance notes, and state-level administrative directives, learners should not treat these notes as a substitute for legal advice.</p>

<p><strong>The course explains the direction, structure, and practical implications of the reforms.</strong> Final operational decisions should always be checked against the enacted legislation, official guidance, and professional tax advice.</p>

<h3>How to Use This Document</h3>
<p>Each module contains: Lesson Overview, Learning Objectives, Expanded Lecture Notes, Practical Examples, Key Takeaways, Suggested Quiz Questions, and a Suggested Short Video Idea.</p>
HTML;
    }

    private function courseIntroContent(): string
    {
        return <<<'HTML'
<p>These notes have been prepared as a detailed learner-facing companion to a structured online course on the new Nigerian tax reforms. They are intentionally more detailed than a normal lesson overview — designed as downloadable electronic lecture notes rather than a simple presentation handout.</p>
HTML;
    }

    private function courseMapContent(): string
    {
        return <<<'HTML'
<ul>
<li><strong>Module 1:</strong> Introduction to the New Nigerian Tax Law</li>
<li><strong>Module 2:</strong> Key Changes Individuals Should Know</li>
<li><strong>Module 3:</strong> Key Changes Businesses and SMEs Should Know</li>
<li><strong>Module 4:</strong> VAT, Invoicing, and Compliance Changes</li>
<li><strong>Module 5:</strong> What Employers, HR, and Payroll Teams Should Do</li>
<li><strong>Module 6:</strong> What Taxpayers Should Do Next</li>
<li><strong>Module 7:</strong> Frequently Asked Questions</li>
<li><strong>Module 8:</strong> References, Definitions, and Contact Pointers</li>
</ul>
HTML;
    }

    // ─────────────────────────────────────────────────────────
    // MODULE DEFINITIONS
    // ─────────────────────────────────────────────────────────

    private function getModuleDefinitions(): array
    {
        return [
            // ─── MODULE 1 ─────────────────────────────────
            [
                'title'              => 'Introduction to the New Nigerian Tax Law',
                'lesson_title'       => 'Module 1: Introduction to the New Nigerian Tax Law',
                'lesson_description' => 'This module introduces the new Nigerian tax reform framework and explains why the reforms matter to individuals, businesses, employers, and tax administrators.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>Hello and welcome to Module 1. This module introduces the new Nigerian tax reform framework and explains why the reforms matter to individuals, businesses, employers, and tax administrators. The goal here is not to overwhelm the learner with technical legal drafting. Instead, the goal is to build a clear foundation.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>Hello and welcome to Module 1. This module introduces the new Nigerian tax reform framework and explains why the reforms matter to individuals, businesses, employers, and tax administrators. The goal here is not to overwhelm the learner with technical legal drafting. Instead, the goal is to build a clear foundation. Before anyone can understand payroll changes, VAT fiscalisation, or tax reliefs, they must first understand what has changed, why it changed, and how the new framework is structured.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Explain the broad purpose of the 2025 tax reform laws and their expected 2026 operational relevance.</li><li>Identify the four major reform pillars commonly discussed in the public summaries.</li><li>Describe the expected implementation context and transition issues.</li><li>Distinguish between legislative reform, administrative reform, and practical compliance reform.</li><li>Explain why early awareness matters even before all subordinate guidance is released.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'The Big Picture',
                        'content' => '<p>Nigeria\'s tax reform programme is widely presented as one of the most significant attempts in recent years to modernise the country\'s tax landscape. In public explanations of the reforms, four principal laws are commonly highlighted:</p><ul><li><strong>Nigeria Tax Act (NTA)</strong> — the central substantive tax reform law.</li><li><strong>Nigeria Tax Administration Act (NTAA)</strong> — focusing on how taxes are administered.</li><li><strong>Nigeria Revenue Service Act (NRSA)</strong> — the institutional identity and powers of the revenue authority.</li><li><strong>Joint Revenue Board Act (JRBA)</strong> — coordination and harmonisation between federal and state tax authorities.</li></ul><p>Taken together, these reforms represent an effort to simplify the legal framework, improve revenue administration, create clearer compliance pathways, encourage broader tax transparency, and align aspects of Nigeria\'s tax system with modern business reality, including digital transactions and electronic invoicing.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Three Levels of Tax Reform',
                        'content' => '<p>Tax reform operates at three levels at once:</p><ol><li><strong>Legal level:</strong> Laws are repealed, consolidated, updated, or modernised.</li><li><strong>Administrative level:</strong> How tax authorities operate, how returns are filed, how audits are approached, how invoices are validated, how records are kept.</li><li><strong>Practical business level:</strong> How the reform affects salary taxation, company classification, invoice compliance, payroll software, and internal training.</li></ol><p>Public reform summaries consistently point to 26 June 2025 as the date on which the four major reform bills were signed into law, with the practical operational window expected from 1 January 2026.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'The Four Reform Pillars in Plain Language',
                        'content' => '<p><strong>1. Nigeria Tax Act:</strong> Consolidation and modernisation of key tax rules affecting companies, individuals, capital gains treatment, VAT structure, and sector-specific matters.</p><p><strong>2. Nigeria Tax Administration Act:</strong> Registration, filing, payment, assessment, enforcement, record-keeping, and the systems through which the tax authority interacts with taxpayers.</p><p><strong>3. Nigeria Revenue Service Act:</strong> The transition from the former FIRS framework to the Nigeria Revenue Service structure.</p><p><strong>4. Joint Revenue Board Act:</strong> Clearer cooperation, dispute management, and operational alignment across revenue authorities at federal and state levels.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Why the Reform Matters',
                        'content' => '<p>A government pursues broad tax reform to: widen the tax base without relying only on higher rates; reduce fragmentation and ambiguity; improve compliance and visibility, especially in a digital economy; provide relief for certain lower-income individuals and qualifying smaller businesses; strengthen revenue administration and reduce leakages; and create a tax system that is easier to monitor, verify, and enforce.</p>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Practical Example — Medium-Sized Services Company',
                        'content' => '<p>Consider a medium-sized services company in Lagos that has been operating with old invoice templates, manual VAT schedules, and a payroll team that only receives tax updates once a year from external consultants. If the reform introduces more structured e-invoicing, wider record-keeping expectations, and revised personal tax treatment, that company cannot wait until the first filing deadline in 2026 to react. It needs advance planning, internal awareness, and system readiness.</p>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'learner_task',
                        'title'   => 'Mini Learner Task',
                        'content' => '<p>For your notes: Write down three ways in which tax reform can affect an organisation before any tax payment is made. A strong answer should mention systems, staff knowledge, and process redesign.</p>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>The reform is broader than a rate change; it is a structural modernisation project.</li><li>The four commonly highlighted pillars are the NTA, NTAA, NRSA, and JRBA.</li><li>Public materials widely link the signing date to 26 June 2025 and expected operational relevance to 1 January 2026.</li><li>Early preparation matters because legal change does not automatically create operational compliance.</li><li>The rest of the course moves from awareness to application.</li></ul>',
                        'order'   => 9,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>Which four reform laws are commonly referenced in discussions of the new Nigerian tax framework?</li><li>Why is it important to distinguish between legal enactment and operational readiness?</li><li>Name two practical areas inside an organisation that may need updating before the reform takes effect.</li><li>What is one reason a government may seek to modernise tax administration?</li></ol>',
                        'order'   => 10,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A two-to-three minute animated introduction showing four pillars rising on screen: substantive law, administration, revenue authority, and coordination. Each pillar then connects to everyday effects such as payroll, invoicing, compliance, and taxpayer awareness.</p>',
                        'order'   => 11,
                    ],
                ],
            ],

            // ─── MODULE 2 ─────────────────────────────────
            [
                'title'              => 'Key Changes Individuals Should Know',
                'lesson_title'       => 'Module 2: Key Changes Individuals Should Know',
                'lesson_description' => 'Focus on what workers, self-employed persons, professionals, and ordinary residents need to understand about the expected direction of personal taxation under the new framework.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>In this module, we move from the general reform architecture to the experience of the individual taxpayer.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>In this module, we move from the general reform architecture to the experience of the individual taxpayer. We focus on what workers, self-employed persons, professionals, and ordinary residents need to understand about the expected direction of personal taxation under the new framework.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Explain the logic of a more progressive personal income tax structure.</li><li>Identify the significance of the reported NGN800,000 exemption threshold for low-income earners.</li><li>Describe selected changes affecting deductions, reliefs, benefits in kind, and compensation treatment.</li><li>Understand the growing importance of residency and economic connection.</li><li>Apply the rules at a practical awareness level to common scenarios.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Progressive Personal Income Tax Framework',
                        'content' => '<p>One of the most publicly discussed features of the reform is the move toward a more progressive personal income tax framework. A progressive system is one in which the tax burden increases as income increases. The policy message is straightforward: low-income earners should carry less tax pressure, while higher-income earners should bear a larger share of the burden.</p><p>A particularly important public highlight is the reported exemption for individuals earning NGN800,000 or less per annum. For learners, this matters because it provides a simple entry point into the reform conversation.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Personal Tax Relief in Practical Terms',
                        'content' => '<p>When the public conversation says a low-income worker may be exempt up to a certain annual income threshold, the practical question becomes: what counts as taxable income, and how should the employer or individual measure it? In real life, payroll and tax are not simply about base salary. There may be allowances, bonuses, benefits in kind, reimbursements, housing support, gratuities, severance-related amounts, and other forms of value transferred to the worker.</p><p>The reform framework introduces or clarifies rules around: valuation of benefits in kind; treatment of rent relief; taxation of certain gratuity and nontraditional forms of income; broader recognition of digital or virtual asset gains and prizes; and updated treatment of compensation for loss of office or injury.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Residency and Tax Connection',
                        'content' => '<p>Tax systems often distinguish between people who are resident in the country and those who are not. Residency may affect whether a person is taxed only on Nigerian-source income or on a wider income base linked to residence and economic connection. The new regime gives closer attention to economic ties, immediate family ties, and the real substance of a person\'s connection to Nigeria.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Compensation for Loss of Employment or Injury',
                        'content' => '<p>Public reform summaries indicate that the exemption threshold in this area has been significantly increased, in many summaries up to NGN50 million. This changes the treatment of a sensitive life event. Severance or compensation payments often arise at moments of job transition, restructuring, or hardship. A higher exemption threshold reduces tax pressure in such circumstances.</p>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Worked Illustration — Low-Income vs. Senior Executive',
                        'content' => '<p><strong>Example 1:</strong> An employee earns NGN60,000 per month (NGN720,000 per annum). If the publicly reported exemption threshold of NGN800,000 applies as expected, that employee would fall below the threshold and may not bear personal income tax on employment income.</p><p><strong>Example 2:</strong> A senior executive receives high annual compensation with salary, housing support, performance bonus, and other employment benefits. Under a more progressive structure, that taxpayer is more likely to fall within higher bands and may face closer scrutiny regarding benefits, disclosures, and residency linkage.</p>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'learner_task',
                        'title'   => 'Reflection Prompt',
                        'content' => '<p>For your notes: Why can a taxpayer lose the benefit of a favourable reform even when the law appears to help them? A strong answer should mention poor record-keeping, wrong payroll configuration, lack of documentation, or misunderstanding of what counts as taxable income.</p>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>The reform moves toward a more progressive personal income tax structure.</li><li>Individuals earning up to NGN800,000 per annum are expected to benefit from major relief.</li><li>Residency, economic connection, and documentation are becoming more important.</li><li>Benefits in kind, rent relief, gratuity, and severance treatment should not be treated casually.</li><li>Individuals need awareness, records, and clarity from employers or advisers.</li></ul>',
                        'order'   => 9,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>What does a progressive tax system mean in simple terms?</li><li>Why is the NGN800,000 threshold important in public discussions of the reform?</li><li>Give two examples of items, apart from salary, that may affect an individual\'s tax position.</li><li>Why does documentation matter when claiming relief or applying tax exemptions?</li><li>What practical risk arises if an employer does not update payroll treatment correctly?</li></ol>',
                        'order'   => 10,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A narrated learner video comparing two workers: one low-income worker below the exemption threshold and one higher-income executive with more complex compensation. The video can show how income level, benefits, and documentation change the tax conversation.</p>',
                        'order'   => 11,
                    ],
                ],
            ],

            // ─── MODULE 3 ─────────────────────────────────
            [
                'title'              => 'Key Changes Businesses and SMEs Should Know',
                'lesson_title'       => 'Module 3: Key Changes Businesses and SMEs Should Know',
                'lesson_description' => 'This module looks at the reform from the perspective of business entities, especially small and medium-sized enterprises.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>In this module, we look at the reform from the perspective of business entities, especially small and medium-sized enterprises.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>In this module, we look at the reform from the perspective of business entities, especially small and medium-sized enterprises. This is one of the most important modules for founders, finance teams, managers, consultants, and internal reviewers because businesses sit at the centre of compliance.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Explain why the reform matters to companies beyond tax rates alone.</li><li>Identify the significance of the revised public thresholds used in discussing qualifying small companies.</li><li>Describe the idea behind reliefs for smaller businesses and the Development Levy for others.</li><li>Understand why system upgrades and internal classification matter.</li><li>Apply the business-facing reforms to practical scenarios.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Small Company Reliefs',
                        'content' => '<p>Public summaries of the reform explain that qualifying small companies are expected to enjoy significant reliefs. Qualifying small companies are described by reference to annual gross turnover up to NGN100 million and total fixed assets not exceeding NGN250 million. Such entities may enjoy relief from Companies Income Tax and, in public discussions, also from certain related burdens such as Capital Gains Tax treatment and the newly introduced Development Levy.</p><p>The most important word here is <strong>qualifying</strong>. Not every business that calls itself small will automatically qualify. Tax law uses defined thresholds and criteria. Management must know: annual turnover with accuracy; the value and classification of total fixed assets; whether the business falls within any excluded category; whether records can support the position taken; and whether later growth has moved the entity out of the small-company band.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Development Levy and Consolidation of Charges',
                        'content' => '<p>The reform introduces a consolidated levy for companies that do not fall within the exempt small-company category. The levy is often described as replacing several previous earmarked charges and bringing them into a more unified structure. This changes how finance teams think about the burden of multiple levies. Instead of dealing with a fragmented set of separate statutory impositions, organisations may need to model a consolidated charge with a clearer calculation base.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Practical Example — Catering Company vs. Mid-Sized Consultancy',
                        'content' => '<p><strong>Example 1:</strong> A catering company with annual turnover of NGN85 million and fixed assets below NGN250 million appears likely to fall within the publicly discussed qualifying small-company relief band. However, if the company has weak record-keeping, undocumented cash sales, inconsistent asset recording, and no proper distinction between personal and business expenditure, it may struggle to support its tax position.</p><p><strong>Example 2:</strong> A company with annual turnover of NGN220 million needs to model the impact of the Development Levy, review deductibility positions, confirm VAT recovery treatment, and prepare for more structured invoicing and documentation expectations.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'learner_task',
                        'title'   => 'Learner Task — Classification Exercise',
                        'content' => '<p>For your notes, classify the following as either a classification issue, a systems issue, or a budgeting issue:</p><ol><li>A company does not know whether its total fixed assets exceed the threshold.</li><li>A company uses invoice templates that cannot handle mandatory sequential numbering.</li><li>A finance team has not modelled the effect of a new levy on cash flow.</li></ol>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>SMEs and companies must understand not only rates but also qualification criteria and documentation.</li><li>Public summaries widely describe qualifying small companies by reference to turnover and fixed asset thresholds.</li><li>The Development Levy is part of the move toward a consolidated and modernised framework for non-exempt companies.</li><li>Business readiness depends on records, systems, staff awareness, and financial modelling.</li><li>Relief is valuable, but it only works well when the business can prove it qualifies.</li></ul>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>Why is the word "qualifying" important when discussing small-company tax relief?</li><li>Name two business records that may be essential when assessing whether a company fits the small-company threshold.</li><li>What is the practical significance of the Development Levy for larger or non-exempt companies?</li><li>Why can weak bookkeeping reduce the benefit of tax reform for SMEs?</li></ol>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A short scenario-led video using two businesses: a small catering firm and a mid-sized consultancy. The video can show how turnover, fixed assets, records, and levy exposure produce different compliance obligations.</p>',
                        'order'   => 9,
                    ],
                ],
            ],

            // ─── MODULE 4 ─────────────────────────────────
            [
                'title'              => 'VAT, Invoicing, and Compliance Changes',
                'lesson_title'       => 'Module 4: VAT, Invoicing, and Compliance Changes',
                'lesson_description' => 'This module focuses on VAT treatment, invoice discipline, and electronic fiscalisation.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>This module focuses on one of the most operationally significant aspects of the reform: VAT treatment, invoice discipline, and electronic fiscalisation.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>This module focuses on one of the most operationally significant aspects of the reform: VAT treatment, invoice discipline, and electronic fiscalisation. For many organisations, this is where the reform becomes visible in day-to-day business activity.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Explain the continued relevance of the 7.5% VAT rate in the reform conversation.</li><li>Describe the significance of broader input VAT recovery.</li><li>Explain what VAT fiscalisation and e-invoicing mean in practical terms.</li><li>Identify the compliance implications of invoice sequencing and validation.</li><li>Understand why VAT reform affects sales, procurement, finance, and technology teams together.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'VAT Rate and Input VAT Recovery',
                        'content' => '<p>Public summaries repeatedly note that the VAT rate remains at 7.5%. However, keeping the same rate does not mean there is no major change. Some of the most important changes are about what is zero-rated or exempt, what input VAT may be recovered, and how transactions must be documented and validated.</p><p>One of the widely praised practical reforms is the broader ability to recover input VAT on purchases, including VAT incurred on services and fixed assets, provided the underlying conditions are met and the supplies are connected to taxable business activities.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'What Is VAT Fiscalisation?',
                        'content' => '<p>Fiscalisation means the use of approved systems, devices, or digital processes to capture, validate, and monitor taxable transactions in a more structured way. It is closely linked to e-invoicing, which involves the electronic generation, transmission, validation, and retention of invoice data in a format recognised by the tax administration framework.</p><p>Invoice discipline includes features such as a business registration number and sequential numbering. Sequential numbering means the invoice trail becomes easier to audit. Missing numbers, duplicate numbers, or inconsistent numbering patterns may raise questions.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Practical Example — Wholesale Distributor',
                        'content' => '<p>Imagine a wholesale distributor that still issues invoices from spreadsheets created manually by different branches. One branch uses invoice numbers repeatedly. Another branch omits the business registration number. A third branch records VAT separately in a way that does not align with central finance records. Under a more fiscalised system, these inconsistencies become serious weaknesses. The company needs standard templates, user access controls, central oversight, and integration between branch operations and head-office compliance.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'learner_task',
                        'title'   => 'VAT Readiness Checklist',
                        'content' => '<p>For your notes, a VAT readiness checklist should include the following questions:</p><ul><li>Is our invoice format compliant with expected registration and sequencing requirements?</li><li>Can our accounting or ERP system support structured e-invoicing?</li><li>Have we identified which of our supplies are standard-rated, zero-rated, or exempt?</li><li>Can we substantiate input VAT recovery on services and fixed assets where applicable?</li><li>Are sales, finance, procurement, and IT teams working from the same compliance assumptions?</li><li>Do we have a retention process for digital invoice records and supporting documents?</li></ul>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>The VAT rate may remain unchanged, but the compliance environment becomes more structured.</li><li>Input VAT recovery is broader in public reform summaries, especially regarding services and fixed assets.</li><li>Fiscalisation and e-invoicing are among the most practically important changes for businesses.</li><li>Sequential numbering and proper invoice design matter for audit trail and validation.</li><li>VAT compliance is cross-functional, not just a finance matter.</li></ul>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>Why can VAT reform be operationally significant even when the VAT rate does not increase?</li><li>What is meant by VAT fiscalisation in simple terms?</li><li>Name three departments inside a business that may be affected by e-invoicing requirements.</li><li>Why does invoice sequencing matter in a compliance environment?</li><li>Give one reason why input VAT recovery may fail even where the business believes the cost is recoverable.</li></ol>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A screen-based explainer comparing an old manual invoice workflow with a new fiscalised digital workflow. The video can show how a transaction moves from sale to invoice to validation to record retention.</p>',
                        'order'   => 9,
                    ],
                ],
            ],

            // ─── MODULE 5 ─────────────────────────────────
            [
                'title'              => 'What Employers, HR, and Payroll Teams Should Do',
                'lesson_title'       => 'Module 5: What Employers, HR, and Payroll Teams Should Do',
                'lesson_description' => 'This module is especially important for employers, HR leaders, payroll officers, finance teams, outsourced payroll providers, and business owners.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>This module is especially important for employers, HR leaders, payroll officers, finance teams, outsourced payroll providers, and business owners.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>This module is especially important for employers, HR leaders, payroll officers, finance teams, outsourced payroll providers, and business owners. While many tax reforms are discussed in abstract legal language, payroll is where reform meets the employee. If the payroll team gets the law wrong, the employee\'s net pay, tax records, trust in the employer, and year-end compliance can all be affected.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Explain why HR and payroll teams are central to reform implementation.</li><li>Identify the likely effect of revised personal tax treatment on PAYE processes.</li><li>Describe the need to review salary components, employee records, and software logic.</li><li>Understand how communication with staff reduces confusion and disputes.</li><li>Create a practical employer action list.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Why HR Must Work with Finance',
                        'content' => '<p>A common mistake in organisations is to assume that tax is only a finance matter. That is not correct. HR controls or influences many of the inputs that payroll relies on, including: employee classification; remuneration structure; allowances and benefits; employment contracts; termination packages; mobility arrangements; and staff communication.</p><p>If HR and finance are not aligned, the payroll system may apply the wrong treatment. For example, an allowance may be coded incorrectly, a benefit may be omitted from tax valuation, or a severance package may be processed without the right exemption analysis.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Payroll System Readiness',
                        'content' => '<p>Most payroll systems do not update themselves because the law has changed. Someone must revise the configuration. That may involve: updating tax tables or rule engines; changing annualisation logic; revising treatment of exempt thresholds; reflecting new relief categories or valuation methods; testing multiple employee scenarios before go-live; and confirming that reports reconcile with statutory expectations.</p><p>If the software logic is wrong, the payroll output will also be wrong, even when the law is clear.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Practical Example — Company with 150 Employees',
                        'content' => '<p>Imagine a company with 150 employees. Management hears that persons earning up to NGN800,000 per annum may be exempt under the new framework. Without proper testing, the payroll team manually removes PAYE from some junior staff but forgets to annualise certain allowances. As a result, some employees are under-withheld and others are treated inconsistently. When employees compare payslips, confusion spreads.</p><p>A better implementation path would be to map all employees by annual total compensation, test payroll logic, document the treatment of allowances, obtain management sign-off, and issue a staff note before the first live payroll cycle under the new rules.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>Payroll is where tax reform becomes real for employees.</li><li>HR, payroll, and finance must work together rather than in silos.</li><li>Software configuration is a major risk area during reform implementation.</li><li>Communication with employees reduces confusion and distrust.</li><li>Exit packages, benefits, and allowances require careful treatment.</li></ul>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>Why is payroll both a compliance process and a people process?</li><li>Give two examples of HR-controlled data that may affect tax treatment.</li><li>What is the danger of changing payroll deductions without properly testing the software logic?</li><li>Why should employers communicate tax reform changes to staff before implementation?</li><li>Name one area of employee compensation that should not be processed casually under the new framework.</li></ol>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A voiceover-led internal operations video titled "What HR and Payroll Must Do Before Go-Live." It can walk through system testing, employee communication, benefit classification, and approval controls.</p>',
                        'order'   => 8,
                    ],
                ],
            ],

            // ─── MODULE 6 ─────────────────────────────────
            [
                'title'              => 'What Taxpayers Should Do Next',
                'lesson_title'       => 'Module 6: What Taxpayers Should Do Next',
                'lesson_description' => 'This module is action-oriented. It answers the question: What should taxpayers, businesses, employers, and internal teams do next?',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>This module is action-oriented. It answers the question: What should taxpayers do next?</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>In the earlier modules, we examined what the reform says and how it may affect different groups. This module is action-oriented. It answers the question: What should taxpayers, businesses, employers, and internal teams do next?</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Identify immediate and medium-term preparation steps.</li><li>Distinguish between awareness, assessment, and implementation activities.</li><li>Create a practical action plan for individuals and organisations.</li><li>Understand why delay is one of the biggest compliance risks in a reform environment.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'The Three Stages of Readiness',
                        'content' => '<p>In every major reform programme, there are usually two types of organisations. The first group waits until the effective date is close, then rushes into panic mode. The second group starts preparing early. The second group usually performs better.</p><p>A useful way to think about readiness is to divide it into three stages:</p><ol><li><strong>Awareness</strong> — understanding what the reform is trying to do.</li><li><strong>Impact Assessment</strong> — identifying how it affects your income, organisation, systems, and processes.</li><li><strong>Implementation</strong> — making actual changes to data, workflows, templates, systems, training, and controls.</li></ol>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'The Value of a Tax Risk Register',
                        'content' => '<p>One practical idea is the creation of a tax risk register. This is simply a structured way to list the main reform-related risks, assign responsibility, and track mitigation. For example, an organisation\'s tax risk register might include: uncertainty over small-company qualification; incomplete asset register; payroll configuration risk; untested invoice sequencing process; vendor invoice quality risk; insufficient staff training; and lack of executive sign-off on reform assumptions.</p><p>A tax risk register helps management move from vague concern to specific accountability.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'practical_example',
                        'title'   => 'Practical Example — Logistics Company',
                        'content' => '<p>Imagine a growing logistics company that assumes tax reform is only the responsibility of the tax manager. Six months later, it discovers that procurement has not updated vendor onboarding, HR has not reviewed benefit coding, sales is still using old VAT invoice logic, and IT has not assessed fiscalisation needs. The problem is not lack of intelligence. The problem is lack of coordinated implementation.</p><p>Compare this with a second company that sets up a cross-functional reform working group, assigns owners, tests systems, engages advisers early, and communicates with staff. The second company is far more likely to transition smoothly.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>Delay is a major compliance risk in a reform environment.</li><li>Good preparation moves through awareness, impact assessment, and implementation.</li><li>A tax risk register helps convert abstract reform concerns into tracked action items.</li><li>Communication is as important as technical interpretation.</li><li>Cross-functional coordination produces better compliance outcomes than siloed action.</li></ul>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>What are the three stages of reform readiness discussed in this module?</li><li>Why is impact assessment a necessary stage before implementation?</li><li>What is a tax risk register used for?</li><li>Name three stakeholder groups that may require different communication during reform implementation.</li><li>Why is cross-functional ownership important?</li></ol>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A whiteboard-style planning video showing a readiness roadmap from awareness to assessment to implementation, ending with a simple dashboard of owners, deadlines, and risks.</p>',
                        'order'   => 8,
                    ],
                ],
            ],

            // ─── MODULE 7 (FAQ) ──────────────────────────
            [
                'title'              => 'Frequently Asked Questions',
                'lesson_title'       => 'Module 7: Frequently Asked Questions',
                'lesson_description' => 'Common practical questions that learners, employees, business owners, and managers may ask after hearing about the new tax reforms.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>In this module, we answer common practical questions about the new tax reforms.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>In this module, we answer common practical questions that learners, employees, business owners, and managers may ask after hearing about the new tax reforms. The purpose is to clarify common misunderstandings in a direct and learner-friendly way.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Clarify common misunderstandings about the reform.</li><li>Distinguish between relief, exemption, and compliance obligations.</li><li>Understand the practical implications of VAT, e-invoicing, and payroll changes.</li><li>Know when to verify technical details against official sources.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 1: Does the new law automatically mean everyone will pay less tax?',
                        'content' => '<p><strong>No.</strong> The reform is not simply a tax-cut programme. It is a structural reform. Some low-income earners may benefit from significant relief, while higher-income earners or larger businesses may face stronger compliance expectations or higher effective burden in some areas.</p>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 2: If a person earns below the reported exemption threshold, does payroll ignore tax completely?',
                        'content' => '<p><strong>Not necessarily.</strong> Payroll still needs to apply the correct rules to the correct income base. Employers must annualise pay correctly, classify taxable components properly, and document the treatment used. Relief does not remove the need for compliance.</p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 3: Will SMEs no longer need proper records if they qualify for relief?',
                        'content' => '<p><strong>No.</strong> In fact, proper records become even more important. A business can only rely confidently on relief if it can prove that it qualifies. Turnover records, fixed asset registers, supporting documents, and clean accounting data remain essential.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 4: Does the VAT rate change under the reform?',
                        'content' => '<p>Public summaries consistently indicate that the VAT rate remains at <strong>7.5%</strong>. However, the real operational changes are found in broader input VAT recovery, zero-rating of certain items, invoice discipline, and fiscalisation requirements.</p>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 5: What exactly is e-invoicing in this context?',
                        'content' => '<p>E-invoicing refers to a more structured electronic invoicing environment in which invoice data is generated, captured, and potentially validated in line with the tax authority\'s approved framework. It is not merely sending a PDF by email. It involves greater standardisation and control over transaction information.</p>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 6: What should employers do first?',
                        'content' => '<p>Employers should first conduct a practical internal review. They should identify which parts of the reform affect payroll, benefits, employee communication, and exit payments. After that, they should update systems, test logic, and communicate clearly with staff.</p>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 7: Does the reform affect only federal taxes?',
                        'content' => '<p>Taxpayers should watch both federal and state-level implications. Nigeria\'s tax administration environment has multiple layers, and coordination remains important, especially in areas where payroll and personal tax administration intersect with state-level authorities.</p>',
                        'order'   => 9,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 8: Can a business wait until 2026 before preparing?',
                        'content' => '<p><strong>That would be unwise.</strong> By 2026, system changes, data clean-up, training, and communication may already be urgent. Effective implementation usually requires preparation in advance.</p>',
                        'order'   => 10,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 9: What if public summaries differ on thresholds or technical points?',
                        'content' => '<p>A learner should treat the course as an educational guide and always cross-check final decisions against the enacted law, official guidance, and professional advice. Where sources differ, the right response is not confusion but verification.</p>',
                        'order'   => 11,
                    ],
                    [
                        'type'    => 'faq',
                        'title'   => 'FAQ 10: Why does this course spend so much time on systems and records?',
                        'content' => '<p>Because tax compliance fails most often in practice, not theory. Many organisations understand the law generally but still fail because invoices are wrong, payroll is misconfigured, data is incomplete, or staff are not trained.</p>',
                        'order'   => 12,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways',
                        'content' => '<ul><li>The reform affects people differently depending on income level, business profile, and compliance readiness.</li><li>Relief does not replace documentation.</li><li>E-invoicing is more than emailing a digital copy of an invoice.</li><li>Employers and businesses should prepare early rather than waiting for deadlines.</li><li>Where technical uncertainty remains, verification is the correct next step.</li></ul>',
                        'order'   => 13,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Suggested Quiz Questions',
                        'content' => '<ol><li>Why does the reform not automatically reduce tax for every person or company?</li><li>Why is record-keeping still essential for SMEs that may qualify for relief?</li><li>What is one practical difference between a simple digital invoice and structured e-invoicing?</li><li>Why should learners verify final technical points before making operational decisions?</li></ol>',
                        'order'   => 14,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Short Video Idea',
                        'content' => '<p>A presenter-led FAQ session with ten short answers, using icons for individual taxpayers, SMEs, employers, invoices, and tax authorities.</p>',
                        'order'   => 15,
                    ],
                ],
            ],

            // ─── MODULE 8 (Definitions/References) ──────
            [
                'title'              => 'References, Definitions, and Contact Pointers',
                'lesson_title'       => 'Module 8: References, Definitions, and Contact Pointers',
                'lesson_description' => 'This final module brings the course together by summarising key definitions, listing the main reference points, and providing a framework for follow-up and verification.',
                'details'            => [
                    ['title' => 'Lesson Overview', 'content' => '<p>This final module brings the course together by summarising key definitions, listing the main reference points, and providing a sensible framework for follow-up and verification.</p>'],
                ],
                'sections' => [
                    [
                        'type'    => 'lesson_overview',
                        'title'   => 'Lesson Overview',
                        'content' => '<p>This final module brings the course together by summarising key definitions, listing the main reference points used in building these notes, and providing a sensible framework for follow-up and verification.</p>',
                        'order'   => 1,
                    ],
                    [
                        'type'    => 'learning_objective',
                        'title'   => 'Learning Objectives',
                        'content' => '<ul><li>Recall key working definitions relevant to the reform.</li><li>Identify primary reference sources for further study.</li><li>Understand verification guidance before operational decisions.</li><li>Know where to seek help or escalation for specific tax issues.</li></ul>',
                        'order'   => 2,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Key Working Definitions',
                        'content' => '<p>For your notes, the following simplified definitions are useful:</p><ul><li><strong>Tax Reform:</strong> A structured change to tax law, administration, or compliance processes.</li><li><strong>Progressive Tax System:</strong> A system in which higher income levels attract higher tax burden.</li><li><strong>PAYE:</strong> Pay-As-You-Earn withholding by employers on employment income.</li><li><strong>VAT:</strong> Value Added Tax charged on taxable supplies, subject to applicable exemptions and zero-rating rules.</li><li><strong>Input VAT:</strong> VAT incurred on purchases that may be recoverable where legal conditions are met.</li><li><strong>Fiscalisation:</strong> Use of approved systems or digital controls to capture and validate taxable transactions.</li><li><strong>E-Invoicing:</strong> Structured electronic invoice generation and transmission in a format aligned with tax authority requirements.</li><li><strong>Small Company:</strong> A business meeting the relevant legal thresholds for relief under the reform framework.</li><li><strong>Development Levy:</strong> A consolidated levy described in public reform summaries for non-exempt companies.</li><li><strong>Residency:</strong> The legal and factual connection that may determine a person\'s tax status and scope of liability.</li></ul>',
                        'order'   => 3,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Primary Reference Sources',
                        'content' => '<p>This expanded lecture-note document was developed using the following project sources and supporting public references:</p><ul><li>Original draft Word document structure</li><li>Storyboard / course-platform source PDF</li><li>PwC Nigeria summary of the 2025 Nigerian Tax Reform Acts</li><li>KPMG Nigeria summary on the Nigeria Tax Act 2025</li><li>EY technical alert on the Nigeria Tax Act 2025 highlights</li></ul><p>Reference links: <a href="https://www.pwc.com/ng/en/assets/pdf/the-nigeria-tax-reform-acts-top-20-changes-to-know-and-top-6-things-to-do-pwc.pdf">PwC Summary</a> | <a href="https://assets.kpmg.com/content/dam/kpmg/ng/pdf/2025/06/The%20Nigeria%20Tax%20Act%20(NTA),%202025.pdf">KPMG Summary</a> | <a href="https://www.ey.com/en_gl/technical/tax-alerts/nigeria-tax-act-2025-has-been-signed-highlights">EY Technical Alert</a></p>',
                        'order'   => 4,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Verification Guidance',
                        'content' => '<p>Before operational decisions, verify: final commencement notices and effective implementation dates; final thresholds for small-company classification and any exclusions; detailed PIT bands and payroll application logic; precise scope of VAT zero-rating, exemptions, and input VAT recovery; required technical specifications for fiscalisation and e-invoicing tools; state-level operational guidance; and any circulars, notices, or implementation manuals issued after the source summaries used in this draft.</p>',
                        'order'   => 5,
                    ],
                    [
                        'type'    => 'lecture_note',
                        'title'   => 'Contact and Escalation Pointers',
                        'content' => '<p><strong>Employees:</strong> Begin with payroll, HR, or their employer\'s finance team.</p><p><strong>Small business owners:</strong> Review records internally and then consult their accountant or tax adviser.</p><p><strong>Larger organisations:</strong> Involve tax, finance, legal, HR, IT, and management together.</p><p><strong>Official interpretation:</strong> Consult the relevant revenue authority guidance and obtain professional advice where necessary.</p>',
                        'order'   => 6,
                    ],
                    [
                        'type'    => 'definition',
                        'title'   => 'Glossary — Tax Reform',
                        'content' => '<p><strong>Tax Reform:</strong> A structured change to tax law, administration, or compliance processes.</p>',
                        'order'   => 7,
                    ],
                    [
                        'type'    => 'definition',
                        'title'   => 'Glossary — Progressive Tax System',
                        'content' => '<p><strong>Progressive Tax System:</strong> A system in which higher income levels attract higher tax burden.</p>',
                        'order'   => 8,
                    ],
                    [
                        'type'    => 'definition',
                        'title'   => 'Glossary — Fiscalisation',
                        'content' => '<p><strong>Fiscalisation:</strong> Use of approved systems or digital controls to capture and validate taxable transactions.</p>',
                        'order'   => 9,
                    ],
                    [
                        'type'    => 'definition',
                        'title'   => 'Glossary — E-Invoicing',
                        'content' => '<p><strong>E-Invoicing:</strong> Structured electronic invoice generation and transmission in a format aligned with tax authority requirements.</p>',
                        'order'   => 10,
                    ],
                    [
                        'type'    => 'key_takeaway',
                        'title'   => 'Key Takeaways — Final Module',
                        'content' => '<ul><li>The reform is broad, practical, and operationally significant.</li><li>Individuals, employers, SMEs, and larger businesses all have different exposure points.</li><li>VAT, e-invoicing, and payroll readiness are among the most urgent implementation areas.</li><li>Records, classification, and system logic are recurring themes across the entire course.</li><li>Verification remains essential wherever technical detail may evolve.</li></ul>',
                        'order'   => 11,
                    ],
                    [
                        'type'    => 'quiz_question',
                        'title'   => 'Final Assessment Questions',
                        'content' => '<ol><li>Why is operational readiness just as important as legal understanding in tax reform implementation?</li><li>Which three areas of business operations are most likely to be affected early by the new framework?</li><li>Why should qualifying reliefs always be supported by proper records?</li><li>What is the educational value of electronic lecture notes in an online tax course?</li><li>If you were advising management, what would be your first three recommended implementation actions?</li></ol>',
                        'order'   => 12,
                    ],
                    [
                        'type'    => 'video_idea',
                        'title'   => 'Suggested Final Video Idea',
                        'content' => '<p>A concluding course summary video combining narration, key icons, and a simple readiness checklist. The video should end with a call to action: understand the law, review your processes, update your systems, and verify before go-live.</p>',
                        'order'   => 13,
                    ],
                ],
            ],
        ];
    }
}
