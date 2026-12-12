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


                        <div class="passage-title">Urban farming</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            In Paris, urban farmers are trying a soil-free approach to agriculture that uses less space
                            and fewer resources. Could it help cities face the threats to our food supplies?</p>
                        <br>
                        <div class="passage-text">
                            <p>On top of a striking new exhibition hall in southern Paris, the world's largest urban
                                rooftop farm has started to bear fruit. Strawberries that are small, intensely flavoured
                                and resplendently red sprout abundantly from large plastic tubes. Peer inside and you
                                see the tubes are completely hollow, the roots of dozens of strawberry plants dangling
                                down inside them. From identical vertical tubes nearby burst row upon row of lettuces;
                                near those are aromatic herbs, such as basil, sage and peppermint. Opposite, in narrow,
                                horizontal trays packed not with soil but with coconut fibre, grow cherry tomatoes,
                                shiny aubergines and brightly coloured chards.</p>

                            <p>Pascal Hardy, an engineer and sustainable development consultant, began experimenting
                                with vertical farming and aeroponic growing towers - as the soil-free plastic tubes are
                                known - on his Paris apartment block roof five years ago. The urban rooftop space above
                                the exhibition hall is somewhat bigger: 14,000 square metres and almost exactly the size
                                of a couple of football pitches. Already, the team of young urban farmers who tend it
                                have picked, in one day, 3,000 lettuces and 150 punnets of strawberries. When the
                                remaining two thirds of the vast open area are in production, 20 staff will harvest up
                                to 1,000 kg of perhaps 35 different varieties of fruit and vegetables, every day. "We're
                                not ever, obviously, going to feed the whole city this way," cautions Hardy. "In the
                                urban environment you're working with very significant practical constraints, clearly,
                                on what you can do and where. But if enough unused space can be developed like this,
                                there's no reason why you shouldn't eventually target maybe between 5% and 10% of
                                consumption."</p>

                            <p>Perhaps most significantly, however, this is a real-life showcase for the work of Hardy's
                                flourishing urban agriculture consultancy, Agripolis, which is currently fielding
                                enquiries from around the world to design, build and equip a new breed of soil-free
                                inner-city farm. "The method's advantages are many," he says. "First, I don't much like
                                the fact that most of the fruit and vegetables we eat have been treated with something
                                like 17 different pesticides, or that the intensive farming techniques that produced
                                them are such huge generators of greenhouse gases. I don't much like the fact, either,
                                that they've travelled an average of 2,000 refrigerated kilometres to my plate, that
                                their quality is so poor, because the varieties are selected for their capacity to
                                withstand such substantial journeys, or that 80% of the price I pay goes to wholesalers
                                and transport companies, not the producers."</p>

                            <p>Produce grown using this soil-free method, on the other hand - which relies solely on a
                                small quantity of water, enriched with organic nutrients, pumped around a closed circuit
                                of pipes, towers and trays - is "produced up here, and sold locally, just down there. It
                                barely travels at all," Hardy says. "You can select crop varieties for their flavour,
                                not their resistance to the transport and storage chain, and you can pick them when
                                they're really at their best, and not before." No soil is exhausted, and the water that
                                gently showers the plants' roots every 12 minutes is recycled, so the method uses 90%
                                less water than a classic intensive farm for the same yield.</p>

                            <p>Urban farming is not, of course, a new phenomenon. Inner-city agriculture is booming from
                                Shanghai to Detroit and Tokyo to Bangkok. Strawberries are being grown in disused
                                shipping containers, mushrooms in underground carparks. Aeroponic farming, he says, is
                                "virtuous". The equipment weighs little, can be installed on almost any flat surface and
                                is cheap to buy: roughly €100 to €150 per square metre. It is cheap to run, too,
                                consuming a tiny fraction of the electricity used by some techniques.</p>

                            <p>Produce grown this way typically sells at prices that, while generally higher than those
                                of classic intensive agriculture, are lower than soil-based organic growers. There are
                                limits to what farmers can grow this way, of course, and much of the produce is suited
                                to the summer months. "Root vegetables we cannot do, at least not yet," he says.
                                "Radishes are OK, but carrots, potatoes, that kind of thing - the roots are simply too
                                long. Fruit trees are obviously not an option. And beans tend to take up a lot of space
                                for not much return." Nevertheless, urban farming of the kind being practised in Paris
                                is one part of a bigger and fast-changing picture that is bringing food production
                                closer to our lives.</p>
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
                        <div class="passage-title">Forest management in Pennsylvania, USA</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            How managing low-quality wood (also known as low-use wood) for bioenergy can encourage
                            sustainable forest management</p>
                        <div class="passage-text">
                            <h3 style="margin-top:20px;">A</h3>
                            <p>
                                A tree's 'value' depends on several factors including its species, size, form,
                                condition, quality, function, and accessibility, and depends on the management goals for
                                a given forest. The same tree can be valued very differently by each person who looks at
                                it. A large, straight black cherry tree has high value as timber to be cut into logs or
                                made into furniture, but for a landowner more interested in wildlife habitat, the real
                                value of that stem (or trunk) may be the food it provides to animals. Likewise, if the
                                tree suffers from black knot disease, its value for timber decreases, but to a
                                woodworker interested in making bowls, it brings an opportunity for a unique and
                                beautiful piece of art.
                            </p>

                            <h3>B</h3>
                            <p>
                                In the past, Pennsylvania landowners were solely interested in the value of their trees
                                as high-quality timber. The norm was to remove the stems of highest quality and leave
                                behind poorly formed trees that were not as well suited to the site where they grew.
                                This practice, called 'high-grading', has left a legacy of 'low-use wood' in the
                                forests. Some people even call these 'junk trees', and they are abundant in
                                Pennsylvania. These trees have lower economic value for traditional timber markets,
                                compete for growth with higher-value trees, shade out desirable regeneration and
                                decrease the health of a stand leaving it more vulnerable to poor weather and disease.
                                Management that specifically targets low-use wood can help landowners manage these
                                forest health issues, and wood energy markets help promote this.
                            </p>

                            <h3>C</h3>
                            <p>
                                Wood energy markets can accept less expensive wood material of lower quality than would
                                be suitable for traditional timber markets. Most wood used for energy in Pennsylvania is
                                used to produce heat or electricity through combustion. Many schools and hospitals use
                                wood boiler systems to heat and power their facilities, many homes are primarily heated
                                with wood, and some coal plants incorporate wood into their coal streams to produce
                                electricity. Wood can also be gasified for electrical generation and can even be made
                                into liquid fuels like ethanol and gasoline for lorries and cars. All these products are
                                made primarily from low-use wood. Several tree- and plant-cutting approaches, which
                                could greatly improve the long-term quality of a forest, focus strongly or solely on the
                                use of wood for those markets.
                            </p>

                            <h3>D</h3>
                            <p>
                                One such approach is called a Timber Stand Improvement (TSI) Cut. In a TSI Cut, really
                                poor-quality tree and plant material is cut down to allow more space, light, and other
                                resources to the highest-valued stems that remain. Removing invasive plants might be
                                another primary goal of a TSI Cut. The stems that are left behind might then grow in
                                size and develop more foliage and larger crowns or tops that produce more coverage for
                                wildlife; they have a better chance to regenerate in a less crowded environment. TSI
                                Cuts can be tailored to one farmer's specific management goals for his or her land.
                            </p>

                            <h3>E</h3>
                            <p>
                                Another approach that might yield a high amount of low-use wood is a Salvage Cut. With
                                the many pests and pathogens visiting forests including hemlock wooly adelgid, Asian
                                longhorned beetle, emerald ash borer, and gypsy moth, to name just a few, it is
                                important to remember that those working in the forests can help ease these issues
                                through cutting procedures. These types of cut reduce the number of sick trees and seek
                                to manage the future spread of a pest problem. They leave vigorous trees that have
                                stayed healthy enough to survive the outbreak.
                            </p>

                            <h3>F</h3>
                            <p>
                                A Shelterwood Cut, which only takes place in a mature forest that has already been
                                thinned several times, involves removing all the mature trees when other seedlings have
                                become established. This then allows the forester to decide which tree species are
                                regenerated. It leaves a young forest where all trees are at a similar point in their
                                growth. It can also be used to develop a two-tier forest so that there are two harvests
                                and the money that comes in is spread out over a decade or more.
                            </p>

                            <h3>G</h3>
                            <p>
                                Thinnings and dense and dead wood removal for fire prevention also center on the
                                production of low-use wood. However, it is important to remember that some retention of
                                what many would classify as low-use wood is very important. The tops of trees that have
                                been cut down should be left on the site so that their nutrients cycle back into the
                                soil. In addition, trees with many cavities are extremely important habitats for insect
                                predators like woodpeckers, bats and small mammals. They help control problem insects
                                and increase the health and resilience of the forest. It is also important to remember
                                that not all small trees are low-use. For example, many species like hawthorn provide
                                food for wildlife. Finally, rare species of trees in a forest should also stay behind as
                                they add to its structural diversity.
                            </p>

                            <h3>Glossary</h3>
                            <p style="margin: 2px 0;">
                                * Stand: Stand: An area covered with trees that have common features (e.g. size)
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


                                <div class="passage-title">Conquering Earth's space junk problem</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Satellites, rocket shards and collision debris are creating major traffic risks in
                                    orbit around the planet. Researchers are working to reduce these threats</p>

                                <div class="passage-text">

                                    <br>
                                    <h3>A</h3>
                                    <p>
                                        Last year, commercial companies, military and civil departments and amateurs
                                        sent more than 400 satellites into orbit, over four times the yearly average in
                                        the previous decade. Numbers could rise even more sharply if leading space
                                        companies follow through on plans to deploy hundreds to thousands of large
                                        constellations of satellites to space in the next few years.


                                    </p>
                                    <p>
                                        All that traffic can lead to disaster. Ten years ago, a US commercial Iridium
                                        satellite smashed into an inactive Russian communications satellite called
                                        Cosmos-2251, creating thousands of new pieces of space shrapnel that now
                                        threaten other satellites in low Earth orbit - the zone stretching up to 2,000
                                        kilometres in altitude. Altogether, there are roughly 20,000 human-made objects
                                        in orbit, from working satellites to small rocket pieces. And satellite
                                        operators can't steer away from every potential crash, because each move
                                        consumes time and fuel that could otherwise be used for the spacecraft's main
                                        job.
                                    </p>

                                    <h3>B</h3>
                                    <p>
                                        Concern about space junk goes back to the beginning of the satellite era, but
                                        the number of objects in orbit is rising so rapidly that researchers are
                                        investigating new ways of attacking the problem. Several teams are trying to
                                        improve methods for assessing what is in orbit, so that satellite operators can
                                        work more efficiently in ever-more-crowded space. Some researchers are now
                                        starting to compile a massive data set that includes the best possible
                                        information on where everything is in orbit. Others are developing taxonomies of
                                        space debris - working on measuring properties such as the shape and size of an
                                        object, so that satellite operators know how much to worry about what's coming
                                        their way.

                                    </p>
                                    <p>
                                        The alternative, many say, is unthinkable. Just a few uncontrolled space crashes
                                        could generate enough debris to set off a runaway cascade of fragments,
                                        rendering near-Earth space unusable. "If we go on like this, we will reach a
                                        point of no return," says Carolin Frueh, an astrodynamical researcher at Purdue
                                        University in West Lafayette, Indiana.
                                    </p>

                                    <h3>C</h3>
                                    <p>
                                        Even as our ability to monitor space objects increases, so too does the total
                                        number of items in orbit. That means companies, governments and other players in
                                        space are collaborating in new ways to avoid a shared threat. International
                                        groups such as the Inter-Agency Space Debris Coordination Committee have
                                        developed guidelines on space sustainability. Those include inactivating
                                        satellites at the end of their useful life by venting pressurised materials or
                                        leftover fuel that might lead to explosions. The intergovernmental groups also
                                        advise lowering satellites deep enough into the atmosphere that they will burn
                                        up or disintegrate within 25 years. But so far, only about half of all missions
                                        have abided by this 25-year goal, says Holger Krag, head of the European Space
                                        Agency's space-debris office in Darmstadt, Germany. Operators of the planned
                                        large constellations of satellites say they will be responsible stewards in
                                        their enterprises in space, but Krag worries that problems could increase,
                                        despite their best intentions. "What happens to those that fail or go bankrupt?"
                                        he asks. "They are probably not going to spend money to remove their satellites
                                        from space."
                                    </p>

                                    <h3>D</h3>
                                    <p>
                                        In theory, given the vastness of space, satellite operators should have plenty
                                        of room for all these missions to fly safely without ever nearing another
                                        object. So some scientists are tackling the problem of space junk by trying to
                                        find out where all the debris is to a high degree of precision. That would
                                        alleviate the need for many of the unnecessary manoeuvres that are carried out
                                        to avoid potential collisions. "If you knew precisely where everything was, you
                                        would almost never have a problem," says Marlon Sorge, a space-debris specialist
                                        at the Aerospace Corporation in El Segundo, California.
                                    </p>

                                    <h3>E</h3>
                                    <p>
                                        The field is called space traffic management, because it's similar to managing
                                        traffic on the roads or in the air. Think about a busy day at an airport, says
                                        Moriba Jah, an astrodynamicist at the University of Texas at Austin: planes line
                                        up in the sky, landing and taking off close to one another in a carefully
                                        choreographed routine. Air-traffic controllers know the location of the planes
                                        down to one metre in accuracy. The same can't be said for space debris. Not all
                                        objects in orbit are known, and even those included in databases are not tracked
                                        consistently.
                                    </p>

                                    <h3>F</h3>
                                    <p>
                                        An additional problem is that there is no authoritative catalogue that
                                        accurately lists the orbits of all known space debris. Jah illustrates this with
                                        a web-based database that he has developed. It draws on several sources, such as
                                        catalogues maintained by the US and Russian governments, to visualise where
                                        objects are in space. When he types in an identifier for a particular space
                                        object, the database draws a purple line to designate its orbit. Only this
                                        doesn't quite work for a number of objects, such as a Russian rocket body
                                        designated in the database as object number 32280. When Jah enters that number,
                                        the database draws two purple lines: the US and Russian sources contain two
                                        completely different orbits for the same object. Jah says that it is almost
                                        impossible to tell which is correct, unless a third source of information made
                                        it possible to cross-correlate.

                                    </p>
                                    <p>
                                        Jah describes himself as a space environmentalist: "I want to make space a place
                                        that is safe to operate, that is free and useful for generations to come." Until
                                        that happens, he argues, the space community will continue devolving into a
                                        tragedy in which all spaceflight operators are polluting a common resource.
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
                            <h2 class="questions-title">Questions 1–3</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS AND/OR A NUMBER</strong> from
                                the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>1-3</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Urban farming in Paris</div>

                            <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                <ul style="list-style:none; padding-left:0;">

                                    <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                        <ul style="list-style:none; padding-left:0;">

                                            <li style="margin-bottom:12px; padding-left:20px;">
                                                Vertical tubes are used to grow strawberries,
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                            border:1px solid #333; color:#333;
                                                            align-items:center; justify-content:center;
                                                            font-size:12px; font-weight:bold; margin:0 6px;">
                                                    1
                                                </span>
                                                <input type="text" id="q1" name="q1"
                                                    class="answer-box">
                                                and herbs.
                                            </li>

                                            <li style="margin-bottom:12px; padding-left:20px;">
                                                There will eventually be a daily harvest of as much as
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                            border:1px solid #333; color:#333;
                                                            align-items:center; justify-content:center;
                                                            font-size:12px; font-weight:bold; margin:0 6px;">
                                                    2
                                                </span>
                                                <input type="text" id="q2" name="q2"
                                                    class="answer-box">
                                                in weight of fruit and vegetables.
                                            </li>

                                            <li style="margin-bottom:12px; padding-left:20px;">
                                                It may be possible that the farm's produce will account for as much as
                                                10% of the city's
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                            border:1px solid #333; color:#333;
                                                            align-items:center; justify-content:center;
                                                            font-size:12px; font-weight:bold; margin:0 6px;">
                                                    3
                                                </span>
                                                <input type="text" id="q3" name="q3"
                                                    class="answer-box">
                                                overall.
                                            </li>

                                        </ul>

                                    </div>
                                </ul>

                            </div>
                            <br>
                            <h2 class="questions-title">Questions 4–7</h2>
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS AND/OR A NUMBER</strong> from
                                the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>4-7</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Intensive farming versus aeroponic urban farming</div>

                            <div style="margin-top:20px; font-family:Arial,sans-serif;">

                                <table style="width:100%; border-collapse:collapse; text-align:left;">

                                    <thead>
                                        <tr style="background:#f5f7fb;">
                                            <th style="border:1px solid #ddd; padding:10px;">Type</th>
                                            <th style="border:1px solid #ddd; padding:10px;">Growth</th>
                                            <th style="border:1px solid #ddd; padding:10px;">Selection</th>
                                            <th style="border:1px solid #ddd; padding:10px;">Sale</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td style="border:1px solid #ddd; padding:10px;"><strong>Intensive
                                                    Farming</strong></td>

                                            <td style="border:1px solid #ddd; padding:10px;">
                                                wide range of
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                 border:1px solid #333; align-items:center; justify-content:center;
                                 font-size:12px; margin:0 5px;">4</span>
                                                <input type="text" id="q4" name="q4"
                                                    class="answer-box">
                                                <br> <br>
                                                <span>used</span>
                                                <br><br>
                                                techniques pollute air<br>

                                            </td>

                                            <td style="border:1px solid #ddd; padding:10px;">
                                                quality not good <br> <br>
                                                varieties of fruit and vegetables chosen that can survive long
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                 border:1px solid #333; align-items:center; justify-content:center;
                                 font-size:12px; margin:0 5px;">5</span>
                                                <input type="text" id="q5" name="q5"
                                                    class="answer-box">
                                            </td>

                                            <td style="border:1px solid #ddd; padding:10px;">
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                 border:1px solid #333; align-items:center; justify-content:center;
                                 font-size:12px; margin:0 5px;">6</span>
                                                <input type="text" id="q6" name="q6"
                                                    class="answer-box"><br>
                                                receive very little of overall income
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="border:1px solid #ddd; padding:10px;"><strong>Aeroponic Urban
                                                    Farming</strong></td>

                                            <td style="border:1px solid #ddd; padding:10px;">
                                                no soil used<br><br>
                                                nutrients added to water, which is recycled
                                            </td>

                                            <td style="border:1px solid #ddd; padding:10px;">
                                                produce chosen because of its
                                                <span
                                                    style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                 border:1px solid #333; align-items:center; justify-content:center;
                                 font-size:12px; margin:0 5px;">7</span>
                                                <input type="text" id="q7" name="q7"
                                                    class="answer-box">
                                            </td>

                                            <td style="border:1px solid #ddd; padding:10px;">

                                            </td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>
                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 8–13</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 8-13 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information
                                on
                                this</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                <!-- Question 8 -->
                                <div class="mc-question">
                                    <p class="q-text"><strong>8.</strong> Urban farming can take place above or below
                                        ground.</p>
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
                                    <p class="q-text"><strong>9.</strong> Some of the equipment used in aeroponic
                                        farming can be made by hand.</p>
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
                                    <p class="q-text"><strong>10.</strong> Urban farming relies more on electricity
                                        than some other types of farming.</p>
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
                                    <p class="q-text"><strong>11.</strong> Fruit and vegetables grown on an aeroponic
                                        urban farm are cheaper than traditionally grown organic produce.</p>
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
                                    <p class="q-text"><strong>12.</strong> Most produce can be grown on an aeroponic
                                        urban farm at any time of the year.</p>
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
                                    <p class="q-text"><strong>13.</strong> Beans take longer to grow on an urban farm
                                        than other vegetables.</p>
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


                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-18</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs,<strong> A-G?</strong> </p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-G</strong>,in boxes
                                <strong> 14-18 </strong> on your answer sheet.?
                            </p>
                            <p style="font-size: 16px; margin-bottom: 10px;"><strong>NB</strong> You may use any letter
                                more than once.</p>
                            <br>
                            <div style="margin-top:20px;">

                                <!-- Q14 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">14.</strong>
                                    bad outcomes for a forest when people focus only on its financial reward

                                    <select name="q14"
                                        style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">14</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                    </select>
                                </div>

                                <!-- Q15 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">15.</strong>
                                    reference to the aspects of any tree that contribute to its worth

                                    <select name="q15"
                                        style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">15</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                    </select>
                                </div>

                                <!-- Q16 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">16.</strong>
                                    mention of the potential use of wood to help run vehicles

                                    <select name="q16"
                                        style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">16</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                    </select>
                                </div>

                                <!-- Q17 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">17.</strong>
                                    examples of insects that attack trees

                                    <select name="q17"
                                        style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">17</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                    </select>
                                </div>

                                <!-- Q18 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">18.</strong>
                                    an alternative name for trees that produce low-use wood

                                    <select name="q18"
                                        style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">18</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                    </select>
                                </div>

                            </div>
                            <br>
                            <h2 class="questions-title">Questions 19-21</h2>
                            <p class="instructions">Look at the following purposes (Questions 19-21) and the list of
                                timber cuts below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Match each purpose with the correct timber
                                cut, A-C.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-C</strong> ,next to questions
                                <strong> 19-21</strong>.
                            </p>
                            <p style="font-size: 16px; margin-bottom: 10px;"><strong>NB </strong>You may use any letter
                                more than once..
                            </p>

                            <div style="margin-top:20px;">

                                <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                    <div
                                        style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">

                                        <h3 style="margin:0 0 10px 0; text-align:center;">List of Timber Cuts</h3>

                                        <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                            <li><span style="display:inline-block; width:20px;">A.</span> a TSI Cut
                                                Upton</li>
                                            <li><span style="display:inline-block; width:20px;">B.</span> a Selective
                                                Cut
                                            </li>
                                            <li><span style="display:inline-block; width:20px;">C.</span> a Shelterwood
                                                Cut
                                            </li>

                                        </ul>

                                    </div>

                                </div>

                                <br>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">19.</strong>
                                    to remove trees that are diseased

                                    <select name="q19"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">19</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>


                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">20.</strong>
                                    to generate income across a number of years


                                    <select name="q20"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">20</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>


                                    </select>
                                </div>

                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">21.</strong>
                                    to create a forest whose trees are close in age

                                    <select name="q21"
                                        style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                        <option value="">21</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>


                                    </select>
                                </div>


                            </div>
                            <br>
                            <br>

                            <h2 class="questions-title">Questions 22-26</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the sentences below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>22-26</strong> on your answer sheet.
                            </p>
                            <br>
                            <br>
                            <div style="margin-top:0px;line-height:1.5;" class="form-field" id="field-q22">
                                <label>
                                    Some dead wood is removed to avoid the possibility of
                                    <strong>22 <input type="text" id="q22" name="q22"
                                            class="answer-box"></strong>.
                                </label>
                            </div>

                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q23">
                                <label>
                                    The
                                    <strong>23 <input type="text" id="q23" name="q23"
                                            class="answer-box"></strong>
                                    from the tops of cut trees can help improve soil quality.
                                </label>
                            </div>

                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q24">
                                <label>
                                    Some damaged trees should be left, as their
                                    <strong>24 <input type="text" id="q24" name="q24"
                                            class="answer-box"></strong>
                                    provide habitats for a range of creatures.
                                </label>
                            </div>

                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q25">
                                <label>
                                    Some trees that are small, such as
                                    <strong>25 <input type="text" id="q25" name="q25"
                                            class="answer-box"></strong>,
                                    are a source of food for animals and insects.
                                </label>
                            </div>

                            <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q26">
                                <label>
                                    Any trees that are
                                    <strong>26 <input type="text" id="q26" name="q26"
                                            class="answer-box"></strong>
                                    should be left to grow, as they add to the variety of species in the forest.
                                </label>
                            </div>

                            <br>

                        </div>



                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 27-31</h2>
                        <p class="instructions">Reading Passage 3 has six sections, <strong>A-F</strong> .</p>
                        <p class="instructions">Which section contains the following information?</p>
                        <p class="instructions">Choose the correct letter, <strong>A-F</strong>, in boxes 27-31 on your
                            answer sheet.</p>
                        <div style="margin-top:20px;">

                            <!-- Q27 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">27.</strong>
                                a reference to the cooperation that takes place to try and minimise risk

                                <select name="q27"
                                    style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">27</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>

                            <!-- Q28 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">28.</strong>
                                an explanation of a person's aims

                                <select name="q28"
                                    style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">28</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>

                            <!-- Q29 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">29.</strong>
                                a description of a major collision that occurred in space

                                <select name="q29"
                                    style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">29</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>

                            <!-- Q30 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">30.</strong>
                                a comparison between tracking objects in space and the efficiency of a transportation
                                system

                                <select name="q30"
                                    style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">30</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>

                            <!-- Q31 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">31.</strong>
                                a reference to efforts to classify space junk

                                <select name="q31"
                                    style="padding:6px 12px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">31</option>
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
                        <h2 class="questions-title">Questions 31-35</h2>
                        <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                            </strong>
                            from the passage for each answer</p>
                        <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                            <strong>32-35</strong> on your answer sheet.
                        </p>
                        <br>

                        <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                            The Inter-Agency Space Debris Coordination Committee
                            </h2>
                            <div style="margin-top:0px; line-height:1.6; font-family:Arial,sans-serif;">

                                <div class="form-field" id="field-q32" style="margin-bottom:10px;">
                                    <label>
                                        The committee gives advice on how the
                                        <strong>32
                                            <input type="text" id="q32" name="q32" class="answer-box">
                                        </strong>
                                        of space can be achieved.
                                    </label>
                                </div>

                                <div class="form-field" id="field-q33" style="margin-bottom:10px;">
                                    <label>
                                        The committee advises that when satellites are no longer active, any unused <br>
                                        <br>
                                        <strong>
                                            <input type="text" id="q33" name="q33" class="answer-box">
                                            33</strong>
                                        or pressurised material that could cause <br> <br>

                                        <strong>34
                                            <input type="text" id="q34" name="q34" class="answer-box">
                                        </strong>
                                        should be removed. <br> <br>
                                    </label>
                                </div>

                                <div class="form-field" id="field-q35">
                                    <label>
                                        Although operators of large satellite constellations accept that they have
                                        obligations as stewards <br>
                                        of space, Holger Krag points out that the operators that
                                        become
                                        <strong>35
                                            <input type="text" id="q35" name="q35" class="answer-box">
                                        </strong>

                                        are unlikely to prioritise removing their satellites from space.
                                    </label>
                                </div>

                            </div>

                    </div>
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 36-40</h2>
                        <p class="instructions">Look at the following purposes (Questions 36-40) and the list of
                            timber cuts below.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Match each statement with the correct person,
                            A-D.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                A-D</strong> ,next to questions
                            <strong> 36-40</strong>.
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
                                        <li><span style="display:inline-block; width:20px;">A.</span> Carolin Frueh
                                            Upton</li>
                                        <li><span style="display:inline-block; width:20px;">B.</span> Holger Krag</li>
                                        <li><span style="display:inline-block; width:20px;">C.</span> Marlon Sorge</li>
                                        <li><span style="display:inline-block; width:20px;">D.</span> Moriba Jah</li>

                                    </ul>

                                </div>

                            </div>

                            <br>
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">36.</strong>
                                Knowing the exact location of space junk would help prevent any possible danger.

                                <select name="q36"
                                    style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                    <option value="">36</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>

                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">37.</strong>
                                Space should be available to everyone and should be preserved for the future.

                                <select name="q37"
                                    style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                    <option value="">37</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>

                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">38.</strong>
                                A recommendation regarding satellites is widely ignored.

                                <select name="q38"
                                    style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                    <option value="">38</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>

                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">39.</strong>
                                There is conflicting information about where some satellites are in space.

                                <select name="q39"
                                    style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                    <option value="">39</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>

                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                <strong style="margin-right:8px; color:#333;">40.</strong>
                                There is a risk we will not be able to undo the damage that occurs in space.

                                <select name="q40"
                                    style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                    <option value="">40</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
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
