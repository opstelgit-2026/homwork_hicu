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


                        <div class="passage-title">How tennis rackets have changed</div>
                        <div class="passage-text">

                            <p>In 2016, the British professional tennis player Andy Murray was ranked as the world's
                                number one. It was an incredible achievement by any standard - made even more remarkable
                                by the fact that he did this during a period considered to be one of the strongest in
                                the sport's history, competing against the likes of Rafael Nadal, Roger Federer and
                                Novak Djokovic, to name just a few. Yet five years previously, he had been regarded as a
                                talented outsider who entered but never won the major tournaments.</p>

                            <p>Of the changes that account for this transformation, one was visible and widely
                                publicised: in 2011, Murray invited former number one player Ivan Lendl onto his
                                coaching team - a valuable addition that had a visible impact on the player's playing
                                style. Another change was so subtle as to pass more or less unnoticed. Like many
                                players, Murray has long preferred a racket that consists of two types of string: one
                                for the mains (verticals) and another for the crosses (horizontals). While he continued
                                to use natural string in the crosses, in 2012 he switched to a synthetic string for the
                                mains. A small change, perhaps, but its importance should not be underestimated.</p>

                            <p>The modification that Murray made is just one of a number of options available to players
                                looking to tweak their rackets in order to improve their games. "Touring professionals
                                have their rackets customised to their specific needs," says Colin Triplow, a UK-based
                                professional racket stringer. "It's a highly important part of performance
                                maximisation." Consequently, the specific rackets used by the world's elite are not
                                actually readily available to the public; rather, each racket is individually made to
                                suit the player who uses it. Take the US professional tennis players Mike and Bob Bryan,
                                for example: "We're very particular with our racket specifications," they say. "All our
                                rackets are sent from our manufacturer to Tampa, Florida, where our frames go through
                                a... thorough customisation process." They explain how they have adjusted not only
                                racket length, but even experimented with different kinds of paint. The rackets they use
                                now weigh more than the average model and also have a denser string pattern (i.e. more
                                crosses and mains).</p>

                            <p>The primary reason for these modifications is simple: as the line between winning and
                                losing becomes thinner and thinner, even these slight changes become more and more
                                important. As a result, players and their teams are becoming increasingly creative with
                                the modifications to their rackets as they look to maximise their competitive advantage.
                            </p>

                            <p>Racket modifications mainly date back to the 1970s, when the amateur German tennis player
                                Werner Fischer started playing with the so-called spaghetti-strung racket. It created a
                                string bed that generated so much topspin that it was quickly banned by the
                                International Tennis Federation. However, within a decade or two, racket modification
                                became a regularity. Today it is, in many ways, an aspect of the game that is equal in
                                significance to nutrition or training.</p>

                            <p>Modifications can be divided into two categories: those to the string bed and those to
                                the racket frame. The former is far more common than the latter: the choice of the
                                strings and the tension with which they are installed is something that nearly all
                                professional players experiment with. They will continually change it depending on
                                various factors including the court surface, climatic conditions, and game styles. Some
                                will even change it depending on how they feel at the time.</p>

                            <p>At one time, all tennis rackets were strung with natural gut made from the outer layer of
                                sheep or cow intestines. This all changed in the early 1990s with the development of
                                synthetic strings that were cheaper and more durable. They are made from three
                                materials: nylon (relatively durable and affordable), Kevlar (too stiff to be used
                                alone) or co-polyester (polyester combined with additives that enhance its performance).
                                Even so, many professional players continue to use a "hybrid set-up", where a
                                combination of both synthetic and natural strings are used.</p>

                            <p>Of the synthetics, co-polyester is by far the most widely used. It's a perfect fit for
                                the style of tennis now played, where players tend to battle it out from the back of the
                                court rather than coming to the net. Studies indicate that the average spin from a
                                co-polyester string is 25% greater than that from natural string or other synthetics. In
                                a sense, the development of co-polyester strings has revolutionised the game.</p>

                            <p>However, many players go beyond these basic adjustments to the strings and make changes
                                to the racket frame itself. For example, much of the serving power of US professional
                                player Pete Sampras was attributed to the addition of four to five lead weights onto his
                                rackets, and today many professionals have the weight adjusted during the manufacturing
                                process.</p>

                            <p>Other changes to the frame involve the handle. Players have individual preferences for
                                the shape of the handle and some will have the handle of one racket moulded onto the
                                frame of a different racket. Other players make different changes. The professional
                                Portuguese player Gonçalo Oliveira replaced the original grips of his rackets with
                                something thinner because they had previously felt uncomfortable to hold.</p>

                            <p>Racket customisation and modification have pushed the standards of the game to greater
                                levels that few could have anticipated in the days of natural strings and heavy, wooden
                                frames, and it's exciting to see what further developments there will be in the future.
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
                        <div class="passage-title">The pirates of the ancient Mediterranean</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            In the first and second millennia BCE, pirates sailed around the Mediterranean, attacking
                            ships and avoiding pursuers</p>
                        <div class="passage-text">
                            <br>
                            <h3>A</h3>
                            <p>When one mentions pirates, an image springs to most people's minds of a crew of misfits,
                                daredevils and adventurers in command of a tall sailing ship in the Caribbean Sea. Yet
                                from the first to the third millennium BCE, thousands of years before these
                                swashbucklers began spreading fear across the Caribbean, pirates prowled the
                                Mediterranean, raiding merchant ships and threatening vital trade routes. However,
                                despite all efforts and the might of various ancient states, piracy could not be
                                stopped. The situation remained unchanged for thousands of years. Only when the pirates
                                directly threatened the interests of ancient Rome did the Roman Republic organise a
                                massive fleet to eliminate piracy. Under the command of the Roman general Pompey, Rome
                                eradicated piracy, transforming the Mediterranean into "Mare Nostrum" (Our Sea).</p>

                            <h3>B</h3>
                            <p>Although piracy in the Mediterranean is first recorded in ancient Egypt during the reign
                                of Pharaoh Amenhotep III (c 1390-1353 BCE), it is reasonable to assume it predated this
                                powerful civilisation. This is partly due to the great importance the Mediterranean held
                                at this time, and partly due to its geography. While the Mediterranean region is
                                predominantly fertile, some parts are rugged and hilly, even mountainous. In the ancient
                                times, the inhabitants of these areas relied heavily on marine resources, including fish
                                and salt. Most had their own boats, possessed good seafaring skills, and unsurpassed
                                knowledge of the local coastline and sailing routes. Thus, it is not surprising that
                                during hardships, these men turned to piracy. Geography itself further benefited the
                                pirates, with the numerous coves along the coast providing places for them to hide their
                                boats and strike undetected. Before the invention of ocean-going caravels* in the 15th
                                century, ships could not easily cross long distances over open water. Thus, in the
                                ancient world most were restricted to a few well-known navigable routes that followed
                                the coastline. Caught in a trap, a slow merchant ship laden with goods had no other
                                option but to surrender. In addition, knowledge of the local area helped the pirates to
                                avoid retaliation once a state fleet arrived.</p>

                            <h3>C</h3>
                            <p>One should also add that it was not unknown in the first and second millennia BCE for
                                governments to resort to pirates' services, especially during wartime, employing their
                                skills and numbers against their opponents. A pirate fleet would serve in the first wave
                                of attack, preparing the way for the navy. Some of the regions were known for providing
                                safe harbours to pirates, who, in return, boosted the local economy.</p>

                            <h3>D</h3>
                            <p>The first known record of a named group of Mediterranean pirates, made during the rule of
                                ancient Egyptian Pharaoh Akhenaten (c 1353-1336 BCE), was in the Amarna Letters. These
                                were extracts of diplomatic correspondence between the pharaoh and his allies, and
                                covered many pressing issues, including piracy. It seems the pharaoh was troubled by two
                                distinct pirate groups, the Lukka and the Sherden. Despite the Egyptian fleet's best
                                efforts, the pirates continued to cause substantial disruption to regional commerce. In
                                the letters, the king of Alashiya (modern Cyprus) rejected Akhenaten's claims of a
                                connection with the Lukka (based in modern-day Turkey). The king assured Akhenaten he
                                was prepared to punish any of his subjects involved in piracy.</p>

                            <h3>E</h3>
                            <p>The ancient Greek world's experience of piracy was different from that of Egyptian
                                rulers. While Egypt's power was land-based, the ancient Greeks relied on the
                                Mediterranean in almost all aspects of life, from trade to warfare. Interestingly, in
                                his works the Iliad and the Odyssey, the ancient Greek writer Homer not only condones,
                                but praises the lifestyle and actions of pirates. The opinion remained unchanged in the
                                following centuries. The ancient Greek historian Thucydides, for instance, glorified
                                pirates' daring attacks on ships or even cities. For Greeks, piracy was a part of
                                everyday life. Even high-ranking members of the state were not beyond engaging in such
                                activities. According to the Greek orator Demosthenes, in 355 BCE, Athenian ambassadors
                                made a detour from their official travel to capture a ship sailing from Egypt, taking
                                the wealth found onboard for themselves! The Greeks' liberal approach towards piracy
                                does not mean they always tolerated it, but attempts to curtail piracy were hampered by
                                the large number of pirates operating in the Mediterranean.</p>

                            <h3>F</h3>
                            <p>The rising power of ancient Rome required the Roman Republic to deal with piracy in the
                                Mediterranean. While piracy was a serious issue for the Republic, Rome profited greatly
                                from its existence. Pirate raids provided a steady source of slaves, essential for
                                Rome's agriculture and mining industries. But this arrangement could work only while the
                                pirates left Roman interests alone. Pirate attacks on grain ships, which were essential
                                to Roman citizens, led to angry voices in the Senate, demanding punishment of the
                                culprits. Rome, however, did nothing, further encouraging piracy. By the 1st century
                                BCE, emboldened pirates kidnapped prominent Roman dignitaries, asking for a large ransom
                                to be paid. Their most famous hostage was none other than Julius Caesar, captured in 75
                                BCE.</p>

                            <h3>G</h3>
                            <p>By now, Rome was well aware that pirates had outlived their usefulness. The time had come
                                for concerted action. In 67 BCE, a new law granted Pompey vast funds to combat the
                                Mediterranean menace. Taking personal command, Pompey divided the entire Mediterranean
                                into 13 districts, assigning a fleet and commander to each. After cleansing one district
                                of pirates, the fleet would join another in the next district. The process continued
                                until the entire Mediterranean was free of pirates. Although thousands of pirates died
                                at the hands of Pompey's troops, as a long-term solution to the problem, many more were
                                offered land in fertile areas located far from the sea. Instead of a maritime menace,
                                Rome got productive farmers that further boosted its economy.</p>
                            <br>
                            <hr>
                            <h3>Glossary</h3>
                            <p>
                                * caravel: a small, highly manoeuvrable sailing ship developed by the Portuguese
                            </p>
                            <br>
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


                                <div class="passage-title">The persistence and peril of misinformation</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Brian Southwell looks at how human brains verify information and discusses some of
                                    the challenges of battling widespread falsehoods</p>
                                <div class="passage-text">

                                    <p>Misinformation - both deliberately promoted and accidentally shared - is perhaps
                                        an inevitable part of the world in which we live, but it is not a new
                                        problem.People likely have lied to one another for roughly as long as verbal
                                        communication has existed.Deceiving others can offer an apparent opportunity to
                                        gain strategic advantage, to motivate others to action, or even to protect
                                        interpersonal bonds.Moreover, people inadvertently have been sharing inaccurate
                                        information with one another for thousands of years.</p>

                                    <p>However, we currently live in an era in which technology enables information to
                                        reach large audiences distributed across the globe, and thus the potential for
                                        immediate and widespread effects from misinformation now looms larger than in
                                        the past.Yet the means to correct misinformation might, over time, be found in
                                        those same patterns of mass communication and of the facilitated spread of
                                        information.
                                    </p>

                                    <p>The main worry regarding misinformation is its potential to unduly influence
                                        attitudes and behavior, leading people to think and act differently than they
                                        would if they were correctly informed, as suggested by the research teams of
                                        Stephan Lewandowsky of the University of Bristol and Elizabeth Marsh of Duke
                                        University, among others.In other words, we worry that misinformation might lead
                                        people to hold misperceptions (or false beliefs) and that these misperceptions,
                                        especially when they occur among large groups of people, may have detrimental,
                                        downstream consequences for health, social harmony, and the political climate.
                                    </p>

                                    <p>At least three observations related to misinformation in the contemporary
                                        mass-media environment warrant the attention of researchers, policy makers, and
                                        really everyone who watches television, listens to the radio, or reads
                                        information online.First of all, people who encounter misinformation tend to
                                        believe it, at least initially.Secondly, electronic and print media often do not
                                        block many types of misinformation before it appears in content available to
                                        large audiences.Thirdly, countering misinformation once it has enjoyed wide
                                        exposure can be a resource-intensive effort.
                                    </p>

                                    <p>Knowing what happens when people initially encounter misinformation holds
                                        tremendous importance for estimating the potential for subsequent
                                        problems.Although it is fairly routine for individuals to come across
                                        information that is false, the question of exactly how - and when - we mentally
                                        label information as true or false has garnered philosophical debate.The dilemma
                                        is neatly summarized by a contrast between how the 17th-century philosophers
                                        René Descartes and Baruch Spinoza described human information engagement, with
                                        conflicting predictions that only recently have been empirically tested in
                                        robust ways.Descartes argued that a person only accepts or rejects information
                                        after considering its truth or falsehood; Spinoza argued that people accept all
                                        encountered information (or misinformation) by default and then subsequently
                                        verify or reject it through a separate cognitive process.In recent decades,
                                        empirical evidence from the research teams of Erik Asp of the University of
                                        Chicago and Daniel Gilbert at Harvard University, among others, has supported
                                        Spinoza's account: people appear to encode all new information as if it were
                                        true, even if only momentarily, and later tag the information as being either
                                        true or false, a pattern that seems consistent with the observation that mental
                                        resources for skepticism physically reside in a different part of the brain than
                                        the resources used in perceiving and encoding.</p>

                                    <p>What about our second observation that misinformation often can appear in
                                        electronic or print media without being preemptively blocked?In support of this,
                                        one might consider the nature of regulatory structures in the United States:
                                        regulatory agencies here tend to focus on post hoc detection of broadcast
                                        information.Organizations such as the Food and Drug Administration (FDA) offer
                                        considerable monitoring and notification functions, but these roles typically do
                                        not involve preemptive censoring.The FDA oversees direct-to-consumer
                                        prescription drug advertising, for example, and has developed mechanisms such as
                                        the "Bad Ad" program, through which people can report advertising in apparent
                                        violation of FDA guidelines on drug risks.Such programs, although laudable and
                                        useful, do not keep false advertising off the airwaves.In addition, even
                                        misinformation that is successfully corrected can continue to affect attitudes..
                                    </p>

                                    <p>This leads us to our third observation: a campaign to correct misinformation,
                                        even if rhetorically compelling, requires resources and planning to accomplish
                                        necessary reach and frequency.For corrective campaigns to be persuasive,
                                        audiences need to be able to comprehend them, which requires either effort to
                                        frame messages in ways that are accessible or effort to educate and sensitize
                                        audiences to the possibility of misinformation.That some audiences might be
                                        unaware of the potential for misinformation also suggests the utility of media
                                        literacy efforts as early as elementary school.Even with journalists and
                                        scholars pointing to the phenomenon of "fake news", people do not distinguish
                                        between demonstrably false stories and those based in fact when scanning and
                                        processing written information.</p>

                                    <p>We live at a time when widespread misinformation is common.Yet at this time many
                                        people also are passionately developing potential solutions and remedies.The
                                        journey forward undoubtedly will be a long and arduous one.Future remedies will
                                        require not only continued theoretical consideration but also the development
                                        and maintenance of consistent monitoring tools - and a recognition among fellow
                                        members of society that claims which find prominence in the media that are
                                        insufficiently based in scientific consensus and social reality should be
                                        countered.Misinformation arises as a result of human fallibility and human
                                        information needs.To overcome the worst effects of the phenomenon, we will need
                                        coordinated efforts over time, rather than any singular one-time panacea we
                                        could hope to offer.
                                    </p>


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
                            <h2 class="questions-title">Questions 1–7</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 1-7 on your answer sheet, choose.</p>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span>if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if there is no information on
                                this</p>
                            <br>

                            <div style="margin-top:20px;">
                                <div class="mc-question" id="field-q1">
                                    <p class="q-text"><span style="font-weight:700;">1.</span> &nbsp; People had
                                        expected Andy Murray to become the world's top tennis player for at least five
                                        years before 2016.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q1" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q1"
                                                value="" checked></label>
                                        <label><input type="radio" name="q1" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q1" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q2">
                                    <p class="q-text"><span style="font-weight:700;">2.</span> &nbsp; The change that
                                        Andy Murray made to his rackets attracted a lot of attention.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q2" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q2"
                                                value="" checked></label>
                                        <label><input type="radio" name="q2" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q2" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q3">
                                    <p class="q-text"><span style="font-weight:700;">3.</span> &nbsp; Most of the
                                        world's top players take a professional racket stringer on tour with them.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q3" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q3"
                                                value="" checked></label>
                                        <label><input type="radio" name="q3" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q3" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q4">
                                    <p class="q-text"><span style="font-weight:700;">4.</span> &nbsp; Mike and Bob
                                        Bryan use rackets that are light in comparison to the majority of rackets.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q4" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q4"
                                                value="" checked></label>
                                        <label><input type="radio" name="q4" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q4" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q5">
                                    <p class="q-text"><span style="font-weight:700;">5.</span> &nbsp; Werner Fischer
                                        played with a spaghetti-strung racket that he designed himself.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q5" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q5"
                                                value="" checked></label>
                                        <label><input type="radio" name="q5" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q5" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q6">
                                    <p class="q-text"><span style="font-weight:700;">6.</span> &nbsp;The weather can
                                        affect how professional players adjust the strings on their rackets.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q6" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q6"
                                                value="" checked></label>
                                        <label><input type="radio" name="q6" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q6" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q7">
                                    <p class="q-text"><span style="font-weight:700;">7.</span> &nbsp; It was believed
                                        that the change Pete Sampras made to his rackets contributed to his strong
                                        serve.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q7" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q7"
                                                value="" checked></label>
                                        <label><input type="radio" name="q7" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q7" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                            </div>
                        </div>



                        <div class="questions-section">
                            <h2 class="questions-title">Questions 8–13</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose ONE WORD ONLY from the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes 8-13 on your answer sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">The
                                tennis racket and how it has changed</div>


                            <div style="margin-top:20px;">
                                <div class="form-field" id="field-q9">
                                    <label>Mike and Bob Bryan made changes to the types of
                                        &nbsp;<strong>8</strong><input type="text" id="q8" name="q8"
                                            class="answer-box"> each
                                        used on their racket frames.</label>
                                </div>
                                <div class="form-field" id="field-q10">
                                    <label>Players were not allowed to use the spaghetti-strung racket because of the
                                        amount of
                                        &nbsp;<strong>9</strong><input type="text" id="q9" name="q9"
                                            class="answer-box"> each
                                        it created.</label>
                                </div>
                                <div class="form-field" id="field-q10">
                                    <label>Changes to rackets can be regarded as being as important as players' diets or
                                        the
                                        &nbsp;<strong>10</strong><input type="text" id="q10" name="q10"
                                            class="answer-box"> they do.</label>
                                </div>
                                <div class="form-field" id="field-q11">
                                    <label>All rackets used to have natural strings made from the
                                        &nbsp;<strong>11</strong><input type="text" id="q11" name="q11"
                                            class="answer-box"> each
                                        of animals.</label>
                                </div>
                                <div class="form-field" id="field-q12">
                                    <label>Pete Sampras had metal
                                        &nbsp;<strong>12</strong><input type="text" id="q12" name="q12"
                                            class="answer-box"> each
                                        put into the frames of his rackets.</label>
                                </div>
                                <div class="form-field" id="field-q13">
                                    <label>Gonçalo Oliveira changed the
                                        &nbsp;<strong>13</strong><input type="text" id="q13" name="q13"
                                            class="answer-box"> on his racket handles.</label>
                                </div>
                                <br>
                            </div>
                        </div>
                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-19</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs, A-G?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-G</strong>,in boxes
                                <strong>14-19</strong> on your answer sheet.?
                            </p>
                            <p style="font-size: 16px;margin-bottom: 10px;"> <strong>NB</strong> You may use any letter
                                more than once.</p>

                            <div style="margin-top:30px;">
                                <div class="tf-question" id="field-q14">
                                    <p class="q-text"><strong>14</strong> &nbsp; a reference to a denial of involvement
                                        in piracy.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q14" value="A">A</label>
                                        <label style="display: none;"><input type="radio" name="q14"
                                                value="" checked></label>
                                        <label><input type="radio" name="q14" value="B">B</label>
                                        <label><input type="radio" name="q14" value="C">C</label>
                                        <label><input type="radio" name="q14" value="D">D</label>
                                        <label><input type="radio" name="q14" value="E">E</label>
                                        <label><input type="radio" name="q14" value="F">F</label>
                                        <label><input type="radio" name="q14" value="G">G</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q15">
                                    <p class="q-text"><strong>15</strong> &nbsp; details of how a campaign to eradicate
                                        piracy was carried out.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q15" value="A">A</label>
                                        <label><input type="radio" name="q15" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q15"
                                                value="" checked></label>
                                        <label><input type="radio" name="q15" value="C">C</label>
                                        <label><input type="radio" name="q15" value="D">D</label>
                                        <label><input type="radio" name="q15" value="E">E</label>
                                        <label><input type="radio" name="q15" value="F">F</label>
                                        <label><input type="radio" name="q15" value="G">G</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q16">
                                    <p class="q-text"><strong>16</strong> &nbsp; a mention of the circumstances in
                                        which states in the ancient world would make use of pirates.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q16" value="A">A</label>
                                        <label><input type="radio" name="q16" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q16"
                                                value="" checked></label>
                                        <label><input type="radio" name="q16" value="C">C</label>
                                        <label><input type="radio" name="q16" value="D">D</label>
                                        <label><input type="radio" name="q16" value="E">E</label>
                                        <label><input type="radio" name="q16" value="F">F</label>
                                        <label><input type="radio" name="q16" value="G">G</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q17">
                                    <p class="q-text"><strong>17</strong> &nbsp; a reference to how people today
                                        commonly view pirates.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q17" value="A">A</label>
                                        <label><input type="radio" name="q17" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q17"
                                                value="" checked></label>
                                        <label><input type="radio" name="q17" value="C">C</label>
                                        <label><input type="radio" name="q17" value="D">D</label>
                                        <label><input type="radio" name="q17" value="E">E</label>
                                        <label><input type="radio" name="q17" value="F">F</label>
                                        <label><input type="radio" name="q17" value="G">G</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q18">
                                    <p class="q-text"><strong>18</strong> &nbsp; an explanation of how some people were
                                        encouraged not to return to piracy
                                        .</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q18" value="A">A</label>
                                        <label><input type="radio" name="q18" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q18"
                                                value="" checked></label>
                                        <label><input type="radio" name="q18" value="C">C</label>
                                        <label><input type="radio" name="q18" value="D">D</label>
                                        <label><input type="radio" name="q18" value="E">E</label>
                                        <label><input type="radio" name="q18" value="F">F</label>
                                        <label><input type="radio" name="q18" value="G">G</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q19">
                                    <p class="q-text"><strong>19</strong> &nbsp; Ia mention of the need for many
                                        sailing
                                        vessels to stay relatively close to land.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q19" value="A">A</label>
                                        <label><input type="radio" name="q19" value="B">B</label>
                                        <label><input type="radio" name="q19" value="C">C</label>
                                        <label style="display: none;"><input type="radio" name="q19"
                                                value="" checked></label>
                                        <label><input type="radio" name="q19" value="D">D</label>
                                        <label><input type="radio" name="q19" value="E">E</label>
                                        <label><input type="radio" name="q19" value="F">F</label>
                                        <label><input type="radio" name="q19" value="G">G</label>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 20 and 21</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    20-21. Which TWO of the following statements does the writer make about inhabitants
                                    of the Mediterranean region in the ancient world?
                                </p>

                                <div id="q20-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q20a" name="q20" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q21a" name="q21" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q20" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q21" value="" checked
                                            style="display: none;">

                                        A. They often used stolen vessels to carry out pirate attacks.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q20b" name="q20" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q21b" name="q21" value="B"
                                            style="display: none;">
                                        B. They managed to escape capture by the authorities because they knew the area
                                        so well.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q20c" name="q20" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q21c" name="q21" value="C"
                                            style="display: none;">
                                        C. They paid for information about the routes merchant ships would take.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q20d" name="q20" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q21d" name="q21" value="D"
                                            style="display: none;">
                                        D.They depended more on the sea for their livelihood than on farming.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q20e" name="q20" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q21e" name="q21" value="E"
                                            style="display: none;">
                                        E. They stored many of the goods taken in pirate attacks in coves along the
                                        coastline.
                                    </label>

                                </div>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 22 and 23</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    22-23. Which TWO of the following statements does the writer make about piracy and
                                    ancient Greece?
                                </p>

                                <div id="q22-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q22a" name="q22" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q23a" name="q23" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q22" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q23" value="" checked
                                            style="display: none;">
                                        A. The state estimated that very few people were involved in piracy.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q22b" name="q22" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q23b" name="q23" value="B"
                                            style="display: none;">
                                        B. Attitudes towards piracy changed shortly after the lliad and the Odyssey were
                                        written.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q22c" name="q22" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q23c" name="q23" value="C"
                                            style="display: none;">
                                        C. Important officials were known to occasionally take part in piracy.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q22d" name="q22" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q23d" name="q23" value="D"
                                            style="display: none;">
                                        D. Every citizen regarded pirate attacks on cities as unacceptable.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q22e" name="q22" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q23e" name="q23" value="E"
                                            style="display: none;">
                                        E. A favourable view of piracy is evident in certain ancient Greek texts.
                                    </label>

                                </div>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 24-26</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Write your answers in boxes
                                <strong>24-26</strong> on your answer sheet.
                            </p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Ancient Rome and piracy</div>


                            <div style="margin-top:20px;line-height:2.5;" class="form-field" id="field-q9">
                                <label>
                                    Piracy was an issue ancient Rome had to deal with, but it also brought some benefits
                                    for Rome.
                                    For example, pirates supplied slaves that were important for Rome's industries.
                                    However,
                                    attacks on vessels transporting
                                    <strong>24</strong>
                                    <input type="text" id="q24" name="q24" class="answer-box">
                                    to Rome resulted in calls for


                                    <strong>25</strong>
                                    <input type="text" id="q25" name="q25" class="answer-box">
                                    for the pirates responsible. Nevertheless, piracy continued, with some pirates
                                    demanding a


                                    <strong>26</strong>
                                    <input type="text" id="q26" name="q26" class="answer-box">
                                    for the return of the Roman officials they captured.
                                </label>
                            </div>
                            <br>
                        </div><!-- end Part 2 Questions -->
                    </div><!-- end questions-wrapper -->
                    <div class="part-content" data-part="3">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 27-30</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">27. What point does the writer make
                                    about misinformation in the first paragraph?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q27a" name="q27" value="A"> A.
                                        Misinformation is a relatively recent phenomenon.
                                        <input type="radio" name="q27" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q27b" name="q27" value="B"> B. Some
                                        people find it easy to identify misinformation.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q27c" name="q27" value="C"> C.
                                        Misinformation changes as it is passed from one person to another.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q27d" name="q27" value="D"> D. There
                                        may be a number of reasons for the spread of misinformation.
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">28. What does the writer say about
                                    the role of technology?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q28a" name="q28" value="A"> A. It
                                        may at some point provide us with a solution to misinformation.
                                        <input type="radio" name="q28" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q28b" name="q28" value="B"> B. It
                                        could fundamentally alter the way in which people regard information.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q28c" name="q28" value="C"> C. It
                                        has changed the way in which organisations use misinformation.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q28d" name="q28" value="D"> D. It
                                        has made it easier for people to check whether information is accurate.
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">29. What is the writer doing in the
                                    fourth paragraph?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q29a" name="q29" value="A"> A.
                                        comparing the different opinions people have of misinformation
                                        <input type="radio" name="q29" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q29b" name="q29" value="B"> B.
                                        explaining how the effects of misinformation have changed over time
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q29c" name="q29" value="C"> C.
                                        outlining which issues connected with misinformation are significant today
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q29d" name="q29" value="D"> D.
                                        describing the attitude of policy makers towards misinformation in the media
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">30. What point does the writer make
                                    about regulation in the USA?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q30a" name="q30" value="A"> A. The
                                        guidelines issued by the FDA need to be simplified.
                                        <input type="radio" name="q30" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q30b" name="q30" value="B"> B.
                                        Regulation does not affect people's opinions of new prescription drugs.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q30c" name="q30" value="C"> C. The
                                        USA has more regulatory bodies than most other countries.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q30d" name="q30" value="D"> D.
                                        Regulation fails to prevent misinformation from appearing in the media.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 31-36</h2>
                            <p style="margin-bottom: 10px;">Complete the summary using the list of words or phrases
                                below.</p>
                            <p>Choose the correct letter, <strong>A-J</strong>, in boxes <strong>31-36</strong> on your
                                answer sheet.</p>

                            <div style="margin-top:25px;">
                                <div class="option-wrapper">
                                    <div class="option-box">
                                        A. constant conflict<br>
                                        B. additional evidence<br>
                                        C. different locations<br>
                                        D. experimental subjects<br>
                                        E. short period<br>
                                        F. extreme distrust<br>
                                        G. frequent exposure<br>
                                        H. mental operation<br>
                                        I. dubious reason<br>
                                        J. different ideas
                                    </div>
                                </div>

                                <h4 style="text-align: center;margin-bottom:25px;">What happens when people encounter
                                    misinformation?</h4>

                                <p class="text">
                                    Although people have <strong>31</strong>
                                    <select class="select" name="q31" id="q31">
                                        <option value="">31</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    to misinformation, there is debate about precisely how and when we label something
                                    as true or untrue.
                                    The philosophers Descartes and Spinoza had <strong>32</strong>
                                    <select class="select" name="q32" id="q32">
                                        <option value="">32</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    about how people engage with information.
                                     While Descartes believed that people accept or reject information after considering whether it is true or not, Spinoza argued that people accepted all information they encountered (and by default misinformation) and did not verify or reject it until afterwards.
                                </p>

                                <p class="text">
                                    Moreover, Spinoza believed that a distinct <strong>33</strong>
                                    <select class="select" name="q33" id="q33">
                                        <option value="">33</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    is involved in these stages. Recent research has provided <strong>34</strong>
                                    <select class="select" name="q34" id="q34">
                                        <option value="">34</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    for Spinoza's theory and it would appear that people accept all encountered
                                    information as if it were true, even if this is for an extremely <strong>35</strong>
                                    <select class="select" name="q35" id="q35">
                                        <option value="">35</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    , and do not label the information as true or false until later. This is consistent
                                    with the fact that the resources are in <strong>36</strong>
                                    <select class="select" name="q36" id="q36">
                                        <option value="">36</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                    </select>
                                    in the brain.
                                </p>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 37-40</h2>

                            <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the
                                writer in Reading <strong>Passage 3</strong>?</p>
                            <p style="margin-bottom: 10px;">In boxes <strong>37-40</strong> on your answer sheet,
                                choose.</p>
                            <p class="statement"><span class="highlight">YES</span>if the statement agrees with the claims of the writer</p>
                            <p class="statement"><span class="highlight">NO</span>if the statement contradicts the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if it is impossible to say what the writer thinks about this</p>
                            <br>


                            <div style="margin-top:25px;">
                                <div class="mc-question" id="field-q37">
                                    <p class="q-text"><span style="font-weight:700;">37.</span> &nbsp;Campaigns
                                        designed to correct misinformation will fail to achieve their purpose if people
                                        are unable to understand them.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q37" value="YES">YES .</label>
                                        <label style="display: none;"><input type="radio" name="q37"
                                                value="" checked></label>
                                        <label><input type="radio" name="q37" value="NO">NO .</label>
                                        <label><input type="radio" name="q37" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q38">
                                    <p class="q-text"><span style="font-weight:700;">38.</span> &nbsp; Attempts to
                                        teach elementary school students about misinformation have been opposed.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q38" value="YES">YES .</label>
                                        <label style="display: none;"><input type="radio" name="q38"
                                                value="" checked></label>
                                        <label><input type="radio" name="q38" value="NO">NO .</label>
                                        <label><input type="radio" name="q38" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q39">
                                    <p class="q-text"><span style="font-weight:700;">39.</span> &nbsp; It may be possible to overcome the problem of misinformation in a relatively short period.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q39" value="YES">YES .</label>
                                        <label style="display: none;"><input type="radio" name="q39"
                                                value="" checked></label>
                                        <label><input type="radio" name="q39" value="NO">NO .</label>
                                        <label><input type="radio" name="q39" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q40">
                                    <p class="q-text"><span style="font-weight:700;">40.</span> &nbsp; The need to keep up with new information is hugely exaggerated in today's world.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q40" value="YES">YES .</label>
                                        <label style="display: none;"><input type="radio" name="q40"
                                                value="" checked></label>
                                        <label><input type="radio" name="q40" value="NO">NO .</label>
                                        <label><input type="radio" name="q40" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                            </div>

                            <br>

                        </div><!-- end Part 2 Questions -->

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
            <button class="nav-arrow" id="prev-btn" type="button">←</button>
            <button class="nav-arrow" id="next-btn" type="button">→</button>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const syncPairs = [
            ["q20a", "q21a"],
            ["q20b", "q21b"],
            ["q20c", "q21c"],
            ["q20d", "q21d"],
            ["q20e", "q21e"],
            ["q22a", "q23a"],
            ["q22b", "q23b"],
            ["q22c", "q23c"],
            ["q22d", "q23d"],
            ["q22e", "q23e"]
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
        limitCheckboxSelection("q20-options", 2);
        limitCheckboxSelection("q22-options", 2);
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
