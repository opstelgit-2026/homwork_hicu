<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background-color: #f5f5f5;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Highlight Toolbar ── */
        #hlt-bar {
            display: none;
            position: fixed;
            z-index: 99999;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .18), 0 1px 4px rgba(0, 0, 0, .10);
            padding: 5px 0;
            gap: 0;
            flex-direction: column;
            align-items: stretch;
            pointer-events: auto;
            min-width: 140px;
            border: 1px solid #e5e7eb;
        }

        #hlt-bar button {
            display: flex;
            align-items: center;
            gap: 9px;
            height: 36px;
            padding: 0 16px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            background: transparent;
            color: #1f2937;
            text-align: left;
            width: 100%;
            transition: background .1s;
            letter-spacing: 0.1px;
        }

        #hlt-bar button:hover {
            background: #f3f4f6;
        }

        #hlt-bar button svg {
            flex-shrink: 0;
            color: #6b7280;
        }

        #hlt-bar button[data-color="#FFE600"] svg {
            color: #d97706;
        }

        #hlt-bar .hlt-clear svg {
            color: #6b7280;
        }

        #hlt-bar .hlt-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 4px 0;
        }

        /* Top Bar */
        .top-bar {
            background-color: #f4c2c2;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            height: 50px;
        }

        .top-bar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .timer,
        .audio-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .finish-btn {
            background-color: transparent;
            border: 2px solid #333;
            padding: 6px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .finish-btn:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Part Header Banner */
        .part-banner {
            position: fixed;
            top: 50px;
            left: 0;
            right: 0;
            background-color: #f8f8f8;
            border-bottom: 2px solid #ccc;
            padding: 10px 20px;
            z-index: 99;
            display: flex;
            align-items: center;
            gap: 15px;
            height: 55px;
        }

        .part-banner h2 {
            font-size: 18px;
            font-weight: 700;
        }

        .part-banner p {
            font-size: 14px;
            color: #555;
        }

        /* Main Container */
        .main-container {
            display: flex;
            height: calc(100vh - 50px - 55px);
            margin-top: 105px;
            margin-bottom: 55px;
            overflow: hidden;
        }

        /* Left Column - Passage */
        .passage-column {
            flex: 1;
            background-color: white;
            border-right: 2px solid #ddd;
            overflow-y: auto;
            padding: 25px;
        }

        .passage-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .passage-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 18px;
            text-align: center;
            justify-content: center;
        }

        .passage-text {
            font-size: 14.5px;
            line-height: 1.75;
            color: #222;
        }

        .passage-text p {
            margin-bottom: 16px;
        }

        /* Right Column - Questions */
        .questions-column {
            flex: 1;
            background-color: white;
            overflow-y: auto;
            padding: 25px;
        }

        .questions-wrapper {
            max-width: 580px;
            margin: 0 auto;
        }

        /* Questions Section */
        .questions-section {
            margin-bottom: 35px;
        }

        .questions-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .instructions {
            /* font-style: italic;
            color: #444; */
            margin-bottom: 6px;
            font-size: 18px;
        }

        .word-limit {
            margin-bottom: 20px;
            font-size: 14px;
        }

        .word-limit strong {
            font-weight: 700;
        }

        /* Multiple Choice Questions */
        .mc-question {
            margin-bottom: 28px;
        }

        .mc-question .q-text {
            font-size: 15px;
            font-weight: 6Li00;
            margin-bottom: 12px;
        }

        .mc-options label {
            display: flex;
            padding: 7px 0;
            font-size: 14.5px;
            cursor: pointer;
            align-items: flex-start;
            gap: 10px;
        }

        .mc-options label input[type="radio"] {
            margin-top: 3px;
            accent-color: #333;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        /* Answer Input box */
        .answer-box {
            display: inline-block;
            border: none;
            border-bottom: 2px dotted #999;
            padding: 3px 8px;
            font-size: 12.5px;
            min-width: 160px;
            outline: none;
            background: transparent;
        }

        .answer-box:focus {
            border-bottom-color: #333;
        }

        /* Form fields */
        .form-field {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            gap: 8px;
        }

        .form-field label {
            font-size: 14.5px;
        }

        /* True/False/Not Given */
        .tf-question {
            margin-bottom: 20px;
        }

        .tf-question .q-text {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .tf-options {
            display: flex;
            gap: 15px;
        }

        .tf-options label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            cursor: pointer;
            padding: 5px 12px;
            border: 1.5px solid #ccc;
            border-radius: 5px;
        }

        .tf-options label:hover {
            background: #f0f0f0;
        }

        .tf-options input[type="radio"] {
            accent-color: #333;
        }

        /* Part Content */
        .part-content {
            display: none;
        }

        .part-content.active {
            display: block;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            border-top: 2px solid #ddd;
            padding: 8px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
            height: 55px;
        }

        .part-pagination {
            display: flex;
            gap: 200px;
            font-size: 15px;
            font-weight: 600;
            overflow-x: auto;
            align-items: center;
        }

        .part-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            white-space: nowrap;
            color: #555;
        }

        .part-item.active {
            color: #00aa00;
        }

        .part-item span:first-child {
            font-size: 13px;
            font-weight: 700;
        }

        .question-numbers {
            display: flex;
            gap: 4px;
        }

        .question-num {
            width: 26px;
            height: 26px;
            border: 1.5px solid #999;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            background: white;
            transition: all 0.15s;
        }

        .question-num:hover {
            background: #f0f0f0;
        }

        .question-num.active {
            background: #333;
            color: white;
            border-color: #333;
        }

        .question-num.answered {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }

        .page-indicator {
            font-size: 12px;
            color: #666;
        }

        .nav-arrows {
            display: flex;
            gap: 8px;
        }

        .nav-arrow {
            width: 38px;
            height: 38px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: bold;
        }

        .nav-arrow:hover {
            background-color: #555;
        }

        .nav-arrow:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        /* Scrollbar */
        .passage-column::-webkit-scrollbar,
        .questions-column::-webkit-scrollbar,
        .part-pagination::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        .passage-column::-webkit-scrollbar-track,
        .questions-column::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .passage-column::-webkit-scrollbar-thumb,
        .questions-column::-webkit-scrollbar-thumb {
            background: #f4c2c2;
            border-radius: 4px;
        }

        .passage-column::-webkit-scrollbar-thumb:hover,
        .questions-column::-webkit-scrollbar-thumb:hover {
            background: #e0a8a8;
        }

        /* Highlight */
        .highlight-question {
            background-color: #fff3cd;
            transition: background-color 0.3s;
        }

        /* ================= Modal ================= */
        #start-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #start-modal .modal-content {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 400px;
            width: 90%;
        }

        #start-modal input {
            padding: 8px 12px;
            font-size: 16px;
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        #start-modal button {
            padding: 10px 25px;
            font-size: 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        #start-modal button:hover {
            background: #1d4ed8;
        }

        .questions-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .instructions {
            /* font-style: italic;
            color: #555; */
            margin-bottom: 12px;
            font-size: 16px;
            /* font-weight: 700; */
        }

        .statement {
            font-style: italic;
            margin: 0.3rem 0;
            font-size: 1rem;
        }

        .statement .highlight {
            font-style: italic;
            font-weight: bold;
            margin-right: 5rem;
            /* adds space between word and text */
        }

        /* Center Option Box */
        .option-wrapper {
            text-align: center;
            margin-bottom: 35px;
        }

        .option-box {
            display: inline-block;
            text-align: left;
            font-size: 16px;
            line-height: 1.8;
        }



        .text {
            font-family: Arial, sans-serif;
            font-size: 16px;
            line-height: 2.5;
            text-align: justify;
        }

        /* Select Style */
        .select {

            padding: 6px 10px;
            /* slightly bigger for comfort */
            font-size: 16px;
            border: 1px solid #ccc;
            /* subtle border */
            border-radius: 6px;
            /* rounded corners */
            background-color: #fff;
            /* white background */
            transition: all 0.3s ease;
            /* smooth hover/focus transitions */
            outline: none;
            /* remove default focus outline */
            cursor: pointer;
        }

        .inline-select {
            display: inline-block;
            width: 60px;
            padding: 4px;
            font-size: 14px;
            margin-left: 8px;
        }

        .q-line {
            margin-bottom: 12px;
        }
    </style>
</head>

