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


                        <div class="passage-title">The Dead Sea Scrolls</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>In late 1946 or early 1947, three Bedouin teenagers were tending their goats and sheep
                                near the ancient settlement of Qumran, located on the northwest shore of the Dead Sea in
                                what is now known as the West Bank. One of these young shepherds tossed a rock into an
                                opening on the side of a cliff and was surprised to hear a shattering sound. He and his
                                companions later entered the cave and stumbled across a collection of large clay jars,
                                seven of which contained scrolls with writing on them. The teenagers took the seven
                                scrolls to a nearby town where they were sold for a small sum to a local antiquities
                                dealer. Word of the find spread, and Bedouins and archaeologists eventually unearthed
                                tens of thousands of additional scroll fragments from 10 nearby caves; together they
                                make up between 800 and 900 manuscripts. It soon became clear that this was one of the
                                greatest archaeological discoveries ever made.</p>

                            <p>The origin of the Dead Sea Scrolls, which were written around 2,000 years ago between 150
                                BCE and 70 CE, is still the subject of scholarly debate even today. According to the
                                prevailing theory, they are the work of a population that inhabited the area until Roman
                                troops destroyed the settlement around 70 CE. The area was known as Judea at that time,
                                and the people are thought to have belonged to a group called the Essenes, a devout
                                Jewish sect.</p>

                            <p>The majority of the texts on the Dead Sea Scrolls are in Hebrew, with some fragments
                                written in an ancient version of its alphabet thought to have fallen out of use in the
                                fifth century BCE. But there are other languages as well. Some scrolls are in Aramaic,
                                the language spoken by many inhabitants of the region from the sixth century BCE to the
                                siege of Jerusalem in 70 CE. In addition, several texts feature translations of the
                                Hebrew Bible into Greek.</p>

                            <p>The Dead Sea Scrolls include fragments from every book of the Old Testament of the Bible
                                except for the Book of Esther. The only entire book of the Hebrew Bible preserved among
                                the manuscripts from Qumran is Isaiah; this copy, dated to the first century BCE, is
                                considered the earliest biblical manuscript still in existence. Along with biblical
                                texts, the scrolls include documents about sectarian regulations and religious writings
                                that do not appear in the Old Testament.</p>

                            <p>The writing on the Dead Sea Scrolls is mostly in black or occasionally red ink, and the
                                scrolls themselves are nearly all made of either parchment (animal skin) or an early
                                form of paper called 'papyrus'. The only exception is the scroll numbered 3Q15, which
                                was created out of a combination of copper and tin. Known as the Copper Scroll, this
                                curious document features letters chiselled onto metal - perhaps, as some have
                                theorized, to better withstand the passage of time. One of the most intriguing
                                manuscripts from Qumran, this is a sort of ancient treasure map that lists dozens of
                                gold and silver caches. Using an unconventional vocabulary and odd spelling, it
                                describes 64 underground hiding places that supposedly contain riches buried for
                                safekeeping. None of these hoards have been recovered, possibly because the Romans
                                pillaged Judea during the first century CE. According to various hypotheses, the
                                treasure belonged to local people, or was rescued from the Second Temple before its
                                destruction or never existed to begin with.</p>

                            <p>Some of the Dead Sea Scrolls have been on interesting journeys. In 1948, a Syrian
                                Orthodox archbishop known as Mar Samuel acquired four of the original seven scrolls from
                                a Jerusalem shoemaker and part-time antiquity dealer, paying less than $100 for them. He
                                then travelled to the United States and unsuccessfully offered them to a number of
                                universities, including Yale. Finally, in 1954, he placed an advertisement in the
                                business newspaper The Wall Street Journal - under the category "Miscellaneous Items for
                                Sale" - that read: "Biblical Manuscripts dating back to at least 200 B.C. are for sale.
                                This would be an ideal gift to an educational or religious institution by an individual
                                or group." Fortunately, Israeli archaeologist and statesman Yigael Yadin negotiated
                                their purchase and brought the scrolls back to Jerusalem, where they remain to this day.
                            </p>

                            <p>In 2017, researchers from the University of Haifa restored and deciphered one of the last
                                untranslated scrolls. The university's Eshbal Ratson and Jonathan Ben-Dov spent one year
                                reassembling the 60 fragments that make up the scroll. Deciphered from a band of coded
                                text on parchment, the find provides insight into the community of people who wrote it
                                and the 364-day calendar they would have used. The scroll names celebrations that
                                indicate shifts in seasons and details two yearly religious events known from another
                                Dead Sea Scroll. Only one more known scroll remains untranslated.</p>
                            <hr>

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
                        <div class="passage-title">A second attempt at domesticating the tomato</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">


                            <h3>A</h3>
                            <p>It took at least 3,000 years for humans to learn how to domesticate the wild tomato and
                                cultivate it for food. Now two separate teams in Brazil and China have done it all over
                                again in less than three years. And they have done it better in some ways, as the
                                re-domesticated tomatoes are more nutritious than the ones we eat at present.</p>

                            <p>This approach relies on the revolutionary CRISPR genome editing technique, in which
                                changes are deliberately made to the DNA of a living cell, allowing genetic material to
                                be added, removed or altered. The technique could not only improve existing crops, but
                                could also be used to turn thousands of wild plants into useful and appealing foods. In
                                fact, a third team in the US has already begun to do this with a relative of the tomato
                                called the groundcherry.</p>

                            <p>This fast-track domestication could help make the world's food supply healthier and far
                                more resistant to diseases, such as the rust fungus devastating wheat crops.</p>

                            <p>"This could transform what we eat," says Jorg Kudla at the University of Munster in
                                Germany, a member of the Brazilian team. "There are 50,000 edible plants in the world,
                                but 90 percent of our energy comes from just 15 crops."</p>

                            <p>"We can now mimic the known domestication course of major crops like rice, maize, sorghum
                                or others," says Caixia Gao of the Chinese Academy of Sciences in Beijing. "Then we
                                might try to domesticate plants that have never been domesticated."</p>


                            <h3>B</h3>
                            <p>Wild tomatoes, which are native to the Andes region in South America, produce pea-sized
                                fruits. Over many generations, peoples such as the Aztecs and Incas transformed the
                                plant by selecting and breeding plants with mutations* in their genetic structure, which
                                resulted in desirable traits such as larger fruit.</p>

                            <p>But every time a single plant with a mutation is taken from a larger population for
                                breeding, much genetic diversity is lost. And sometimes the desirable mutations come
                                with less desirable traits. For instance, the tomato strains grown for supermarkets have
                                lost much of their flavour.</p>

                            <p>By comparing the genomes of modern plants to those of their wild relatives, biologists
                                have been working out what genetic changes occurred as plants were domesticated. The
                                teams in Brazil and China have now used this knowledge to reintroduce these changes from
                                scratch while maintaining or even enhancing the desirable traits of wild strains.</p>


                            <h3>C</h3>
                            <p>Kudla's team made six changes altogether. For instance, they tripled the size of fruit by
                                editing a gene called FRUIT WEIGHT, and increased the number of tomatoes per truss by
                                editing another called MULTIFLORA.</p>

                            <p>While the historical domestication of tomatoes reduced levels of the red pigment lycopene
                                - thought to have potential health benefits - the team in Brazil managed to boost it
                                instead. The wild tomato has twice as much lycopene as cultivated ones; the newly
                                domesticated one has five times as much.</p>

                            <p>"They are quite tasty," says Kudla. "A little bit strong. And very aromatic."</p>

                            <p>The team in China re-domesticated several strains of wild tomatoes with desirable traits
                                lost in domesticated tomatoes. In this way they managed to create a strain resistant to
                                a common disease called bacterial spot race, which can devastate yields. They also
                                created another strain that is more salt tolerant - and has higher levels of vitamin C.
                            </p>


                            <h3>D</h3>
                            <p>Meanwhile, Joyce Van Eck at the Boyce Thompson Institute in New York state decided to use
                                the same approach to domesticate the groundcherry or goldenberry ("Physalis pruinosa")
                                for the first time. This fruit looks similar to the closely related Cape gooseberry
                                ("Physalis peruviana").</p>

                            <p>Groundcherries are already sold to a limited extent in the US but they are hard to
                                produce because the plant has a sprawling growth habit and the small fruits fall off the
                                branches when ripe. Van Eck's team has edited the plants to increase fruit size, make
                                their growth more compact and to stop fruits dropping. "There's potential for this to be
                                a commercial crop," says Van Eck. But she adds that taking the work further would be
                                expensive because of the need to pay for a licence for the CRISPR technology and get
                                regulatory approval.</p>


                            <h3>E</h3>
                            <p>This approach could boost the use of many obscure plants, says Jonathan Jones of the
                                Sainsbury Lab in the UK. But it will be hard for new foods to grow so popular with
                                farmers and consumers that they become new staple crops, he thinks.</p>

                            <p>The three teams already have their eye on other plants that could be "catapulted into the
                                mainstream", including foxtail, oat-grass and cowpea. By choosing wild plants that are
                                drought or heat tolerant, says Gao, we could create crops that will thrive even as the
                                planet warms.</p>

                            <p>But Kudla didn't want to reveal which species were in his team's sights, because CRISPR
                                has made the process so easy. "Any one with the right skills could go to their lab and
                                do this."</p>

                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * mutations: changes in an organism's genetic structure that can be passed down to later
                                generations
                            </p>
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


                                <div class="passage-title">Insight or evolution?</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Two scientists consider the origins of discoveries and other innovative behavior</p>

                                <div class="passage-text">


                                    <p>Scientific discovery is popularly believed to result from the sheer genius of
                                        such intellectual stars as naturalist Charles Darwin and theoretical physicist
                                        Albert Einstein. Our view of such unique contributions to science often
                                        disregards the person's prior experience and the efforts of their lesser-known
                                        predecessors. Conventional wisdom also places great weight on insight in
                                        promoting breakthrough scientific achievements, as if ideas spontaneously pop
                                        into someone's head - fully formed and functional.</p>

                                    <p>There may be some limited truth to this view. However, we believe that it largely
                                        misrepresents the real nature of scientific discovery, as well as that of
                                        creativity and innovation in many other realms of human endeavor.</p>

                                    <p>Setting aside such greats as Darwin and Einstein - whose monumental contributions
                                        are duly celebrated - we suggest that innovation is more a process of trial and
                                        error, where two steps forward may sometimes come with one step back, as well as
                                        one or more steps to the right or left. This evolutionary view of human
                                        innovation undermines the notion of creative genius and recognizes the
                                        cumulative nature of scientific progress.</p>

                                    <p>Consider one unheralded scientist: John Nicholson, a mathematical physicist
                                        working in the 1910s who postulated the existence of 'proto-elements' in outer
                                        space. By combining different numbers of weights of these proto-elements' atoms,
                                        Nicholson could recover the weights of all the elements in the then-known
                                        periodic table. These successes are all the more noteworthy given the fact that
                                        Nicholson was wrong about the presence of proto-elements: they do not actually
                                        exist. Yet, amid his often fanciful theories and wild speculations, Nicholson
                                        also proposed a novel theory about the structure of atoms. Niels Bohr, the Nobel
                                        prize-winning father of modern atomic theory, jumped off from this interesting
                                        idea to conceive his now-famous model of the atom.</p>

                                    <p>What are we to make of this story? One might simply conclude that science is a
                                        collective and cumulative enterprise. That may be true, but there may be a
                                        deeper insight to be gleaned. We propose that science is constantly evolving,
                                        much as species of animals do. In biological systems, organisms may display new
                                        characteristics that result from random genetic mutations. In the same way,
                                        random, arbitrary or accidental mutations of ideas may help pave the way for
                                        advances in science. If mutations prove beneficial, then the animal or the
                                        scientific theory will continue to thrive and perhaps reproduce.</p>

                                    <p>Support for this evolutionary view of behavioral innovation comes from many
                                        domains. Consider one example of an influential innovation in US horseracing.
                                        The so-called 'acey-deucy' stirrup placement, in which the rider's foot in his
                                        left stirrup is placed as much as 25 centimeters lower than the right, is
                                        believed to confer important speed advantages when turning on oval tracks. It
                                        was developed by a relatively unknown jockey named Jackie Westrope. Had Westrope
                                        conducted methodical investigations or examined extensive film records in a
                                        shrewd plan to outrun his rivals? Had he foreseen the speed advantage that would
                                        be conferred by riding acey-deucy? No. He suffered a leg injury, which left him
                                        unable to fully bend his left knee. His modification just happened to coincide
                                        with enhanced left-hand turning performance. This led to the rapid and
                                        widespread adoption of riding acey-deucy by many riders, a racing style which
                                        continues in today's thoroughbred racing.</p>

                                    <p>Plenty of other stories show that fresh advances can arise from error,
                                        misadventure, and also pure serendipity - a happy accident. For example, in the
                                        early 1970s, two employees of the company 3M each had a problem: Spencer Silver
                                        had a product - a glue which was only slightly sticky - and no use for it, while
                                        his colleague Art Fry was trying to figure out how to affix temporary bookmarks
                                        in his hymn book without damaging its pages. The solution to both these problems
                                        was the invention of the brilliantly simple yet phenomenally successful Post-It
                                        note. Such examples give lie to the claim that ingenious, designing minds are
                                        responsible for human creativity and invention. Far more banal and mechanical
                                        forces may be at work; forces that are fundamentally connected to the laws of
                                        science.</p>

                                    <p>The notions of insight, creativity and genius are often invoked, but they remain
                                        vague and of doubtful scientific utility, especially when one considers the
                                        diverse and enduring contributions of individuals such as Plato, Leonardo da
                                        Vinci, Shakespeare, Beethoven, Galileo, Newton, Kepler, Curie, Pasteur and
                                        Edison. These notions merely label rather than explain the evolution of human
                                        innovations. We need another approach, and there is a promising candidate.</p>

                                    <p>The Law of Effect was advanced by psychologist Edward Thorndike in 1898, some 40
                                        years after Charles Darwin published his groundbreaking work on biological
                                        evolution, On the Origin of Species. This simple law holds that organisms tend
                                        to repeat successful behaviors and to refrain from performing unsuccessful ones.
                                        Just like Darwin's Law of Natural Selection, the Law of Effect involves an
                                        entirely mechanical process of variation and selection, without any end
                                        objective in sight.</p>

                                    <p>Of course, the origin of human innovation demands much further study. In
                                        particular, the provenance of the raw material on which the Law of Effect
                                        operates is not as clearly known as that of the genetic mutations on which the
                                        Law of Natural Selection operates. The generation of novel ideas and behaviors
                                        may not be entirely random, but constrained by prior successes and failures - of
                                        the current individual (such as Bohr) or of predecessors (such as Nicholson).
                                    </p>

                                    <p>The time seems right for abandoning the naive notions of intelligent design and
                                        genius, and for scientifically exploring the true origins of creative behavior.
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
                        <div class="part-content active" data-part="1">
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 1–5</h2>
                                <p class="instructions">Complete the notes below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>1-5</strong> on your answer
                                    sheet.</p>
                                <br>
                                <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                    The Dead Sea Scrolls</div>


                                <div
                                    style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.5; border:1px solid #ddd; padding:15px; border-radius:8px;">

                                    <p><strong>Discovery</strong></p>

                                    <p>Qumran, 1946/7</p>

                                    <p style="display: block;padding-left:20px; padding-top:5px;">three Bedouin
                                        shepherds in their teens
                                        were near an opening on side of cliff</p>

                                    <p style="display: block;padding-left:20px; padding-top:15px;">
                                        heard a noise of breaking when one teenager threw a
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; color:#333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">1</span>
                                        <input type="text" id="q1" name="q1" class="answer-box">
                                    </p>

                                    <p style="display: block;padding-left:20px;  padding-top:15px;">
                                        teenagers went into the
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; color:#333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">2</span>
                                        <input type="text" id="q2" name="q2" class="answer-box">
                                        and found
                                    </p>
                                    <p style="display: block;padding-left:20px;  padding-top:15px;">

                                        a number of containers made of
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; color:#333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">3</span>
                                        <input type="text" id="q3" name="q3" class="answer-box">
                                    </p>

                                    <br>
                                    <p><strong>The scrolls</strong></p>

                                    <p style="display: block;padding-left:20px;padding-top:5px;">date from between 150
                                        BCE and 70 CE
                                    </p>

                                    <p style="display: block;padding-left:20px;padding-top:15px;">
                                        thought to have been written by group of people known as the
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; color:#333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">4</span>
                                        <input type="text" id="q4" name="q4" class="answer-box">
                                    </p>

                                    <p style="display: block;padding-left:20px;padding-top:15px;">
                                        written mainly in the
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; color:#333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">5</span>
                                        <input type="text" id="q5" name="q5" class="answer-box">
                                        language
                                    </p>

                                    <p style="display: block;padding-left:20px;padding-top:15px;">most are on religious
                                        topics, written
                                        using ink on parchment or papyrus</p>

                                </div>

                            </div>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 6–13</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 6-13 on your answer sheet, choose</p>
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
                                    style="margin-top:20px; font-family:Arial, Helvetica, sans-serif;line-height:1.5;">

                                    <!-- Question 6 -->
                                    <div class="mc-question">
                                        <p><strong>6.</strong> The Bedouin teenagers who found the scrolls were
                                            disappointed by how little money they received for them.</p>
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
                                        <p><strong>7.</strong> There is agreement among academics about the origin of
                                            the Dead Sea Scrolls.</p>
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
                                        <p><strong>8.</strong> Most of the books of the Bible written on the scrolls are
                                            incomplete.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q8" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q8" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q8" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                    <input type="radio" name="q8" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Question 9 -->
                                    <div class="mc-question">
                                        <p><strong>9.</strong> The information on the Copper Scroll is written in an
                                            unusual way.</p>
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
                                        <p><strong>10.</strong> Mar Samuel was given some of the scrolls as a gift.</p>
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
                                        <p><strong>11.</strong> In the early 1950s, a number of educational
                                            establishments in the US were keen to buy scrolls from Mar Samuel.</p>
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
                                        <p><strong>12.</strong> The scroll that was pieced together in 2017 contains
                                            information about annual occasions in the Qumran area 2,000 years ago.</p>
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
                                        <p><strong>13.</strong> Academics at the University of Haifa are currently
                                            researching how to decipher the final scroll.</p>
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
                        <!-- end Part 2 Questions -->

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-18</h2>
                            <p class="instructions">Reading Passage 2 has seven sections, <strong>A-E</strong> .</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-E</strong>, in boxes 14-18 on
                                your
                                answer sheet.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>
                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial;">

                                    <!-- Q14 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                        <strong style="color:#333;">14.</strong>
                                        a reference to a type of tomato that can resist a dangerous infection
                                        <select name="q14"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">14</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>

                                    <!-- Q15 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                        <strong style="color:#333;">15.</strong>
                                        an explanation of how problems can arise from focusing only on a certain type of
                                        tomato plant
                                        <select name="q15"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">15</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>

                                    <!-- Q16 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                        <strong style="color:#333;">16.</strong>
                                        a number of examples of plants that are not cultivated at present but could be
                                        useful as food sources
                                        <select name="q16"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">16</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>

                                    <!-- Q17 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                        <strong style="color:#333;">17.</strong>
                                        a comparison between the early domestication of the tomato and more recent
                                        research
                                        <select name="q17"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">17</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>

                                    <!-- Q18 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                        <strong style="color:#333;">18.</strong>
                                        a personal reaction to the flavour of a tomato that has been genetically edited
                                        <select name="q18"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">18</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>

                                </div>

                            </div>
                            <br>
                            <div class="questions-section">

                                <h2 class="questions-title">Questions 19-23</h2>
                                <p class="instructions">Look at the following statements (Questions 19-23) and the list
                                    of researchers below.
                                </p>
                                <p class="instructions">Match each statement with the correct researcher,<strong>
                                        A-D</strong>.</p>
                                <p class="instructions">Choose the correct letter, <strong>A-D</strong>, in boxes 19-23
                                    on
                                    your
                                    answer sheet.</p>
                                <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>


                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">


                                        <h3
                                            style="text-align:center; margin:0 0 15px; font-weight:600; letter-spacing:0.3px;">
                                            List of Researchers</h3>

                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                            <li><span style="display:inline-block; width:20px;">A.</span> Jorg Kudla
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">B.</span> Caixia Gao
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">C.</span> Joyce Van Eck
                                                conspiracy
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">D.</span> Jonathan
                                                Jones</li>

                                        </ul>

                                    </div>

                                </div>

                                <br>

                                <div style="margin-top:20px;">

                                    <div style="margin-top:20px; font-family:Arial;">

                                        <!-- Q19 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                            <strong style="color:#333;">19.</strong>
                                            Domestication of certain plants could allow them to adapt to future
                                            environmental challenges.
                                            <select name="q19"
                                                style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                                <option value="">19</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q20 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                            <strong style="color:#333;">20.</strong>
                                            The idea of growing and eating unusual plants may not be accepted on a large
                                            scale.
                                            <select name="q20"
                                                style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                                <option value="">20</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q21 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                            <strong style="color:#333;">21.</strong>
                                            It is not advisable for the future direction of certain research to be made
                                            public.
                                            <select name="q21"
                                                style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                                <option value="">21</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q22 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                            <strong style="color:#333;">22.</strong>
                                            Present efforts to domesticate one wild fruit are limited by the costs
                                            involved.
                                            <select name="q22"
                                                style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                                <option value="">22</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q23 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;margin-bottom:10px;">
                                            <strong style="color:#333;">23.</strong>
                                            Humans only make use of a small proportion of the plant food available on
                                            Earth.
                                            <select name="q23"
                                                style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                                <option value="">23</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <h2 class="questions-title">Questions 24-26</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>24-26</strong> on your answer sheet.
                            </p>
                            <br>

                            <div
                                style="margin-top:0px; line-height:2; font-family:Arial,sans-serif;border:1px solid #ccc; padding:12px;border-radius:8px;">

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        An undesirable trait such as loss of
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">24</span>
                                        <input type="text" id="q24" name="q24" class="answer-box">
                                        may be caused by a mutation in a tomato gene.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        By modifying one gene in a tomato plant, researchers made the tomato three times
                                        its original
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">25</span>
                                        <input type="text" id="q25" name="q25" class="answer-box">
                                        .
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        A type of tomato which was not badly affected by
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">26</span>
                                        <input type="text" id="q26" name="q26" class="answer-box">
                                        , and was rich in vitamin C, was produced by a team of researchers in China.
                                    </label>
                                </div>

                            </div>
                        </div>






                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 27-31</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top:20px; font-family:Arial,sans-serif;">
                            <!-- Q37 -->
                            <!-- Q36 -->
                            <div style="margin-top: 30px; font-family: Arial;">

                                <!-- Q27 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        27. The purpose of the first paragraph is to
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="A"> A. defend particular
                                            ideas.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="B"> B. compare certain
                                            beliefs.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="C"> C. disprove a widely
                                            held view.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="D"> D. outline a common
                                            assumption.
                                        </label>
                                            <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q28 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        28. What are the writers doing in the second paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="A"> A. criticising an
                                            opinion
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="B"> B. justifying a
                                            standpoint
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="C"> C. explaining an
                                            approach
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="D"> D. supporting an
                                            argument
                                        </label>
                                            <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q29 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        29. In the third paragraph, what do the writers suggest about Darwin and
                                        Einstein?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="A"> A. They represent an
                                            exception to a general rule.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="B"> B. Their way of
                                            working has been misunderstood.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="C"> C. They are an ideal
                                            which others should aspire to.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="D"> D. Their
                                            achievements deserve greater recognition.
                                        </label>
                                            <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q30 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        30. John Nicholson is an example of a person whose idea
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="A"> A. established his
                                            reputation as an influential scientist.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="B"> B. was only fully
                                            understood at a later point in history.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="C"> C. laid the
                                            foundations for someone else's breakthrough.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="D"> D. initially met
                                            with scepticism from the scientific community.
                                        </label>
                                    </div>
                                        <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                                </div>

                                <!-- Q31 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        31. What is the key point of interest about the 'acey-deucy' stirrup placement?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="A"> A. the simple reason
                                            why it was invented
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="B"> B. the enthusiasm
                                            with which it was adopted
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="C"> C. the research that
                                            went into its development
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="D"> D. the cleverness of
                                            the person who first used it
                                        </label>
                                            <input type="radio" name="q31" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    <div class="questions-section">


                        <h2 class="questions-title">Questions 32-36</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes 32-36 on your answer sheet,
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

                            <!-- Q32 -->
                            <div class="mc-question" id="field-q32">
                                <p><span style="font-weight:700;">32. </span>
                                    Acknowledging people such as Plato or da Vinci as geniuses will help us understand
                                    the process by which great minds create new ideas.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q32" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q32" value=""
                                            checked></label>
                                    <label><input type="radio" name="q32" value="NO">NO</label>
                                    <label><input type="radio" name="q32" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <!-- Q33 -->
                            <div class="mc-question" id="field-q33">
                                <p><span style="font-weight:700;">33. </span>
                                    The Law of Effect was discovered at a time when psychologists were seeking a
                                    scientific reason why creativity occurs.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q33" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q33" value=""
                                            checked></label>
                                    <label><input type="radio" name="q33" value="NO">NO</label>
                                    <label><input type="radio" name="q33" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <!-- Q34 -->
                            <div class="mc-question" id="field-q34">
                                <p><span style="font-weight:700;">34. </span>
                                    The Law of Effect states that no planning is involved in the behaviour of organisms.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q34" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q34" value=""
                                            checked></label>
                                    <label><input type="radio" name="q34" value="NO">NO</label>
                                    <label><input type="radio" name="q34" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <!-- Q35 -->
                            <div class="mc-question" id="field-q35">
                                <p><span style="font-weight:700;">35. </span>
                                    The Law of Effect sets out clear explanations about the sources of new ideas and
                                    behaviours.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q35" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q35" value=""
                                            checked></label>
                                    <label><input type="radio" name="q35" value="NO">NO</label>
                                    <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <!-- Q36 -->
                            <div class="mc-question" id="field-q36">
                                <p><span style="font-weight:700;">36. </span>
                                    Many scientists are now turning away from the notion of intelligent design and
                                    genius.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q36" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q36" value=""
                                            checked></label>
                                    <label><input type="radio" name="q36" value="NO">NO</label>
                                    <label><input type="radio" name="q36" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 37-40</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-G</strong>, in boxes 37-40 on your answer sheet.
                            <strong> 37-40</strong>.
                        </p>


                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">



                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> invention
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> goals
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> compromise
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> mistakes</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> luck</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> inspiration</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> experiments</li>

                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:8px; padding:0px; line-height:2; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc; padding:30px; border-radius:8px;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                The origins of creative behaviour
                            </h3>

                            The traditional view of scientific discovery is that breakthroughs happen when a single
                            great mind has sudden
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">37</span>
                            <select name="q37"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">37</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            . Although this can occur, it is not often the case. Advances are more likely to be the
                            result of a longer process. In some cases, this process involves
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">38</span>
                            <select name="q38"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">38</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            , such as Nicholson's theory about proto-elements. In others, simple necessity may provoke
                            innovation, as with Westrope's decision to modify the position of his riding stirrups. There
                            is also often an element of
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">39</span>
                            <select name="q39"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">39</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            , for example, the coincidence of ideas that led to the invention of the Post-It note. With
                            both the Law of Natural Selection and the Law of Effect, there may be no clear
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">40</span>
                            <select name="q40"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">40</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                                <option value="F">F</option>
                                <option value="G">G</option>
                            </select>

                            involved, but merely a process of variation and selection.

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
