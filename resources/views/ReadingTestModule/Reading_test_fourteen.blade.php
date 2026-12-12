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
            font-size: 18px;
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


                        <div class="passage-title">The White Horse of Uffington</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>The cutting of huge figures or 'geoglyphs' into the earth of English hillsides has taken
                                place for more than 3,000 years. There are 56 hill figures scattered around England,
                                with the vast majority on the chalk downlands of the country's southern counties. The
                                figures include giants, horses, crosses and regimental badges. Although the majority of
                                these geoglyphs date within the last 300 years or so, there are one or two that are much
                                older.</p>

                            <p>The most famous of these figures is perhaps also the most mysterious - the Uffington
                                White Horse in Oxfordshire. The White Horse has recently been re-dated and shown to be
                                even older than its previously assigned ancient pre-Roman Iron Age date. More
                                controversial is the date of the enigmatic Long Man of Wilmington in Sussex. While many
                                historians are convinced the figure is prehistoric, others believe that it was the work
                                of an artistic monk from a nearby priory and was created between the 11th and 15th
                                centuries.</p>

                            <p>The method of cutting these huge figures was simply to remove the overlying grass to
                                reveal the gleaming white chalk below. However, the grass would soon grow over the
                                geoglyph again unless it was regularly cleaned or scoured by a fairly large team of
                                people. One reason that the vast majority of hill figures have disappeared is that when
                                the traditions associated with the figures faded, people no longer bothered or
                                remembered to clear away the grass to expose the chalk outline. Furthermore, over
                                hundreds of years the outlines would sometimes change due to people not always cutting
                                in exactly the same place, thus creating a different shape to the original geoglyph. The
                                fact that any ancient hill figures survive at all in England today is testament to the
                                strength and continuity of local customs and beliefs which, in one case at least, must
                                stretch back over millennia.</p>

                            <p>The Uffington White Horse is a unique, stylised representation of a horse consisting of a
                                long, sleek back, thin disjointed legs, a streaming tail, and a bird-like beaked head.
                                The elegant creature almost melts into the landscape. The horse is situated 2.5 km from
                                Uffington village on a steep slope close to the Late Bronze Age hillfort of Uffington
                                Castle and below the Ridgeway, a long-distance Neolithic track.</p>

                            <p>The Uffington Horse is also surrounded by Bronze Age burial mounds. It is not far from
                                the Bronze Age cemetery of Lambourn Seven Barrows, which consists of more than 30
                                well-preserved burial mounds. The carving has been placed in such a way as to make it
                                extremely difficult to see from close quarters, and like many geoglyphs is best
                                appreciated from the air. Nevertheless, there are certain areas of the Vale of the White
                                Horse, the valley containing and named after the enigmatic creature, from which an
                                adequate impression may be gained. Indeed on a clear day the carving can be seen from up
                                to 30 km away.</p>

                            <p>The earliest evidence of a horse at Uffington is from the 1070s CE when 'White Horse
                                Hill' is mentioned in documents from the nearby Abbey of Abingdon, and the first
                                reference to the horse itself is soon after, in 1190 CE. However, the carving is
                                believed to date back much further than that. Due to the similarity of the Uffington
                                White Horse to the stylised depictions of horses on 1st century BCE coins, it had been
                                thought that the creature must also date to that period.</p>

                            <p>However, in 1995 Optically Stimulated Luminescence (OSL) testing was carried out by the
                                Oxford Archaeological Unit on soil from two of the lower layers of the horse's body, and
                                from another cut near the base. The result was a date for the horse's construction
                                somewhere between 1400 and 600 BCE - in other words, it had a Late Bronze Age or Early
                                Iron Age origin.</p>

                            <p>The latter end of this date range would tie the carving of the horse in with occupation
                                of the nearby Uffington hillfort, indicating that it may represent a tribal emblem
                                marking the land of the inhabitants of the hillfort. Alternatively, the carving may have
                                been carried out during a Bronze or Iron Age ritual. Some researchers see the horse as
                                representing the Celtic horse goddess Epona, who was worshipped as a protector of
                                horses, and for her associations with fertility. However, the cult of Epona was not
                                imported from Gaul (France) until around the first century CE. This date is at least six
                                centuries after the Uffington Horse was probably carved. Nevertheless, the horse had
                                great ritual and economic significance during the Bronze and Iron Ages, as attested by
                                its depictions on jewellery and other metal objects. It is possible that the carving
                                represents a goddess in native mythology, such as Rhiannon, described in later Welsh
                                mythology as a beautiful woman dressed in gold and riding a white horse.</p>

                            <p>The fact that geoglyphs can disappear easily, along with their associated rituals and
                                meaning, indicates that they were never intended to be anything more than temporary
                                gestures. But this does not lessen their importance. These giant carvings are a
                                fascinating glimpse into the minds of their creators and how they viewed the landscape
                                in which they lived.</p>

                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * Iron Age: a period (in Britain 800 BCE - 43 CE) that is characterised by the use of
                                iron tools <br>
                                * Bronze Age: a period (in Britain c. 2500 BCE - 800 BCE) that is characterised by the
                                development of bronze tools <br>
                                * Neolithic: a period (in Britain c. 4000BCE - c. 2500BCE) that is significant for the
                                spread of agricultural practices, and the use of stone tools <br>
                                * Celtic: an ancient people who migrated from Europe to Britain before the Romans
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
                        <div class="passage-title">I contain multitudes</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Wendy Moore reviews Ed Yong's book about microbes</p>
                        <br>
                        <div class="passage-text">


                            <p>Microbes, most of them bacteria, have populated this planet since long before animal life
                                developed and they will outlive us. Invisible to the naked eye, they are ubiquitous.
                                They inhabit the soil, air, rocks and water and are present within every form of life,
                                from seaweed and coral to dogs and humans. And, as Yong explains in his utterly
                                absorbing and hugely important book, we mess with them at our peril.</p>

                            <p>Every species has its own colony of microbes, called a 'microbiome', and these microbes
                                vary not only between species but also between individuals and within different parts of
                                each individual. What is amazing is that while the number of human cells in the average
                                person is about 30 trillion, the number of microbial ones is higher - about 39 trillion.
                                At best, Yong informs us, we are only 50 per cent human. Indeed, some scientists even
                                suggest we should think of each species and its microbes as a single unit, dubbed a
                                'holobiont'.</p>

                            <p>In each human there are microbes that live only in the stomach, the mouth or the armpit
                                and by and large they do so peacefully. So 'bad' microbes are just microbes out of
                                context. Microbes that sit contentedly in the human gut (where there are more microbes
                                than there are stars in the galaxy) can become deadly if they find their way into the
                                bloodstream. These communities are constantly changing too. The right hand shares just
                                one sixth of its microbes with the left hand. And, of course, we are surrounded by
                                microbes. Every time we eat, we swallow a million microbes in each gram of food; we are
                                continually swapping microbes with other humans, pets and the world at large.</p>

                            <p>It's a fascinating topic and Yong, a young British science journalist, is an
                                extraordinarily adept guide. Writing with lightness and panache, he has a knack of
                                explaining complex science in terms that are both easy to understand and totally
                                enthralling. Yong is on a mission. Leading us gently by the hand, he takes us into the
                                world of microbes - a bizarre, alien planet - in a bid to persuade us to love them as
                                much as he does. By the end, we do.</p>

                            <p>For most of human history we had no idea that microbes existed. The first man to see
                                these extraordinarily potent creatures was a Dutch lens-maker called Antony van
                                Leeuwenhoek in the 1670s. Using microscopes of his own design that could magnify up to
                                270 times, he examined a drop of water from a nearby lake and found it teeming with tiny
                                creatures he called 'animalcules'. It wasn't until nearly two hundred years later that
                                the research of French biologist Louis Pasteur indicated that some microbes caused
                                disease. It was Pasteur's 'germ theory' that gave bacteria the poor image that endures
                                today.</p>

                            <p>Yong's book is in many ways a plea for microbial tolerance, pointing out that while fewer
                                than one hundred species of bacteria bring disease, many thousands more play a vital
                                role in maintaining our health. The book also acknowledges that our attitude towards
                                bacteria is not a simple one. We tend to see the dangers posed by bacteria, yet at the
                                same time we are sold yoghurts and drinks that supposedly nurture 'friendly' bacteria.
                                In reality, says Yong, bacteria should not be viewed as either friends or foes, villains
                                or heroes. Instead we should realise we have a symbiotic relationship, that can be
                                mutually beneficial or mutually destructive.</p>

                            <p>What then do these millions of organisms do? The answer is pretty much everything. New
                                research is now unravelling the ways in which bacteria aid digestion, regulate our
                                immune systems, eliminate toxins, produce vitamins, affect our behaviour and even combat
                                obesity. "They actually help us become who we are," says Yong. But we are facing a
                                growing problem. Our obsession with hygiene, our overuse of antibiotics and our
                                unhealthy, low-fibre diets are disrupting the bacterial balance and may be responsible
                                for soaring rates of allergies and immune problems, such as inflammatory bowel disease
                                (IBD).</p>

                            <p>The most recent research actually turns accepted norms upside down. For example, there
                                are studies indicating that the excessive use of household detergents and antibacterial
                                products actually destroys the microbes that normally keep the more dangerous germs at
                                bay. Other studies show that keeping a dog as a pet gives children early exposure to a
                                diverse range of bacteria, which may help protect them against allergies later.</p>

                            <p>The readers of Yong's book must be prepared for a decidedly unglamorous world. Among the
                                less appealing case studies is one about a fungus that is wiping out entire populations
                                of frogs and that can be halted by a rare microbial bacterium. Another is about squid
                                that carry luminescent bacteria that protect them against predators. However, if you can
                                overcome your distaste for some of the investigations, the reasons for Yong's enthusiasm
                                become clear. The microbial world is a place of wonder. Already, in an attempt to stop
                                mosquitoes spreading dengue fever - a disease that infects 400 million people a year -
                                mosquitoes are being loaded with a bacterium to block the disease. In the future, our
                                ability to manipulate microbes means we could construct buildings with useful microbes
                                built into their walls to fight off infections. Just imagine a neonatal hospital ward
                                coated in a specially mixed cocktail of microbes so that babies get the best start in
                                life.</p>



                            <br>

                            <br>
                            <br>
                        </div>
                    </div>
                </div>

                <!-- Part 3 Passage -->
                <div class="part-content" data-part="3">
                    <div class="passage-content">
                        {{-- <div class="passage-title">READING PASSAGE 3</div> --}}
                        <div class="passage-text">
                            <h2 class="questions-title">PASSAGE 3</h2>

                            <p class="instructions">You should spend about 20 minutes on Questions 27-40, which are
                                based on Reading Passage 3 below.
                            </p>
                            <div class="passage-content">


                                <div class="passage-title">How to make wise decisions</div>
                                {{-- <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Wendy Moore reviews Ed Yong's book about microbes</p> --}}

                                <div class="passage-text">


                                    <p>Across cultures, wisdom has been considered one of the most revered human
                                        qualities. Although the truly wise may seem few and far between, empirical
                                        research examining wisdom suggests that it isn't an exceptional trait possessed
                                        by a small handful of bearded philosophers after all - in fact, the latest
                                        studies suggest that most of us have the ability to make wise decisions, given
                                        the right context.</p>

                                    <p>"It appears that experiential, situational, and cultural factors are even more
                                        powerful in shaping wisdom than previously imagined," says Associate Professor
                                        Igor Grossmann of the University of Waterloo in Ontario, Canada. "Recent
                                        empirical findings from cognitive, developmental, social, and personality
                                        psychology cumulatively suggest that people's ability to reason wisely varies
                                        dramatically across experiential and situational contexts. Understanding the
                                        role of such contextual factors offers unique insights into understanding wisdom
                                        in daily life, as well as how it can be enhanced and taught."</p>

                                    <p>It seems that it's not so much that some people simply possess wisdom and others
                                        lack it, but that our ability to reason wisely depends on a variety of external
                                        factors. "It is impossible to characterize thought processes attributed to
                                        wisdom without considering the role of contextual factors," explains Grossmann.
                                        "In other words, wisdom is not solely an 'inner quality' but rather unfolds as a
                                        function of situations people happen to be in. Some situations are more likely
                                        to promote wisdom than others."</p>

                                    <p>Coming up with a definition of wisdom is challenging, but Grossmann and his
                                        colleagues have identified four key characteristics as part of a framework of
                                        wise reasoning. One is intellectual humility or recognition of the limits of our
                                        own knowledge, and another is appreciation of perspectives wider than the issue
                                        at hand. Sensitivity to the possibility of change in social relations is also
                                        key, along with compromise or integration of different attitudes and beliefs.
                                    </p>

                                    <p>Grossmann and his colleagues have also found that one of the most reliable ways
                                        to support wisdom in our own day-to-day decisions is to look at scenarios from a
                                        third-party perspective, as though giving advice to a friend. Research suggests
                                        that when adopting a first-person viewpoint we focus on 'the focal features of
                                        the environment' and when we adopt a third-person, 'observer' viewpoint we
                                        reason more broadly and focus more on interpersonal and moral ideals such as
                                        justice and impartiality. Looking at problems from this more expansive viewpoint
                                        appears to foster cognitive processes related to wise decisions.</p>

                                    <p>What are we to do, then, when confronted with situations like a disagreement with
                                        a spouse or negotiating a contract at work, that require us to take a personal
                                        stake? Grossmann argues that even when we aren't able to change the situation,
                                        we can still evaluate these experiences from different perspectives.</p>

                                    <p>For example, in one experiment that took place during the peak of a recent
                                        economic recession, graduating college seniors were asked to reflect on their
                                        job prospects. The students were instructed to imagine their career either 'as
                                        if you were a distant observer' or 'before your own eyes as if you were right
                                        there'. Participants in the group assigned to the 'distant observer' role
                                        displayed more wisdom-related reasoning (intellectual humility and recognition
                                        of change) than did participants in the control group.</p>

                                    <p>In another study, couples in long-term romantic relationships were instructed to
                                        visualize an unresolved relationship conflict either through the eyes of an
                                        outsider or from their own perspective. Participants then discussed the incident
                                        with their partner for 10 minutes, after which they wrote down their thoughts
                                        about it. Couples in the 'other's eyes' condition were significantly more likely
                                        to rely on wise reasoning - recognizing others' perspectives and searching for a
                                        compromise - compared to the couples in the egocentric condition.</p>

                                    <p>"Ego-decentering promotes greater focus on others and enables a bigger picture,
                                        conceptual view of the experience, affording recognition of intellectual
                                        humility and change," says Grossmann.</p>

                                    <p>We might associate wisdom with intelligence or particular personality traits, but
                                        research shows only a small positive relationship between wise thinking and
                                        crystallized intelligence and the personality traits of openness and
                                        agreeableness. "It is remarkable how much people can vary in their wisdom from
                                        one situation to the next, and how much stronger such contextual effects are for
                                        understanding the relationship between wise judgment and its social and
                                        affective outcomes as compared to the generalized 'traits'," Grossmann explains.
                                        "That is, knowing how wisely a person behaves in a given situation is more
                                        informative for understanding their emotions or likelihood to forgive or
                                        retaliate as compared to knowing whether the person may be wise 'in general'."
                                    </p>


                                    <hr>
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
                        <div class="part-content active" data-part="1">
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 1–8</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 1-8 on your answer sheet, choose</p>
                                <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with
                                    the
                                    information</p>
                                <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts
                                    the
                                    information</p>
                                <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no
                                    information
                                    on
                                    this</p>
                                <br>

                                <div
                                    style="margin-top:20px; font-family:Arial, Helvetica, sans-serif; line-height:1.5;">

                                    <!-- Question 1 -->
                                    <div class="mc-question">
                                        <p><strong>1.</strong> Most geoglyphs in England are located in a particular
                                            area of the country.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q1" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q1" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q1" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q1" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 2 -->
                                    <div class="mc-question">
                                        <p><strong>2.</strong> There are more geoglyphs in the shape of a horse than any
                                            other creature.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q2" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q2" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q2" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q2" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 3 -->
                                    <div class="mc-question">
                                        <p><strong>3.</strong> A recent dating of the Uffington White Horse indicates
                                            that people were mistaken about its age.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q3" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q3" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q3" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q3" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 4 -->
                                    <div class="mc-question">
                                        <p><strong>4.</strong> Historians have come to an agreement about the origins of
                                            the Long Man of Wilmington.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q4" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q4" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q4" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q4" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 5 -->
                                    <div class="mc-question">
                                        <p><strong>5.</strong> Geoglyphs were created by people placing white chalk on
                                            the hillside.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q5" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q5" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q5" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q5" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 6 -->
                                    <div class="mc-question">
                                        <p><strong>6.</strong> Many geoglyphs in England are no longer visible.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q6" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q6" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q6" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q6" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 7 -->
                                    <div class="mc-question">
                                        <p><strong>7.</strong> The shape of some geoglyphs has been altered over time.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q7" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q7" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q7" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q7" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 8 -->
                                    <div class="mc-question">
                                        <p><strong>8.</strong> The fame of the Uffington White Horse is due to its size.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q8" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q8" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q8" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q8" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 9–13</h2>
                                <p class="instructions">Complete the notes below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>9-13</strong> on your
                                    answer
                                    sheet.</p>
                                <br>
                                <div
                                    style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                    The Uffington White Horse</div>



                                <div
                                    style="margin-top:20px; font-family:Arial; line-height:2; border:1px solid #ccc; padding:15px; border-radius:10px;">

                                    <p><strong>The location of the Uffington White Horse:</strong></p>

                                    <p style="padding-left:10px;">
                                        a distance of 2.5 km from Uffington village
                                    </p>
                                    <p style="padding-left:10px;">
                                        near an ancient road known as the <strong>9</strong>
                                        <input type="text" id="q9" name="q9" class="answer-box">
                                    </p>

                                    <p style="padding-left:10px;">
                                        close to an ancient cemetery that has a number of burial mounds
                                    </p>

                                    <p style="margin-top:15px;"><strong>Dating the Uffington White Horse:</strong></p>

                                    <p style="padding-left:10px;">
                                        first reference to White Horse Hill appears in <strong>10</strong>
                                        <input type="text" id="q10" name="q10" class="answer-box">
                                        from the 1070s
                                    </p>

                                    <p style="padding-left:10px;">
                                        horses shown on coins from the period 100 BCE - 1 BCE are similar in appearance
                                    </p>

                                    <p style="padding-left:10px;">
                                        according to analysis of the surrounding <strong>11</strong>
                                        <input type="text" id="q11" name="q11" class="answer-box">
                                        , the Horse is Late Bronze Age / Early Iron Age
                                    </p>

                                    <p style="margin-top:15px;"><strong>Possible reasons for creation of the Uffington
                                            White Horse:</strong></p>

                                    <p style="padding-left:10px;">
                                        an emblem to indicate land ownership
                                    </p>

                                    <p style="padding-left:10px;">
                                        formed part of an ancient ritual
                                    </p>

                                    <p style="padding-left:10px;">
                                        was a representation of goddess Epona - associated with protection of horses and
                                        <strong>12</strong>
                                        <input type="text" id="q12" name="q12" class="answer-box">
                                    </p>

                                    <p style="padding-left:10px;">
                                        was a representation of a Welsh goddess called <strong>13</strong>
                                        <input type="text" id="q13" name="q13" class="answer-box">
                                    </p>

                                </div>


                            </div>

                            <br>

                        </div><!-- end Part 1 Questions -->
                        <!-- end Part 2 Questions -->

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-16</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top:20px; font-family:Arial;">
                                <!-- Q37 -->
                                <!-- Q36 -->
                                <div style="margin-top: 30px; line-height: 1.5; font-family: Arial; color: black;">



                                    <div style="margin-bottom: 25px;">
                                        <p style="font-weight: bold; margin-bottom: 10px;">
                                            14. What point does the writer make about microbes in the first paragraph?
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q14" value="A"> A. They adapt
                                                quickly to their environment.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q14" value="B"> B. The risk they
                                                pose has been exaggerated.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q14" value="C"> C. They are more
                                                plentiful in animal life than plant life.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q14" value="D"> D. They will
                                                continue to exist for longer than the human race.
                                            </label>
                                                <input type="radio" name="q14" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <div style="margin-bottom: 25px;">
                                        <p style="font-weight: bold; margin-bottom: 10px;">
                                            15. In the second paragraph, the writer is impressed by the fact that
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q15" value="A"> A. each species
                                                tends to have vastly different microbes.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q15" value="B"> B. some parts of
                                                the body contain relatively few microbes.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q15" value="C"> C. the average
                                                individual has more microbial cells than human ones.
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q15" value="D"> D. scientists
                                                have limited understanding of how microbial cells behave.
                                            </label>
                                                <input type="radio" name="q15" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <div style="margin-bottom: 25px;">
                                        <p style="font-weight: bold; margin-bottom: 10px;">
                                            16. What is the writer doing in the fifth paragraph?
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q16" value="A"> A. explaining
                                                how a discovery was made
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q16" value="B"> B. comparing
                                                scientists' theories about microbes
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q16" value="C"> C. describing
                                                confusion among scientists
                                            </label>
                                            <label style="display:block; margin-bottom:8px; cursor: pointer;">
                                                <input type="radio" name="q16" value="D"> D. giving
                                                details of how microbes cause disease
                                            </label>
                                                <input type="radio" name="q16" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>
                        <div class="questions-section">

                            <h2 class="questions-title">Questions 17-20</h2>

                            <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct
                                number, <strong>A-H</strong>
                                in boxes 17-20 on your answer sheet.

                            </p>


                            <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                                <div
                                    style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">


                                    <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                        <li><span style="display:inline-block; width:25px;">A.</span> solution</li>
                                        <li><span style="display:inline-block; width:25px;">B.</span> partnership</li>
                                        <li><span style="display:inline-block; width:25px;">C.</span> destruction</li>
                                        <li><span style="display:inline-block; width:25px;">D.</span> exaggeration</li>
                                        <li><span style="display:inline-block; width:25px;">E.</span> cleanliness</li>
                                        <li><span style="display:inline-block; width:25px;">F.</span> regulations</li>
                                        <li><span style="display:inline-block; width:25px;">G.</span> illness</li>
                                        <li><span style="display:inline-block; width:25px;">H.</span> nutrition</li>
                                    </ul>

                                </div>

                            </div>

                            <br>


                            <div
                                style="border:1px solid #ccc; padding:20px; border-radius:10px; line-height:2; font-family:Arial; font-size:16px; color:black;">

                                <h3
                                    style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                    We should be more tolerant of microbes
                                </h3>

                                Yong's book argues that we should be more tolerant of microbes. Many have a beneficial
                                effect, and only a relatively small number lead to

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">17</span>

                                <select name="q17"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">17</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>.

                                And although it is misleading to think of microbes as 'friendly', we should also stop
                                thinking of them as the enemy. In fact, we should accept that our relationship with
                                microbes is one based on

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">18</span>

                                <select name="q18"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">18</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>.

                                <br><br>

                                New research shows that microbes have numerous benefits for humans. Amongst other
                                things, they aid digestion, remove poisons, produce vitamins and may even help reduce
                                obesity. However, there is a growing problem. Our poor

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">19</span>

                                <select name="q19"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">19</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>,

                                our overuse of antibiotics, and our excessive focus on

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">20</span>

                                <select name="q20"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">20</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>

                                are upsetting the bacterial balance and may be contributing to the huge increase in
                                allergies and immune system problems.

                            </div>



                        </div>
                        <div class="questions-section">


                            <h2 class="questions-title">Questions 21-26</h2>

                            <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the
                                writer
                                in Reading Passage 2?</p>
                            <p style="margin-bottom: 10px;">In boxes 21-26 on your answer sheet,
                                choose.</p>
                            <br>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with
                                the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NO</span>if the statement contradicts the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if it is impossible to
                                say
                                what the writer thinks about this</p>
                            <br>

                            <div style="margin-top:25px;font-weight:500; font-family:Arial;line-height:1.5;">

                                <!-- Q21 -->
                                <div class="mc-question" id="field-q21">
                                    <p><span style="font-weight:700;">21. </span>
                                        It is possible that using antibacterial products in the home fails to have the
                                        desired effect.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q21" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q21"
                                                value="" checked></label>
                                        <label><input type="radio" name="q21" value="NO">NO</label>
                                        <label><input type="radio" name="q21" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                                <!-- Q22 -->
                                <div class="mc-question" id="field-q22">
                                    <p><span style="font-weight:700;">22. </span>
                                        It is a good idea to ensure that children come into contact with as few bacteria
                                        as possible.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q22" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q22"
                                                value="" checked></label>
                                        <label><input type="radio" name="q22" value="NO">NO</label>
                                        <label><input type="radio" name="q22" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                                <!-- Q23 -->
                                <div class="mc-question" id="field-q23">
                                    <p><span style="font-weight:700;">23. </span>
                                        Yong's book contains more case studies than are necessary.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q23" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q23"
                                                value="" checked></label>
                                        <label><input type="radio" name="q23" value="NO">NO</label>
                                        <label><input type="radio" name="q23" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                                <!-- Q24 -->
                                <div class="mc-question" id="field-q24">
                                    <p><span style="font-weight:700;">24. </span>
                                        The case study about bacteria that prevent squid from being attacked may have
                                        limited appeal.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q24" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q24"
                                                value="" checked></label>
                                        <label><input type="radio" name="q24" value="NO">NO</label>
                                        <label><input type="radio" name="q24" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                                <!-- Q25 -->
                                <div class="mc-question" id="field-q25">
                                    <p><span style="font-weight:700;">25. </span>
                                        Efforts to control dengue fever have been surprisingly successful.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q25" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q25"
                                                value="" checked></label>
                                        <label><input type="radio" name="q25" value="NO">NO</label>
                                        <label><input type="radio" name="q25" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                                <!-- Q26 -->
                                <div class="mc-question" id="field-q26">
                                    <p><span style="font-weight:700;">26. </span>
                                        Microbes that reduce the risk of infection have already been put inside the
                                        walls of some hospital wards.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q26" value="YES">YES</label>
                                        <label style="display:none;"><input type="radio" name="q26"
                                                value="" checked></label>
                                        <label><input type="radio" name="q26" value="NO">NO</label>
                                        <label><input type="radio" name="q26" value="NOT GIVEN">NOT
                                            GIVEN</label>
                                    </div>
                                </div>

                            </div>

                        </div>


                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 27-30</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top:20px; font-family:Arial,sans-serif;">
                            <!-- Q37 -->
                            <!-- Q36 -->
                            <div style="margin-top: 30px; line-height: 1.5; font-family: Arial;">

                                <!-- Q27 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        27. What point does the writer make in the first paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="A"> A. Wisdom appears to
                                            be unique to the human race.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="B"> B. A basic
                                            assumption about wisdom may be wrong.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="C"> C. Concepts of
                                            wisdom may depend on the society we belong to.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="D"> D. There is still
                                            much to be discovered about the nature of wisdom.
                                        </label>
                                            <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q28 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        28. What does Igor Grossmann suggest about the ability to make wise decisions?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="A"> A. It can vary
                                            greatly from one person to another.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="B"> B. Earlier research
                                            into it was based on unreliable data.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="C"> C. The importance of
                                            certain influences on it was underestimated.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="D"> D. Various branches
                                            of psychology define it according to their own criteria.
                                        </label>
                                            <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q29 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        29. According to the third paragraph, Grossmann claims that the level of wisdom
                                        an individual shows
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="A"> A. can be greater
                                            than they think it is.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="B"> B. will be different
                                            in different circumstances.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="C"> C. may be determined
                                            by particular aspects of their personality.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="D"> D. should develop
                                            over time as a result of their life experiences.
                                        </label>
                                            <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q30 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        30. What is described in the fifth paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="A"> A. a difficulty
                                            encountered when attempting to reason wisely
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="B"> B. an example of the
                                            type of person who is likely to reason wisely
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="C"> C. a controversial
                                            view about the benefits of reasoning wisely
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="D"> D. a recommended
                                            strategy that can help people to reason wisely
                                        </label>
                                            <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="questions-section">

                        <h2 class="questions-title">Questions 31-35</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-J</strong>, in boxes 31-35 on your answer sheet.

                        </p>


                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px; font-family:Arial; line-height:1.8;">

                                <ul style="list-style:none; padding:0; margin:0;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> opinions</li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> confidence</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> view</li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> modesty</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> problems</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> objectivity</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> fairness</li>
                                    <li><span style="display:inline-block; width:20px;">H.</span> experiences</li>
                                    <li><span style="display:inline-block; width:20px;">I.</span> range</li>
                                    <li><span style="display:inline-block; width:20px;">J.</span> reasons</li>
                                </ul>

                            </div>

                        </div>

                        <br>
                        <div
                            style="border-radius:8px; padding:30px; line-height:2.5; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                The characteristics of wise reasoning
                            </h3>

                            Igor Grossmann and colleagues have established four characteristics which enable us to make
                            wise decisions. It is important to have a certain degree of

                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">31</span>

                            <select name="q31"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">31</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            regarding the extent of our knowledge, and to take into account

                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">32</span>

                            <select name="q32"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">32</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            which may not be the same as our own. We should also be able to take a broad

                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">33</span>

                            <select name="q33"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">33</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            of any situation. Another key characteristic is being aware of the likelihood of alterations
                            in the way that people relate to each other.

                            Grossmann also believes that it is better to regard scenarios with

                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">34</span>

                            <select name="q34"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">34</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            . By avoiding the first-person perspective, we focus more on

                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">35</span>

                            <select name="q35"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">35</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            and on other moral ideals, which in turn leads to wiser decision-making.

                        </div>
                    </div>



                    <div class="questions-section">
                        <h2 class="questions-title">Questions 35–40</h2>
                        <p class="instructions">Do the following statements agree with the information given in
                            Reading Passage 3?</p>
                        <p class="instructions">In boxes 1-8 on your answer sheet, choose</p>
                        <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with
                            the
                            information</p>
                        <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts
                            the
                            information</p>
                        <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no
                            information
                            on
                            this</p>
                        <br>

                        <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif; line-height:1.5;">

                            <!-- Question 36 -->
                            <div class="mc-question">
                                <p><strong>36.</strong> Students participating in the job prospects experiment could
                                    choose one of two perspectives to take.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q36" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q36" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q36" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q36" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 37 -->
                            <div class="mc-question">
                                <p><strong>37.</strong> Participants in the couples experiment were aware that they were
                                    taking part in a study about wise reasoning.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q37" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q37" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q37" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q37" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 38 -->
                            <div class="mc-question">
                                <p><strong>38.</strong> In the couples experiments, the length of the couples'
                                    relationships had an impact on the results.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q38" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q38" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q38" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q38" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 39 -->
                            <div class="mc-question">
                                <p><strong>39.</strong> In both experiments, the participants who looked at the
                                    situation from a more detached viewpoint tended to make wiser decisions.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q39" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q39" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q39" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q39" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 40 -->
                            <div class="mc-question">
                                <p><strong>40.</strong> Grossmann believes that a person's wisdom is determined by their
                                    intelligence to only a very limited extent.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q40" value="TRUE"> TRUE</label>
                                    <label><input type="radio" name="q40" value="FALSE"> FALSE</label>
                                    <label><input type="radio" name="q40" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q40" value="" style="display: none;"
                                            checked>
                            </div>

                        </div>
                    </div>



                </div><!-- end Part 2 Questions -->


                <br>
                <!-- Part 3 Questions -->


                <!-- Part 4 Questions (placeholder) -->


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
            ["q25a", "q26a"],
            ["q25b", "q26b"],
            ["q25c", "q26c"],
            ["q25d", "q26d"],
            ["q25e", "q26e"],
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
        limitCheckboxSelection("q25-options", 2);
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