<body>
    <!-- ── Highlight Toolbar ── -->
    <div id="hlt-bar">
        <button data-color="#FFE600">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
            </svg>
            Highlight
        </button>
        <div class="hlt-divider"></div>
        <button class="hlt-clear" data-color="clear">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L3 14.67V21h6.33l10.06-10.06a5.5 5.5 0 0 0 0-7.78z" />
                <line x1="16" y1="8" x2="2" y2="22" />
            </svg>
            Clear
        </button>
    </div>
    <!-- Top Bar -->

    <div class="top-bar">
        <div class="top-bar-left">
            <div class="timer">
                ⏳
                <span id="timer-text">60 : 00 minutes remaining</span>
            </div>

        </div>

        <button class="finish-btn" id="finish-btn">
            Finish Test →
        </button>
    </div>


    <!-- Part Banner -->
    <div class="part-banner">
        <h2 id="banner-part-title">Part 1</h2>
        <p id="banner-part-desc">Questions 1–13</p>
    </div>

    <!-- Exam Form -->
    <form id="exam-form" action="{{ route('ReadingTest.reading_test_store') }}" method="POST">
        @csrf
        {{-- <input type="hidden" class="id" name="student_id" value="{{ $student_id }}"> --}}
        <input type="hidden" class="test_id" name="test_id" value="{{ $reading_module_id }}">
        <input type="hidden" class="day_id" name="day_id" value="{{ $day_assign_module_day_id }}">
        <!-- Main Split Layout -->
        <div class="main-container">

            <!-- LEFT: Passage -->
            <div class="passage-column" id="passage-column">

                <!-- Part 1 Passage -->
                <div class="part-content active" data-part="1">
                    <h2 class="questions-title">PASSAGE 1</h2>

                    <p class="instructions">You should spend about 20 minutes on Questions 1-13, which are based on
                        Reading Passage 1 below.
                    </p>
                    <div class="passage-content">


                        <div class="passage-title">Stonehenge</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            In Paris, urban farmers are trying a soil-free approach to agriculture that uses less space
                            and fewer resources. Could it help cities face the threats to our food supplies?</p> --}}
                        <br>
                        <div class="passage-text">
                            <p>For centuries, historians and archaeologists have puzzled over the many mysteries of
                                Stonehenge, a prehistoric monument that took an estimated 1,500 years to erect. Located
                                on Salisbury Plain in southern England, it is comprised of roughly 100 massive upright
                                stones placed in a circular layout.</p>

                            <p>Archaeologists believe England's most iconic prehistoric ruin was built in several
                                stages, with the earliest constructed 5,000 or more years ago. First, Neolithic* Britons
                                used primitive tools, which may have been fashioned out of deer antlers, to dig a
                                massive circular ditch and bank, or henge. Deep pits dating back to that era and located
                                within the circle may have once held a ring of timber posts, according to some scholars.
                            </p>

                            <p>Several hundred years later, it is thought, Stonehenge's builders hoisted an estimated 80
                                bluestones, 43 of which remain today, into standing positions and placed them in either
                                a horseshoe or circular formation. These stones have been traced all the way to the
                                Preseli Hills in Wales, some 300 kilometres from Stonehenge. How, then, did prehistoric
                                builders without sophisticated tools or engineering haul these boulders, which weigh up
                                to four tons, over such a great distance?</p>

                            <p>According to one long-standing theory among archaeologists, Stonehenge's builders
                                fashioned sledges and rollers out of tree trunks to lug the bluestones from the Preseli
                                Hills. They then transferred the boulders onto rafts and floated them first along the
                                Welsh coast and then up the River Avon toward Salisbury Plain; alternatively, they may
                                have towed each stone with a fleet of vessels. More recent archaeological hypotheses
                                have them transporting the bluestones with supersized wicker baskets on a combination of
                                ball bearings and long grooved planks, hauled by oxen.</p>

                            <p>As early as the 1970s, geologists have been adding their voices to the debate over how
                                Stonehenge came into being. Challenging the classic image of industrious builders
                                pushing, carting, rolling or hauling giant stones from faraway Wales, some scientists
                                have suggested that it was glaciers, not humans, that carried the bluestones to
                                Salisbury Plain. Most archaeologists have remained sceptical about this theory, however,
                                wondering how the forces of nature could possibly have delivered the exact number of
                                stones needed to complete the circle.</p>

                            <p>The third phase of construction took place around 2000 BCE. At this point, sandstone
                                slabs - known as 'sarsens' - were arranged into an outer crescent or ring; some were
                                assembled into the iconic three-pieced structures called trilithons that stand tall in
                                the centre of Stonehenge. Some 50 of these stones are now visible on the site, which may
                                once have contained many more. Radiocarbon dating has revealed that work continued at
                                Stonehenge until roughly 1600 BCE, with the bluestones in particular being repositioned
                                multiple times.</p>

                            <p>But who were the builders of Stonehenge? In the 17th century, archaeologist John Aubrey
                                made the claim that Stonehenge was the work of druids, who had important religious,
                                judicial and political roles in Celtic* society. This theory was widely popularized by
                                the antiquarian William Stukeley, who had unearthed primitive graves at the site. Even
                                today, people who identify as modern druids continue to gather at Stonehenge for the
                                summer solstice. However, in the mid-20th century, radiocarbon dating demonstrated that
                                Stonehenge stood more than 1,000 years before the Celts inhabited the region.</p>

                            <p>Many modern historians and archaeologists now agree that several distinct tribes of
                                people contributed to Stonehenge, each undertaking a different phase of its
                                construction. Bones, tools and other artefacts found on the site seem to support this
                                hypothesis. The first stage was achieved by Neolithic agrarians who were likely to have
                                been indigenous to the British Isles. Later, it is believed, groups with advanced tools
                                and a more communal way of life left their mark on the site.</p>

                            <p>If the facts surrounding the architects and construction of Stonehenge remain shadowy at
                                best, the purpose of the striking monument is even more of a mystery. While there is
                                consensus among the majority of modern scholars that Stonehenge once served the function
                                of burial ground, they have yet to determine what other purposes it had.</p>

                            <p>In the 1960s, the astronomer Gerald Hawkins suggested that the cluster of megalithic
                                stones operated as a form of calendar, with different points corresponding to
                                astrological phenomena such as solstices, equinoxes and eclipses occurring at different
                                times of the year. While his theory has received a considerable amount of attention over
                                the decades, critics maintain that Stonehenge's builders probably lacked the knowledge
                                necessary to predict such events.</p>
                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                * Neolithic: The era, also known as the New Stone Age, which began around 12,000 years
                                ago and ended around 3500 BCE
                            </p>


                            <p style="margin: 2px 0;">
                                * Celtic: The Celts were people who lived in Britain and northwest Europe during the
                                Iron Age from 600 BCE to 43 CE
                            </p>

                            <p style="margin: 2px 0;">
                                * Stand: An area covered with trees that have common features (e.g. size)
                            </p>


                            <br>
                            <br>
                            <br>

                        </div>
                    </div>
                </div>

                <!-- Part 2 Passage -->
                <div class="part-content" data-part="2">
                    <div class="passage-content">
                        <h2 class="questions-title">PASSAGE 2</h2>

                        <p class="instructions">You should spend about 20 minutes on Questions 14-26, which are based on
                            Reading Passage 2 below.
                        </p>
                        <div class="passage-title">Living with artificial intelligence</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Powerful artificial intelligence (AI) needs to be reliably aligned with human values, but
                            does this mean AI will eventually have to police those values?</p>
                        <br>
                        <div class="passage-text">
                            <p>This has been the decade of AI, with one astonishing feat after another. A chessplaying
                                AI that can defeat not only all human chess players, but also all previous
                                human-programmed chess machines, after learning the game in just four hours? That's
                                yesterday's news, what's next? True, these prodigious accomplishments are all in so
                                called narrow AI, where machines perform highly specialised tasks. But many experts
                                believe this restriction is very temporary. By mid-century, we may have artificial
                                general intelligence (AGI) - machines that can achieve human-level performance on the
                                full range of tasks that we ourselves can tackle.</p>

                            <p>If so, there's little reason to think it will stop there. Machines will be free of many
                                of the physical constraints on human intelligence. Our brains run at slow biochemical
                                processing speeds on the power of a light bulb, and their size is restricted by the
                                dimensions of the human birth canal. It is remarkable what they accomplish, given these
                                handicaps. But they may be as far from the physical limits of thought as our eyes are
                                from the incredibly powerful Webb Space Telescope.</p>

                            <p>Once machines are better than us at designing even smarter machines, progress towards
                                these limits could accelerate. What would this mean for us? Could we ensure a safe and
                                worthwhile coexistence with such machines? On the plus side, AI is already useful and
                                profitable for many things, and super AI might be expected to be super useful, and super
                                profitable. But the more powerful AI becomes, the more important it will be to specify
                                its goals with great care. Folklore is full of tales of people who ask for the wrong
                                thing, with disastrous consequences - King Midas, for example, might have wished that
                                everything he touched turned to gold, but didn't really intend this to apply to his
                                breakfast.</p>

                            <p>So we need to create powerful AI machines that are 'human-friendly' - that have goals
                                reliably aligned with our own values. One thing that makes this task difficult is that
                                we are far from reliably human-friendly ourselves. We do many terrible things to each
                                other and to many other creatures with whom we share the planet. If superintelligent
                                machines don't do a lot better than us, we'll be in deep trouble. We'll have powerful
                                new intelligence amplifying the dark sides of our own fallible natures.</p>

                            <p>For safety's sake, then, we want the machines to be ethically as well as cognitively
                                superhuman. We want them to aim for the moral high ground, not for the troughs in which
                                many of us spend some of our time. Luckily they'll be smart enough for the job. If there
                                are routes to the moral high ground, they'll be better than us at finding them, and
                                steering us in the right direction.</p>

                            <p>However, there are two big problems with this utopian vision. One is how we get the
                                machines started on the journey, the other is what it would mean to reach this
                                destination. The 'getting started' problem is that we need to tell the machines what
                                they're looking for with sufficient clarity that we can be confident they will find it -
                                whatever 'it' actually turns out to be. This won't be easy, given that we are tribal
                                creatures and conflicted about the ideals ourselves. We often ignore the suffering of
                                strangers, and even contribute to it, at least indirectly. How then, do we point
                                machines in the direction of something better?</p>

                            <p>As for the 'destination' problem, we might, by putting ourselves in the hands of these
                                moral guides and gatekeepers, be sacrificing our own autonomy - an important part of
                                what makes us human. Machines who are better than us at sticking to the moral high
                                ground may be expected to discourage some of the lapses we presently take for granted.
                                We might lose our freedom to discriminate in favour of our own communities, for example.
                            </p>

                            <p>Loss of freedom to behave badly isn't always a bad thing, of course: denying ourselves
                                the freedom to put children to work in factories, or to smoke in restaurants are signs
                                of progress. But are we ready for ethical silicon police limiting our options? They
                                might be so good at doing it that we won't notice them; but few of us are likely to
                                welcome such a future.</p>

                            <p>These issues might seem far-fetched, but they are to some extent already here. AI already
                                has some input into how resources are used in our National Health Service (NHS) here in
                                the UK, for example. If it was given a greater role, it might do so much more
                                efficiently than humans can manage, and act in the interests of taxpayers and those who
                                use the health system. However, we'd be depriving some humans (e.g. senior doctors) of
                                the control they presently enjoy. Since we'd want to ensure that people are treated
                                equally and that policies are fair, the goals of AI would need to be specified
                                correctly.</p>

                            <p>We have a new powerful technology to deal with - itself, literally, a new way of
                                thinking. For our own safety, we need to point these new thinkers in the right
                                direction, and get them to act well for us. It is not yet clear whether this is
                                possible, but if it is, it will require a cooperative spirit, and a willingness to set
                                aside self-interest.</p>

                            <p>Both general intelligence and moral reasoning are often thought to be uniquely human
                                capacities. But safety seems to require that we think of them as a package: if we are to
                                give general intelligence to machines, we'll need to give them moral authority, too. And
                                where exactly would that leave human beings? All the more reason to think about the
                                destination now, and to be careful about what we wish for.</p>


                            <br>
                            <br>
                        </div>
                    </div>
                </div>

                <!-- Part 3 Passage -->
                <div class="part-content" data-part="3">
                    <div class="passage-content">
                        <div class="passage-title">READING PASSAGE 3</div>
                        <div class="passage-text">
                            <h2 class="questions-title">PASSAGE 3</h2>

                            <p class="instructions">You should spend about 20 minutes on Questions 27-40, which are
                                based on Reading Passage 3 below.
                            </p>
                            <div class="passage-content">


                                <div class="passage-title">An ideal city</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Leonardo da Vinci's ideal city was centuries ahead of its time</p>

                                <div class="passage-text">


                                    <p>The word 'genius' is universally associated with the name of Leonardo da Vinci. A
                                        true Renaissance man, he embodied scientific spirit, artistic talent and
                                        humanist sensibilities. Five hundred years have passed since Leonardo died in
                                        his home at Château du Clos Lucé, outside Tours, France. Yet far from fading
                                        into insignificance, his thinking has carried down the centuries and still
                                        surprises today.</p>

                                    <p>The Renaissance marked the transition from the 15th century to modernity and took
                                        place after the spread of the plague in the 14th century, which caused a global
                                        crisis resulting in some 200 million deaths across Europe and Asia. Today, the
                                        world is on the cusp of a climate crisis, which is predicted to cause widespread
                                        displacement, extinctions and death, if left unaddressed. Then, as now, radical
                                        solutions were called for to revolutionise the way people lived and safeguard
                                        humanity against catastrophe.</p>

                                    <p>Around 1486 - after a pestilence that killed half the population in Milan, Italy
                                        - Leonardo turned his thoughts to urban planning problems. Following a typical
                                        Renaissance trend, he began to work on an 'ideal city' project, which - due to
                                        its excessive costs - would remain unfulfilled. Yet given that unsustainable
                                        urban models are a key cause of global climate change today, it's only natural
                                        to wonder how Leonardo might have changed the shape of modern cities.</p>

                                    <p>Although the Renaissance is renowned as an era of incredible progress in art and
                                        architecture, it is rarely noted that the 15th century also marked the birth of
                                        urbanism as a true academic discipline. The rigour and method behind the
                                        conscious conception of a city had been largely missing in Western thought until
                                        the moment when prominent Renaissance men pushed forward large-scale urban
                                        projects in Italy, such as the reconfiguration of the town of Pienza and the
                                        expansion of the city of Ferrara. These works surely inspired Leonardo's
                                        decision to rethink the design of medieval cities, with their winding and
                                        overcrowded streets and with houses piled against one another.</p>

                                    <p>It is not easy to identify a coordinated vision of Leonardo's ideal city because
                                        of his disordered way of working with notes and sketches. But from the largest
                                        collection of Leonardo's papers ever assembled, a series of innovative thoughts
                                        can be reconstructed regarding the foundation of a new city along the Ticino
                                        River, which runs from Switzerland into Italy and is 248 kilometres long. He
                                        designed the city for the easy transport of goods and clean urban spaces, and he
                                        wanted a comfortable and spacious city, with well-ordered streets and
                                        architecture. He recommended 'high, strong walls', with 'towers and battlements
                                        of all necessary and pleasant beauty'.</p>

                                    <p>His plans for a modern and 'rational' city were consistent with Renaissance
                                        ideals. But, in keeping with his personality, Leonardo included several
                                        innovations in his urban design. Leonardo wanted the city to be built on several
                                        levels, linked with vertical outdoor staircases. This design can be seen in some
                                        of today's high-rise buildings but was unconventional at the time. Indeed, this
                                        idea of taking full advantage of the interior spaces wasn't implemented until
                                        the 1920s and 1930s, with the birth of the Modernist movement.</p>

                                    <p>While in the upper layers of the city, people could walk undisturbed between
                                        elegant palaces and streets, the lower layer was the place for services, trade,
                                        transport and industry. But the true originality of Leonardo's vision was its
                                        fusion of architecture and engineering. Leonardo designed extensive hydraulic
                                        plants to create artificial canals throughout the city. The canals, regulated by
                                        clocks and basins, were supposed to make it easier for boats to navigate inland.
                                        Leonardo also thought that the width of the streets ought to match the average
                                        height of the adjacent houses: a rule still followed in many contemporary cities
                                        across Italy, to allow access to sun and reduce the risk of damage from
                                        earthquakes.</p>

                                    <p>Although some of these features existed in Roman cities, before Leonardo's
                                        drawings there had never been a multi-level, compact modern city which was
                                        thoroughly technically conceived. Indeed, it wasn't until the 19th century that
                                        some of his ideas were applied. For example, the subdivision of the city by
                                        function - with services and infrastructures located in the lower levels and
                                        wide and well-ventilated boulevards and walkways above for residents - is an
                                        idea that can be found in Georges-Eugène Haussmann's renovation of Paris under
                                        Emperor Napoleon III between 1853 and 1870.</p>

                                    <p>Today, Leonardo's ideas are not simply valid, they actually suggest a way forward
                                        for urban planning. Many scholars think that the compact city, built upwards
                                        instead of outwards, integrated with nature (especially water systems), with
                                        efficient transport infrastructure, could help modern cities become more
                                        efficient and sustainable. This is yet another reason why Leonardo was aligned
                                        so closely with modern urban planning and centuries ahead of his time.</p>


                                    <br>
                                    <br>
                                    <br>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div><!-- end passage-column -->

            <!-- RIGHT: Questions -->
            <div class="questions-column" id="questions-column">
                <div class="questions-wrapper">

                    <!-- Part 1 Questions -->
                    <div class="part-content active" data-part="1">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 1–8</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS</strong> from
                                the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>1-8</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Stonehenge</div>


                            <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                <ul style="list-style:none; padding-left:0;">
                                    <li style="margin-bottom:10px;"><strong>Construction</strong></li>
                                    <li style="margin-bottom:10px;"><strong>Stage 1:</strong></li>

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        The ditch and henge were dug, possibly using tools made from
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            1
                                        </span>
                                        <input type="text" id="q1" name="q1" class="answer-box">
                                        .
                                    </li>

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        Timber posts may have been arranged in deep pits inside the circle,
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            2
                                        </span>
                                        <input type="text" id="q2" name="q2" class="answer-box">
                                        .
                                    </li>

                                    <li style="margin-top:15px; margin-bottom:10px;"> <strong>Stage 2:</strong></li>
                                    <li style="margin-top:15px; margin-bottom:10px;">bluestones from the Preseli Hills
                                        were placed in standing position</li>
                                    <li style="margin-top:15px; margin-bottom:10px;">theories about the transportation
                                        of the bluestones:</li>
                                    <li style="margin-top:15px; margin-bottom:10px;padding-left:20px;">archaeological:
                                    </li>

                                    <li style="margin-bottom:12px; padding-left:30px;">
                                        builders used
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            3
                                        </span>
                                        <input type="text" id="q3" name="q3" class="answer-box">
                                        to make sledges and rollers.
                                    </li>

                                    <li style="margin-bottom:12px; padding-left:30px;">

                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            4
                                        </span>
                                        <input type="text" id="q4" name="q4" class="answer-box">
                                        pulled them on giant baskets.
                                    </li>


                                    <li style="margin-top:15px; margin-bottom:10px;padding-left:20px;">geological:
                                    </li>
                                    <li style="margin-bottom:12px; padding-left:30px;">
                                        they were brought from Wales by
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            5
                                        </span>
                                        <input type="text" id="q5" name="q5" class="answer-box">
                                        .
                                    </li>
                                    <li style="margin-top:15px; margin-bottom:10px;"><strong>Stage 3:</strong></li>
                                    <li style="margin-top:15px; margin-bottom:10px;padding-left:20px;">sandstone slabs
                                        were arranged into an outer crescent or ring</li>
                                    <li style="margin-top:15px; margin-bottom:10px;"><strong>Builders</strong></li>
                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        A theory arose in the 17th century that its builders were Celtic
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            6
                                        </span>
                                        <input type="text" id="q6" name="q6" class="answer-box">
                                        .
                                    </li>

                                    <li style="margin-top:15px; margin-bottom:10px;"><strong>Purpose:</strong></li>

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        Many experts agree it has been used as a
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            7
                                        </span>
                                        <input type="text" id="q7" name="q7" class="answer-box">
                                        site.
                                    </li>

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        In the 1960s, it was suggested that it worked as a kind of
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                            8
                                        </span>
                                        <input type="text" id="q8" name="q8" class="answer-box">
                                        .
                                    </li>

                                </ul>

                            </div>

                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 9–13</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 9-13 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information
                                on
                                this</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                <!-- Question 9 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>9.</strong> During the third phase of construction,
                                        sandstone slabs were placed in both the outer areas and the middle of the
                                        Stonehenge site.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q9" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q9" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q9" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q9" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 10 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>10.</strong> There is scientific proof that the
                                        bluestones stood in the same spot until approximately 1600 BCE.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q10" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q10" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q10" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q10" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 11 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>11.</strong> John Aubrey's claim about Stonehenge was
                                        supported by 20th-century findings.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q11" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q11" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q11" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q11" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 12 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>12.</strong> Objects discovered at Stonehenge seem to
                                        indicate that it was constructed by a number of different groups of people.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q12" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q12" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q12" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q12" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 13 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>13.</strong> Criticism of Gerald Hawkins' theory about
                                        Stonehenge has come mainly from other astronomers.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q13" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q13" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q13" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q13" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <br>

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-19</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                <!-- Question 14 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>14.</strong> What point does the writer make about AI in
                                        the first paragraph?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q14" value="A"> A. It is
                                            difficult to predict how quickly AI will progress.</label>
                                        <label><input type="radio" name="q14" value="B"> B. Much can be
                                            learned about the use of AI in chess machines.</label>
                                        <label><input type="radio" name="q14" value="C"> C. The future is
                                            unlikely to see limitations on the capabilities of AI.</label>
                                        <label><input type="radio" name="q14" value="D"> D. Experts
                                            disagree on which specialised tasks AI will be able to perform.</label>
                                                <input type="radio" name="q14" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 15 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>15.</strong> What is the writer doing in the second
                                        paragraph?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q15" value="A"> A. explaining why
                                            machines will be able to outperform humans</label>
                                        <label><input type="radio" name="q15" value="B"> B. describing the
                                            characteristics that humans and machines share</label>
                                        <label><input type="radio" name="q15" value="C"> C. giving
                                            information about the development of machine intelligence</label>
                                        <label><input type="radio" name="q15" value="D"> D. indicating
                                            which aspects of humans are the most advanced</label>
                                                <input type="radio" name="q15" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 16 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>16.</strong> Why does the writer mention the story of
                                        King Midas?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q16" value="A"> A. to compare
                                            different visions of progress</label>
                                        <label><input type="radio" name="q16" value="B"> B. to illustrate
                                            that poorly defined objectives can go wrong</label>
                                        <label><input type="radio" name="q16" value="C"> C. to emphasise
                                            the need for cooperation</label>
                                        <label><input type="radio" name="q16" value="D"> D. to point out
                                            the financial advantages of a course of action</label>
                                                <input type="radio" name="q16" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 17 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>17.</strong> What challenge does the writer refer to in
                                        the fourth paragraph?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q17" value="A"> A. encouraging
                                            humans to behave in a more principled way</label>
                                        <label><input type="radio" name="q17" value="B"> B. deciding which
                                            values we want AI to share with us</label>
                                        <label><input type="radio" name="q17" value="C"> C. creating a
                                            better world for all creatures on the planet</label>
                                        <label><input type="radio" name="q17" value="D"> D. ensuring AI is
                                            more human-friendly than we are ourselves</label>
                                                <input type="radio" name="q17" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 18 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>18.</strong> What does the writer suggest about the
                                        future of AI in the fifth paragraph?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q18" value="A"> A. The safety of
                                            machines will become a key issue.</label>
                                        <label><input type="radio" name="q18" value="B"> B. It is hard to
                                            know what impact machines will have on the world.</label>
                                        <label><input type="radio" name="q18" value="C"> C. Machines will
                                            be superior to humans in certain respects.</label>
                                        <label><input type="radio" name="q18" value="D"> D. Many humans
                                            will oppose machines having a wider role.</label>
                                                <input type="radio" name="q18" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 19 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>19.</strong> Which of the following best summarises the
                                        writer's argument in the sixth paragraph?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q19" value="A"> A. More
                                            intelligent machines will result in greater abuses of power.</label>
                                        <label><input type="radio" name="q19" value="B"> B. Machine
                                            learning will share very few features with human learning.</label>
                                        <label><input type="radio" name="q19" value="C"> C. There are a
                                            limited number of people with the knowledge to program machines.</label>
                                        <label><input type="radio" name="q19" value="D"> D. Human
                                            shortcomings will make creating the machines we need more difficult.</label>
                                                <input type="radio" name="q19" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                            <br>

                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 20–23</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 2?</p>
                            <p class="instructions">In boxes 20-23 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if it is impossible to say
                                what the writer thinks about this</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                <!-- Question 20 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>20.</strong> Machines with the ability to make moral
                                        decisions may prevent us from promoting the interests of our communities.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q20" value="YES"> YES</label>
                                        <label><input type="radio" name="q20" value="NO"> NO</label>
                                        <label><input type="radio" name="q20" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q20" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 21 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>21.</strong> Silicon police would need to exist in large
                                        numbers in order to be effective.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q21" value="YES"> YES</label>
                                        <label><input type="radio" name="q21" value="NO"> NO</label>
                                        <label><input type="radio" name="q21" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q21" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 22 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>22.</strong> Many people are comfortable with the
                                        prospect of their independence being restricted by machines.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q22" value="YES"> YES</label>
                                        <label><input type="radio" name="q22" value="NO"> NO</label>
                                        <label><input type="radio" name="q22" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q22" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 23 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>23.</strong> If we want to ensure that machines act in
                                        our best interests, we all need to work together.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q23" value="YES"> YES</label>
                                        <label><input type="radio" name="q23" value="NO"> NO</label>
                                        <label><input type="radio" name="q23" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q23" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="questions-section">


                            <h2 class="questions-title">Questions 24-26</h2>
                            <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-F</strong> in boxes
                                24-26 on your answer sheet.
                            </p>


                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">



                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">

                                            <li><span style="display:inline-block; width:20px;">A.</span> medical
                                                practitioners</li>

                                            <li><span style="display:inline-block; width:20px;">B.</span> specialised
                                                tasks</li>

                                            <li><span style="display:inline-block; width:20px;">C.</span> available
                                                resources</li>

                                            <li><span style="display:inline-block; width:20px;">D.</span> reduced
                                                illness</li>

                                            <li><span style="display:inline-block; width:20px;">E.</span> professional
                                                authority</li>

                                            <li><span style="display:inline-block; width:20px;">F.</span> technology
                                                experts</li>

                                        </ul>

                                    </div>

                                </div>
                                <br>



                                <div style="margin-top:30px; font-family:Arial; max-width:700px;">

                                    <div style="border:1px solid #ccc;border-radius:12px; padding:20px; ">

                                        <h3 style="margin-bottom:15px; text-align:center;">Using AI in the
                                            UK health system</h3>

                                        <p style="line-height:1.8;">
                                            AI currently has a limited role in the way
                                            <span style="display:inline-flex; align-items:center; gap:6px;">
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
border:1px solid #333; align-items:center; justify-content:center;
font-size:12px; font-weight:bold; margin:0 4px;">
                                                    24
                                                </span>
                                                <select name="q24"
                                                    style="padding:6px 10px; border-radius:6px; border:1px solid #ccc; background:#fff;">
                                                    <option value="">24</option>
                                                    <option value="A">A</option>
                                                    <option value="B">B</option>
                                                    <option value="C">C</option>
                                                    <option value="D">D</option>
                                                    <option value="E">E</option>
                                                    <option value="F">F</option>
                                                </select>
                                            </span>
                                            are allocated in the health service.

                                            The positive aspect of AI having a bigger role is that it would be more
                                            efficient and lead to patient benefits.
                                            However, such a change would result, for example, in certain
                                            <span style="display:inline-flex; align-items:center; gap:6px;">
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
border:1px solid #333; align-items:center; justify-content:center;
font-size:12px; font-weight:bold; margin:0 4px;">
                                                    25
                                                </span>
                                                <select name="q25"
                                                    style="padding:6px 10px; border-radius:6px; border:1px solid #ccc; background:#fff;">
                                                    <option value="">25</option>
                                                    <option value="A">A</option>
                                                    <option value="B">B</option>
                                                    <option value="C">C</option>
                                                    <option value="D">D</option>
                                                    <option value="E">E</option>
                                                    <option value="F">F</option>
                                                </select>
                                            </span>
                                            not having their current level of
                                            <span style="display:inline-flex; align-items:center; gap:6px;">
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
border:1px solid #333; align-items:center; justify-content:center;
font-size:12px; font-weight:bold; margin:0 4px;">
                                                    26
                                                </span>
                                                <select name="q26"
                                                    style="padding:6px 10px; border-radius:6px; border:1px solid #ccc; background:#fff;">
                                                    <option value="">26</option>
                                                    <option value="A">A</option>
                                                    <option value="B">B</option>
                                                    <option value="C">C</option>
                                                    <option value="D">D</option>
                                                    <option value="E">E</option>
                                                    <option value="F">F</option>
                                                </select>
                                            </span>.

                                            It is therefore important that AI goals are appropriate so that
                                            discriminatory practices could be avoided.
                                        </p>

                                    </div>

                                </div>
                            </div>
                            <br>

                        </div>



                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 27–33</h2>
                        <p class="instructions">Do the following statements agree with the information given in Reading
                            Passage 3?</p>
                        <p class="instructions">In boxes 27-33 on your answer sheet, choose</p>
                        <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                            information</p>
                        <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                            information</p>
                        <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information
                            on
                            this</p>

                        <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                            <!-- Question 27 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>27.</strong> People first referred to Leonardo da Vinci as a
                                    genius 500 years ago.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q27" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q27" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q27" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 28 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>28.</strong> The current climate crisis is predicted to cause
                                    more deaths than the plague.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q28" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q28" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q28" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 29 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>29.</strong> Some of the challenges we face today can be
                                    compared to those of earlier times.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q29" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q29" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q29" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 30 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>30.</strong> Leonardo da Vinci's 'ideal city' was constructed
                                    in the 15th century.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q30" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q30" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q30" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 31 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>31.</strong> Poor town planning is a major contributor to
                                    climate change.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q31" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q31" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q31" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q31" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 32 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>32.</strong> In Renaissance times, local people fought
                                    against the changes to Pienza and Ferrara.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q32" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q32" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q32" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q32" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 33 -->
                            <div class="mc-question">
                                <p class="q-text"><strong>33.</strong> Leonardo da Vinci kept a neat, organised record
                                    of his designs.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q33" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q33" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q33" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q33" value="" style="display: none;"
                                            checked>
                            </div>

                        </div>
                    </div>
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 34-40</h2>
                        <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                            </strong>
                            from the passage for each answer</p>
                        <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                            <strong>34-40</strong> on your answer sheet.
                        </p>
                        <br>
                        <br>
                        <h3 style="text-align:center; margin:15px 0; font-family:Arial,sans-serif;">
                            Leonardo da Vinci's ideal city
                        </h3>
                        <div style="margin-top:0px; line-height:1.6; font-family:Arial,sans-serif;">

                            <div class="form-field" id="field-q34" style="margin-bottom:10px;">
                                <label>
                                    A collection of Leonardo da Vinci's paperwork reveals his design of a new city
                                    beside the Ticino River. This was to provide better
                                    <strong>34 <input type="text" id="q34" name="q34"
                                            class="answer-box"></strong>
                                    for trade and a less polluted environment.
                                </label>
                            </div>

                            <div class="form-field" id="field-q35" style="margin-bottom:10px;">
                                <label>
                                    Although Leonardo da Vinci's city shared many of the ideals of his time, some of his
                                    innovations were considered unconventional in their design. They included features
                                    that can be seen in some tower blocks today, such as
                                    <strong>35 <input type="text" id="q35" name="q35"
                                            class="answer-box"></strong>
                                    on the exterior of a building.
                                </label>
                            </div>

                            <div class="form-field" id="field-q36" style="margin-bottom:10px;">
                                <label>
                                    Leonardo da Vinci wasn't only an architect. His expertise in
                                    <strong>36 <input type="text" id="q36" name="q36"
                                            class="answer-box"></strong>
                                    was evident in his plans for artificial canals within his ideal city.
                                </label>
                            </div>

                            <div class="form-field" id="field-q37" style="margin-bottom:10px;">
                                <label>
                                    He also believed that the height of houses should relate to the width of streets in
                                    case earthquakes occurred. The design of many cities in Italy today follows this
                                    <strong><input type="text" id="q37" name="q37"
                                            class="answer-box">37</strong>.
                                </label>
                            </div>

                            <div class="form-field" id="field-q38" style="margin-bottom:10px;">
                                <label>
                                    While some cities from
                                    <strong>38 <input type="text" id="q38" name="q38"
                                            class="answer-box"></strong>
                                    times have aspects that can also befound in Leonardo's designs, his ideas weren't
                                    put into practice until long after his death.
                                </label>
                            </div>

                            <div class="form-field" id="field-q39" style="margin-bottom:10px;">
                                <label>
                                    <strong>39 <input type="text" id="q39" name="q39"
                                            class="answer-box"></strong>
                                    is one example of a city that was redesigned in the 19th century in the way that
                                    Leonardo had envisaged.
                                </label>
                            </div>

                            <div class="form-field" id="field-q40">
                                <label>
                                    His ideas are also relevant to today's world, where building
                                    <strong>40 <input type="text" id="q40" name="q40"
                                            class="answer-box"></strong>
                                    no longer seems to be the best approach.
                                </label>
                            </div>

                        </div>
                    </div><!-- end Part 2 Questions -->

                    <br>

                </div><!-- end questions-wrapper -->
            </div><!-- end questions-column -->

        </div><!-- end main-container -->

    </form>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <div class="part-pagination">
            <div class="part-item active" data-part="1">
                <span>Part 1</span>
                <div class="question-numbers" id="part1-questions">
                    <div class="question-num active" data-question="1">1</div>
                    <div class="question-num" data-question="2">2</div>
                    <div class="question-num" data-question="3">3</div>
                    <div class="question-num" data-question="4">4</div>
                    <div class="question-num" data-question="5">5</div>
                    <div class="question-num" data-question="6">6</div>
                    <div class="question-num" data-question="7">7</div>
                    <div class="question-num" data-question="8">8</div>
                    <div class="question-num" data-question="9">9</div>
                    <div class="question-num" data-question="10">10</div>
                    <div class="question-num" data-question="11">11</div>
                    <div class="question-num" data-question="12">12</div>
                    <div class="question-num" data-question="13">13</div>
                </div>
                <span class="page-indicator" style="display:none;">1 of 13</span>
            </div>

            <div class="part-item" data-part="2">
                <span>Part 2</span>
                <div class="question-numbers" id="part2-questions" style="display:none;">
                    <div class="question-num" data-question="14">14</div>
                    <div class="question-num" data-question="15">15</div>
                    <div class="question-num" data-question="16">16</div>
                    <div class="question-num" data-question="17">17</div>
                    <div class="question-num" data-question="18">18</div>
                    <div class="question-num" data-question="19">19</div>
                    <div class="question-num" data-question="20">20</div>
                    <div class="question-num" data-question="21">21</div>
                    <div class="question-num" data-question="22">22</div>
                    <div class="question-num" data-question="23">23</div>
                    <div class="question-num" data-question="24">24</div>
                    <div class="question-num" data-question="25">25</div>
                    <div class="question-num" data-question="26">26</div>
                </div>
                <span class="page-indicator">14–26</span>
            </div>

            <div class="part-item" data-part="3">
                <span>Part 3</span>
                <div class="question-numbers" id="part3-questions" style="display:none;">
                    <div class="question-num" data-question="27">27</div>
                    <div class="question-num" data-question="28">28</div>
                    <div class="question-num" data-question="29">29</div>
                    <div class="question-num" data-question="30">30</div>
                    <div class="question-num" data-question="31">31</div>
                    <div class="question-num" data-question="32">32</div>
                    <div class="question-num" data-question="33">33</div>
                    <div class="question-num" data-question="34">34</div>
                    <div class="question-num" data-question="35">35</div>
                    <div class="question-num" data-question="36">36</div>
                    <div class="question-num" data-question="37">37</div>
                    <div class="question-num" data-question="38">38</div>
                    <div class="question-num" data-question="39">39</div>
                    <div class="question-num" data-question="40">40</div>
                </div>
                <span class="page-indicator">27–40</span>
            </div>


        </div>

        <div class="nav-arrows">
            <button class="nav-arrow" id="prev-btn">←</button>
            <button class="nav-arrow" id="next-btn">→</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const syncPairs = [
            ["q23a", "q24a"],
            ["q23b", "q24b"],
            ["q23c", "q24c"],
            ["q23d", "q24d"],
            ["q23e", "q24e"],
            ["q25a", "q26a"],
            ["q25b", "q26b"],
            ["q25c", "q26c"],
            ["q25d", "q26d"],
            ["q25e", "q26e"]
        ];

        syncPairs.forEach(([fromId, toId]) => {
            document.getElementById(fromId).addEventListener("change", function() {
                if (this.checked) {
                    document.getElementById(toId).checked = true;
                } else {
                    document.getElementById(toId).checked = false; // optional: uncheck if from is unchecked
                }
            });
        });
    </script>
    <script>
        function limitCheckboxSelection(containerId, limit) {

            const boxes = document.querySelectorAll(`#${containerId} .radio-like`);

            boxes.forEach(box => {
                box.addEventListener('change', function() {

                    const checked = document.querySelectorAll(
                        `#${containerId} .radio-like:checked`
                    );

                    if (checked.length >= limit) {
                        boxes.forEach(b => {
                            if (!b.checked) {
                                b.disabled = true;
                            }
                        });
                    } else {
                        boxes.forEach(b => b.disabled = false);
                    }

                });
            });
        }

        // Apply for multiple sections
        limitCheckboxSelection("q24-options", 2);
        limitCheckboxSelection("q26-options", 2);
    </script>
    <script>
        // document.addEventListener("DOMContentLoaded", function() {
        //     const modal = document.getElementById('start-modal');
        //     const startBtn = document.getElementById('start-exam-btn');
        //     const audio = document.getElementById('exam-audio');
        //     const timerText = document.getElementById('timer-text');
        //     const finishBtn = document.getElementById('finish-btn');
        //     const audioStatusText = document.getElementById('audio-status-text');

        //     let timerInterval = null;
        //     let timeInSeconds = 60 * 60; // 50 minutes
        //     let examStarted = false;
        //     /* Page Load */
        //     window.onload = function() {
        //         modal.style.display = 'flex';
        //     };

        //     /* Start Exam */

        //     startBtn.addEventListener('click', function() {

        //         const studentId = $('#student-id').val().trim();
        //         $('.id').val(studentId);

        //         if (studentId === '') {
        //             alert('Please enter your ID');
        //             return;
        //         }

        //         $.ajax({
        //             url: "{{ route('student_module.exits') }}",
        //             type: "GET",
        //             data: {
        //                 student_id: studentId,
        //                 _token: $('meta[name="csrf-token"]').attr('content')
        //             },
        //             success: function(response) {

        //                 console.log("Server response:", Object.keys(response).length > 0 ?
        //                     response : "Empty response"); // Debugging log

        //                 if (Object.keys(response).length > 0) {
        //                     console.log("Student ID is valid. Starting exam...");
        //                     // Clear error message
        //                     $('#error-message').html('');

        //                     // ✅ Start Exam
        //                     examStarted = true;
        //                     modal.style.display = 'none';


        //                     timerInterval = setInterval(function() {

        //                         if (timeInSeconds > 0) {
        //                             timeInSeconds--;

        //                             const minutes = Math.floor(timeInSeconds / 60);
        //                             const seconds = timeInSeconds % 60;

        //                             timerText.textContent =
        //                                 `${minutes} : ${seconds.toString().padStart(2, '0')} minutes remaining`;

        //                         } else {
        //                             endExam();
        //                         }

        //                     }, 1000);

        //                 } else {

        //                     // ❌ Show error using jQuery HTML
        //                     $('#error-message').html('<strong>Invalid Student ID!</strong>');

        //                 }

        //             },
        //             error: function() {
        //                 $('#error-message').html(
        //                     '<strong>Server Error! Please try again.</strong>');
        //             }
        //         });


        //     });



        //     document.getElementById("finish-btn").addEventListener("click", function() {
        //         Swal.fire({
        //             title: 'Finish Exam?',
        //             text: "You won't be able to change your answers!",
        //             icon: 'warning',
        //             showCancelButton: true,
        //             confirmButtonColor: '#4CAF50',
        //             cancelButtonColor: '#d33',
        //             confirmButtonText: 'Yes, submit it!',
        //             cancelButtonText: 'Cancel'
        //         }).then((result) => {
        //             if (result.isConfirmed) {
        //                 document.getElementById("exam-form").submit();
        //                 endExam();
        //             }
        //         });
        //     });
        //     /* End Exam Function */
        //     function endExam() {
        //         clearInterval(timerInterval);

        //     }


        // });
        document.addEventListener("DOMContentLoaded", function() {

            const timerText = document.getElementById('timer-text');
            const finishBtn = document.getElementById('finish-btn');

            let timerInterval = null;
            let timeInSeconds = 60 * 60; // 60 minutes

            /* Page Load → Start Timer */
            timerInterval = setInterval(function() {

                if (timeInSeconds > 0) {

                    timeInSeconds--;

                    const minutes = Math.floor(timeInSeconds / 60);
                    const seconds = timeInSeconds % 60;

                    timerText.textContent =
                        `${minutes} : ${seconds.toString().padStart(2, '0')} minutes remaining`;

                } else {

                    endExam();
                    //document.getElementById("exam-form").submit();
                      timerText.innerHTML = `
                        <span style="color:red; font-weight:bold;">
                            Time Over. If you have answered everything, click Finish Test to submit.
                            If not, complete it and then click Finish Test to submit.
                        </span>
                    `;

                }

            }, 1000);


            /* Finish Button */
            finishBtn.addEventListener("click", function() {

                Swal.fire({
                    title: 'Finish Exam?',
                    text: "You won't be able to change your answers!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#4CAF50',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, submit it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {

                    if (result.isConfirmed) {
                        endExam();
                        document.getElementById("exam-form").submit();
                    }

                });

            });

            /* End Exam Function */
            function endExam() {
                clearInterval(timerInterval);
            }

        });
    </script>
    <script>
        let currentPart = 1;
        const totalParts = 3;

        // Banner titles per part
        const bannerTitles = {
            1: {
                title: 'Part 1',
                desc: 'Questions 1–13'
            },
            2: {
                title: 'Part 2',
                desc: 'Questions 14–26'
            },
            3: {
                title: 'Part 3',
                desc: 'Questions 27–40'
            },
        };

        updateNavigation();

        // Part navigation clicks
        document.querySelectorAll('.part-item').forEach(item => {
            item.addEventListener('click', function() {
                const part = parseInt(this.getAttribute('data-part'));
                navigateToPart(part);
            });
        });

        // Arrow navigation
        document.getElementById('prev-btn').addEventListener('click', function() {
            if (currentPart > 1) navigateToPart(currentPart - 1);
        });

        document.getElementById('next-btn').addEventListener('click', function() {
            if (currentPart < totalParts) navigateToPart(currentPart + 1);
        });

        // Bottom question numbers click
        document.querySelectorAll('.question-num').forEach(num => {
            num.addEventListener('click', function(e) {
                e.preventDefault();
                const questionNumber = parseInt(this.getAttribute('data-question'), 10);

                let part = 1;
                if (questionNumber >= 1 && questionNumber <= 13) part = 1;
                else if (questionNumber >= 14 && questionNumber <= 26) part = 2;
                else if (questionNumber >= 27 && questionNumber <= 40) part = 3;

                if (part !== currentPart) navigateToPart(part);

                document.querySelectorAll('.question-num').forEach(qn => qn.classList.remove('active'));
                this.classList.add('active');

                const inputField = document.getElementById(`q${questionNumber}`) ||
                    document.querySelector(`input[name="q${questionNumber}"]`);
                if (inputField) {
                    setTimeout(() => {
                        const qCol = document.getElementById('questions-column');
                        const fieldTop = inputField.getBoundingClientRect().top;
                        const colTop = qCol.getBoundingClientRect().top;
                        const offset = fieldTop - colTop + qCol.scrollTop - (qCol.clientHeight /
                            2) + (inputField.offsetHeight / 2);
                        qCol.scrollTo({
                            top: offset,
                            behavior: 'smooth'
                        });
                        inputField.focus({
                            preventScroll: true
                        });
                    }, 50);
                }

                this.scrollIntoView({
                    behavior: 'smooth',
                    inline: 'center'
                });
            });
        });

        // Input focus / radio change highlights bottom nav
        function highlightQuestionNum(questionNumber) {
            if (isNaN(questionNumber)) return;

            let part = 1;
            if (questionNumber >= 1 && questionNumber <= 13) part = 1;
            else if (questionNumber >= 14 && questionNumber <= 26) part = 2;
            else if (questionNumber >= 27 && questionNumber <= 40) part = 3;

            if (part !== currentPart) navigateToPart(part);

            document.querySelectorAll('.question-num').forEach(qn => qn.classList.remove('active'));
            const activeQuestion = document.querySelector(`.question-num[data-question="${questionNumber}"]`);
            if (activeQuestion) {
                activeQuestion.classList.add('active');
                activeQuestion.scrollIntoView({
                    behavior: 'smooth',
                    inline: 'center'
                });
            }
        }

        document.querySelectorAll('.questions-section input[type="text"]').forEach(input => {
            input.addEventListener('focus', function() {
                const questionNumber = parseInt(this.id.replace('q', ''), 10);
                highlightQuestionNum(questionNumber);
            });
        });

        document.querySelectorAll('.questions-section input[type="radio"]').forEach(input => {
            input.addEventListener('change', function() {
                const questionNumber = parseInt(this.name.replace('q', ''), 10);
                highlightQuestionNum(questionNumber);
            });
        });

        // Finish button
        // document.getElementById("finish-btn").addEventListener("click", function() {
        //     if (confirm("Are you sure you want to finish the test?")) {
        //         document.getElementById("exam-form").submit();
        //     }
        // });

        // Functions
        function navigateToPart(part) {
            currentPart = part;

            // Hide all part-content in BOTH columns
            document.querySelectorAll('.part-content').forEach(content => content.classList.remove('active'));

            // Show selected part in BOTH columns
            document.querySelectorAll(`.part-content[data-part="${part}"]`).forEach(el => el.classList.add('active'));

            // Update part items
            document.querySelectorAll('.part-item').forEach(item => item.classList.remove('active'));
            document.querySelector(`.part-item[data-part="${part}"]`).classList.add('active');

            // Show/hide question numbers
            document.querySelectorAll('.question-numbers').forEach(qn => qn.style.display = 'none');
            document.querySelectorAll('.page-indicator').forEach(pi => pi.style.display = 'inline');

            const currentPartQuestions = document.querySelector(`#part${part}-questions`);
            if (currentPartQuestions) {
                currentPartQuestions.style.display = 'flex';
                const indicator = document.querySelector(`.part-item[data-part="${part}"] .page-indicator`);
                if (indicator) indicator.style.display = 'none';
            }

            // Update banner
            const banner = bannerTitles[part];
            if (banner) {
                document.getElementById('banner-part-title').textContent = banner.title;
                document.getElementById('banner-part-desc').textContent = banner.desc;
            }

            updateNavigation();

            // Scroll both columns to top
            document.getElementById('passage-column').scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            document.getElementById('questions-column').scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function updateNavigation() {
            document.getElementById('prev-btn').disabled = currentPart === 1;
            document.getElementById('next-btn').disabled = currentPart === totalParts;
        }
    </script>
    <!-- ══════════════════════════════════════════════════════
         HIGHLIGHTER — standalone, place last
         Any text selected anywhere in <body> shows toolbar.
         Works on normal, bold, strong, label, span — all.
    ══════════════════════════════════════════════════════ -->
    <script>
        (function() {
            'use strict';

            var bar = document.getElementById('hlt-bar');
            var saved = null; /* saved Range clone */

            /* ─────────────────────────────────────────
               1. POSITION toolbar above the selection
            ───────────────────────────────────────── */
            function showBar() {
                var sel = window.getSelection();
                if (!sel || !sel.rangeCount) return;

                bar.style.visibility = 'hidden';
                bar.style.display = 'flex';

                var rect = sel.getRangeAt(0).getBoundingClientRect();
                var bw = bar.offsetWidth;
                var bh = bar.offsetHeight;

                /* Center above selection; keep inside viewport */
                var left = rect.left + rect.width / 2 - bw / 2;
                left = Math.max(6, Math.min(left, window.innerWidth - bw - 6));

                var top = rect.top - bh - 10;
                if (top < 6) top = rect.bottom + 10; /* flip below if no room above */

                bar.style.left = left + 'px';
                bar.style.top = top + 'px';
                bar.style.position = 'fixed';
                bar.style.visibility = 'visible';
            }

            function hideBar() {
                bar.style.display = 'none';
                saved = null;
            }

            /* ─────────────────────────────────────────
               2. COLLECT every Text node inside Range
                  Works across ANY element boundary:
                  <p>, <strong>, <b>, <label>, <span>…
                  Also handles element containers (label with input).
            ───────────────────────────────────────── */
            function textNodesInRange(range) {
                var root = range.commonAncestorContainer;

                /* Single text node — most common case */
                if (root.nodeType === Node.TEXT_NODE) return [root];

                /* Expand root up if it's an element (label, span, div) */
                var searchRoot = root;

                var nodes = [];
                var walker = document.createTreeWalker(searchRoot, NodeFilter.SHOW_TEXT, null, false);
                var node;

                while ((node = walker.nextNode())) {
                    /* Skip text inside actual text inputs / textareas */
                    var par = node.parentElement;
                    if (par) {
                        var pt = par.tagName,
                            ptype = (par.type || '').toLowerCase();
                        if (pt === 'TEXTAREA' || pt === 'SELECT') continue;
                        if (pt === 'INPUT' && ptype !== 'radio' && ptype !== 'checkbox') continue;
                    }

                    /* Use range.intersectsNode if available (modern browsers) */
                    if (typeof range.intersectsNode === 'function') {
                        if (!range.intersectsNode(node)) continue;
                    } else {
                        var nr = document.createRange();
                        nr.selectNodeContents(node);
                        var endsBeforeRange = (nr.compareBoundaryPoints(Range.END_TO_START, range) <= 0);
                        var startsAfterRange = (nr.compareBoundaryPoints(Range.START_TO_END, range) >= 0);
                        if (endsBeforeRange || startsAfterRange) continue;
                    }

                    nodes.push(node);
                }

                return nodes;
            }

            /* ─────────────────────────────────────────
               3. WRAP one text node (or sub-range) in <mark>
            ───────────────────────────────────────── */
            function wrapNode(node, from, to, color) {
                if (!node || !node.parentNode) return;

                /* Clamp */
                from = from == null ? 0 : from;
                to = to == null ? node.length : to;
                if (from >= to) return;

                /* Split at end FIRST so `from` index stays valid */
                if (to < node.length) node.splitText(to);

                /* Split at start */
                var target = node;
                if (from > 0) {
                    node.splitText(from);
                    target = node.nextSibling;
                }

                if (!target || !target.parentNode) return;

                var mark = document.createElement('mark');
                mark.dataset.hl = '1';
                mark.style.background = color;
                mark.style.color = 'inherit';
                mark.style.borderRadius = '2px';
                target.parentNode.insertBefore(mark, target);
                mark.appendChild(target);
            }

            /* ─────────────────────────────────────────
               4. CLEAR marks that overlap a Range
            ───────────────────────────────────────── */
            function clearMarks(range) {
                var marks = Array.from(document.querySelectorAll('mark[data-hl]'));

                marks.forEach(function(mark) {
                    if (!mark.parentNode) return;

                    /* Check overlap using intersectsNode (simplest & most reliable) */
                    var overlaps = false;
                    if (typeof range.intersectsNode === 'function') {
                        overlaps = range.intersectsNode(mark);
                    } else {
                        /* Fallback: mark overlaps selection if
                           mark.start < range.end  AND  mark.end > range.start */
                        var mr = document.createRange();
                        mr.selectNodeContents(mark);
                        /* mark ends before range starts → no overlap */
                        var markEndBeforeRangeStart = mr.compareBoundaryPoints(Range.START_TO_END, range) <= 0;
                        /* mark starts after range ends → no overlap */
                        var markStartAfterRangeEnd = mr.compareBoundaryPoints(Range.END_TO_START, range) >= 0;
                        overlaps = !markEndBeforeRangeStart && !markStartAfterRangeEnd;
                    }

                    if (!overlaps) return;

                    /* Unwrap: pull children out before mark, then remove mark */
                    var parent = mark.parentNode;
                    while (mark.firstChild) parent.insertBefore(mark.firstChild, mark);
                    parent.removeChild(mark);
                    parent.normalize();
                });
            }

            /* ─────────────────────────────────────────
               5. APPLY highlight to saved range
            ───────────────────────────────────────── */
            function doHighlight(color) {
                if (!saved) return;

                if (color === 'clear') {
                    /* For clear: expand selection to cover any marks that touch it.
                       Build a loose range that covers saved start→end, then clear all
                       marks whose text nodes fall anywhere inside. */
                    clearMarks(saved);
                    return;
                }

                /* For highlight:
                   1. Save sc/ec/so/eo BEFORE DOM changes
                   2. Clear existing marks in region
                   3. Re-walk and wrap */
                var sc = saved.startContainer,
                    so = saved.startOffset;
                var ec = saved.endContainer,
                    eo = saved.endOffset;

                clearMarks(saved);

                /* Re-collect text nodes after DOM change */
                var nodes = textNodesInRange(saved);

                nodes.forEach(function(node) {
                    var from = (node === sc && sc.nodeType === Node.TEXT_NODE) ? so : null;
                    var to = (node === ec && ec.nodeType === Node.TEXT_NODE) ? eo : null;
                    wrapNode(node, from, to, color);
                });
            }

            /* ─────────────────────────────────────────
               6. SHOW toolbar after mouse / touch select
            ───────────────────────────────────────── */
            function onSelectEnd(e) {
                if (bar.contains(e.target)) return;

                setTimeout(function() {
                    var sel = window.getSelection();
                    if (!sel || sel.isCollapsed || !sel.rangeCount) {
                        hideBar();
                        return;
                    }

                    /* Don't show inside text inputs / textareas (but DO show in labels with radio/checkbox) */
                    var anchor = sel.anchorNode;
                    var el = (anchor && anchor.nodeType === Node.TEXT_NODE) ? anchor.parentElement : anchor;
                    /* Only skip if the anchor is directly inside a text-type input */
                    if (el) {
                        var tag = el.tagName;
                        var type = (el.type || '').toLowerCase();
                        /* Skip only for text input, textarea, select — NOT radio/checkbox labels */
                        if (tag === 'TEXTAREA' || tag === 'SELECT') {
                            hideBar();
                            return;
                        }
                        if (tag === 'INPUT' && type !== 'radio' && type !== 'checkbox') {
                            hideBar();
                            return;
                        }
                    }

                    saved = sel.getRangeAt(0).cloneRange();
                    showBar();
                }, 20);
            }

            document.addEventListener('mouseup', onSelectEnd);
            document.addEventListener('touchend', onSelectEnd);

            /* ─────────────────────────────────────────
               7. TOOLBAR interaction
            ───────────────────────────────────────── */
            bar.addEventListener('mousedown', function(e) {
                e.preventDefault(); /* prevent selection loss on click */
            });

            bar.addEventListener('click', function(e) {
                var btn = e.target.closest('button[data-color]');
                if (!btn) return;
                doHighlight(btn.dataset.color);
                if (window.getSelection) window.getSelection().removeAllRanges();
                hideBar();
            });

            document.addEventListener('mousedown', function(e) {
                if (!bar.contains(e.target)) hideBar();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') hideBar();
            });

        }());
    </script>
    <script>
        // Disable Right Click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+C, Ctrl+U, Ctrl+S, Ctrl+A
            if (e.ctrlKey && ['c', 'u', 's', 'a', 'p'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }

            // Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+Shift+C (DevTools)
            if (e.ctrlKey && e.shiftKey && ['i', 'j', 'c', 'k'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }

            // F12 (DevTools)
            if (e.key === 'F12') {
                e.preventDefault();
            }

            // F5 / Ctrl+R (Refresh — optional)
            // if (e.key === 'F5' || (e.ctrlKey && e.key === 'r')) {
            //     e.preventDefault();
            // }
        });

    </script>
    <script>
        // Disable Copy, Cut, Paste
        document.addEventListener('copy', function(e) {
            e.preventDefault();
        });

        document.addEventListener('cut', function(e) {
            e.preventDefault();
        });

        document.addEventListener('paste', function(e) {
            e.preventDefault();
        });

        // Disable Ctrl+C, Ctrl+X, Ctrl+V, Ctrl+A
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && ['c', 'x', 'v', 'a'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        });
    </script>


</body>

</html>
