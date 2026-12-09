@extends('web')

@section('title', 'Submission Guidelines | ORCA - Organisation for Research on China and Asia')
@section('keywords', 'ORCA, Submission Guidelines, Opinion Pieces, Issue Briefs, Visualisations, ORCA Asia')
@section('description', 'Learn about ORCA\'s submission guidelines for opinion pieces, issue briefs, and visualisations. Ensure your work meets our standards for consideration.')
@section('og_image', asset('images/AdobeStock_165506040.jpg'))
@section('content')

<style>
    .shock-header .navbar .navbar-nav .nav-link {
        color: black !important;
    }


    /* =========================================
   ORCA SUBMISSION GUIDELINES
========================================= */

    .orca-guidelines {
        max-width: 1050px;
        margin: 45px auto;
        padding: 0 18px;
        color: #263449;
        font-family: inherit;
    }

    /* Main heading */

    .guidelines-heading {
        margin-bottom: 35px;
    }

    .section-label {
        display: inline-block;
        color: #bd3434;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .guidelines-heading h2 {
        font-size: 32px;
        font-weight: 750;
        color: #172b45;
        margin: 0 0 12px;
        line-height: 1.25;
    }

    .guidelines-heading p {
        max-width: 750px;
        color: #687587;
        font-size: 15px;
        line-height: 1.8;
        margin: 0;
    }

    /* Accordion list */

    .guideline-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* Main card */

    .guideline-card {
        background: #fff;
        border: 1px solid #e5e9ef;
        border-left: 4px solid #bd3434;
        border-radius: 8px;
        overflow: hidden;
        transition: box-shadow 0.25s ease,
            border-color 0.25s ease;
    }

    .guideline-card:hover {
        box-shadow: 0 6px 22px rgba(23, 43, 69, 0.07);
    }

    .guideline-card.active {
        border-color: #d9e0e9;
        border-left-color: #bd3434;
        box-shadow: 0 8px 28px rgba(23, 43, 69, 0.07);
    }

    /* Accordion heading */

    .guideline-top {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 18px;
        border: none;
        background: #fff;
        padding: 12px 20px;
        text-align: left;
        cursor: pointer;
        font: inherit;
        transition: background 0.25s ease;
    }

    .guideline-top:hover {
        background: #fafbfc;
    }

    .guideline-card.active .guideline-top {
        background: #fff;
        border-bottom: 1px solid #edf0f3;
    }

    .guideline-number {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f9eeee;
        color: #bd3434;
        border-radius: 7px;
        font-size: 16px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .guideline-type {
        display: block;
        color: #bd3434;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.4px;
        margin-bottom: 4px;
    }

    .guideline-top h3 {
        flex: 1;
        font-size: 20px;
        font-weight: 700;
        color: #172b45;
        margin: 0;
        line-height: 1.4;
    }

    .accordion-icon {
        margin-left: auto;
        color: #bd3434;
        font-size: 15px;
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }

    .guideline-card.active .accordion-icon {
        transform: rotate(180deg);
    }

    /* Accordion content */

    .guideline-content {
        display: none;
        padding: 25px 35px 15px;
    }

    .guideline-card.active .guideline-content {
        display: block;
    }

    /* Paragraphs */

    .guideline-content {
        color: #526174;
        font-size: 14px;
        line-height: 1.85;
    }

    .guideline-description, p {
        color: #000 !important;
        font-size: 15px !important;
        line-height: 1.85 !important;
        margin: 0 0 18px !important;
    }

    /* Content headings */

    .guideline-content h4 {
        color: #172b45;
        font-size: 18px;
        font-weight: 750;
        margin: 0px 0 13px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e9edf2;
        position: relative;
    }

    .guideline-content h4::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 45px;
        height: 2px;
        background: #bd3434;
    }

    .guideline-content h5 {
        color: #203750;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    /* Lists */

    .guideline-content ul,
    .guideline-content ol {
        padding-left: 22px;
        margin: 12px 0 22px;
    }

    .guideline-content li {
        color: #000;
        font-size: 15px;
        line-height: 1.85;
        padding-left: 5px;
        margin-bottom: 8px;
    }

    .guideline-content li::marker {
        color: #bd3434;
    }

    .guideline-content li strong {
        color: #000;
        font-weight: 700;
    }

    /* Links */

    .guideline-content a {
        color: #bd3434;
        font-weight: 600;
        text-decoration: none;
        border-bottom: 1px solid rgba(189, 52, 52, 0.25);
    }

    .guideline-content a:hover {
        color: #172b45;
        border-bottom-color: #172b45;
    }

    .guideline-table-wrap {
        overflow-x: none;
        margin: 20px 0 28px;
    }

    .guideline-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 8px 8px; /* Column gap | Row gap */
        margin: -8px;
    }

    .guideline-table th,
    .guideline-table td {
        padding: 15px 16px;
        background: #f7f9fc;
        border: 1px solid #e8ecf1;
        border-radius: 5px;
        text-align: left;
        font-size: 15px;
        line-height: 1.85;
        vertical-align: top;
    }

    .guideline-table thead th {
        background: #172b45;
        color: #fff;
        font-weight: 700;
    }

    .guideline-table tbody th {
        color: #172b45;
        font-weight: 700;
        background: #f9eeee;
        min-width: 110px;
    }

    .guideline-table tbody td {
        color: #526174;
    }

    /* =========================================
   FORMAT OVERVIEW
========================================= */

    .format-overview {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin: 20px 0 28px;
    }

    .format-item {
        padding: 22px;
        background: #f7f9fc;
        border: 1px solid #e7ebf1;
        border-radius: 7px;
        border-top: 3px solid #bd3434;
    }

    .format-item h5 {
        font-size: 17px;
        color: #172b45;
        margin: 0 0 10px;
    }

    .format-item p {
        font-size: 13px;
        line-height: 1.75;
        margin-bottom: 13px;
    }

    .format-item span {
        display: inline-block;
        color: #bd3434;
        background: #f9eeee;
        padding: 6px 11px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
    }

    /* =========================================
   HIGHLIGHT / IMPORTANT INFORMATION
========================================= */

    .guideline-highlight {
        background: #f7f9fc;
        border-left: 3px solid #bd3434;
        padding: 17px 20px;
        margin: 22px 0;
        border-radius: 0 6px 6px 0;
    }

    .guideline-highlight strong {
        display: block;
        color: #172b45;
        font-size: 14px;
    }

    .guideline-highlight span {
        display: block;
        color: #59687a;
        font-size: 13px;
        line-height: 0.8;
    }

    .guideline-highlight p {
        font-size: 13px;
        margin-bottom: 12px;
    }

    .guideline-highlight p:last-child {
        margin-bottom: 0;
    }

    /* =========================================
   ISSUE BRIEF STRUCTURE
========================================= */

    .structure-list {
        display: flex;
        flex-direction: column;
        gap: 0;
        margin: 20px 0 28px;
        border: 1px solid #e8ecf1;
        border-radius: 7px;
        overflow: hidden;
    }

    .structure-item {
        display: flex;
        align-items: flex-start;
        gap: 18px;
        padding: 19px 21px;
        background: #fff;
        border-bottom: 1px solid #e8ecf1;
    }

    .structure-item:last-child {
        border-bottom: none;
    }

    .structure-number {
        width: 35px;
        height: 35px;
        min-width: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f9eeee;
        color: #bd3434;
        font-size: 12px;
        font-weight: 800;
        border-radius: 5px;
    }

    .structure-item h5 {
        font-size: 14px;
        margin: 2px 0 6px;
    }

    .structure-item h5 span {
        color: #bd3434;
        font-size: 12px;
        font-weight: 600;
    }

    .structure-item p {
        font-size: 13px;
        line-height: 1.75;
        margin: 0;
    }

    /* =========================================
   SUBMISSION CTA
========================================= */

    .submission-cta {
        margin-top: 35px;
        padding: 28px;
        background: #172b45;
        border-radius: 8px;
        text-align: center;
    }

    .submission-cta h4 {
        color: #fff;
        font-size: 20px;
        margin: 0 0 12px;
        padding: 0;
        border: none;
    }

    .submission-cta h4::after {
        display: none;
    }

    .submission-cta p {
        color: #d3dce7;
        max-width: 570px;
        margin: 0 auto 20px;
        font-size: 13px;
        line-height: 1.8;
    }

    .submission-cta .submit-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 12px 23px;
        background: #bd3434;
        color: #fff;
        border: 1px solid #bd3434;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .submission-cta .submit-button:hover {
        background: #fff;
        color: #172b45;
        border-color: #fff;
    }

    /* =========================================
   RESPONSIVE DESIGN
========================================= */

    @media (max-width: 768px) {
        .orca-guidelines {
            margin: 35px auto;
            padding: 0 15px;
        }

        .guidelines-heading h2 {
            font-size: 27px;
        }

        .guideline-top {
            padding: 20px;
            gap: 14px;
        }

        .guideline-top h3 {
            font-size: 18px;
        }

        .guideline-content {
            padding: 25px 23px 28px;
        }

        .format-overview {
            gap: 12px;
        }

        .format-item {
            padding: 17px;
        }
    }

    @media (max-width: 600px) {
        .banner {
            padding: 30px 0 0;
        }
        .orca-guidelines {
            margin: 25px auto;
            padding: 0 12px;
        }

        .guidelines-heading {
            margin-bottom: 25px;
        }

        .guidelines-heading h2 {
            font-size: 24px;
        }

        .guidelines-heading p {
            font-size: 14px;
        }

        .guideline-list {
            gap: 12px;
        }

        .guideline-card {
            border-radius: 7px;
        }

        .guideline-top {
            padding: 17px 15px;
            gap: 12px;
        }

        .guideline-number {
            width: 39px;
            height: 39px;
            min-width: 39px;
            font-size: 14px;
        }

        .guideline-top h3 {
            font-size: 16px;
        }

        .accordion-icon {
            font-size: 13px;
        }

        .guideline-content {
            padding: 21px 17px 24px;
        }

        .guideline-content h4 {
            font-size: 16px;
            margin-top: 25px;
        }

        .guideline-content p,
        .guideline-content li {
            font-size: 13px;
        }

        .guideline-description, p {
            font-size: 14px !important;
        }

        .format-overview {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .format-item {
            padding: 18px;
        }

        .structure-item {
            gap: 12px;
            padding: 16px 13px;
        }

        .structure-number {
            width: 30px;
            height: 30px;
            min-width: 30px;
            font-size: 11px;
        }

        .structure-item h5 {
            font-size: 13px;
        }

        .structure-item h5 span {
            display: block;
            margin-top: 3px;
        }

        .structure-item p {
            font-size: 12px;
        }

        .guideline-highlight {
            padding: 15px;
        }

        .submission-cta {
            padding: 23px 17px;
        }

        .submission-cta h4 {
            font-size: 18px;
        }

        .submission-cta .submit-button {
            width: 100%;
            box-sizing: border-box;
        }
    }
    
/* =========================================
   CONSISTENT TYPOGRAPHY
========================================= */

/* Main page heading */
.orca-guidelines .guidelines-heading h2 {
    font-size: 32px;
    line-height: 1.3;
}

/* Small introductory label */
.orca-guidelines .section-label {
    font-size: 11px;
}

/* Accordion headings */
.orca-guidelines .guideline-top h3 {
    font-size: 20px;
    line-height: 1.4;
}

/* Content section headings */
.orca-guidelines .guideline-content h4 {
    font-size: 19px;
    line-height: 1.4;
}

/* Subheadings */
.orca-guidelines .guideline-content h5,
.orca-guidelines .format-item h5,
.orca-guidelines .structure-item h5 {
    font-size: 17px;
    line-height: 1.4;
}

/* ALL paragraphs */
.orca-guidelines p,
.orca-guidelines .guideline-description,
.orca-guidelines .format-item p,
.orca-guidelines .structure-item p,
.orca-guidelines .guideline-highlight p,
.orca-guidelines .submission-cta p {
    font-size: 15px !important;
    line-height: 1.8 !important;
}

/* Lists */
.orca-guidelines .guideline-content li {
    font-size: 15px;
    line-height: 1.8;
}

/* Tables */
.orca-guidelines .guideline-table th,
.orca-guidelines .guideline-table td {
    font-size: 15px;
    line-height: 1.8;
}

/* Highlight information */
.orca-guidelines .guideline-highlight strong,
.orca-guidelines .guideline-highlight span {
    font-size: 15px;
    line-height: 1.7;
}

/* Format labels */
.orca-guidelines .format-item span {
    font-size: 12px;
}

/* CTA heading */
.orca-guidelines .submission-cta h4 {
    font-size: 20px;
}

/* =========================================
   TABLET
========================================= */
@media (max-width: 768px) {
    .orca-guidelines .guidelines-heading h2 {
        font-size: 27px;
    }

    .orca-guidelines .guideline-top h3 {
        font-size: 18px;
    }

    .orca-guidelines .guideline-content h4 {
        font-size: 18px;
    }

    .orca-guidelines .guideline-content h5 {
        font-size: 16px;
    }
}

/* =========================================
   MOBILE
========================================= */
@media (max-width: 600px) {
    .orca-guidelines .guidelines-heading h2 {
        font-size: 24px;
    }

    .orca-guidelines .guideline-top h3 {
        font-size: 17px;
    }

    .orca-guidelines .guideline-content h4 {
        font-size: 17px;
    }

    .orca-guidelines .guideline-content h5,
    .orca-guidelines .format-item h5,
    .orca-guidelines .structure-item h5 {
        font-size: 16px;
    }

    /* Maintain 15px paragraphs on mobile */
    .orca-guidelines p,
    .orca-guidelines .guideline-description,
    .orca-guidelines .guideline-content li,
    .orca-guidelines .guideline-table th,
    .orca-guidelines .guideline-table td,
    .orca-guidelines .structure-item p,
    .orca-guidelines .format-item p {
        font-size: 15px !important;
    }

    .orca-guidelines .submission-cta h4 {
        font-size: 18px;
    }
}

</style>

<!-- Banner -->
<section class="shock-section pt-6 bg-color gray-10 pb-4">
    <div class="container">
        <div class="banner">
            <div class="align-v-center">
                <div class="basic-intro text-center">

                    <!-- H1 optimized -->
                    <h1 class="title black">
                        <span class="text-1 d-block text-style-3">Submission Guidelines</span>
                    </h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Guidelines Section -->


<section class="orca-guidelines">

    <div class="guideline-list">

        <!-- 01. Write for Us -->
        <article class="guideline-card active">

            <div class="guideline-top">
                <span class="guideline-number">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <h3>Write for us</h3>
            </div>

            <div class="guideline-content">

                <p class="guideline-description">
                    ORCA publishes rigorous, evidence-based analysis of China's domestic politics, its foreign policy
                    and the wider Indo-Pacific and Asian region. We welcome scholars, practitioners and emerging voices.
                    Everything we publish is original, non-partisan and fact-checked, and is written to be read by
                    specialists and general readers alike.</p>
                <p class="guideline-description">
                    For commissioned articles, ORCA offers a modest honorarium as per discussion with the author. ORCA
                    does not pay for non-commissioned work.
                </p>
                <p class="guideline-description">All submissions are reviewed and copy-edited by ORCA’s in-house
                    editorial team. For select topics, external subject-matter experts may be consulted as part of
                    the review process. All editorial feedback and reviewer comments are shared with authors
                    anonymously.
                </p>

                <p>We accept two formats: <strong>Issue Briefs</strong> and <strong>Opinion Pieces</strong>.</p>

                <h4>What we are looking for</h4>

                <p>
                    Publishing informed analysis of China's domestic politics and how it shapes foreign
                    policy-making is
                    our main objective. However, you are welcome to write on any region or topic, as long as you
                    connect
                    it to China, whether through culture, society, military, security or foreign policy. We also
                    welcome
                    unconventional security topics connected to China and timely assessments of fast-moving issues.
                </p>

                <h4>Format at a glance</h4>

                <div class="guideline-table-wrap">
                    <table class="guideline-table">
                        <thead>
                            <tr>
                                <th style="background: none;border: none;"></th>
                                <th>Issue Brief</th>
                                <th>Opinion Piece</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Purpose</th>
                                <td>A balanced analysis of one defined issue</td>
                                <td>A sharp, argued viewpoint that is not derivative</td>
                            </tr>
                            <tr>
                                <th>Length</th>
                                <td>3,500–4,000 words</td>
                                <td>1,400–1,800 words</td>
                            </tr>
                            <tr>
                                <th>Sources</th>
                                <td>Reliable hyperlinks (in every way!)</td>
                                <td>Reliable hyperlinks (in every way!)</td>
                            </tr>
                            <tr>
                                <th>Front matter</th>
                                <td>Title, at least five keywords, abstract of 250 words, bio</td>
                                <td>Title and subtitle, abstract of 100 words, bio</td>
                            </tr>
                            <tr>
                                <th>Route</th>
                                <td>Always pitch first (300 words)</td>
                                <td>Always pitch first (300 words)</td>
                            </tr>
                            <tr>
                                <th>Topics</th>
                                <td>Any region or theme, connected to China</td>
                                <td>Any region or theme, connected to China</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4>House style applicable across formats</h4>

                <ul>
                    <li>Write numbers up to nine in words, and 10 and above in numerals.</li>
                    <li>Write "per cent", not "%".</li>
                    <li>Write dates as day, month, year (21 March 2011).</li>
                    <li>Write currency as INR 5,000 crores and USD 3.6 million.</li>
                    <li>Spell out acronyms on first use, with the acronym in brackets, then use the acronym alone.
                    </li>
                    <li>Italicise titles of books, journals and newspapers, and foreign terms.</li>
                    <li>Use lowercase for "government" or "army" on their own, and capitals with a country name (the
                        Indian Government, the Chinese Army). Titles such as prime minister take capitals only when
                        followed by a name.</li>
                    <li><strong>Your work must be original, non-partisan, unpublished and not under consideration
                            elsewhere</strong>. All submissions are checked for plagiarism. If you use AI, it should
                        be as an assistant, not an author: it may support your research and editing, but the
                        thinking must be yours.</li>
                    <li>British English throughout. Do not mix British and American spellings. (eg. ORCA is
                        Organisation for Research on
                        China and Asia, not
                        Organization)</li>
                    <li>Word (.docx) only. Times New Roman, size 12, justified, 1.5 spacing. We do not
                        accept PDFs.</li>
                    <li>If you have a table or chart, please embed it in the piece and refer to it in your writing
                        (for
                        example, ‘The economy, as seen in Table 1, has remained unstable’). Any data in the table
                        must
                        be cited.</li>
                    <li>If you have an picture you want carried with the piece, please share the same in high
                        resolution
                        along with your article and credit.</li>
                </ul>

            </div>
        </article>


        <!-- 02. Issue Brief -->
        <article class="guideline-card accordion">

            <div class="guideline-top" style="background: #f9eeee !important">
                <span class="guideline-number" style="background: #fff !important">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <h3>Issue Brief</h3>
                <i class="fas fa-chevron-down accordion-icon"></i>
            </div>

            <div class="guideline-content">

                <h4>What it is</h4>

                <p class="guideline-description">
                    A focused, balanced analysis that defines a specific issue, puts forward a clear and
                    convincing argument, and shows where the theme is likely to go next. It should be accessible to a
                    general reader without losing rigour for the expert. Policy recommendations should make the backbone
                    of the piece.
                </p>

                <div class="guideline-highlight">
                    <strong>Length: 3,500–4,000 words</strong>
                    <span>with hyperlinked text.</span>
                </div>

                <h4>Include at the start:</h4>

                <ul>
                    <li>A title that names the issue plainly</li>
                    <li>At least five keywords</li>
                    <li>An abstract of no more than 250 words, which we will place before your introduction</li>
                    <li>A 3–4 sentence author bio</li>
                </ul>

                <h4>Suggested structure (with approximate word counts):</h4>

                <div class="structure-list">

                    <div class="structure-item">
                        <span class="structure-number">1.</span>
                        <div>
                            <h5>Introduction (300–400 words)</h5>
                            <p>Define the issue, say why it matters now, and state your central argument in a sentence
                                or two.</p>
                        </div>
                    </div>

                    <div class="structure-item">
                        <span class="structure-number">2.</span>
                        <div>
                            <h5>Background (400–600 words)</h5>
                            <p>Give only the context a reader needs to follow the argument.</p>
                        </div>
                    </div>

                    <div class="structure-item">
                        <span class="structure-number">3.</span>
                        <div>
                            <h5>Analysis (1,500–2,200 words)</h5>
                            <p>Develop your argument in two to four clearly headed sections. Each should make one point,
                                support it with evidence and address the strongest counter-argument.</p>
                        </div>
                    </div>

                    <div class="structure-item">
                        <span class="structure-number">4.</span>
                        <div>
                            <h5>Outlook (400–600 words)</h5>
                            <p>Explain how the issue is likely to develop in the near future and what to watch for.</p>
                        </div>
                    </div>

                    <div class="structure-item">
                        <span class="structure-number">5.</span>
                        <div>
                            <h5>Recommendations (grounded on arguments made in the piece, up to 400 words)</h5>
                            <p>They must follow directly from your analysis.</p>
                        </div>
                    </div>

                </div>

                <h4>What we look for:</h4>

                <ul>
                    <li>One clearly defined issue, not a survey of a whole field</li>
                    <li>An argument the evidence supports, with a view on what happens next</li>
                    <li>Balanced treatment: opposing readings are acknowledged and answered</li>
                    <li>Short, crisp sentences and minimal jargon; explain any technical term on first use</li>
                </ul>

                <h4>What we will send back:</h4>

                <p>
                    Briefs that survey a topic without arguing anything, rely on a single source for key claims, or read
                    as advocacy.
                </p>

            </div>
        </article>


        <!-- 03. Opinion Piece -->
        <article class="guideline-card accordion">

            <div class="guideline-top" style="background: #f9eeee !important;">
                <span class="guideline-number" style="background: #fff !important;">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <h3>Opinion Piece</h3>
                <i class="fas fa-chevron-down accordion-icon"></i>
            </div>

            <div class="guideline-content">

                <h4>What it is</h4>

                <p class="guideline-description">
                    A concise article that presents a personal viewpoint supported by factual evidence. We
                    want well-analysed pieces that make educated judgements rooted in scholarship, and that read between
                    the lines.
                </p>

                <div class="guideline-highlight">
                    <strong>Length: 1,400–1,800 words.</strong>
                </div>

                <h4>Include:</h4>

                <ul>
                    <li>A title and a subtitle (for example, China's Nuclear Build-up: Implications for India)</li>
                    <li>An abstract of no more than 100 words</li>
                    <li>A 3–4 sentence author bio and a formal photograph</li>
                    <li>Lead with the development or puzzle that prompts the piece and state your argument. Set out the
                        facts that support your view, hyperlinked to reliable sources. Say what the signals, omissions,
                        wording or timing reveal to ensure the piece differs from a news summary. Where relevant, feel
                        free to explain what follows for India, the region or the wider world, and what you expect next.
                        Always end on your judgement, not a summary.</li>
                </ul>

                <h4>What we look for:</h4>

                <ul>
                    <li>A clear, arguable position held in a non-partisan way</li>
                    <li>Judgements that are labelled as judgements and grounded in evidence</li>
                    <li>Close reading of Chinese-language sources</li>
                    <li>Pieces on China's domestic politics, with rigorous fact-checking, or on topics in mainstream
                        news that need immediate attention</li>
                </ul>

                <h4>Pitching:</h4>

                <p>
                    Send a 300-word pitch covering your argument, the evidence behind it and why it matters now. If
                    approved, you will discuss a timeline to submit the full piece.
                </p>

            </div>
        </article>


        <!-- 04. Sourcing and Standards -->
        <article class="guideline-card accordion">

            <div class="guideline-top">
                <span class="guideline-number">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <h3>Sourcing and standards</h3>
                <i class="fas fa-chevron-down accordion-icon"></i>
            </div>

            <div class="guideline-content">

                <p class="guideline-description">
                    Every fact, quotation and figure must be hyperlinked to a reliable source. We do not use endnotes.
                </p>

                <h4>How to link:</h4>

                <ul>
                    <li>Link from the relevant words in the sentence. Do not paste bare URLs.</li>
                    <li>Link to the specific page or document, not a homepage.</li>
                    <li>Link to the original source where one exists, not to a report about it.</li>
                    <li>Check that every link works before you submit.</li>
                </ul>

                <h4>Reliable sources we accept:</h4>

                <ul>
                    <li>Official documents and statements: government, ministry, party and parliamentary websites,
                        including Chinese official sources</li>
                    <li>International organisations and official statistics</li>
                    <li>Peer-reviewed journals and established research institutions</li>
                    <li>Reputable news organisations, for reporting of events</li>
                </ul>

                <h4>Sources we do not accept:</h4>

                <ul>
                    <li>Wikipedia, anonymous blogs, social media posts (except an official account making an official
                        statement), content aggregators and unsourced claims.</li>
                </ul>

                <h4>Chinese-language sources:</h4>

                <p>
                    Link the original and say in the text what it states. Do not rely on a translation of unknown
                    origin.
                </p>

                <div class="guideline-highlight">
                    <strong>
                        You are responsible for the accuracy of every link and claim. We fact-check all submissions.
                    </strong>
                </div>

            </div>
        </article>


        <!-- 05. How to Submit -->
        <article class="guideline-card active">

            <div class="guideline-top">
                <span class="guideline-number">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <h3>How to submit</h3>
            </div>

            <div class="guideline-content">

                <p class="guideline-description">
                    Send to:
                    <a href="mailto:writetous.orca@gmail.com">
                        writetous.orca@gmail.com
                    </a>
                </p>

                <h4>Subject line, using one of:</h4>

                <div class="guideline-highlight">
                    <strong>Issue Brief:</strong>
                    <span style="margin-bottom:15px">Issue Brief: [Title] – [Your Name]</span>

                    <strong>Opinion Piece Pitch:</strong>
                    <span>Opinion Piece Pitch: [Working Title] – [Your Name]</span>
                </div>

                <h4>In the body of the email:</h4>

                <ol>
                    <li>Your format and title (with subtitle for Opinion Pieces)</li>
                    <li>A two-line summary and why the topic matters now</li>
                    <li>Your name, affiliation and a 3–4 sentence bio</li>
                    <li>A line confirming the work is original, is not under consideration elsewhere and follows these
                        guidelines</li>
                </ol>

                <p>
                    For a pitch, paste the 300 words into the body of the email.
                </p>

                <h4>Attach:</h4>

                <p>
                    Your piece as a Word file named Surname_ShortTitle.docx, plus a formal photograph.
                </p>

                <h4>Submission process</h4>

                <p>
                    Due to the high volume of submissions, we are unable to respond to every email. We will contact you
                    only if we are proceeding with your piece. If you do not hear from us within three working days of
                    submitting, you are free to offer your article to other publications. Submissions that do not adhere
                    to these guidelines will not be considered.
                </p>

                <div class="guideline-highlight">
                    <strong>
                        Please note we do not allow other publications to carry articles without permission and
                        acknowledgement.
                    </strong>
                </div>

            </div>
        </article>

    </div>
</section>

<script>
    document.querySelectorAll('.guideline-top').forEach(button => {
        button.addEventListener('click', function () {

            const currentCard = this.closest('.guideline-card.accordion');
            const isAlreadyOpen = currentCard.classList.contains('active');

            // Close all accordion sections
            document.querySelectorAll('.guideline-card.accordion').forEach(card => {
                card.classList.remove('active');
            });

            // Open clicked section if it was previously closed
            if (!isAlreadyOpen) {
                currentCard.classList.add('active');
            }
        });
    });
</script>

@endsection