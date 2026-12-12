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
            /* font-weight: 700; */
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


                        <div class="passage-title">Archaeologists discover evidence of prehistoric island settlers</div>
                        <div class="passage-text">

                            <p>In early April 2019, Dr Ceri Shipton and his colleagues from Australian National
                                University became the first archaeologists to explore Obi, one of many tropical islands
                                in Indonesia's Maluku Utara province.The research team's discoveries suggest that the
                                prehistoric people who lived on Obi were adept on both land and sea, hunting in the
                                dense rainforest, foraging on the seashore, and possibly even voyaging between islands.
                            </p>

                            <p>The excavations were part of a project to learn more about how people first dispersed
                                from mainland Asia, through the Indonesian archipelago and into the prehistoric
                                continent that once connected Australia and New Guinea.The team's earlier research
                                suggested that the northernmost islands in the group, known as the Wallacean islands,
                                including Obi, would have offered the easiest migration route.It also seemed likely that
                                these islands were crucial "stepping stones" on humans' island-hopping voyages through
                                this region millennia ago.But to support this idea, they needed archaeological evidence
                                for humans living in this remote area in the ancient past.So, they travelled to Obi to
                                look for sites that might reveal evidence of early occupation.</p>

                            <p>Just inland from the village of Kelo on Obi's northern coast, Shipton and his colleagues
                                found two caves containing prehistoric rock shelters that were suitable for
                                excavation.With the permission and help of the local people of Kelo, they dug a small
                                test excavation in each shelter.There they found numerous artefacts, including fragments
                                of axes, some dating to about 14,000 years ago.The earliest axes at Kelo were made using
                                clam shells.Axes made from clam shells from roughly the same time had also previously
                                been found elsewhere in this region, including on the nearby island of Gebe to the
                                northeast.As on Gebe, it is highly likely that Obi's axes were used in the construction
                                of canoes, thus allowing these early peoples to maintain connections between communities
                                on neighbouring islands.</p>

                            <p>The oldest cultural layers from the Kelo site provided the team with the earliest record
                                for human occupation on Obi, dating back around 18,000 years.At this time the climate
                                was drier and colder than today, and the island's dense rainforests would likely have
                                been much less impenetrable than they are now.Sea levels were about 120 metres lower,
                                meaning Obi was a much larger island, encompassing what is today the separate island of
                                Bisa, as well as several other small islands nearby.
                            </p>

                            <p>Roughly 11,700 years ago, as the most recent ice age ended, the climate became
                                significantly warmer and wetter, no doubt making Obi's jungle much thicker.According to
                                the researchers, it is no coincidence that around this time the first axes crafted from
                                stone rather than sea shells appear, likely in response to their heavy-duty use for
                                clearing and modification of the increasingly dense rainforest.While stone takes about
                                twice as long to grind into an axe compared to shell, the harder material keeps its
                                sharp edge for longer.</p>

                            <p>Judging by the bones which the researchers unearthed in the Kelo caves, people living
                                there mainly hunted the Rothschild's cuscus, a possum-like creature that still lives on
                                Obi today.As the forest grew more dense, people probably used axes to clear patches of
                                forest and make hunting easier.</p>

                            <p>Shipton's team's excavation of the shelters at the Kelo site unearthed a volcanic glass
                                substance called obsidian, which must have been brought over from another island, as
                                there is no known source on Obi.It also revealed particular types of beads, similar to
                                those previously found on islands in southern Wallacea.These finds again support the
                                idea that Obi islanders routinely travelled to other islands.</p>

                            <p>The excavations suggest people successfully lived in the two Kelo shelters for about
                                10,000 years.But then, about 8,000 years ago, both were abandoned.Did the residents
                                leave Obi completely, or move elsewhere on the island?Perhaps the jungle had grown so
                                thick that axes were no longer a match for the dense undergrowth.Perhaps people simply
                                moved to the coast and turned to fishing rather than hunting as a means of survival.</p>

                            <p>Whatever the reason for the departure, there is no evidence for use of the Kelo shelters
                                after this time, until about 1,000 years ago, when they were re-occupied by people who
                                owned pottery as well as items made out of gold and silver.It seems likely, in view of
                                Obi's location, that this final phase of occupation also saw the Kelo shelters used by
                                people involved in the historic trade in spices between the Maluku islands and the rest
                                of the world.</p>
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
                        <div class="passage-title">The global importance of wetlands</div>
                        {{-- <p style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                        Athletes and stress</p> --}}
                        <div class="passage-text">
                            <br>
                            <h3>A</h3>
                            <p>Wetlands are areas where water covers the soil, or is present either at or near the
                                surface of the soil, for all or part of the year.These are complex ecosystems, rich in
                                unique plant and animal life.But according to the World Wide Fund for Nature (WWFN),
                                half of the world's wetlands have disappeared since 1990 - converted or destroyed for
                                commercial development, drainage schemes and the extraction of minerals and peat*.Many
                                of those that remain have been damaged by agricultural pesticides and fertilisers,
                                industrial pollutants, and construction works.</p>
                            <h3>B</h3>
                            <p>Throughout history, humans have gathered around wetlands, and their fertile ecosystems
                                have played an important part in human development.Consequently, they are of
                                considerable religious, historical and archaeological value to many communities around
                                the world."Wetlands directly support the livelihoods and well-being of millions of
                                people," says Dr Matthew McCartney, principal researcher and hydrologist at the
                                International Water Management Institute (IWMI)."In many developing countries, large
                                numbers of people are dependent on wetland agriculture for their livelihoods."</p>
                            <h3>C</h3>
                            <p>They also serve a crucial environmental purpose."Wetlands are one of the key tools in
                                mitigating climate change across the planet," says Pieter van Eijk, head of Climate
                                Adaptation at Wetlands International (WI), pointing to their use as buffers that protect
                                coastal areas from sea-level rise and extreme weather events such as hurricanes and
                                flooding.Wetland coastal forests provide food and water, as well as shelter from storms,
                                and WI and other agencies are working to restore those forests which have been lost."It
                                can be as simple as planting a few trees per hectare to create shade and substantially
                                change a microclimate," he says."Implementing climate change projects isn't so much
                                about money."</p>
                            <h3>D</h3>
                            <p>The world's wetlands are, unfortunately, rich sources for in-demand commodities, such as
                                palm oil and pulpwood.Peatlands - wetlands with a waterlogged organic soil layer - are
                                particularly targeted.When peatlands are drained for cultivation, they become net carbon
                                emitters instead of active carbon stores, and, according to Marcel Silvius, head of
                                Climate-smart Land-use at WI, this practice causes six per cent of all global carbon
                                emissions.The clearance of peatlands for planting also increases the risk of forest
                                fires, which release huge amounts of CO₂. "We're seeing huge peatland forests with
                                extremely high biodiversity value being lost for a few decades of oil palm revenues,"
                                says Silvius.</p>
                            <h3>E</h3>
                            <p>The damage starts when logging companies arrive to clear the trees.They dig ditches to
                                enter the peat swamps by boat and then float the logs out the same way.These are then
                                used to drain water out of the peatlands to allow for the planting of corn, oil palms or
                                pulpwood trees.Once the water has drained away, bacteria and fungi then break down the
                                carbon in the peat and turn it into CO₂ and methane.Meanwhile, the remainder of the
                                solid matter in the peat starts to move downwards, in a process known as
                                subsidence*.Peat comprises 90 per cent water, so this is one of the most alarming
                                consequences of peatland clearances."In the tropics, peat subsides at about four
                                centimetres a year, so within half a century, very large landscapes on Sumatra and
                                Borneo will become flooded as the peat drops below water level," says Silvius."It's a
                                huge catastrophe that's in preparation.Some provinces will lose 40 per cent of their
                                landmass."</p>
                            <h3>F</h3>
                            <p>And while these industries affect wetlands in ways that can easily be documented, Dr Dave
                                Tickner of the WWFN believes that more subtle impacts can be even more
                                devastating."Sediment run-off and fertilisers can be pretty invisible," says
                                Tickner."Over-extraction of water is equally invisible.You do get shock stories about
                                rivers running red, or even catching fire, but there's seldom one big impact that really
                                hurts a wetland."Tickner does not blame anyone for deliberate damage, however."I've
                                worked on wetland issues for 20 years and have never met anybody who wanted to damage a
                                wetland," he says."It isn't something that people generally set out to do.Quite often,
                                the effects simply come from people trying to make a living."</p>

                            <h3>G</h3>
                            <p>Silvius also acknowledges the importance of income generation."It's not that we just want
                                to restore the biodiversity of wetlands - which we do - but we recognise there's a need
                                to provide an income for local people."This approach is supported by IWMI."The idea is
                                that people in a developing country will only protect wetlands if they value and profit
                                from them," says McCartney."For sustainability, it's essential that local people are
                                involved in wetland planning and decision making and have clear rights to use wetlands."
                            </p>


                            <h3>H</h3>
                            <p>The fortunes of wetlands would be improved, Silvius suggests, if more governments
                                recognised their long-term value."Different governments have different attitudes," he
                                says, and goes on to explain that some countries place a high priority on restoring
                                wetlands, while others still deny the issue.McCartney is cautiously optimistic,
                                however."Awareness of the importance of wetlands is growing," he says."It's true that
                                wetland degradation still continues at a rapid pace, but my impression is that things
                                are slowly changing."</p>
                            <h3>Glossary</h3>
                            <p style="margin: 2px 0;">
                                * peat: a brown deposit formed by the partial decomposition of vegetation in wet acidic
                                conditions, often cut out and dried for use as fuel
                            </p>
                            <p style="margin: 2px 0;">
                                * subsidence: the sinking of the Earth's surface, most often caused by the removal of
                                resources from the ground
                            </p>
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


                                <div class="passage-title">Is the era of artificial speech translation upon us?</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Once the stuff of science fiction, technology that enables people to talk using
                                    different languages is now here. But how effective is it?</p>

                                <div class="passage-text">

                                    <p>LNoise, Alex Waibel tells me, is one of the major challenges that artificial
                                        speech translation has to meet.A device may be able to recognise speech in a
                                        laboratory, or a meeting room, but will struggle to cope with the kind of
                                        background noise I can hear in my office surrounding Professor Waibel as he
                                        speaks to me from Kyoto station in Japan.I'm struggling to follow him in
                                        English, on a scratchy line that reminds me we are nearly 10,000 kilometres
                                        apart - and that distance is still an obstacle to communication even if you're
                                        speaking the same language, as we are.We haven't reached the future yet.If we
                                        had, Waibel would have been able to speak more comfortably in his native German
                                        and I would have been able to hear his words in English.</p>

                                    <p>At Karlsruhe Institute of Technology, where he is a professor of computer
                                        science, Waibel and his colleagues already give lectures in German that their
                                        students can follow in English via an electronic translator.The system generates
                                        text that students can read on their laptops or phones, so the process is
                                        somewhat similar to subtitling.It helps that lecturers speak clearly, don't have
                                        to compete with background chatter, and say much the same thing each year.
                                    </p>

                                    <p>The idea of artificial speech translation has been around for a long time.Douglas
                                        Adams' science fiction novel, "The Hitchhiker's Guide to the Galaxy", published
                                        in 1979, featured a life form called the "Babel fish" which, when placed in the
                                        ear, enabled a listener to understand any language in the universe.It came to
                                        represent one of those devices that technology enthusiasts dream of long before
                                        they become practically realisable, like TVs flat enough to hang on walls:
                                        objects that we once could only dream of having but that are now commonplace.Now
                                        devices that look like prototype Babel fish have started to appear, riding a
                                        wave of advances in artificial translation and voice recognition.
                                    </p>

                                    <p>At this stage, however, they seem to be regarded as eye-catching novelties rather
                                        than steps towards what Waibel calls "making a language-transparent
                                        society".They tend to be domestic devices or applications suitable for hotel
                                        check-ins, for example, providing a practical alternative to speaking
                                        traveller's English.The efficiency of the translator is less important than the
                                        social function.However, "Professionals are less inclined to be patient in a
                                        conversation," founder and CEO at Waverly Labs, Andrew Ochoa, observes.To
                                        redress this, Waverly is now preparing a new model for professional
                                        applications, which entails performance improvements in speech recognition,
                                        translation accuracy and the time it takes to deliver the translated speech.
                                    </p>

                                    <p>For a conversation, both speakers need to have devices called Pilots (translator
                                        earpieces) in their ears."We find that there's a barrier with sharing one of the
                                        earphones with a stranger," says Ochoa.That can't have been totally
                                        unexpected.The problem would be solved if earpiece translators became
                                        sufficiently prevalent that strangers would be likely to already have their own
                                        in their ears.Whether that happens, and how quickly, will probably depend not so
                                        much on the earpieces themselves, but on the prevalence of voice-controlled
                                        devices and artificial translation in general.</p>

                                    <p>
                                        Waibel highlights the significance of certain Asian nations, noting that voice
                                        translation has really taken off in countries such as Japan with a range of
                                        systems.There is still a long way to go, though.A translation system needs to be
                                        simultaneous, like the translator's voice speaking over the foreign politician
                                        being interviewed on the TV, rather than in sections that oblige speakers to
                                        pause after every few remarks and wait for the translation to be delivered.It
                                        needs to work offline, for situations where internet access isn't possible, and
                                        to address apprehensions about the amount of private speech data accumulating in
                                        the cloud, having been sent to servers for processing.
                                    </p>

                                    <p>Systems not only need to cope with physical challenges such as noise, they will
                                        also need to be socially aware by addressing people in the right way.Some
                                        cultural traditions demand solemn respect for academic status, for example, and
                                        it is only polite to respect this.Etiquette-sensitive artificial translators
                                        could relieve people of the need to know these differing cultural norms.At the
                                        same time, they might help to preserve local customs, slowing the spread of
                                        habits associated with international English, such as its readiness to get on
                                        first-name terms.</p>

                                    <p>Professors and other professionals will not outsource language awareness to
                                        software, though.If the technology matures into seamless, ubiquitous artificial
                                        speech translation, it will actually add value to language skills.Whether it
                                        will help people conduct their family lives or relationships is open to question
                                        - though one noteworthy possibility is that it could overcome the language
                                        barriers that often arise between generations after migration, leaving children
                                        and their grandparents without a shared language.
                                    </p>
                                    <p>
                                        Whatever uses it is put to, though, it will never be as good as the real
                                        thing.Even if voice-morphing technology simulates the speaker's voice, their lip
                                        movements won't match, and they will look like they are in a dubbed movie.The
                                        contrast will underline the value of shared languages, and the value of learning
                                        them.Sharing a language can promote a sense of belonging and community, as with
                                        the international scientists who use English as a lingua franca, where their
                                        predecessors used Latin.Though the practical need for a common language will
                                        diminish, the social value of sharing one will persist.And software will never
                                        be a substitute for the subtle but vital understanding that comes with knowledge
                                        of a language.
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
                            <p class="instructions">In boxes 1-7 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information on
                                this</p>
                            <br>

                            <div style="margin-top:20px;">

                                <!-- Question 1 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>1.</strong> Archaeological research had taken place on the
                                        island of Obi before the arrival of Ceri Shipton and his colleagues.</p>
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
                                    <p class="q-text"><strong>2.</strong> At the Kelo sites, the researchers found the
                                        first clam shell axes ever to be discovered in the region.</p>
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
                                    <p class="q-text"><strong>3.</strong> The size of Obi today is less than it was
                                        18,000 years ago.</p>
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
                                    <p class="q-text"><strong>4.</strong> A change in the climate around 11,700 years
                                        ago had a greater impact on Obi than on the surrounding islands.</p>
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
                                    <p class="q-text"><strong>5.</strong> The researchers believe there is a connection
                                        between warmer, wetter weather and a change in the material used to make axes.
                                    </p>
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
                                    <p class="q-text"><strong>6.</strong> Shipton's team were surprised to find
                                        evidence of the Obi islanders' hunting practices.</p>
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
                                    <p class="q-text"><strong>7.</strong> It is thought that the Kelo shelters were
                                        occupied continuously until about 1,000 years ago.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q7" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q7" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q7" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                        <input type="radio" name="q7" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 8–13</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each
                                answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>8-13</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">The
                                tennis racket and how it has changed</div>



                            <div style="margin-top:20px;">

                                <ul>
                                    <div style="font-weight:bold;">
                                        Excavations of rock shelters inside
                                        <strong>8</strong>
                                        <input type="text" id="q8" name="q8" class="answer-box">
                                        near the village of Kelo
                                    </div>
                                    <br>
                                    <div class="form-field">
                                        <label> <strong>revealed:</strong></label>
                                    </div>
                                    <div class="form-field">
                                        &nbsp;&nbsp;<label>axes from around 14,000 years ago, probably used to make
                                            canoes</label>
                                    </div>

                                    <div class="form-field" id="field-q9">
                                        &nbsp;&nbsp;<label>
                                            axes made out of
                                            <strong>9</strong>
                                            <input type="text" id="q9" name="q9" class="answer-box">,
                                            dating from around 11,700 years ago
                                        </label>
                                    </div>

                                    <div class="form-field" id="field-q10">
                                        &nbsp;&nbsp;<label>
                                            <strong>10</strong>
                                            <input type="text" id="q10" name="q10" class="answer-box">
                                            of an animal: evidence of what ancient islanders ate
                                        </label>
                                    </div>

                                    <div class="form-field">
                                        &nbsp;&nbsp;<label>evidence of travel between islands:</label>
                                    </div>

                                    <div class="form-field">
                                        &nbsp;&nbsp; &nbsp;&nbsp;<label>obsidian: a material that is not found naturally
                                            on
                                            Obi</label>
                                    </div>

                                    <div class="form-field" id="field-q11">
                                        &nbsp;&nbsp;&nbsp;&nbsp;<label>
                                            <strong>11</strong>
                                            <input type="text" id="q11" name="q11" class="answer-box">
                                            which resembled ones found on other islands
                                        </label>
                                    </div>
                                </ul>

                                <div style="margin-top:14px;padding-bottom:10px;">
                                    <strong>It is thought that from 8,000 years ago, Obi islanders:</strong>
                                </div>

                                <ul>
                                    <div class="form-field">
                                        &nbsp;&nbsp;<label>may have switched from hunting to fishing</label>
                                    </div>

                                    <div class="form-field" id="field-q12">
                                        &nbsp;&nbsp;<label>
                                            had
                                            <strong>12</strong>
                                            <input type="text" id="q12" name="q12" class="answer-box">
                                            as well as items made out of metal
                                        </label>
                                    </div>

                                    <div class="form-field" id="field-q13">
                                        &nbsp;&nbsp;<label>
                                            probably took part in the production and sale of
                                            <strong>13</strong>
                                            <input type="text" id="q13" name="q13" class="answer-box">
                                        </label>
                                    </div>
                                </ul>
                                <br>

                            </div>
                        </div>

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-17</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs,<strong> A-H?</strong> </p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-H</strong>,in boxes
                                <strong> 14-17 </strong> on your answer sheet.?
                            </p>

                            <div style="margin-top:20px;">

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;  line-height:1.6; font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">14.</strong>
                                    reference to the need to ensure that inhabitants of wetland regions continue to
                                    benefit from them

                                    <select name="q14"
                                        style="padding:6px 28px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none; appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image:url('data:image/svg+xml;utf8,<svg fill=%27gray%27 height=%2720%27 viewBox=%270 0 20 20%27 width=%2720%27 xmlns=%27http://www.w3.org/2000/svg%27><path d=%27M5 7l5 5 5-5H5z%27/></svg>'); background-repeat:no-repeat; background-position:right 8px center; background-size:14px;">
                                        <option value="">14</option>
                                        <option>A</option>
                                        <option>B</option>
                                        <option>C</option>
                                        <option>D</option>
                                        <option>E</option>
                                        <option>F</option>
                                        <option>G</option>
                                        <option>H</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;  line-height:1.6; font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">15.</strong>
                                    the proportion of wetlands which have already been lost

                                    <select name="q15"
                                        style="padding:6px 28px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none; appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image:url('data:image/svg+xml;utf8,<svg fill=%27gray%27 height=%2720%27 viewBox=%270 0 20 20%27 width=%2720%27 xmlns=%27http://www.w3.org/2000/svg%27><path d=%27M5 7l5 5 5-5H5z%27/></svg>'); background-repeat:no-repeat; background-position:right 8px center; background-size:14px;">
                                        <option value="">15</option>
                                        <option>A</option>
                                        <option>B</option>
                                        <option>C</option>
                                        <option>D</option>
                                        <option>E</option>
                                        <option>F</option>
                                        <option>G</option>
                                        <option>H</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff; border-radius:8px;  line-height:1.6; font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">16.</strong>
                                    reference to the idea that people are beginning to appreciate the value of wetlands

                                    <select name="q16"
                                        style="padding:6px 28px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none; appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image:url('data:image/svg+xml;utf8,<svg fill=%27gray%27 height=%2720%27 viewBox=%270 0 20 20%27 width=%2720%27 xmlns=%27http://www.w3.org/2000/svg%27><path d=%27M5 7l5 5 5-5H5z%27/></svg>'); background-repeat:no-repeat; background-position:right 8px center; background-size:14px;">
                                        <option value="">16</option>
                                        <option>A</option>
                                        <option>B</option>
                                        <option>C</option>
                                        <option>D</option>
                                        <option>E</option>
                                        <option>F</option>
                                        <option>G</option>
                                        <option>H</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff;  border-radius:8px;  line-height:1.6; font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">17.</strong>
                                    mention of the cultural significance of wetlands

                                    <select name="q17"
                                        style="padding:6px 28px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none; appearance:none; -webkit-appearance:none; -moz-appearance:none; background-image:url('data:image/svg+xml;utf8,<svg fill=%27gray%27 height=%2720%27 viewBox=%270 0 20 20%27 width=%2720%27 xmlns=%27http://www.w3.org/2000/svg%27><path d=%27M5 7l5 5 5-5H5z%27/></svg>'); background-repeat:no-repeat; background-position:right 8px center; background-size:14px;">
                                        <option value="">17</option>
                                        <option>A</option>
                                        <option>B</option>
                                        <option>C</option>
                                        <option>D</option>
                                        <option>E</option>
                                        <option>F</option>
                                        <option>G</option>
                                        <option>H</option>
                                    </select>
                                </div>
                            </div>
                            <br>
                            <h2 class="questions-title">Questions 18-22</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>18-22</strong> on your answer sheet.
                            </p>
                            <br>


                            <div style="margin-top:0px;line-height:1.5;" class="form-field" id="field-q18">
                                <label>
                                    Peatlands which have been drained begin to release
                                    <strong>18 <input type="text" id="q18" name="q18"
                                            class="answer-box"></strong>
                                    instead of storing it.

                                </label>
                            </div>


                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q19">
                                <label>
                                    Once peatland areas have been cleared,
                                    <strong>19 <input type="text" id="q19" name="q19"
                                            class="answer-box"></strong>
                                    are more likely to occur.

                                </label>
                            </div>


                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q20">
                                <label>
                                    Clearing peatland forests to make way for oil palm plantations destroys the
                                    <br>
                                    <strong><input type="text" id="q20" name="q20"
                                            class="answer-box">20</strong>
                                    of the local environment.

                                </label>
                            </div>


                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q21">
                                <label>
                                    Water is drained out of peatlands through the
                                    <strong>21 <input type="text" id="q21" name="q21"
                                            class="answer-box"></strong>
                                    which are created by logging companies.

                                </label>
                            </div>


                            <div style="margin-top:10px;line-height:1.8;" class="form-field" id="field-q22">
                                <label>
                                    Draining peatlands leads to
                                    <strong>22 <input type="text" id="q22" name="q22"
                                            class="answer-box"></strong>
                                    : a serious problem which can eventually result in coastal flooding and land loss.

                                </label>
                            </div>


                            <br>
                            <h2 class="questions-title">Questions 23-26</h2>
                            <p class="instructions">Look at the following statements (Questions 23-26) and the list of
                                experts below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Match each statement with the correct
                                expert, A-D.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-D</strong>,in boxes
                                <strong> 23-26</strong>.
                            </p>

                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">

                                        <h3 style="margin:0 0 10px 0; text-align:center;">List of Experts</h3>

                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                            <li><span style="display:inline-block; width:20px;">A.</span> Matthew
                                                McCartney</li>
                                            <li><span style="display:inline-block; width:20px;">B.</span> Pieter van
                                                Eijk</li>
                                            <li><span style="display:inline-block; width:20px;">C.</span> Marcel
                                                Silvius</li>
                                            <li><span style="display:inline-block; width:20px;">D.</span> Dave Tickner
                                            </li>
                                        </ul>

                                    </div>

                                </div>

                                <br>
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">23.</strong>
                                    Communities living in wetland regions must be included in discussions about the
                                    future of these areas.

                                    <select name="q23"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">23</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">24.</strong>
                                    Official policies towards wetlands vary from one nation to the next.

                                    <select name="q24"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">24</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">25.</strong>
                                    People cause harm to wetlands without having any intention to do so.

                                    <select name="q25"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">25</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>


                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">26.</strong>
                                    Initiatives to reverse environmental damage need not be complex.

                                    <select name="q26"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">26</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>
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
                                27. What does the reader learn about the conversation in the first paragraph?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="A"> A.
                                    The speakers are communicating in different languages.
                                    <input type="radio" name="q27" value="" checked
                                        style="display:none;">
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="B"> B.
                                    Neither of the speakers is familiar with their environment.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="C"> C.
                                    The topic of the conversation is difficult for both speakers.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q27" value="D"> D.
                                    Aspects of the conversation are challenging for both speakers.
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                28. What assists the electronic translator during lectures at Karlsruhe Institute of
                                Technology?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="A"> A.
                                    the repeated content of lectures
                                    <input type="radio" name="q28" value="" checked
                                        style="display:none;">
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="B"> B.
                                    the students' reading skills
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="C"> C.
                                    the languages used
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q28" value="D"> D.
                                    the lecturers' technical ability
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                29. When referring to The Hitchhiker's Guide to the Galaxy, the writer suggests that
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="A"> A.
                                    the Babel fish was considered undesirable at the time.
                                    <input type="radio" name="q29" value="" checked
                                        style="display:none;">
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="B"> B.
                                    this book was not seriously intending to predict the future.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="C"> C.
                                    artificial speech translation was not a surprising development.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q29" value="D"> D.
                                    some speech translation techniques are better than others.
                                </label>
                            </div>
                        </div>


                        <div style="margin-top: 30px;">
                            <p style="font-weight: 600; margin-bottom: 15px;">
                                30. What does the writer say about sharing earpieces?
                            </p>
                            <div style="margin-left: 30px;">
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="A"> A.
                                    It is something people will get used to doing.
                                    <input type="radio" name="q30" value="" checked
                                        style="display:none;">
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="B"> B.
                                    The reluctance to do this is understandable.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="C"> C.
                                    The equipment will be unnecessary in the future.
                                </label>
                                <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                    <input type="radio" name="q30" value="D"> D.
                                    It is something few people need to worry about.
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 31-34</h2>
                        <p style="margin-bottom: 10px;">Complete each sentence with the correct ending, A-F, below.</p>
                        <p>Choose the correct letter, <strong>A-F</strong> next to Questions 31-34.</p>

                        <div style="margin-top:25px;">
                            <div class="option-wrapper">
                                <div class="option-box">
                                    A.but there are concerns about this. <br>
                                    B.as systems do not need to conform to standard practices. <br>
                                    C.but they are far from perfect. <br>
                                    D.despite the noise issues. <br>
                                    E.because translation is immediate. <br>
                                    F.and have an awareness of good manners. <br>
                                </div>
                            </div>

                            {{-- <h4 style="text-align: center;margin-bottom:25px;">Maryam Mirzakhani</h4> --}}

                            <p class="text">
                                <strong>31. </strong> Speech translation methods are developing fast in Japan

                                <select class="select" name="q31" id="q31">
                                    <option value="">31</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </p>

                            <p class="text">
                                <strong>32. </strong>TV interviews that use translation voiceover methods are successful

                                <select class="select" name="q32" id="q32">
                                    <option value="">32</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </p>

                            <p class="text">
                                <strong>33. </strong> Future translation systems should address people appropriately

                                <select class="select" name="q33" id="q33">
                                    <option value="">33</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </p>

                            <p class="text">
                                <strong>34. </strong> Users may be able to maintain their local customs

                                <select class="select" name="q34" id="q34">
                                    <option value="">34</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </p>
                        </div>

                        <br>
                        <h2 class="questions-title">Questions 35-40</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes <strong>35-40</strong> on your answer sheet,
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

                            <div class="mc-question" id="field-q35">
                                <p class="q-text"><span style="font-weight:700;">35. </span>
                                    Language translation systems will be seen as very useful throughout the academic and
                                    professional worlds.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q35" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q35" value=""
                                            checked></label>
                                    <label><input type="radio" name="q35" value="NO">NO</label>
                                    <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q36">
                                <p class="q-text"><span style="font-weight:700;">36. </span>
                                    The overall value of automated translation to family life is yet to be shown.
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
                                    Automated translation could make life more difficult for immigrant families.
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
                                    Visual aspects of language translation are being considered by scientists.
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
                                    International scientists have found English easier to translate into other languages
                                    than Latin.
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
                                    As far as language is concerned, there is a difference between people's social and
                                    practical needs.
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
