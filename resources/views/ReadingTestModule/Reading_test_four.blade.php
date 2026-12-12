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


                        <div class="passage-title">The impact of climate change on butterflies in Britain</div>
                        <div class="passage-text">
                            <p>
                                According to conservationists, populations of around two thirds of butterfly species
                                have declined in Britain over the past 40 years. If this trend continues, it might have
                                unpredictable knock-on effects for other species in the ecosystem. Butterfly eggs
                                develop into caterpillars and these insects, which are the second stage in a new
                                butterfly's lifecycle, consume vast quantities of plant material, and in turn act as
                                prey for birds as well as bats and other small mammals. Only by arming themselves with
                                an understanding of why butterfly numbers are down can conservationists hope to halt or
                                reverse the decline.
                            </p>

                            <p>
                                Butterflies prefer outdoor conditions to be "just right", which means neither too hot
                                nor too cold. Under the conditions of climate change, the temperature at any given time
                                in summer is generally getting warmer, leaving butterflies with the challenge of how to
                                deal with this. One of the main ways in which species are ensuring conditions suit them
                                is by changing the time of year at which they are active and reproduce. Scientists refer
                                to the timing of such lifecycle events as "phenology", so when an animal or plant starts
                                to do something earlier in the year than it usually does, it is said to be "advancing
                                its phenology".
                            </p>

                            <p>
                                These advances have been observed already in a wide range of butterflies - indeed, most
                                species are advancing their phenology to some extent. In Britain, as the average spring
                                temperature has increased by roughly 0.5°C over the past 20 years, species have advanced
                                by between three days and a week on average, to keep in line with cooler temperatures.
                                Is this a sign that butterflies are well equipped to cope with climate change, and
                                readily adjust to new temperatures? Or are these populations under stress, being dragged
                                along unwillingly by unnaturally fast changes? The answer is still unknown, but a new
                                study is seeking to answer these questions.
                            </p>

                            <p>
                                First, the researchers pulled together data from millions of records that had been
                                submitted by butterfly enthusiasts - people who spend their free time observing the
                                activities of different species. This provided information on 130 species of butterflies
                                in Great Britain every year for a 20-year period. They then estimated the abundance and
                                distribution of each species across this time, along with how far north in the country
                                they had moved. The data also, crucially, allowed researchers to estimate subtle changes
                                in what time of the year each species was changing into an adult butterfly.
                            </p>

                            <p>
                                Analysing the trends in each variable, the researchers discovered that species with more
                                flexible lifecycles were more likely to be able to benefit from an earlier emergence
                                driven by climate change. Some species are able to go from caterpillar to butterfly
                                twice or more per year, so that the individual butterflies you see flying in the spring
                                are the grandchildren or great-grandchildren of the individuals seen a year previously.
                            </p>

                            <p>
                                Among these species, researchers observed that those which have been advancing their
                                phenology the most over the 20-year study period also had the most positive trends in
                                abundance, distribution and northwards extent. For these species, such as Britain's
                                tiniest butterfly, the dainty Small Blue, whose colonies are up to a hundred strong,
                                some develop into butterflies early in spring, allowing their summer generations to
                                complete another reproductive cycle by autumn so that more population growth occurs.
                            </p>

                            <p>
                                Other species, however, are less flexible and restricted to a single reproductive cycle
                                per year. For these species, there was no evidence of any benefit to emerging earlier.
                                Indeed, worryingly, it was found that the species in this group that specialise in very
                                specific habitat types, often related to the caterpillar's preferred diet, actually
                                tended to be most at harm from advancing phenology. The beautiful High Brown Fritillary,
                                often described as Britain's most endangered butterfly, is in this group. It is found
                                only in coppiced woodland and limestone pavement habitats. It is also a
                                single-generation butterfly that has advanced its phenology. This suggests that climate
                                change, while undoubtedly not the sole cause, might have played a part in the downfall
                                of this species.
                            </p>

                            <p>
                                All is not lost, however. Many of Britain's single-generation species show the capacity,
                                in continental Europe, to add a second generation in years that are sufficiently warm.
                                Therefore, as the climate continues to warm, species like the Silver-studded Blue might
                                be able to switch to multiple generations in the UK as well, and so begin to extract
                                benefits from the additional warmth, potentially leading to population increases.
                            </p>

                            <p>
                                More immediately, conservationists can arm themselves with all this knowledge to spot
                                the warning signs of species that may be at risk. The White Admiral of southern England,
                                a much sought-after butterfly, experienced a significant increase in numbers from the
                                1920s but has shown a considerable decline in the past 20 years. This may be because the
                                caterpillar exists solely on a diet of a plant called honeysuckle. But it is also likely
                                to be due to climate change.
                            </p>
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
                        <div class="passage-title">Deep-sea mining</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Bacteria from the ocean floor can beat superbugs and cancer. But habitats are at risk from
                            the hunger for marine minerals</p>
                        <div class="passage-text">
                            <h3 style="margin-top:20px;">A</h3>
                            <p>
                                When Professor Mat Upton found that a microbe from a deep-sea sponge was killing
                                pathogenic bugs in his laboratory, he realised it could be a breakthrough in the fight
                                against antibiotic-resistant superbugs, which are responsible for thousands of deaths a
                                year in the UK alone. Further tests confirmed that an antibiotic from the sponge
                                bacteria, found living more than 700 metres under the sea at the Rockall trough in the
                                north-east Atlantic, was previously unknown to science, boosting its potential as a
                                life-saving medicine. But Upton, and other scientists who view the deep ocean and its
                                wealth of unique and undocumented species as a prospecting ground for new medicines,
                                fear such potential will be lost in the rush to exploit the deep sea's equally rich
                                metal and mineral resources.
                            </p>

                            <h3>B</h3>
                            <p>
                                "We're looking at the bioactive potential of marine resources, to see if there are any
                                more medicines or drugs down there before we destroy it for ever," says Upton, a medical
                                microbiologist at the University of Plymouth. He is among many scientists urging a halt
                                to deep-sea mining, asking for time to weigh up the pros and cons. "In sustainability
                                terms, this could be a better way of exploiting the economic potential of the deep sea,"
                                he argues. Oceanographers using remotely operated vehicles have spotted many new
                                species. Among them have been sea cucumbers with tails allowing them to sail along the
                                ocean floor, and a rare "Dumbo" octopus, found 3,000 metres under the Pacific Ocean, off
                                the coast of California. Any one of these could offer lifesaving potential. Upton
                                estimates it could take up to a decade for a newly discovered antibiotic to become a
                                medicine - but the race towards commercial mining in the ocean abyss has already begun.
                            </p>

                            <h3>C</h3>
                            <p>
                                The deep sea contains more nickel, cobalt and rare earth metals than all land reserves
                                combined, according to the US Geological Survey. Mining corporations argue that deep-sea
                                exploration could help diversify the supply of metals and point to the fact that demand
                                for resources such as copper, aluminium, cobalt for electric car batteries and other
                                metals to power technology and smartphones, is soaring. They say that deep-sea mining
                                could yield far superior ore to land mining with little, if any, waste. Different
                                methods of extraction exist, but most involve employing some form of converted machinery
                                previously used in terrestrial mining to excavate materials from the sea floor, at
                                depths of up to 6,000 metres, then drawing a seawater slurry, containing rock and other
                                solid particles, from the sea floor to ships on the surface. The slurry is then
                                "de-watered" and transferred to another vessel for shipping. Extracted seawater is
                                pumped back down and discharged close to the sea floor.
                            </p>

                            <h3>D</h3>
                            <p>
                                But environmental and legal groups have urged caution, arguing there are potentially
                                massive and unknown ramifications for the environment and for nearby communities, and
                                that the global regulatory framework is not yet drafted. "Despite arising in the last
                                half century, the 'new global gold rush' of deep-sea mining shares many features with
                                past resource scrambles - including a general disregard for environmental and social
                                impacts, and the marginalisation of indigenous peoples and their rights," a paper,
                                written by Julie Hunter and Julian Aguon, from Blue Ocean Law, and Pradeep Singh, from
                                the Center for Marine Environmental Sciences, Bremen, argues. The authors say that
                                knowledge of the deep seabed remains extremely limited. "The surface of the Moon, Mars
                                and even Venus have all been mapped and studied in much greater detail, leading marine
                                scientists to commonly remark that, with respect to the deep sea, 'We don't yet know
                                what we need to know'."
                            </p>

                            <h3>E</h3>
                            <p>
                                Scientific research - including a recent paper in Marine Policy journal - has suggested
                                the deep seabed, and hydrothermal vents, which are created when seawater meets volcanic
                                magma, have crucial impacts upon biodiversity and the global climate. The mineral-rich
                                vents and their surrounds are also home to many well-known animals including
                                crustaceans, tubeworms, clams, slugs, anemones and fish. "It is becoming increasingly
                                clear that deep-sea mining poses a grave threat to these vital seabed functions," the
                                paper says. "Extraction methods would produce large sediment plumes and involve the
                                discharge of waste back into the ocean, significantly disturbing seafloor environments,"
                                the paper continues. "On deep sea vents, scientists are clear," says Dr Jon Copley of
                                the National Oceanography Centre, Southampton: "we don't want mining on them."
                            </p>

                            <h3>F</h3>
                            <p>
                                The oceans occupy around 70% of the planet and are relatively unexplored, says Mike
                                Johnston, chief executive of Nautilus, a Canadian underwater exploration company: "It
                                makes sense to explore this untapped potential in an environmentally sustainable way,
                                instead of continually looking at the fast depleting land resources of the planet to
                                meet society's rising needs." Those leading the global rush to place giant mining
                                machines thousands of metres below the sea surface say the environmental impacts will be
                                far lower than on land. But critics say exotic and little-known ecosystems in the deep
                                oceans could be destroyed and must be protected. "Mining will be the greatest assault on
                                deep-sea ecosystems ever inflicted by humans," according to hydrothermal vent expert
                                Verena Tunnicliffe, at the University of Victoria in Canada. She argues that active
                                vents must be off-limits for mining to protect the new knowledge and biotechnology
                                spin-offs they can deliver, and that strict controls must be in place elsewhere.
                            </p>
                            {{-- <h3>Glossary</h3>
                            <p style="margin: 2px 0;">
                                * peat: a brown deposit formed by the partial decomposition of vegetation in wet acidic
                                conditions, often cut out and dried for use as fuel
                            </p>
                            <p style="margin: 2px 0;">
                                * subsidence: the sinking of the Earth's surface, most often caused by the removal of
                                resources from the ground
                            </p> --}}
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


                                <div class="passage-title">The Unselfish Gene</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    A psychologist gives his view on how humans became self-centred</p>

                                <div class="passage-text">

                                    <p>
                                        There has long been a general assumption that human beings are essentially
                                        selfish. We're apparently ruthless, with strong impulses to compete against each
                                        other for resources and to accumulate power and possessions. If we are kind to
                                        one another, it's usually because we have ulterior motives. If we are good, it's
                                        only because we have managed to control and transcend our innate selfishness and
                                        brutality.
                                    </p>

                                    <p>
                                        This bleak view of human nature is closely associated with the science writer
                                        Richard Dawkins, whose 1976 book "The Selfish Gene" became popular because it
                                        fitted so well with - and helped to justify - the competitive and
                                        individualistic ethos that was so prevalent in late 20th-century societies. Like
                                        many others, Dawkins justifies his views with reference to the field of
                                        evolutionary psychology. Evolutionary psychology theorises that present-day
                                        human traits developed in prehistoric times, during what is termed the
                                        "environment of evolutionary adaptedness".
                                    </p>

                                    <p>
                                        Prehistory is usually seen as a period of intense competition, when life was
                                        such a brutal battle that only those with traits such as selfishness, aggression
                                        and ruthlessness survived. And because survival depended on access to resources
                                        - such as rivers, forests and animals - there was bound to be conflict between
                                        rival groups, which led to the development of traits such as racism and warfare.
                                        This seems logical. But, in fact, the assumption on which this all rests - that
                                        prehistoric life was a desperate struggle for survival - is false.
                                    </p>

                                    <p>
                                        It's important to remember that in the prehistoric era, the world was very
                                        sparsely populated. According to some estimates, around 15,000 years ago, the
                                        population of Europe was only 29,000, and the population of the whole world was
                                        less than half a million. Humans at that time were hunter-gatherers: people who
                                        lived by hunting wild animals and collecting wild plants. With such small
                                        population densities, it seems unlikely that prehistoric hunter-gatherer groups
                                        had to compete against each other for resources or had any need to develop
                                        ruthlessness and competitiveness, or to go to war.
                                    </p>

                                    <p>
                                        There is significant evidence to back this notion from contemporary
                                        hunter-gatherer groups, who live in the same way as prehistoric humans did. As
                                        the anthropologist Bruce Knauft has remarked, hunter-gatherers are characterised
                                        by "extreme political and sexual egalitarianism". Knauft has observed that
                                        individuals in such groups don't accumulate property or possessions and have an
                                        ethical obligation to share everything. They also have methods of preserving
                                        egalitarianism by ensuring that disparities of status don't arise.
                                    </p>

                                    <p>
                                        The “!Kung” people of southern Africa, for example, swap arrows before going
                                        hunting and when an animal is killed, the acclaim does not go to the person who
                                        fired the arrow, but to the person the arrow belongs to. And if a person becomes
                                        too domineering, the other members of the group ostracise them, exiling the
                                        offender from society. Typically in such groups, men do not dictate what women
                                        do. Women in hunter-gatherer groups worldwide often benefit from a high level of
                                        autonomy, being able to select their own marriage partners, decide what work
                                        they do and work whenever they choose. And if a marriage breaks down, they have
                                        custody rights over their children.
                                    </p>

                                    <p>
                                        Many anthropologists believe that societies such as the “!Kung” were normal
                                        until a few thousand years ago, when population growth led to the development of
                                        agriculture and a settled lifestyle. In view of the above, there seems little
                                        reason to assume that traits such as racism, warfare and male domination should
                                        have been selected by evolution - as they would have been of little benefit in
                                        the prehistoric era. Individuals who behaved selfishly and ruthlessly would be
                                        less likely to survive, since they would have been ostracised from their groups.
                                    </p>

                                    <p>
                                        It makes more sense, then, to see traits such as cooperation, egalitarianism,
                                        altruism and peacefulness as innate characteristics of human beings. These were
                                        the traits that were prevalent in human life for tens of thousands of years. So
                                        presumably these traits are still strong in us now.
                                    </p>

                                    <p>
                                        But if prehistoric life wasn't really as brutal as has often been assumed, why
                                        do modern humans behave so selfishly and ruthlessly? Perhaps these negative
                                        traits should be seen as a later development, the result of environmental and
                                        psychological factors. Research has shown repeatedly that when the natural
                                        habitats of primates such as apes and gorillas are disrupted, they tend to
                                        become more violent and hierarchical.
                                    </p>

                                    <p>
                                        So, it could well be that the same thing has happened to us. I believe that the
                                        end of the hunter-gatherer lifestyle and the advent of farming was connected to
                                        a psychological change that occurred in some groups of people. There was a new
                                        sense of individuality and separateness, which led to a new selfishness, and
                                        ultimately to hierarchical societies, patriarchy and warfare. At any rate, these
                                        negative traits appear to have developed so recently that it doesn't seem
                                        feasible to explain them in adaptive or evolutionary terms.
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
                            <h2 class="questions-title">Questions 1–6</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 1-6 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information on
                                this</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                <!-- Question 1 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>1.</strong> Forty years ago, there were fewer butterflies
                                        in Britain than at present.</p>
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
                                    <p class="q-text"><strong>2.</strong> Caterpillars are eaten by a number of
                                        different predators.</p>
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
                                    <p class="q-text"><strong>3.</strong> 'Phenology' is a term used to describe a
                                        creature's ability to alter the location of a lifecycle event.</p>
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
                                    <p class="q-text"><strong>4.</strong> Some species of butterfly have a reduced
                                        lifespan due to spring temperature increases.</p>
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
                                    <p class="q-text"><strong>5.</strong> There is a clear reason for the adaptations
                                        that butterflies are making to climate change.</p>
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
                                    <p class="q-text"><strong>6.</strong> The data used in the study was taken from the
                                        work of amateur butterfly watchers.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q6" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q6" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q6" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q6" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 7–13</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each
                                answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>7-13</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Butterflies in the UK</div>




                            <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                <ul style="list-style:none; padding-left:0;">
                                    <div> <strong> The Small Blue</strong></div>
                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        lives in large
                                        <strong>7</strong>
                                        <input type="text" id="q7" name="q7" class="answer-box">
                                    </li>

                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        first appears at the start of
                                        <strong>8</strong>
                                        <input type="text" id="q8" name="q8" class="answer-box">
                                    </li>

                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        completes more than one reproductive cycle per year
                                    </li>
                                    <div> <strong> The High Brown Fritillary</strong></div>
                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        has one reproductive cycle, is considered to be more
                                        <strong>9</strong>
                                        <input type="text" id="q9" name="q9" class="answer-box">
                                        than other species
                                    </li>

                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        its caterpillars occupy a limited range of
                                        <strong>10</strong>
                                        <input type="text" id="q10" name="q10" class="answer-box">
                                    </li>
                                    <div> <strong> The Silver-studded Blue </strong></div>
                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        is already able to reproduce twice a year in warm areas
                                        of

                                        <input type="text" id="q11" name="q11"
                                            class="answer-box"><strong>11</strong>
                                    </li>
                                    <div> <strong>The White Admiral </strong></div>
                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        is found in
                                        <strong>12</strong>
                                        <input type="text" id="q12" name="q12" class="answer-box">
                                        areas of England
                                    </li>

                                    <li style="margin-bottom:10px;padding-left:20px;">
                                        both climate change and the
                                        <strong>13</strong>
                                        <input type="text" id="q13" name="q13" class="answer-box">
                                        of the caterpillar are possible reasons for decline
                                    </li>

                                </ul>
                                <br>

                            </div>
                        </div>

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-17</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs,<strong> A-F?</strong> </p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-F</strong>,in boxes
                                <strong> 14-17 </strong> on your answer sheet.?
                            </p>
                            <br>
                            <div style="margin-top:20px;">

                                <!-- Q14 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">14.</strong>
                                    reference to the rapidly increasing need for one raw material in the transport
                                    industry

                                    <select name="q14"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">14</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                    </select>
                                </div>

                                <!-- Q15 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">15.</strong>
                                    a rough estimate of the area of the Earth covered by the oceans

                                    <select name="q15"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">15</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                    </select>
                                </div>

                                <!-- Q16 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">16.</strong>
                                    how a particular underwater habitat, where minerals and organisms co-exist, is
                                    formed

                                    <select name="q16"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">16</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                    </select>
                                </div>

                                <!-- Q17 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">17.</strong>
                                    reference to the fact that the countries of the world have yet to agree on rules for
                                    the exploration of the seabed

                                    <select name="q17"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">17</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                    </select>
                                </div>

                            </div>
                            <br>
                            <h2 class="questions-title">Questions 18-23</h2>
                            <p class="instructions">Look at the following statements (Questions 18-23) and the list of
                                experts below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Match each statement with the correct
                                person or people, A-E.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-E</strong> ,next to questions
                                <strong> 18-23</strong>.
                            </p>
                            <p style="font-size: 16px; margin-bottom: 10px;"><strong>NB </strong>You may use any letter
                                more than once..
                            </p>

                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">

                                        <h3 style="margin:0 0 10px 0; text-align:center;">List of People</h3>

                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                            <li><span style="display:inline-block; width:20px;">A.</span> Professor Mat
                                                Upton</li>
                                            <li><span style="display:inline-block; width:20px;">B.</span> Julie Hunter,
                                                Julian Aguon and Pradeep Singh</li>
                                            <li><span style="display:inline-block; width:20px;">C.</span> Dr Jon Copley
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">D.</span> Mike Johnston
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">E.</span> Verena
                                                Tunnicliffe
                                            </li>
                                        </ul>

                                    </div>

                                </div>

                                <br>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">18.</strong>
                                    A move away from the exploration of heavily mined reserves on land is a good idea.

                                    <select name="q18"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">18</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">19.</strong>
                                    The negative effects of undersea exploration on local areas and their inhabitants
                                    are being ignored.

                                    <select name="q19"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">19</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">20.</strong>
                                    There are more worthwhile things to extract from the sea than minerals.

                                    <select name="q20"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">20</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">21.</strong>
                                    No other form of human exploration will have such a destructive impact on marine
                                    life as deep-sea mining.

                                    <select name="q21"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">21</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">22.</strong>
                                    More is known about outer space than about what lies beneath the oceans.

                                    <select name="q22"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">22</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">23.</strong>
                                    There is one marine life habitat where experts agree mining should not take place.

                                    <select name="q23"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">23</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>

                                    </select>
                                </div>
                            </div>
                            <br>
                            <br>

                            <h2 class="questions-title">Questions 24-26</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>24-26</strong> on your answer sheet.
                            </p>
                            <br>
                            <br>
                            <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                                Mining the sea floor
                                </h2>
                                <div style="margin-top:0px;line-height:1.5;" class="form-field" id="field-q24">
                                    <label>
                                        Mining corporations believe that the mineral resources lying under the sea may
                                        be
                                        superior to those found in the earth. They also say that these can be removed
                                        without producing much
                                        <strong>24 <input type="text" id="q24" name="q24"
                                                class="answer-box"></strong>
                                        .
                                    </label>
                                </div>

                                <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q25">
                                    <label>
                                        The extraction is often done by adapting the
                                        <strong>25 <input type="text" id="q25" name="q25"
                                                class="answer-box"></strong>
                                        that has already been used to work on land.
                                    </label>
                                </div>

                                <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q26">
                                    <label>
                                        The method of excavation involves removing the seawater from the slurry that is
                                        brought up to ships and returning it to the seabed. However, concerned groups
                                        strongly believe that
                                        <strong>26 <input type="text" id="q26" name="q26"
                                                class="answer-box"></strong>
                                        is necessary due to the possible number of unidentified consequences.
                                    </label>
                                </div>

                                <br>

                        </div>



                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 27-30</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                27. What is the writer doing in the first paragraph?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="A"> A.
                                    setting out two opposing views about human nature
                                    <input type="radio" name="q27" value="" checked
                                        style="display:none;">
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="B"> B.
                                    justifying his opinion about our tendency to be greedy
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="C"> C.
                                    describing a commonly held belief about people's behaviour
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="D"> D.
                                    explaining why he thinks that humans act in a selfish manner
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                28. What point is made about Richard Dawkins' book The Selfish Gene?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="A"> A.
                                    Its appeal lay in the radical nature of its ideas.
                                    <input type="radio" name="q28" value="" checked
                                        style="display:none;">
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="B"> B.
                                    Its success was due to the scientific support it offered.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="C"> C.
                                    It presented a view that was in line with the attitudes of its time.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="D"> D.
                                    It took an innovative approach to the analysis of human psychology.
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                29. What does the writer suggest about the prehistoric era in the fourth paragraph?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="A"> A.
                                    Societies were more complex than many people believe.
                                    <input type="radio" name="q29" value="" checked
                                        style="display:none;">
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="B"> B.
                                    Supplies of natural resources were probably relatively plentiful.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="C"> C.
                                    Most estimates about population sizes are likely to be inaccurate.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="D"> D.
                                    Humans moved across continents more than was previously thought.
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                30. The writer refers to Bruce Knauft's work as support for the idea that
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="A"> A.
                                    selfishness is a relatively recent development in human societies.
                                    <input type="radio" name="q30" value="" checked
                                        style="display:none;">
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="B"> B.
                                    only people in isolated communities can live in an unselfish manner.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="C"> C.
                                    very few lifestyles have survived unchanged since prehistoric times.
                                </label>

                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="D"> D.
                                    hunter-gatherer cultures worldwide are declining in number.
                                </label>
                            </div>
                        </div>
                         <br>
                        <h2 class="questions-title">Questions 31-35</h2>
                        <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                            </strong>
                            from the passage for each answer</p>
                        <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                            <strong>31-35</strong> on your answer sheet.
                        </p>
                        <br>

                        <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                            Contemporary hunter-gatherer societies
                            </h2>
                            <div style="margin-top:0px; line-height:1.6; font-family:Arial,sans-serif;">

                                <div class="form-field" id="field-q31" style="margin-bottom:10px;">
                                    <label>
                                        Bruce Knauft's research shows that contemporary hunter-gatherer societies tend
                                        to exhibit a high level of
                                        <strong>31
                                            <input type="text" id="q31" name="q31" class="answer-box">
                                        </strong>
                                        in all areas of life.
                                    </label>
                                </div>

                                <div class="form-field" id="field-q32" style="margin-bottom:10px;">
                                    <label>
                                        In these cultures, distributing resources fairly among all members is a moral
                                        obligation. These societies also employ strategies to prevent differences in
                                        <strong>32
                                            <input type="text" id="q32" name="q32" class="answer-box">
                                        </strong>
                                        occurring.
                                    </label>
                                </div>

                                <div class="form-field" id="field-q33" style="margin-bottom:10px;">
                                    <label>
                                        For example, the “!Kung” follow a custom whereby the credit for one person's
                                        success at
                                        <strong>
                                            <input type="text" id="q33" name="q33"
                                                class="answer-box">33
                                        </strong>
                                        is given to another member of the group.
                                    </label>
                                </div>

                                <div class="form-field" id="field-q34" style="margin-bottom:10px;">
                                    <label>
                                        Individuals who behave in a
                                        <strong>34
                                            <input type="text" id="q34" name="q34" class="answer-box">
                                        </strong>
                                        manner are punished by being excluded from the group.
                                    </label>
                                </div>

                                <div class="form-field" id="field-q35">
                                    <label>
                                        Women have a considerable amount of
                                        <strong>35
                                            <input type="text" id="q35" name="q35" class="answer-box">
                                        </strong>
                                        in choices regarding work and marriage.
                                    </label>
                                </div>

                            </div>

                    </div>
                    <div class="questions-section">


                        <h2 class="questions-title">Questions 36-40</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes 36-40 on your answer sheet,
                            choose.</p>
                        <br>
                        <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                            claims of the writer</p>
                        <p class="statement"><span class="highlight">NO</span>if the statement contradicts the
                            claims of the writer</p>
                        <p class="statement"><span class="highlight">NOT GIVEN</span>if it is impossible to say
                            what the writer thinks about this</p>
                        <br>


                        <div style="margin-top:25px;font-family:Arial,sans-serif;">

                            <div class="mc-question" id="field-q36">
                                <p class="q-text"><span style="font-weight:700;">36. </span>
                                    Some anthropologists are mistaken about the point when the number of societies such
                                    as the “!Kung” began to decline.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q36" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q36" value=""
                                            checked></label>
                                    <label><input type="radio" name="q36" value="NO">NO</label>
                                    <label><input type="radio" name="q36" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q37">
                                <p class="q-text"><span style="font-weight:700;">37. </span>
                                    Humans who developed warlike traits in prehistory would have had an advantage over
                                    those who did not.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q37" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q37" value=""
                                            checked></label>
                                    <label><input type="radio" name="q37" value="NO">NO</label>
                                    <label><input type="radio" name="q37" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q38">
                                <p class="q-text"><span style="font-weight:700;">38. </span>
                                    Being peaceful and cooperative is a natural way for people to behave.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q38" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q38" value=""
                                            checked></label>
                                    <label><input type="radio" name="q38" value="NO">NO</label>
                                    <label><input type="radio" name="q38" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q39">
                                <p class="q-text"><span style="font-weight:700;">39. </span>
                                    Negative traits are more apparent in some modern cultures than in others.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q39" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q39" value=""
                                            checked></label>
                                    <label><input type="radio" name="q39" value="NO">NO</label>
                                    <label><input type="radio" name="q39" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q40">
                                <p class="q-text"><span style="font-weight:700;">40. </span>
                                    Animal research has failed to reveal a link between changes in the environment and
                                    the emergence of aggressive tendencies.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q40" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q40" value=""
                                            checked></label>
                                    <label><input type="radio" name="q40" value="NO">NO</label>
                                    <label><input type="radio" name="q40" value="NOT GIVEN">NOT GIVEN</label>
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
