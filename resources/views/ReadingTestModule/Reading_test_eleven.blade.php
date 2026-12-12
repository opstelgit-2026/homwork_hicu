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


                        <div class="passage-title">The thylacine</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>
                                The extinct thylacine, also known as the Tasmanian tiger, was a marsupial* that bore a
                                superficial resemblance to a dog. Its most distinguishing feature was the 13–19 dark
                                brown stripes over its back, beginning at the rear of the body and extending onto the
                                tail. The thylacine's average nose-to-tail length for adult males was 162.6 cm, compared
                                to 153.7 cm for females.
                            </p>

                            <p>
                                The thylacine appeared to occupy most types of terrain except dense rainforest, with
                                open eucalyptus forest thought to be its prime habitat. In terms of feeding, it was
                                exclusively carnivorous, and its stomach was muscular with an ability to distend so that
                                it could eat large amounts of food at one time, probably an adaptation to compensate for
                                long periods when hunting was unsuccessful and food scarce. The thylacine was not a fast
                                runner and probably caught its prey by exhausting it during a long pursuit. During
                                long-distance chases, thylacines were likely to have relied more on scent than any other
                                sense. They emerged to hunt during the evening, night and early morning and tended to
                                retreat to the hills and forest for shelter during the day. Despite the common name
                                "tiger", the thylacine had a shy, nervous temperament. Although mainly nocturnal, it was
                                sighted moving during the day and some individuals were even recorded basking in the
                                sun.
                            </p>

                            <p>
                                The thylacine had an extended breeding season from winter to spring, with indications
                                that some breeding took place throughout the year. The thylacine, like all marsupials,
                                was tiny and hairless when born. Newborns crawled into the pouch on the belly of their
                                mother, and attached themselves to one of the four teats, remaining there for up to
                                three months. When old enough to leave the pouch, the young stayed in a lair such as a
                                deep rocky cave, well-hidden nest or hollow log, whilst the mother hunted.
                            </p>

                            <p>
                                Approximately 4,000 years ago, the thylacine was widespread throughout New Guinea and
                                most of mainland Australia, as well as the island of Tasmania. The most recent,
                                well-dated occurrence of a thylacine on the mainland is a carbon-dated fossil from
                                Murray Cave in Western Australia, which is around 3,100 years old. Its extinction
                                coincided closely with the arrival of wild dogs called dingoes in Australia and a
                                similar predator in New Guinea. Dingoes never reached Tasmania, and most scientists see
                                this as the main reason for the thylacine's survival there.
                            </p>

                            <p>
                                The dramatic decline of the thylacine in Tasmania, which began in the 1830s and
                                continued for a century, is generally attributed to the relentless efforts of sheep
                                farmers and bounty hunters* with shotguns. While this determined campaign undoubtedly
                                played a large part, it is likely that various other factors also contributed to the
                                decline and eventual extinction of the species. These include competition with wild dogs
                                introduced by European settlers, loss of habitat along with the disappearance of prey
                                species, and a distemper-like disease which may also have affected the thylacine.
                            </p>

                            <p>
                                There was only one successful attempt to breed a thylacine in captivity, at Melbourne
                                Zoo in 1899. This was despite the large numbers that went through some zoos,
                                particularly London Zoo and Tasmania's Hobart Zoo. The famous naturalist John Gould
                                foresaw the thylacine's demise when he published his <i>Mammals of Australia</i> between
                                1848 and 1863, writing, "The numbers of this singular animal will speedily diminish,
                                extermination will have its full sway, and it will then, like the wolf of England and
                                Scotland, be recorded as an animal of the past."
                            </p>

                            <p>
                                However, there seems to have been little public pressure to preserve the thylacine, nor
                                was much concern expressed by scientists at the decline of this species in the decades
                                that followed. A notable exception was T.T. Flynn, Professor of Biology at the
                                University of Tasmania. In 1914, he was sufficiently concerned about the scarcity of the
                                thylacine to suggest that some should be captured and placed on a small island. But it
                                was not until 1929, with the species on the very edge of extinction, that Tasmania's
                                Animals and Birds Protection Board passed a motion protecting thylacines only for the
                                month of December, which was thought to be their prime breeding season. The last known
                                wild thylacine to be killed was shot by a farmer in the north-east of Tasmania in 1930,
                                leaving just captive specimens. Official protection of the species by the Tasmanian
                                government was introduced in July 1936, 59 days before the last known individual died in
                                Hobart Zoo on 7th September, 1936.
                            </p>

                            <p>
                                There have been numerous expeditions and searches for the thylacine over the years, none
                                of which has produced definitive evidence that thylacines still exist. The species was
                                declared extinct by the Tasmanian government in 1986.
                            </p>
                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * marsupial: a mammal, such as a kangaroo, whose young are born incompletely developed
                                and are typically carried and suckled in a pouch on the mother's belly <br>
                                * bounty hunters: people who are paid a reward for killing a wild animal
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
                        <div class="passage-title">Palm oil</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">


                            <h3>A</h3>
                            <p>
                                Palm oil is an edible oil derived from the fruit of the African oil palm tree, and is
                                currently the most consumed vegetable oil in the world. It's almost certainly in the
                                soap we wash with in the morning, the sandwich we have for lunch, and the biscuits we
                                snack on during the day. Why is palm oil so attractive for manufacturers? Primarily
                                because its unique properties - such as remaining solid at room temperature - make it an
                                ideal ingredient for long-term preservation, allowing many packaged foods on supermarket
                                shelves to have 'best before' dates of months, even years, into the future.
                            </p>

                            <h3>B</h3>
                            <p>
                                Many farmers have seized the opportunity to maximise the planting of oil palm trees.
                                Between 1990 and 2012, the global land area devoted to growing oil palm trees grew from
                                6 to 17 million hectares, now accounting for around ten percent of total cropland in the
                                entire world. From a mere two million tonnes of palm oil being produced annually
                                globally 50 years ago, there are now around 60 million tonnes produced every single
                                year, a figure looking likely to double or even triple by the middle of the century.
                            </p>

                            <h3>C</h3>
                            <p>
                                However, there are multiple reasons why conservationists cite the rapid spread of oil
                                palm plantations as a major concern. There are countless news stories of deforestation,
                                habitat destruction and dwindling species populations, all as a direct result of land
                                clearing to establish oil palm tree monoculture on an industrial scale, particularly in
                                Malaysia and Indonesia. Endangered species - most famously the Sumatran orangutan, but
                                also rhinos, elephants, tigers, and numerous other fauna - have suffered from the
                                unstoppable spread of oil palm plantations.
                            </p>

                            <h3>D</h3>
                            <p>
                                "Palm oil is surely one of the greatest threats to global biodiversity," declares Dr
                                Farnon Ellwood of the University of the West of England, Bristol. "Palm oil is replacing
                                rainforest, and rainforest is where all the species are. That's a problem." This has led
                                to some radical questions among environmentalists, such as whether consumers should try
                                to boycott palm oil entirely.
                                <br>
                                <br>
                                Meanwhile Bhavani Shankar, Professor at London's School of Oriental and African Studies,
                                argues,
                                'It's easy to say that palm oil is the enemy and we should be against it. It makes for a
                                more dramatic story,
                                and it's very intuitive.But given the complexity of the argument, I think a much more
                                nuanced story is closer to
                                the truth.'
                            </p>

                            <h3>E</h3>
                            <p>
                                One response to the boycott movement has been the argument for the vital role palm oil
                                plays in lifting many millions of people in the developing world out of poverty. Is it
                                desirable to have palm oil boycotted, replaced, eliminated from the global supply chain,
                                given how many low-income people in developing countries depend on it for their
                                livelihoods? How best to strike a utilitarian balance between these competing factors
                                has become a serious bone of contention.
                            </p>

                            <h3>F</h3>
                            <p>
                                Even the deforestation argument isn't as straightforward as it seems. Oil palm
                                plantations produce at least four and potentially up to ten times more oil per hectare
                                than soybean, rapeseed, sunflower or other competing oils. That immensely high yield -
                                which is predominantly what makes it so profitable - is potentially also an ecological
                                benefit. If ten times more palm oil can be produced from a patch of land than any
                                competing oil, then ten times more land would need to be cleared in order to produce the
                                same volume of oil from that competitor.
                                <br>
                                <br>

                                As for the question of carbon emissions, the issue really depends on what oil palm trees
                                are replacing. Crops vary in the degree to which they sequester carbon - in other words,
                                the amount of carbon they capture from the atmosphere and store within the plant. The
                                more carbon a plant sequesters, the more it reduces the effect of climate change. As
                                Shankar explains: '[Palm oil production] actually sequesters more carbon in some ways
                                than other alternatives. [...] Of course, if you're cutting down virgin forest it's
                                terrible - that's what's happening in Indonesia and Malaysia, it's been allowed to get
                                out of hand. But if it's replacing rice, for example, it might actually sequester more
                                carbon.'
                            </p>

                            <h3>G</h3>
                            <p>
                                The industry is now regulated by a group called the Roundtable on Sustainable Palm Oil
                                (RSPO), consisting of palm growers, retailers, product manufacturers, and other
                                interested parties. Over the past decade or so, an agreement has gradually been reached
                                regarding standards that producers of palm oil have to meet in order for their product
                                to be regarded as officially 'sustainable'. The RSPO insists upon no virgin forest
                                clearing, transparency and regular assessment of carbon stocks, among other criteria.
                                Only once these requirements are fully satisfied is the oil allowed to be sold as
                                certified sustainable palm oil (CSPO). Recent figures show that the RSPO now certifies
                                around 12 million tonnes of palm oil annually, equivalent to roughly 21 percent of the
                                world's total palm oil production.
                            </p>

                            <h3>H</h3>
                            <p>
                                There is even hope that oil palm plantations might not need to be such sterile
                                monocultures, or 'green deserts', as Ellwood describes them. New research at Ellwood's
                                lab hints at one plant which might make all the difference. The bird's nest fern
                                (Asplenium nidus) grows on trees in an epiphytic fashion (meaning it's dependent on the
                                tree only for support, not for nutrients), and is native to many tropical regions, where
                                as a keystone species it performs a vital ecological role. Ellwood believes that
                                reintroducing the bird's nest fern into oil palm plantations could potentially allow
                                these areas to recover their biodiversity, providing a home for all manner of species,
                                from fungi and bacteria, to invertebrates such as insects, amphibians, reptiles and even
                                mammals.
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
                        {{-- <div class="passage-title">READING PASSAGE 3</div> --}}
                        <div class="passage-text">
                            <h2 class="questions-title">PASSAGE 3</h2>

                            <p class="instructions">You should spend about 20 minutes on Questions 27-40, which are
                                based on Reading Passage 3 below.
                            </p>
                            <div class="passage-content">


                                <div class="passage-title">Building the Skyline: The Birth and Growth of Manhattan's
                                    Skyscrapers</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Katharine L. Shester reviews a book by Jason Barr about the development of New York
                                    City</p>
                                <br>

                                <div class="passage-text">

                                    <p>
                                        In Building the Skyline, Jason Barr takes the reader through a detailed history
                                        of New York City. The book combines geology, history, economics, and a lot of
                                        data to explain why business clusters developed where they did and how the early
                                        decisions of workers and firms shaped the skyline we see today. Building the
                                        Skyline is organized into two distinct parts. The first is primarily historical
                                        and addresses New York's settlement and growth from 1609 to 1900; the second
                                        deals primarily with the 20th century and is a compilation of chapters
                                        commenting on different aspects of New York's urban development. The tone and
                                        organization of the book changes somewhat between the first and second parts, as
                                        the latter chapters incorporate aspects of Barr's related research papers.
                                    </p>

                                    <p>
                                        Barr begins chapter one by taking the reader on a 'helicopter time-machine' ride
                                        - giving a fascinating account of how the New York landscape in 1609 might have
                                        looked from the sky. He then moves on to a subterranean walking tour of the
                                        city, indicating the location of rock and water below the subsoil, before taking
                                        the reader back to the surface. His love of the city comes through as he
                                        describes various fun facts about the location of the New York residence of
                                        early 19th-century vice-president Aaron Burr as well as a number of legends
                                        about the city.
                                    </p>

                                    <p>
                                        Chapters two and three take the reader up to the Civil War (1861-1865), with
                                        chapter two focusing on the early development of land and the implementation of
                                        a grid system in 1811. Chapter three focuses on land use before the Civil War.
                                        Both chapters are informative and well researched and set the stage for the
                                        economic analysis that comes later in the book. I would have liked Barr to
                                        expand upon his claim that existing tenements prevented skyscrapers in certain
                                        neighborhoods because "likely no skyscraper developer was interested in
                                        performing the necessary 'slum clearance'". Later in the book, Barr makes the
                                        claim that the depth of bedrock was not a limiting factor for developers, as
                                        foundation costs were a small fraction of the cost of development. At first
                                        glance, it is not obvious why slum clearance would be limiting, while more
                                        expensive foundations would not.
                                    </p>

                                    <p>
                                        Chapter four focuses on immigration and the location of neighborhoods and
                                        tenements in the late 19th century. Barr identifies four primary immigrant
                                        enclaves and analyzes their locations in terms of the amenities available in the
                                        area. Most of these enclaves were located on the least valuable land, between
                                        the industries located on the waterfront and the wealthy neighborhoods bordering
                                        Central Park.
                                    </p>

                                    <p>
                                        Part two of the book begins with a discussion of the economics of skyscraper
                                        height. In chapter five, Barr distinguishes between engineering height, economic
                                        height, and developer height - where engineering height is the tallest building
                                        that can be safely made at a given time, economic height is the height that is
                                        most efficient from society's point of view, and developer height is the actual
                                        height chosen by the developer, who is attempting to maximize return on
                                        investment.
                                    </p>

                                    <p>
                                        Chapter five also has an interesting discussion of the technological advances
                                        that led to the construction of skyscrapers. For example, the introduction of
                                        iron and steel skeletal frames made thick, load-bearing walls unnecessary,
                                        expanding the usable square footage of buildings and increasing the use of
                                        windows and availability of natural light. Chapter six then presents data on
                                        building height throughout the 20th century and uses regression analysis to
                                        'predict' building construction. While less technical than the research paper on
                                        which the chapter is based, it is probably more technical than would be
                                        preferred by a general audience.
                                    </p>

                                    <p>
                                        Chapter seven tackles the 'bedrock myth', the assumption that the absence of
                                        bedrock close to the surface between Downtown and Midtown New York is the reason
                                        for skyscrapers not being built between the two urban centers. Rather, Barr
                                        argues that while deeper bedrock does increase foundation costs, these costs
                                        were neither prohibitively high nor were they large compared to the overall cost
                                        of building a skyscraper. What I enjoyed the most about this chapter was Barr's
                                        discussion of how foundations are actually built. He describes the use of
                                        caissons, which enable workers to dig down for considerable distances, often
                                        below the water table, until they reach bedrock. Barr's thorough technological
                                        history discusses not only how caissons work, but also the dangers involved.
                                        While this chapter references empirical research papers, it is a relatively easy
                                        read.
                                    </p>

                                    <p>
                                        Chapters eight and nine focus on the birth of Midtown and the building boom of
                                        the 1920s. Chapter eight contains lengthy discussions of urban economic theory
                                        that may serve as a distraction to readers primarily interested in New York.
                                        However, they would be well-suited for undergraduates learning about the
                                        economics of cities. In the next chapter, Barr considers two of the primary
                                        explanations for the building boom of the 1920s - the first being exuberance,
                                        and the second being financing. He uses data to assess the viability of these
                                        two explanations and finds that supply and demand factors explain much of the
                                        development of the 1920s; though it enabled the boom, cheap credit was not, he
                                        argues, the primary cause.
                                    </p>

                                    <p>
                                        In the final chapter (chapter 10), Barr discusses another of his empirical
                                        papers that estimates Manhattan land values from the mid-19th century to the
                                        present day. The data work that went into these estimations is particularly
                                        impressive. Toward the end of the chapter, Barr assesses "whether skyscrapers
                                        are a cause or an effect of high land values". He finds that changes in land
                                        values predict future building height, but the reverse is not true. The book
                                        ends with an epilogue, in which Barr discusses the impact of climate change on
                                        the city and makes policy suggestions for New York going forward.
                                    </p>
                                    <hr>
                                    <br>
                                    <p style="margin: 2px 0;">
                                        <strong>Glossary</strong><br>
                                        * a tenement: a multi-occupancy building of any sort, but particularly a
                                        run-down apartment building or slum building <br>
                                        * bedrock: the solid, hard rock in the ground that lies under a loose layer of
                                        soil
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
                                    The thylacine</div>

                                <div style="margin-top:20px; font-family:Arial; line-height:2;">

                                    <p><strong>Appearance and behaviour</strong></p>

                                    <p style="padding-left:10px;display:block;padding-top:5px;">
                                        looked rather like a dog
                                    </p>

                                    <p style="padding-left:10px;">
                                        had a series of stripes along its body and tail
                                    </p>

                                    <p style="padding-left:10px;">
                                        ate an entirely
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">1</span>
                                        <input type="text" id="q1" name="q1" class="answer-box">
                                        diet
                                    </p>

                                    <p style="padding-left:10px;">
                                        probably depended mainly on
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">2</span>
                                        <input type="text" id="q2" name="q2" class="answer-box">
                                        when hunting
                                    </p>

                                    <p style="padding-left:10px;">
                                        young spent first months of life inside its mother's
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">3</span>
                                        <input type="text" id="q3" name="q3" class="answer-box">
                                    </p>



                                    <p><strong>Decline and extinction</strong></p>

                                    <p style="padding-left:10px;display:block;padding-top:5px;">
                                        last evidence in mainland Australia is a 3,100-year-old
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">4</span>
                                        <input type="text" id="q4" name="q4" class="answer-box">
                                    </p>

                                    <p style="padding-left:10px;">
                                        probably went extinct in mainland Australia due to animals known as dingoes
                                    </p>

                                    <p style="padding-left:10px;">
                                        reduction in
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
        border:1px solid #333; align-items:center; justify-content:center;
        font-size:12px; font-weight:bold; margin:0 6px;">5</span>
                                        <input type="text" id="q5" name="q5" class="answer-box">
                                        and available sources of food were partly responsible for decline in Tasmania
                                    </p>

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
                                        <p><strong>6.</strong> Significant numbers of thylacines were killed by humans
                                            from the 1830s onwards.</p>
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
                                        <p><strong>7.</strong> Several thylacines were born in zoos during the late
                                            1800s.</p>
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
                                        <p><strong>8.</strong> John Gould's prediction about the thylacine surprised
                                            some biologists.</p>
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
                                        <p><strong>9.</strong> In the early 1900s, many scientists became worried about
                                            the possible extinction of the thylacine.</p>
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
                                        <p><strong>10.</strong> T. T. Flynn's proposal to rehome captive thylacines on
                                            an island proved to be impractical.</p>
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
                                        <p><strong>11.</strong> There were still reasonable numbers of thylacines in
                                            existence when a piece of legislation protecting the species during their
                                            breeding season was passed.</p>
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
                                        <p><strong>12.</strong> From 1930 to 1936, the only known living thylacines were
                                            all in captivity.</p>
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
                                        <p><strong>13.</strong> Attempts to find living thylacines are now rarely made.
                                        </p>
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
                            <h2 class="questions-title">Questions 14-20</h2>
                            <p class="instructions">Reading Passage 2 has seven sections, <strong>A-H</strong> .</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-H</strong>, in boxes 14-20 on
                                your
                                answer sheet.</p>

                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                    <!-- Q14 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">14 </strong>
                                        examples of a range of potential environmental advantages of oil palm tree
                                        cultivation
                                        <select name="q14"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">14</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q15 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">15 </strong>
                                        description of an organisation which controls the environmental impact of palm
                                        oil production
                                        <select name="q15"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">15</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q16 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">16 </strong>
                                        examples of the widespread global use of palm oil
                                        <select name="q16"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">16</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q17 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">17 </strong>
                                        reference to a particular species which could benefit the ecosystem of oil palm
                                        plantations
                                        <select name="q17"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">17</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q18 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">18 </strong>
                                        figures illustrating the rapid expansion of the palm oil industry
                                        <select name="q18"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">18</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q19 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">19 </strong>
                                        an economic justification for not opposing the palm oil industry
                                        <select name="q19"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                            <option value="">19</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                    </div>

                                    <!-- Q20 -->
                                    <div class="q-line" style="background:#fff;border-radius:8px;margin-bottom:10px;">
                                        <strong style="color:#333;">20 </strong>
                                        examples of creatures badly affected by the establishment of oil palm
                                        plantations
                                        <select name="q20"
                                            style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                    </div>

                                </div>

                            </div>
                            <br>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 21 and 22</h2>

                                <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                                </p>


                                <div
                                    style="margin-top:25px; padding:15px; border:1px solid #e6e6e6; border-radius:10px; background:#fff; font-family:Arial;">

                                    <p
                                        style="margin-bottom:15px; line-height:1.5; font-size:16px; color:black;font-family:Arial;">
                                        21-22. Which TWO statements are made about the Roundtable on Sustainable Palm
                                        Oil (RSPO)?
                                    </p>

                                    <div id="q22-options">

                                        <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                            <input type="checkbox" id="q21a" name="q21" value="A"
                                                class="radio-like">
                                            <input type="checkbox" id="q22a" name="q22" value="A"
                                                style="display:none;">
                                            <input type="checkbox" name="q21" value="" checked
                                                style="display:none;">
                                            <input type="checkbox" name="q22" value="" checked
                                                style="display:none;">
                                            A. Its membership has grown steadily over the course of the last decade.
                                        </label>

                                        <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                            <input type="checkbox" id="q21b" name="q21" value="B"
                                                class="radio-like">
                                            <input type="checkbox" id="q22b" name="q22" value="B"
                                                style="display:none;">
                                            B. It demands that certified producers be open and honest about their
                                            practices.
                                        </label>

                                        <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                            <input type="checkbox" id="q21c" name="q21" value="C"
                                                class="radio-like">
                                            <input type="checkbox" id="q22c" name="q22" value="C"
                                                style="display:none;">
                                            C. It took several years to establish its set of criteria for sustainable
                                            palm oil certification.
                                        </label>

                                        <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                            <input type="checkbox" id="q21d" name="q21" value="D"
                                                class="radio-like">
                                            <input type="checkbox" id="q22d" name="q22" value="D"
                                                style="display:none;">
                                            D. Its regulations regarding sustainability are stricter than those
                                            governing other industries.
                                        </label>

                                        <label style="display:block; margin-bottom:0; cursor:pointer;">
                                            <input type="checkbox" id="q21e" name="q21" value="E"
                                                class="radio-like">
                                            <input type="checkbox" id="q22e" name="q22" value="E"
                                                style="display:none;">
                                            E. It was formed at the request of environmentalists concerned about the
                                            loss of virgin forests.
                                        </label>

                                    </div>
                                </div>
                                <br>


                            </div>



                            <h2 class="questions-title">Questions 23-26</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> NO MORE THAN TWO WORDS
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>23-26</strong> on your answer sheet.
                            </p>
                            <br>
                            <br>

                            <div style="margin-top:0px; line-height:2; font-family:Arial;font-size:14px; color:black;">

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        <strong>23.</strong> One advantage of palm oil for manufacturers is that it
                                        stays
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">23</span>
                                        <input type="text" id="q23" name="q23" class="answer-box">
                                        even when not refrigerated.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        <strong>24.</strong> The
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">24</span>
                                        <input type="text" id="q24" name="q24" class="answer-box">
                                        is the best known of the animals suffering habitat loss as a result of the
                                        spread of oil palm plantations.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        <strong>25.</strong> As one of its criteria for the certification of sustainable
                                        palm oil, the RSPO
                                        insists that growers check
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">25</span>
                                        <input type="text" id="q25" name="q25" class="answer-box">
                                        on a routine basis.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        <strong>26.</strong> Ellwood and his researchers are looking into whether the
                                        bird's nest fern could
                                        restore
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">26</span>
                                        <input type="text" id="q26" name="q26" class="answer-box">
                                        in areas where oil palm trees are grown.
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
                                        27. What point does Shester make about Barr's book in the first paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="A"> A. It gives a highly
                                            original explanation for urban development.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="B"> B. Elements of
                                            Barr's research papers are incorporated throughout the book.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="C"> C. Other books that
                                            are available on the subject have taken a different approach.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="D"> D. It covers a range
                                            of factors that affected the development of New York.
                                        </label>
                                            <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q28 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        28. How does Shester respond to the information in the book about tenements?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="A"> A. She describes the
                                            reasons for Barr's interest.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="B"> B. She indicates a
                                            potential problem with Barr's analysis.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="C"> C. She compares
                                            Barr's conclusion with that of other writers.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="D"> D. She provides
                                            details about the sources Barr used for his research.
                                        </label>
                                            <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q29 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        29. What does Shester say about chapter six of the book?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="A"> A. It contains
                                            conflicting data.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="B"> B. It focuses too
                                            much on possible trends.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="C"> C. It is too
                                            specialised for most readers.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="D"> D. It draws on
                                            research that is out of date.
                                        </label>
                                            <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q30 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        30. What does Shester suggest about the chapters focusing on the 1920s building
                                        boom?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="A"> A. The information
                                            should have been organised differently.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="B"> B. More facts are
                                            needed about the way construction was financed.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="C"> C. The explanation
                                            that is given for the building boom is unlikely.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="D"> D. Some parts will
                                            have limited appeal to certain people.
                                        </label>
                                            <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q31 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        31. What impresses Shester the most about the chapter on land values?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="A"> A. the broad time
                                            period that is covered
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="B"> B. the interesting
                                            questions that Barr asks
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="C"> C. the nature of the
                                            research into the topic
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q31" value="D"> D. the
                                            recommendations Barr makes for the future
                                        </label>
                                            <input type="radio" name="q31" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                    <div class="questions-section">


                        <h2 class="questions-title">Questions 32-35</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes 32-35 on your answer sheet,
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
                                    The description in the first chapter of how New York probably looked from the air in
                                    the early 1600s lacks interest.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q32" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q32" value=""
                                            checked></label>
                                    <label><input type="radio" name="q32" value="NO">NO</label>
                                    <label><input type="radio" name="q32" value="NOT GIVEN">NOT GIVEN</label>
                                        <input type="radio" name="q32" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q33 -->
                            <div class="mc-question" id="field-q33">
                                <p><span style="font-weight:700;">33. </span>
                                    Chapters two and three prepare the reader well for material yet to come.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q33" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q33" value=""
                                            checked></label>
                                    <label><input type="radio" name="q33" value="NO">NO</label>
                                    <label><input type="radio" name="q33" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q33" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Q34 -->
                            <div class="mc-question" id="field-q34">
                                <p><span style="font-weight:700;">34. </span>
                                    The biggest problem for many nineteenth-century New York immigrant neighbourhoods
                                    was a lack of amenities.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q34" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q34" value=""
                                            checked></label>
                                    <label><input type="radio" name="q34" value="NO">NO</label>
                                    <label><input type="radio" name="q34" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q34" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Q35 -->
                            <div class="mc-question" id="field-q35">
                                <p><span style="font-weight:700;">35. </span>
                                    In the nineteenth century, New York's immigrant neighbourhoods tended to concentrate
                                    around the harbour.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q35" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q35" value=""
                                            checked></label>
                                    <label><input type="radio" name="q35" value="NO">NO</label>
                                    <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q35" value="" style="display: none;"
                                            checked>
                            </div>

                        </div>

                    </div>
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 36-40</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-J</strong>, in boxes 36-40 on your answer sheet.

                        </p>


                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">

                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> development plans
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> deep excavations</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> great distance</li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> excessive expense
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> impossible tasks</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> associated risks</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> water level</li>
                                    <li><span style="display:inline-block; width:20px;">H.</span> specific areas</li>
                                    <li><span style="display:inline-block; width:20px;">I.</span> total expenditure
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">J.</span> construction
                                        guidelines</li>
                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:8px; padding:0px; line-height:2; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc; padding:30px; border-radius:8px;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                The bedrock myth
                            </h3>

                            In chapter seven, Barr indicates how the lack of bedrock close to the surface does not
                            explain why skyscrapers are absent from
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
text-align:center; line-height:20px; font-size:12px; margin:0 3px;">36</span>
                            <select name="q36"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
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

                            . He points out that although the cost of foundations increases when bedrock is deep below
                            the surface, this cannot be regarded as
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
                                <option value="H">H</option>
                                <option value="I">I</option>
                                <option value="J">J</option>
                            </select>

                            , especially when compared to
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
                                <option value="H">H</option>
                                <option value="I">I</option>
                                <option value="J">J</option>
                            </select>

                            .

                            <br><br>

                            A particularly enjoyable part of the chapter was Barr's account of how foundations are
                            built. He describes not only how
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
                                <option value="H">H</option>
                                <option value="I">I</option>
                                <option value="J">J</option>
                            </select>

                            are made possible by the use of caissons, but he also discusses their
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
                                <option value="H">H</option>
                                <option value="I">I</option>
                                <option value="J">J</option>
                            </select>

                            . The chapter is well researched but relatively easy to understand.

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
            ["q21a", "q22a"],
            ["q21b", "q22b"],
            ["q21c", "q22c"],
            ["q21d", "q22d"],
            ["q21e", "q22e"],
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
        limitCheckboxSelection("q22-options", 2);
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
                   // document.getElementById("exam-form").submit();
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
