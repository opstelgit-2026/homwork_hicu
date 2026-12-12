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


                        <div class="passage-title">Materials to take us beyond concrete</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br>
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>
                                Concrete is the second most used substance in the global economy, after water - and one
                                of the world's biggest single sources of greenhouse gas emissions. The chemical process
                                by which cement, the key ingredient of concrete, is created results in large quantities
                                of carbon dioxide. The UN estimates that there will be 9.8 billion people living on the
                                planet by mid-century. They will need somewhere to live. If concrete is the only answer
                                to the construction of new cities, then carbon emissions will soar, aggravating global
                                warming. And so scientists have started innovating with other materials, in a scramble
                                for alternatives to a universal commodity that has underpinned our modern life for many
                                years.
                            </p>

                            <h3>B</h3>
                            <p>
                                The problem with replacing concrete is that it is so very good at what it does. Chris
                                Cheeseman, an engineering professor at Imperial College London, says the key thing to
                                consider is the extent to which concrete is used around the world, and is likely to
                                continue to be used. "Concrete is not a high-carbon product. Cement is high carbon, but
                                concrete is not. But it is the scale on which it is used that makes it high carbon. The
                                sheer scale of manufacture is so huge, that is the issue."
                            </p>

                            <h3>C</h3>
                            <p>
                                Not only are the ingredients of concrete relatively cheap and found in abundance in most
                                places around the globe, the stuff itself has marvellous properties: Portland cement,
                                the vital component of concrete, is mouldable and pourable, but quickly sets hard.
                                Cheeseman also notes another advantage: concrete and steel have similar thermal
                                expansion properties, so steel can be used to reinforce concrete, making it far stronger
                                and more flexible as a building material than it could be on its own. According to
                                Cheeseman, all these factors together make concrete hard to beat. "Concrete is amazing
                                stuff. Making anything with similar properties is going to be very difficult."
                            </p>

                            <h3>D</h3>
                            <p>
                                A possible alternative to concrete is wood. Making buildings from wood may seem like a
                                rather medieval idea, but climate change is driving architects to turn to treated timber
                                as a possible resource. Recent years have seen the emergence of tall buildings
                                constructed almost entirely from timber. Vancouver, Vienna and Brumunddal in Norway are
                                all home to constructed tall, wooden buildings.
                            </p>

                            <h3>E</h3>
                            <p>
                                Using wood to construct buildings, however, is not straightforward. Wood expands as it
                                absorbs moisture from the air and is susceptible to pests, not to mention fire. But
                                treating wood and combining it with other materials can improve its properties.
                                Cross-laminated timber is engineered wood. An adhesive is used to stick layers of
                                solid-sawn timber together, crosswise, to form building blocks. This material is light
                                but has the strength of concrete and steel. Construction experts say that wooden
                                buildings can be constructed at a greater speed than ones of concrete and steel and the
                                process, it seems, is quieter.
                            </p>

                            <h3>F</h3>
                            <p>
                                Stora Enso is Europe's biggest supplier of cross-laminated timber, and its
                                vice-president Markus Mannström reports that the company is seeing increasing demand
                                globally for building in wood, with climate change concerns the key driver. Finland,
                                with its large forests, where Stora Enso is based, has been leading the way, but the
                                company is seeing a rise in demand for its timber products across the world, including
                                in Asia. Of course, using timber in a building also locks away the carbon that it
                                absorbed as it grew. But even treated wood has its limitations and only when a wider
                                range of construction projects has been proven in practice will it be possible to see
                                wood as a real alternative to concrete in constructing tall buildings.
                            </p>

                            <h3>G</h3>
                            <p>
                                Fly ash and slag from iron ore are possible alternatives to cement in a concrete mix.
                                Fly ash, a byproduct of coal-burning power plants, can be incorporated into concrete
                                mixes to make up as much as 15 to 30% of the cement, without harming the strength or
                                durability of the resulting mix. Iron-ore slag, a byproduct of the iron-ore smelting
                                process, can be used in a similar way. Their incorporation into concrete mixes has the
                                potential to reduce greenhouse gas emissions.
                            </p>
                            <p>
                                But Anna Surgenor, of the UK's Green Building Council, notes that although these waste
                                products can save carbon in the concrete mix, their use is not always straightforward.
                                "It's possible to replace the cement content in concrete with waste products to lower
                                the overall carbon impact. But there are several calculations that need to be considered
                                across the entire life cycle of the building - these include factoring in where these
                                materials are being shipped from. If they are transported over long distances, using
                                fossil fuels, the use of alternative materials might not make sense from an overall
                                carbon reduction perspective."
                            </p>

                            <h3>H</h3>
                            <p>
                                While these technologies are all promising ideas, they are either unproven or based on
                                materials that are not abundant. In their overview of innovation in the concrete
                                industry, Felix Preston and Johanna Lehne of the UK's Royal Institute of International
                                Affairs reached the conclusion that, "Some novel cements have been discussed for more
                                than a decade within the research community, without breaking through. At present, these
                                alternatives are rarely as cost-effective as conventional cement, and they face
                                raw-material shortages and resistance from customers."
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
                        <div class="passage-title">The steam car</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p>
                        <div class="passage-text">
                            <h3>A</h3>
                            <p>
                                When primitive automobiles first began to appear in the 1800s, their engines were based
                                on steam power. Steam had already enjoyed a long and successful career in the railways,
                                so it was only natural that the technology evolved into a miniaturized version which was
                                separate from the trains. But these early cars inherited steam's weaknesses along with
                                its strengths. The boilers had to be lit by hand, and they required about twenty minutes
                                to build up pressure before they could be driven. Furthermore, their water reservoirs
                                only lasted for about thirty miles before needing replenishment. Despite such
                                shortcomings, these newly designed self-propelled carriages offered quick
                                transportation, and by the early 1900s it was not uncommon to see such machines
                                shuttling wealthy citizens around town.
                            </p>

                            <h3>B</h3>
                            <p>
                                But the glory days of steam cars were few. A new technology called the Internal
                                Combustion Engine soon appeared, which offered the ability to drive down the road just
                                moments after starting up. At first, these noisy gasoline cars were unpopular because
                                they were more complicated to operate and they had difficult hand-crank starters, which
                                were known to break arms when the engines backfired. But in 1912 General Motors
                                introduced the electric starter, and over the following few years steam power was
                                gradually phased out.
                            </p>

                            <h3>C</h3>
                            <p>
                                Even as the market was declining, four brothers made one last effort to rekindle the
                                technology. Between 1906 and 1909, while still attending high school, Abner Doble and
                                his three brothers built their first steam car in their parents' basement. It comprised
                                parts taken from a wrecked early steam car but reconfigured to drive an engine of their
                                own design. Though it did not run well, the Doble brothers went on to build a second and
                                third prototype in the following years. Though the Doble boys' third prototype,
                                nicknamed the Model B, still lacked the convenience of an internal combustion engine, it
                                drew the attention of automobile trade magazines due to its numerous improvements over
                                previous steam cars. The Model B proved to be superior to gasoline automobiles in many
                                ways. Its high-pressure steam drove the engine pistons in virtual silence, in contrast
                                to clattering gas engines which emitted the aroma of burned hydrocarbons. Perhaps most
                                impressively, the Model B was amazingly swift. It could accelerate from zero to sixty
                                miles per hour in just fifteen seconds, a feat described as 'remarkable acceleration' by
                                Automobile magazine in 1914.
                            </p>

                            <h3>D</h3>
                            <p>
                                The following year Abner Doble drove the Model B from Massachusetts to Detroit in order
                                to seek investment in his automobile design, which he used to open the General
                                Engineering Company. He and his brothers immediately began working on the Model C, which
                                was intended to expand upon the innovations of the Model B. The brothers added features
                                such as a key-based ignition in the cabin, eliminating the need for the operator to
                                manually ignite the boiler. With these enhancements, the Dobles' new car company
                                promised a steam vehicle which would provide all of the convenience of a gasoline car,
                                but with much greater speed, much simpler driving controls, and a virtually silent
                                powerplant. By the following April, the General Engineering Company had received 5,390
                                deposits for Doble Detroits, which were scheduled for delivery in early 1918.
                            </p>

                            <h3>E</h3>
                            <p>
                                Later that year Abner Doble delivered unhappy news to those eagerly awaiting the
                                delivery of their modern new cars. Those buyers who received the handful of completed
                                cars complained that the vehicles were sluggish and erratic, sometimes going in reverse
                                when they should go forward. The new engine design, though innovative, was still plagued
                                with serious glitches.
                            </p>

                            <h3>F</h3>
                            <p>
                                The brothers made one final attempt to produce a viable steam automobile. In early 1924,
                                the Doble brothers shipped a Model E to New York City to be road-tested by the
                                Automobile Club of America. After sitting overnight in freezing temperatures, the car
                                was pushed out into the road and left to sit for over an hour in the frosty morning air.
                                At the turn of the key, the boiler lit and reached its operating pressure inside of
                                forty seconds. As they drove the test vehicle further, they found that its evenly
                                distributed weight lent it surprisingly good handling, even though it was so heavy. As
                                the new Doble steamer was further developed and tested, its maximum speed was pushed to
                                over a hundred miles per hour, and it achieved about fifteen miles per gallon of
                                kerosene with negligible emissions.
                            </p>

                            <h3>G</h3>
                            <p>
                                Sadly, the Dobles' brilliant steam car never was a financial success. Priced at around
                                $18,000 in 1924, it was popular only among the very wealthy. Plus, it is said that no
                                two Model Es were quite the same, because Abner Doble tinkered endlessly with the
                                design. By the time the company folded in 1931, fewer than fifty of the amazing Model E
                                steam cars had been produced. For his whole career, until his death in 1961, Abner Doble
                                remained adamant that steam-powered automobiles were at least equal to gasoline cars, if
                                not superior. Given the evidence, he may have been right. Many of the Model E Dobles
                                which have survived are still in good working condition, some having been driven over
                                half a million miles with only normal maintenance. Astonishingly, an unmodified Doble
                                Model E runs clean enough to pass the emissions laws in California today, and they are
                                pretty strict. It is true that the technology poses some difficult problems, but you
                                cannot help but wonder how efficient a steam car might be with the benefit of modern
                                materials and computers. Under the current pressure to improve automotive performance
                                and reduce emissions, it is not unthinkable that the steam car may rise again.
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


                                <div class="passage-title">The case for mixed-ability classes</div>


                                <div class="passage-text">

                                    <p>
                                        Picture this scene. It's an English literature lesson in a UK school, and the
                                        teacher has just read an extract from Shakespeare's Romeo and Juliet with a
                                        class of 15-year-olds. He's given some of the students copies of No Fear
                                        Shakespeare, a kid-friendly translation of the original. For three students,
                                        even these literacy demands are beyond them. Another girl simply can't focus and
                                        he gives her pens and paper to draw with. The teacher can ask the No Fear group
                                        to identify the key characters and maybe provide a tentative plot summary. He
                                        can ask most of the class about character development, and five of them might be
                                        able to support their statements with textual evidence. Now two curious students
                                        are wondering whether Shakespeare advocates living a life of moderation or one
                                        of passionate engagement.
                                    </p>

                                    <p>
                                        As a teacher myself, I'd think my lesson would be going rather well if the
                                        discussion went as described above. But wouldn't this kind of class work better
                                        if there weren't such a huge gap between the top and the bottom? If we put all
                                        the kids who needed literacy support into one class, and all the students who
                                        want to discuss the virtue of moderation into another?
                                    </p>

                                    <p>
                                        The practice of 'streaming', or 'tracking', involves separating students into
                                        classes depending on their diagnosed levels of attainment. At a macro level, it
                                        requires the establishment of academically selective schools for the brightest
                                        students, and comprehensive schools for the rest. Within schools, it means
                                        selecting students into a 'stream' of general ability, or 'sets' of subject
                                        specific ability. The practice is intuitively appealing to almost every
                                        stakeholder.
                                    </p>

                                    <p>
                                        I have heard the mixed-ability model attacked by way of analogy: a group hike.
                                        The fittest in the group take the lead and set a brisk pace, only to have to
                                        stop and wait every 20 minutes. This is frustrating, and their enthusiasm wanes.
                                        Meanwhile, the slowest ones are not only embarrassed but physically struggling
                                        to keep up. What's worse, they never get a long enough break. They honestly just
                                        want to quit. Hiking, they feel, is not for them.
                                    </p>

                                    <p>
                                        Mixed-ability classes bore students, frustrate parents and burn out teachers.
                                        The brightest ones will never summit Mount Qomolangma, and the stragglers won't
                                        enjoy the lovely stroll in the park they are perhaps more suited to. Individuals
                                        suffer at the demands of the collective, mediocrity prevails. So: is learning
                                        like hiking?
                                    </p>

                                    <p>
                                        The current pedagogical paradigm is arguably that of constructivism, which
                                        emerged out of the work of psychologist Lev Vygotsky. In the 1930s, Vygotsky
                                        emphasised the importance of targeting a student's specific 'zone of proximal
                                        development' (ZPD). This is the gap between what they can achieve only with
                                        support - teachers, textbooks, worked examples, parents and so on - and what
                                        they can achieve independently. The purpose of teaching is to provide and then
                                        gradually remove this 'scaffolding' until they are autonomous. If we accept this
                                        model, it follows that streaming students with similar ZPDs would be an
                                        efficient and effective solution. And that forcing everyone on the same hike -
                                        regardless of aptitude - would be madness.
                                    </p>

                                    <p>
                                        Despite all this, there is limited empirical evidence to suggest that streaming
                                        results in better outcomes for students. Professor John Hattie, director of the
                                        Melbourne Education Research Institute, notes that 'tracking has minimal effects
                                        on learning outcomes'. What is more, streaming appears to significantly - and
                                        negatively - affect those students assigned to the lowest sets. These students
                                        tend to have much higher representation of low socioeconomic class. Less
                                        significant is the small benefit for those lucky clever students in the higher
                                        sets. The overall result is that the smart stay smart and the dumb get dumber,
                                        further entrenching the social divide.
                                    </p>

                                    <p>
                                        In the latest update of Hattie's influential meta-analysis of factors
                                        influencing student achievement, one of the most significant factors is the
                                        teachers' estimate of achievement. Streaming students by diagnosed achievement
                                        automatically limits what the teacher feels the student is capable of.
                                        Meanwhile, in a mixed environment, teachers' estimates need to be more diverse
                                        and flexible.
                                    </p>

                                    <p>
                                        While streaming might seem to help teachers effectively target a student's ZPD,
                                        it can underestimate the importance of peer-to-peer learning. A crucial aspect
                                        of constructivist theory is the role of the MKO - 'more knowledgeable other' -
                                        in knowledge construction. While teachers are traditionally the MKOs in
                                        classrooms, the value of knowledgeable student peers must not go unrecognised
                                        either.
                                    </p>

                                    <p>
                                        I find it amazing to watch students get over an idea to their peers in ways that
                                        I would never think of. They operate with different language tools and different
                                        social tools from teachers and, having just learnt it themselves, they possess
                                        similar cognitive structures to their struggling classmates. There is also
                                        something exciting about passing on skills and knowledge that you yourself have
                                        just mastered - a certain pride and zeal, a certain freshness to the interaction
                                        between 'teacher' and 'learner' that is often lost by the expert for whom the
                                        steps are obvious and the joy of discovery forgotten.
                                    </p>

                                    <p>
                                        Having a variety of different abilities in a collaborative learning environment
                                        provides valuable resources for helping students meet their learning needs, not
                                        to mention improving their communication and social skills. And today, more than
                                        ever, we need the many to flourish - not suffer at the expense of a few bright
                                        stars. Once a year, I go on a hike with my class, a mixed bunch of students. It
                                        is challenging. The fittest students realise they need to encourage the
                                        reluctant. There are lookouts who report back, and extra items to carry for
                                        others. We make it - together.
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
                            <h2 class="questions-title">Questions 1-4</h2>
                            <p class="instructions">Reading Passage 1 has eight sections, <strong>A-H</strong> .</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-H</strong>, in boxes 1-4 on
                                your
                                answer sheet.</p>
                            <div style="margin-top:20px;">



                                <!-- Q1 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">1.</strong>
                                    an explanation of the industrial processes that create potential raw materials for
                                    concrete
                                    <select name="q1"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">1</option>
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

                                <!-- Q2 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">2.</strong>
                                    a reference to the various locations where high-rise wooden buildings can be found
                                    <select name="q2"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">2</option>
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

                                <!-- Q3 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">3.</strong>
                                    an indication of how widely available the raw materials of concrete are
                                    <select name="q3"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">3</option>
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

                                <!-- Q4 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">4.</strong>
                                    the belief that more high-rise wooden buildings are needed before wood can be
                                    regarded as a viable construction material
                                    <select name="q4"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">4</option>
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
                            <br>
                            <h2 class="questions-title">Questions 5-8</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>5-8</strong> on your answer sheet.
                            </p>
                            <br>

                            <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                                Making buildings with wood
                                </h2>


                                <div style="margin-top:0px; line-height:1.6; font-family:Arial,sans-serif;">

                                    <!-- Q5 -->
                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            Wood is a traditional building material, but current environmental concerns
                                            are encouraging
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">5</span>
                                            <input type="text" id="q5" name="q5" class="answer-box">
                                            to use wood in modern construction projects.
                                        </label>
                                    </div>

                                    <!-- Q6 -->
                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            Using wood, however, has its challenges. For example, as
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">6</span>
                                            <input type="text" id="q6" name="q6" class="answer-box">
                                            in the atmosphere enters wood, it increases in size. In addition, wood is
                                            prone to pests and the risk of fire is greater.
                                        </label>
                                    </div>

                                    <!-- Q7 -->
                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            However, wood can be turned into a better construction material if it is
                                            treated and combined with other materials. In one process,
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">7</span>
                                            <input type="text" id="q7" name="q7" class="answer-box">
                                            of solid wood are glued together to create building blocks.
                                        </label>
                                    </div>

                                    <!-- Q8 -->
                                    <div class="form-field">
                                        <label>
                                            These blocks are lighter than concrete and steel but equal them in strength.
                                            Experts say that wooden buildings are an improvement on those made of
                                            concrete and steel in terms of the
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">8</span>
                                            <input type="text" id="q8" name="q8" class="answer-box">
                                            with which they can be constructed and how much noise is generated by the
                                            process.
                                        </label>
                                    </div>

                                </div>
                        </div>
                        <div class="questions-section">

                            <h2 class="questions-title">Questions 9-13</h2>
                            <p class="instructions">Look at the following purposes (Questions 9-13) and the list of
                                people below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Match each statement with the correct
                                person,
                                A-D.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-D</strong> ,next to questions
                                <strong> 9-13</strong>.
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
                                            <li><span style="display:inline-block; width:20px;">A.</span> Chris
                                                Cheeseman
                                                Upton</li>
                                            <li><span style="display:inline-block; width:20px;">B.</span> Markus
                                                Mannström
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">C.</span> Anna Surgenor
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">D.</span> Felix Preston
                                                and Johanna Lehne
                                            </li>

                                        </ul>

                                    </div>

                                </div>

                                <br>
                                <div style="margin-top:20px; font-family:Arial,sans-serif;">

                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">9.</strong>
                                        The environmental advantage of cement alternatives may not be as great as
                                        initially assumed.
                                        <select name="q9"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">9</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>

                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">10.</strong>
                                        It would be hard to create a construction alternative to concrete that offers so
                                        many comparable benefits.
                                        <select name="q10"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">10</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>

                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">11.</strong>
                                        Worries about the environment have led to increased interest in wood as a
                                        construction material.
                                        <select name="q11"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">11</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>

                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">12.</strong>
                                        Expense has been a factor in the negative response to the development of new
                                        cements.
                                        <select name="q12"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">12</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>

                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">13.</strong>
                                        The environmental damage caused by concrete is due to it being produced in large
                                        quantities.
                                        <select name="q13"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">13</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>
                                    <br>

                                </div>
                            </div>

                        </div><!-- end Part 2 Questions -->


                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-20</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs, <strong>A-G</strong>.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct heading for each
                                paragraph from the list of headings below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct number,
                                <strong>i-viii</strong>, in boxes 14-20 on your answer sheet.
                            </p>


                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">

                                        <h3 style="margin:0 0 10px 0; text-align:center;">List of Headings</h3>

                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                            <li><span style="display:inline-block; width:20px;">i.</span> A period in
                                                cold conditions before the technology is assessed</li>
                                            <li><span style="display:inline-block; width:20px;">ii.</span> Marketing
                                                issues lead to failure</li>
                                            <li><span style="display:inline-block; width:20px;">iii.</span> Good and
                                                bad aspects of steam technology are passed on</li>
                                            <li><span style="display:inline-block; width:20px;">iv.</span> A possible
                                                solution to the issues of today</li>
                                            <li><span style="display:inline-block; width:20px;">v.</span> Further
                                                improvements lead to commercial orders</li>
                                            <li><span style="display:inline-block; width:20px;">vi.</span> Positive
                                                publicity at last for this quiet, clean, fast vehicle</li>
                                            <li><span style="display:inline-block; width:20px;">vii.</span> A
                                                disappointing outcome for customers</li>
                                            <li><span style="display:inline-block; width:20px;">viii.</span> A better
                                                option than the steam car arises</li>
                                        </ul>

                                    </div>

                                </div>

                                <br>

                                <div style="margin-top:20px; font-family:Arial,sans-serif;">

                                    <!-- Q14 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">14.</strong>
                                        Paragraph A
                                        <select name="q14"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">14</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q15 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">15.</strong>
                                        Paragraph B
                                        <select name="q15"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">15</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q16 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">16.</strong>
                                        Paragraph C
                                        <select name="q16"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">16</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q17 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">17.</strong>
                                        Paragraph D
                                        <select name="q17"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">17</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q18 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">18.</strong>
                                        Paragraph E
                                        <select name="q18"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">18</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q19 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">19.</strong>
                                        Paragraph F
                                        <select name="q19"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">19</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                    <!-- Q20 -->
                                    <div class="q-line"
                                        style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                        <strong style="margin-right:8px; color:#333;">20.</strong>
                                        Paragraph G
                                        <select name="q20"
                                            style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                            <option value="">20</option>
                                            <option value="i">i</option>
                                            <option value="ii">ii</option>
                                            <option value="iii">iii</option>
                                            <option value="iv">iv</option>
                                            <option value="v">v</option>
                                            <option value="vi">vi</option>
                                            <option value="vii">vii</option>
                                            <option value="viii">viii</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <br>
                            <br>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 21-23</h2>
                                <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                                <div style="margin-top:20px; font-family:Arial,sans-serif;">

                                    <!-- Q21 -->
                                    <div style="margin-top: 30px;">
                                        <p style="font-weight: 600; margin-bottom: 15px;">
                                            21. What point does the writer make about the steam car in Paragraph B?
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q21" value="A"> A.
                                                Its success was short-lived.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q21" value="B"> B.
                                                Not enough cars were made.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q21" value="C"> C.
                                                Car companies found them hard to sell.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q21" value="D"> D.
                                                People found them hard to drive.
                                            </label>
                                                <input type="radio" name="q21" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Q22 -->
                                    <div style="margin-top: 30px;">
                                        <p style="font-weight: 600; margin-bottom: 15px;">
                                            22. When building their first steam car, the Doble brothers
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q22" value="A"> A.
                                                constructed all the parts themselves.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q22" value="B"> B.
                                                made written notes at each stage of the construction.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q22" value="C"> C.
                                                needed several attempts to achieve a competitive model.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q22" value="D"> D.
                                                sought the advice of experienced people in the car industry.
                                            </label>
                                                <input type="radio" name="q22" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                    <!-- Q23 -->
                                    <div style="margin-top: 30px;">
                                        <p style="font-weight: 600; margin-bottom: 15px;">
                                            23. In order to produce the Model C, the Doble brothers
                                        </p>
                                        <div style="margin-left: 30px;">
                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q23" value="A"> A.
                                                moved production to a different city.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q23" value="B"> B.
                                                raised financial capital.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q23" value="C"> C.
                                                employed an additional worker.
                                            </label>

                                            <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                                <input type="radio" name="q23" value="D"> D.
                                                abandoned their earlier designs.
                                            </label>
                                                <input type="radio" name="q23" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                </div>
                                <br>
                                <h2 class="questions-title">Questions 24-26</h2>
                                <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD AND/OR A
                                        NUMBER
                                    </strong>
                                    from the passage for each answer.</p>
                                <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                    <strong>24-26</strong> on your answer sheet.
                                </p>
                                <br>

                                <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                                    The Model E
                                    </h2>
                                    <div style="margin-top:0px; line-height:1.6; font-family:Arial;">

                                        <div class="form-field" id="field-q24" style="margin-bottom:10px;">
                                            <label>
                                                The Model E was road-tested in 1924 by the Automobile Club of America.
                                                They found it easy to drive, despite its weight, and it impressed the
                                                spectators. A later version of the Model E raised its
                                                <span
                                                    style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">24</span>
                                                <input type="text" id="q24" name="q24"
                                                    class="answer-box">

                                                , while keeping its emissions extremely low.
                                            </label>
                                        </div>

                                        <div class="form-field" id="field-q25" style="margin-bottom:10px;">
                                            <label>
                                                The steam car was too expensive for many people and its design was
                                                constantly being altered. Under
                                                <span
                                                    style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">25</span>
                                                <input type="text" id="q25" name="q25"
                                                    class="answer-box">

                                                cars were produced before the company went out of business.
                                            </label>
                                        </div>

                                        <div class="form-field" id="field-q26" style="margin-bottom:10px;">
                                            <label>
                                                However, even today, there are Model Es on the road in the US. They are
                                                straightforward to maintain, and they satisfy California's
                                                <span
                                                    style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                         text-align:center; line-height:22px; margin:0 6px;">26</span>
                                                <input type="text" id="q26" name="q26"
                                                    class="answer-box">

                                                emissions laws. Perhaps today's technology and materials would help us
                                                revive the steam car.
                                            </label>
                                        </div>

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
                        <div style="margin-top:20px; font-family:Arial,sans-serif;">

                            <!-- Q27 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    27. The writer describes the Romeo and Juliet lesson in order to demonstrate
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q27" value="A"> A.
                                        how few students are interested in literature.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q27" value="B"> B.
                                        how a teacher handles a range of learning needs.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q27" value="C"> C.
                                        how unsuitable Shakespeare is for most teenagers.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q27" value="D"> D.
                                        how weaker students can disrupt their classmates' learning.
                                    </label>
                                        <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q28 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    28. What does the writer say about streaming in the third paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q28" value="A"> A.
                                        It has a very broad appeal.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q28" value="B"> B.
                                        It favours cleverer students.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q28" value="C"> C.
                                        It is relatively simple to implement.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q28" value="D"> D.
                                        It works better in some schools than others.
                                    </label>
                                        <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q29 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    29. What idea is suggested by the reference to Mount Qomolangma in the fifth
                                    paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q29" value="A"> A.
                                        students following unsuitable paths
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q29" value="B"> B.
                                        students attempting interesting tasks
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q29" value="C"> C.
                                        students not achieving their full potential
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q29" value="D"> D.
                                        students not being aware of their limitations
                                    </label>
                                        <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q30 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">
                                    30. What does the word 'scaffolding' in the sixth paragraph refer to?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q30" value="A"> A.
                                        the factors which prevent a student from learning effectively
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q30" value="B"> B.
                                        the environment where most of a student's learning takes place
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q30" value="C"> C.
                                        the assistance given to a student in their initial stages of learning
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q30" value="D"> D.
                                        the setting of appropriate learning targets for a student's aptitude
                                    </label>
                                        <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 31-35</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-I</strong>, in boxes 31-35 on your answer sheet.
                            <strong> 31-35</strong>.
                        </p>


                        <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">

                                <h3 style="margin:0 0 10px 0; text-align:center;">List of Categories</h3>

                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> wrong classes</li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> lower expectations
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> average learners</li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> bottom sets</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> brightest pupils</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> disadvantaged
                                        backgrounds</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> weaker students</li>
                                    <li><span style="display:inline-block; width:20px;">H.</span> higher achievements
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">I.</span> positive impressions
                                    </li>
                                </ul>

                            </div>

                        </div>

                        <br>


                        <div
                            style="border-radius:8px; padding:0px; line-height:2.5; font-family:Arial, Helvetica, sans-serif; font-size:15.5px; color:black;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                Is streaming effective?
                            </h3>

                            According to Professor John Hattie of the Melbourne Education Research Institute, there is
                            very little indication that streaming leads to
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">31</span>
                            <select name="q31"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">31</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                            </select>.

                            He points out that, in schools which use streaming, the most significant impact is on those
                            students placed in the
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">32</span>
                            <select name="q32"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">32</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                            </select>, especially where a large proportion of them have
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">33</span>
                            <select name="q33"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">33</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                            </select>.

                            Meanwhile, for the
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">34</span>
                            <select name="q34"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">34</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                            </select>, there appears to be only minimal advantage.

                            A further issue is that teachers tend to have
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">35</span>
                            <select name="q35"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">35</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                            </select> of students in streamed groups.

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
                                The Vygotsky model of education supports the concept of a mixed-ability class.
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
                                Some teachers are uncertain about allowing students to take on MKO roles in the
                                classroom.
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
                                It can be rewarding to teach knowledge which you have only recently acquired.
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
                                The priority should be to ensure that the highest-achieving students attain their goals.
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
                                Taking part in collaborative outdoor activities with teachers and classmates can improve
                                student outcomes in the classroom.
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
