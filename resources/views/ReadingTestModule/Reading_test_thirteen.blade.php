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


                        <div class="passage-title">Why we need to protect polar bears</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>
                                Polar bears are being increasingly threatened by the effects of climate change, but
                                their disappearance could have far-reaching consequences. They are uniquely adapted to
                                the extreme conditions of the Arctic Circle, where temperatures can reach -40°C. One
                                reason for this is that they have up to 11 centimetres of fat underneath their skin.
                                Humans with comparative levels of adipose tissue would be considered obese and would be
                                likely to suffer from diabetes and heart disease. Yet the polar bear experiences no such
                                consequences.
                            </p>

                            <p>
                                A 2014 study by Shi Ping Liu and colleagues sheds light on this mystery. They compared
                                the genetic structure of polar bears with that of their closest relatives from a warmer
                                climate, the brown bears. This allowed them to determine the genes that have allowed
                                polar bears to survive in one of the toughest environments on Earth. Liu and his
                                colleagues found the polar bears had a gene known as APoB, which reduces levels of
                                low-density lipoproteins (LDLs) - a form of 'bad' cholesterol. In humans, mutations of
                                this gene are associated with increased risk of heart disease. Polar bears may therefore
                                be an important study model to understand heart disease in humans.
                            </p>

                            <p>
                                The genome of the polar bear may also provide the solution for another condition, one
                                that particularly affects our older generation: osteoporosis. This is a disease where
                                bones show reduced density, usually caused by insufficient exercise, reduced calcium
                                intake or food starvation. Bone tissue is constantly being remodelled, meaning that bone
                                is added or removed, depending on nutrient availability and the stress that the bone is
                                under. Female polar bears, however, undergo extreme conditions during every pregnancy.
                                Once autumn comes around, these females will dig maternity dens in the snow and will
                                remain there throughout the winter, both before and after the birth of their cubs. This
                                process results in about six months of fasting, where the female bears have to keep
                                themselves and their cubs alive, depleting their own calcium and calorie reserves.
                                Despite this, their bones remain strong and dense.
                            </p>

                            <p>
                                Physiologists Alanda Lennox and Allen Goodship found an explanation for this paradox in
                                2008. They discovered that pregnant bears were able to increase the density of their
                                bones before they started to build their dens. In addition, six months later, when they
                                finally emerged from the den with their cubs, there was no evidence of significant loss
                                of bone density. Hibernating brown bears do not have this capacity and must therefore
                                resort to major bone reformation in the following spring. If the mechanism of bone
                                remodelling in polar bears can be understood, many bedridden humans, and even
                                astronauts, could potentially benefit.
                            </p>

                            <p>
                                The medical benefits of the polar bear for humanity certainly have their importance in
                                our conservation efforts, but these should not be the only factors taken into
                                consideration. We tend to want to protect animals we think are intelligent and possess
                                emotions, such as elephants and primates. Bears, on the other hand, seem to be perceived
                                as stupid and in many cases violent. And yet anecdotal evidence from the field
                                challenges those assumptions, suggesting for example that polar bears have good
                                problem-solving abilities. A male bear called GoGo in Tennoji Zoo, Osaka, has even been
                                observed making use of a tool to manipulate his environment. The bear used a tree branch
                                on multiple occasions to dislodge a piece of meat hung out of his reach. Problem-solving
                                ability has also been witnessed in wild polar bears, although not as obviously as with
                                GoGo. A calculated move by a male bear involved running and jumping onto barrels in an
                                attempt to get to a photographer standing on a platform four metres high.
                            </p>

                            <p>
                                In other studies, such as one by Alison Ames in 2008, polar bears showed deliberate and
                                focused manipulation. For example, Ames observed bears putting objects in piles and then
                                knocking them over in what appeared to be a game. The study demonstrates that bears are
                                capable of agile and thought-out behaviours. These examples suggest bears have greater
                                creativity and problem-solving abilities than previously thought.
                            </p>

                            <p>
                                As for emotions, while the evidence is once again anecdotal, many bears have been seen
                                to hit out at ice and snow—seemingly out of frustration—when they have just missed out
                                on a kill. Moreover, polar bears can form unusual relationships with other species,
                                including playing with the dogs used to pull sleds in the Arctic. Remarkably, one
                                hand-raised polar bear called Agee has formed a close relationship with her owner Mark
                                Dumas to the point where they even swim together. This is even more astonishing since
                                polar bears are known to actively hunt humans in the wild.
                            </p>

                            <p>
                                If climate change were to lead to their extinction, this would mean not only the loss of
                                potential breakthroughs in human medicine, but more importantly, the disappearance of an
                                intelligent, majestic animal.
                            </p>
                            <hr>
                            <br>
                            {{-- <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * marsupial: a mammal, such as a kangaroo, whose young are born incompletely developed
                                and are typically carried and suckled in a pouch on the mother's belly <br>
                                * bounty hunters: people who are paid a reward for killing a wild animal
                            </p> --}}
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
                        <div class="passage-title">The Step Pyramid of Djoser</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">


                            <h3>A</h3>
                            <p>
                                The pyramids are the most famous monuments of ancient Egypt and still hold enormous
                                interest for people in the present day. These grand, impressive tributes to the memory
                                of the Egyptian kings have become linked with the country even though other cultures,
                                such as the Chinese and Mayan, also built pyramids. The evolution of the pyramid form
                                has been written and argued about for centuries. However, there is no question that, as
                                far as Egypt is concerned, it began with one monument to one king designed by one
                                brilliant architect: the Step Pyramid of Djoser at Saqqara.
                            </p>

                            <h3>B</h3>
                            <p>
                                Djoser was the first king of the Third Dynasty of Egypt and the first to build in stone.
                                Prior to Djoser's reign, tombs were rectangular monuments made of dried clay brick,
                                which covered underground passages where the deceased person was buried. For reasons
                                which remain unclear, Djoser's main official, whose name was Imhotep, conceived of
                                building a taller, more impressive tomb for his king by stacking stone slabs on top of
                                one another, progressively making them smaller, to form the shape now known as the Step
                                Pyramid. Djoser is thought to have reigned for 19 years, but some historians and
                                scholars attribute a much longer time for his rule, owing to the number and size of the
                                monuments he built.
                            </p>

                            <h3>C</h3>
                            <p>
                                The Step Pyramid has been thoroughly examined and investigated over the last century,
                                and it is now known that the building process went through many different stages.
                                Historian Marc Van de Mieroop comments on this, writing "Much experimentation was
                                involved, which is especially clear in the construction of the pyramid in the center of
                                the complex. It had several plans... before it became the first Step Pyramid in history,
                                piling six levels on top of one another... The weight of the enormous mass was a
                                challenge for the builders, who placed the stones at an inward incline in order to
                                prevent the monument breaking up."
                            </p>

                            <h3>D</h3>
                            <p>
                                When finally completed, the Step Pyramid rose 62 meters high and was the tallest
                                structure of its time. The complex in which it was built was the size of a city in
                                ancient Egypt and included a temple, courtyards, shrines, and living quarters for the
                                priests. It covered a region of 16 hectares and was surrounded by a wall 10.5 meters
                                high. The wall had 13 false doors cut into it with only one true entrance cut into the
                                south-east corner; the entire wall was then ringed by a trench 750 meters long and 40
                                meters wide. The false doors and the trench were incorporated into the complex to
                                discourage unwanted visitors. If someone wished to enter, he or she would have needed to
                                know in advance how to find the location of the true opening in the wall. Djoser was so
                                proud of his accomplishment that he broke the tradition of having only his own name on
                                the monument and had Imhotep's name carved on it as well.
                            </p>

                            <h3>E</h3>
                            <p>
                                The burial chamber of the tomb, where the king's body was laid to rest, was dug beneath
                                the base of the pyramid, surrounded by a vast maze of long tunnels that had rooms off
                                them to discourage robbers. One of the most mysterious discoveries found inside the
                                pyramid was a large number of stone vessels. Over 40,000 of these vessels, of various
                                forms and shapes, were discovered in storerooms off the pyramid's underground passages.
                                They are inscribed with the names of rulers from the First and Second Dynasties of Egypt
                                and made from different kinds of stone. There is no agreement among scholars and
                                archaeologists on why the vessels were placed in the tomb of Djoser or what they were
                                supposed to represent. The archaeologist Jean-Philippe Lauer, who excavated most of the
                                pyramid and complex, believes they were originally stored and then given a 'proper
                                burial' by Djoser in his pyramid to honor his predecessors. There are other historians,
                                however, who claim the vessels were dumped into the shafts as yet another attempt to
                                prevent grave robbers from getting to the king's burial chamber.
                            </p>

                            <h3>F</h3>
                            <p>
                                Unfortunately, all of the precautions and intricate design of the underground network
                                did not prevent ancient robbers from finding a way in. Djoser's grave goods, and even
                                his body, were stolen at some point in the past and all archaeologists found were a
                                small number of his valuables overlooked by the thieves. There was enough left
                                throughout the pyramid and its complex, however, to astonish and amaze the
                                archaeologists who excavated it.
                            </p>

                            <h3>G</h3>
                            <p>
                                Egyptologist Miroslav Verner writes, "Few monuments hold a place in human history as
                                significant as that of the Step Pyramid in Saqqara... It can be said without
                                exaggeration that this pyramid complex constitutes a milestone in the evolution of
                                monumental stone architecture in Egypt and in the world as a whole." The Step Pyramid
                                was a revolutionary advance in architecture and became the archetype which all the other
                                great pyramid builders of Egypt would follow.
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


                                <div class="passage-title">The future of work</div>
                                {{-- <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Katharine L. Shester reviews a book by Jason Barr about the development of New York
                                    City</p> --}}

                                <div class="passage-text">
                                    <p>
                                        According to a leading business consultancy, 3-14% of the global workforce will
                                        need to switch to a different occupation within the next 10-15 years, and all
                                        workers will need to adapt as their occupations evolve alongside increasingly
                                        capable machines. Automation - or 'embodied artificial intelligence' (AI) - is
                                        one aspect of the disruptive effects of technology on the labour market.
                                        'Disembodied AI', like the algorithms running in our smartphones, is another.
                                    </p>

                                    <p>
                                        Dr Stella Pachidi from Cambridge Judge Business School believes that some of the
                                        most fundamental changes are happening as a result of the 'algorithmication' of
                                        jobs that are dependent on data rather than on production - the so-called
                                        knowledge economy. Algorithms are capable of learning from data to undertake
                                        tasks that previously needed human judgement, such as reading legal contracts,
                                        analysing medical scans and gathering market intelligence.
                                    </p>

                                    <p>
                                        "In many cases, they can outperform humans," says Pachidi. "Organisations are
                                        attracted to using algorithms because they want to make choices based on what
                                        they consider is 'perfect information', as well as to reduce costs and enhance
                                        productivity."
                                    </p>

                                    <p>
                                        "But these enhancements are not without consequences," says Pachidi. "If routine
                                        cognitive tasks are taken over by AI, how do professions develop their future
                                        experts?" she asks. "One way of learning about a job is 'legitimate peripheral
                                        participation' - a novice stands next to experts and learns by observation. If
                                        this isn't happening, then you need to find new ways to learn."
                                    </p>

                                    <p>
                                        Another issue is the extent to which the technology influences or even controls
                                        the workforce. For over two years, Pachidi monitored a telecommunications
                                        company. "The way telecoms salespeople work is through personal and frequent
                                        contact with clients, using the benefit of experience to assess a situation and
                                        reach a decision. However, the company had started using a[n]...algorithm that
                                        defined when account managers should contact certain customers about which kinds
                                        of campaigns and what to offer them."
                                    </p>

                                    <p>
                                        The algorithm - usually built by external designers - often becomes the keeper
                                        of knowledge, she explains. In cases like this, Pachidi believes, a
                                        short-sighted view begins to creep into working practices whereby workers learn
                                        through the "algorithm's eyes" and become dependent on its instructions.
                                        Alternative explorations - where experimentation and human instinct lead to
                                        progress and new ideas - are effectively discouraged.
                                    </p>

                                    <p>
                                        Pachidi and colleagues even observed people developing strategies to make the
                                        algorithm work to their own advantage. "We are seeing cases where workers feed
                                        the algorithm with false data to reach their targets," she reports.
                                    </p>

                                    <p>
                                        It's scenarios like these that many researchers are working to avoid. Their
                                        objective is to make AI technologies more trustworthy and transparent, so that
                                        organisations and individuals understand how AI decisions are made. In the
                                        meantime, says Pachidi, "We need to make sure we fully understand the dilemmas
                                        that this new world raises regarding expertise, occupational boundaries and
                                        control."
                                    </p>

                                    <p>
                                        Economist Professor Hamish Low believes that the future of work will involve
                                        major transitions across the whole life course for everyone: "The traditional
                                        trajectory of full-time education followed by full-time work followed by a
                                        pensioned retirement is a thing of the past," says Low. Instead, he envisages a
                                        multistage employment life: one where retraining happens across the life course,
                                        and where multiple jobs and no job happen by choice at different stages.
                                    </p>

                                    <p>
                                        On the subject of job losses, Low believes the predictions are founded on a
                                        fallacy: "It assumes that the number of jobs is fixed. If in 30 years, half of
                                        100 jobs are being carried out by robots, that doesn't mean we are left with
                                        just 50 jobs for humans. The number of jobs will increase: we would expect there
                                        to be 150 jobs."
                                    </p>

                                    <p>
                                        Dr Ewan McGaughey, at Cambridge's Centre for Business Research and King's
                                        College London, agrees that 'apocalyptic' views about the future of work are
                                        misguided. "It's the laws that restrict the supply of capital to the job market,
                                        not the advent of new technologies that causes unemployment."
                                    </p>

                                    <p>
                                        His recently published research answers the question of whether automation, AI
                                        and robotics will mean a 'jobless future' by looking at the causes of
                                        unemployment. "History is clear that change can mean redundancies. But social
                                        policies can tackle this through retraining and redeployment."
                                    </p>

                                    <p>
                                        He adds: "If there is going to be change to jobs as a result of AI and robotics
                                        then I'd like to see governments seizing the opportunity to improve policy to
                                        enforce good job security. We can 'reprogramme' the law to prepare for a fairer
                                        future of work and leisure." McGaughey's findings are a call to arms to leaders
                                        of organisations, governments and banks to pre-empt the coming changes with bold
                                        new policies that guarantee full employment, fair incomes and a thriving
                                        economic democracy.
                                    </p>

                                    <p>
                                        "The promises of these new technologies are astounding. They deliver humankind
                                        the capacity to live in a way that nobody could have once imagined," he adds.
                                        "Just as the industrial revolution brought people past subsistence agriculture,
                                        and the corporate revolution enabled mass production, a third revolution has
                                        been pronounced. But it will not only be one of technology. The next revolution
                                        will be social."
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
                                <h2 class="questions-title">Questions 1–7</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 1-7 on your answer sheet, choose</p>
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

                                <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif;line-height:1.5;">

                                    <!-- Question 1 -->
                                    <div class="mc-question">
                                        <p><strong>1.</strong> Polar bears suffer from various health problems due to
                                            the build-up of fat under their skin.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q1" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q1" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q1" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q1" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 2 -->
                                    <div class="mc-question">
                                        <p><strong>2.</strong> The study done by Liu and his colleagues compared
                                            different groups of polar bears.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q2" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q2" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q2" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q2" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 3 -->
                                    <div class="mc-question">
                                        <p><strong>3.</strong> Liu and colleagues were the first researchers to compare
                                            polar bears and brown bears genetically.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q3" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q3" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q3" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q3" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 4 -->
                                    <div class="mc-question">
                                        <p><strong>4.</strong> Polar bears are able to control their levels of 'bad'
                                            cholesterol by genetic means.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q4" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q4" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q4" value="NOT GIVEN"> NOT
                                                GIVEN</label> 
                                                <input type="radio" name="q4" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 5 -->
                                    <div class="mc-question">
                                        <p><strong>5.</strong> Female polar bears are able to survive for about six
                                            months without food.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q5" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q5" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q5" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q5" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 6 -->
                                    <div class="mc-question">
                                        <p><strong>6.</strong> It was found that the bones of female polar bears were
                                            very weak when they came out of their dens in spring.</p>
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
                                        <p><strong>7.</strong> The polar bear's mechanism for increasing bone density
                                            could also be used by people one day.</p>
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
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>8-13</strong> on your
                                    answer
                                    sheet.</p>
                                <br>
                                <div
                                    style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                    Reasons why polar bears should be protected</div>


                                <div
                                    style="margin-top:20px; font-family:Arial; line-height:2;border:1px solid #ccc; padding:15px; border-radius:10px;">

                                    <p>
                                        People think of bears as unintelligent and <strong>8</strong>
                                        <input type="text" id="q8" name="q8" class="answer-box">
                                        .
                                    </p>

                                    <p><strong>However, this may not be correct. For example:</strong></p>

                                    <p style="display: block;padding-left:10px;">
                                        In Tennoji Zoo, a bear has been seen using a branch as a <strong>9</strong>
                                        <input type="text" id="q9" name="q9" class="answer-box">

                                    </p>

                                    <p style="display: block;padding-left:10px;">
                                        This allowed him to knock down some <strong>10</strong>
                                        <input type="text" id="q10" name="q10" class="answer-box">
                                        .
                                    </p>

                                    <p style="display: block;padding-left:10px;;">
                                        A wild polar bear worked out a method of reaching a platform where a
                                        <strong>11</strong>
                                        <input type="text" id="q11" name="q11" class="answer-box">
                                        was located.
                                    </p>

                                    <p style="display: block;padding-left:10px;">
                                        Polar bears have displayed behaviour such as conscious manipulation of objects
                                        and activity similar to a <strong>12</strong>
                                        <input type="text" id="q12" name="q12" class="answer-box">
                                        .
                                    </p>

                                    <p style="display: block;padding-top:20px;"> <strong>Bears may also display
                                            emotions. For example:</strong></p>

                                    <p style="display: block;padding-left:10px;">
                                        They may make movements suggesting <strong>13</strong>
                                        <input type="text" id="q13" name="q13" class="answer-box">
                                        if disappointed when hunting.
                                    </p>

                                    <p style="display: block;padding-left:10px;">They may form relationships with other
                                        species.</p>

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
                            <p class="instructions">Reading Passage 2 has seven paragraphs, <strong>A-G</strong>.</p>

                            <p class="instructions">Choose the correct heading for each paragraph from the list of
                                headings below.</p>

                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct
                                number, <strong>i-ix</strong>
                                in boxes 14-20 on your answer sheet.

                            </p>


                            <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                                <div
                                    style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">

                                    <h3
                                        style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                        List of Headings
                                    </h3>


                                    <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                        <li><span style="display:inline-block; width:20px;">i.</span> The areas and
                                            artefacts within the pyramid itself</li>
                                        <li><span style="display:inline-block; width:20px;">ii.</span> A difficult task
                                            for those involved</li>
                                        <li><span style="display:inline-block; width:20px;">iii.</span> A king who
                                            saved his people</li>
                                        <li><span style="display:inline-block; width:20px;">iv.</span> A single
                                            certainty among other less definite facts</li>
                                        <li><span style="display:inline-block; width:20px;">v.</span> An overview of
                                            the external buildings and areas</li>
                                        <li><span style="display:inline-block; width:20px;">vi.</span> A pyramid design
                                            that others copied</li>
                                        <li><span style="display:inline-block; width:20px;">vii.</span> An idea for
                                            changing the design of burial structures</li>
                                        <li><span style="display:inline-block; width:20px;">viii.</span> An incredible
                                            experience despite the few remains</li>
                                        <li><span style="display:inline-block; width:20px;">ix.</span> The answers to
                                            some unexpected questions</li>
                                    </ul>

                                </div>

                            </div>

                            <br>

                            <div
                                style="border-radius:8px; padding:30px; line-height:2.2; font-family:Arial, Helvetica, sans-serif; font-size:15.5px; color:#000; border:1px solid #ccc; max-width:700px; margin:auto;">

                                14. Paragraph A
                                <select name="q14"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">

                                    <option value="">14</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                15. Paragraph B
                                <select name="q15"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">15</option>

                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                16. Paragraph C
                                <select name="q16"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">16</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                17. Paragraph D
                                <select name="q17"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">17</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                18. Paragraph E
                                <select name="q18"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">18</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                19. Paragraph F
                                <select name="q19"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">19</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                                <br>

                                20. Paragraph G
                                <select name="q20"
                                    style="padding:5px 10px; margin-left:10px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">20</option>
                                    <option value="i">i</option>
                                    <option value="ii">ii</option>
                                    <option value="iii">iii</option>
                                    <option value="iv">iv</option>
                                    <option value="v">v</option>
                                    <option value="vi">vi</option>
                                    <option value="vii">vii</option>
                                    <option value="viii">viii</option>
                                    <option value="ix">ix</option>
                                </select>

                            </div>
                            <br>
                            <br>
                            <h2 class="questions-title">Questions 21-24</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>21-24</strong> on your answer sheet.
                            </p>
                            <br>
                            <br>

                            <div
                                style="margin-top:0px; line-height:2; font-family:Arial; font-size:16px; color:black; border:1px solid #ccc; padding:20px; border-radius:10px;">
                                <h3
                                    style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                    The Step Pyramid of Djoser
                                </h3>
                                <div class="form-field" style="margin-bottom:10px;">

                                    <label>


                                        The complex that includes the Step Pyramid and its surroundings is considered to
                                        be as big as an Egyptian
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">21</span>
                                        <input type="text" id="q21" name="q21" class="answer-box">
                                        of the past.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        The area outside the pyramid included accommodation that was occupied by
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">22</span>
                                        <input type="text" id="q22" name="q22" class="answer-box">
                                        , along with many other buildings and features.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        A wall ran around the outside of the complex and a number of false entrances
                                        were built into this. In addition, a long
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">23</span>
                                        <input type="text" id="q23" name="q23" class="answer-box">
                                        encircled the wall.
                                    </label>
                                </div>

                                <div class="form-field" style="margin-bottom:10px;">
                                    <label>
                                        As a result, any visitors who had not been invited were cleverly prevented from
                                        entering the pyramid grounds unless they knew the
                                        <span
                                            style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
text-align:center; line-height:22px; margin:0 6px;">24</span>
                                        <input type="text" id="q24" name="q24" class="answer-box">
                                        of the real entrance.
                                    </label>
                                </div>

                            </div>

                        </div>


                        <div class="questions-section">
                            <h2 class="questions-title">Questions 25 and 26</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div
                                style="margin-top:25px; line-height:1.5; padding:15px; border:1px solid #e6e6e6; border-radius:10px; background:#fff; font-family:Arial;">

                                <p
                                    style="margin-bottom:15px; line-height:1.5; font-size:16px; color:black; font-family:Arial;">
                                    25-26. Which TWO of the following points does the writer make about King Djoser?
                                </p>

                                <div id="q25-options">

                                    <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A"
                                            style="display:none;">
                                        <input type="checkbox" name="q25" value="" checked
                                            style="display:none;">
                                        <input type="checkbox" name="q26" value="" checked
                                            style="display:none;">
                                        A. Initially he had to be persuaded to build in stone rather than clay.
                                    </label>

                                    <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B"
                                            style="display:none;">
                                        B. There is disagreement concerning the length of his reign.
                                    </label>

                                    <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C"
                                            style="display:none;">
                                        C. He failed to appreciate Imhotep's part in the design of the Step Pyramid.
                                    </label>

                                    <label style="display:block; margin-bottom:10px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D"
                                            style="display:none;">
                                        D. A few of his possessions were still in his tomb when archaeologists found it.
                                    </label>

                                    <label style="display:block; margin-bottom:0; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E"
                                            style="display:none;">
                                        E. He criticised the design and construction of other pyramids in Egypt.
                                    </label>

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
                            <!-- Q37 -->
                            <!-- Q36 -->
                            <div style="margin-top: 30px; line-height: 1.5; font-family: Arial;">

                                <!-- Q27 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        27. The first paragraph tells us about
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="A"> A. the kinds of jobs
                                            that will be most affected by the growth of AI.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="B"> B. the extent to
                                            which AI will alter the nature of the work that people do.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="C"> C. the proportion of
                                            the world's labour force who will have jobs in AI in the future.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q27" value="D"> D. the difference
                                            between ways that embodied and disembodied AI will impact on workers.
                                        </label>
                                            <input type="radio" name="q27" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q28 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        28. According to the second paragraph, what is Stella Pachidi's view of the
                                        'knowledge economy'?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="A"> A. It is having an
                                            influence on the number of jobs available.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="B"> B. It is changing
                                            people's attitudes towards their occupations.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="C"> C. It is the main
                                            reason why the production sector is declining.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q28" value="D"> D. It is a key
                                            factor driving current developments in the workplace.
                                        </label>
                                            <input type="radio" name="q28" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q29 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        29. What did Pachidi observe at the telecommunications company?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="A"> A. staff disagreeing
                                            with the recommendations of AI
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="B"> B. staff feeling
                                            resentful about the intrusion of AI in their work
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="C"> C. staff making sure
                                            that AI produces the results that they want
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q29" value="D"> D. staff allowing AI
                                            to carry out tasks they ought to do themselves
                                        </label>
                                            <input type="radio" name="q29" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q30 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        30. In his recently published research, Ewan McGaughey
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="A"> A. challenges the
                                            idea that redundancy is a negative thing.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="B"> B. shows the
                                            profound effect of mass unemployment on society.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="C"> C. highlights some
                                            differences between past and future job losses.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q30" value="D"> D. illustrates how
                                            changes in the job market can be successfully handled.
                                        </label>
                                            <input type="radio" name="q30" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="questions-section">

                        <h2 class="questions-title">Questions 31-34</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-G</strong>, in boxes 31-34 on your answer sheet.

                        </p>


                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">

                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> pressure</li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> satisfaction</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> intuition</li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> promotion</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> reliance</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> confidence</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> information</li>
                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:8px; padding:30px; line-height:2; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                The 'algorithmication' of jobs
                            </h3>

                            Stella Pachidi of Cambridge Judge Business School has been focusing on the
                            'algorithmication' of jobs which rely not on production but on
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
                            .

                            <br><br>

                            While monitoring a telecommunications company, Pachidi observed a growing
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
                            on the recommendations made by AI, as workers begin to learn through the 'algorithm's eyes'.



                            Meanwhile, staff are deterred from experimenting and using their own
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
                            , and are therefore prevented from achieving innovation.

                            <br>

                            To avoid the kind of situations which Pachidi observed, researchers are trying to make AI's
                            decision-making process easier to comprehend, and to increase users'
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
                            with regard to the technology.

                        </div>
                    </div>



                    <div class="questions-section">

                        <h2 class="questions-title">Questions 35-40</h2>
                        <p class="instructions">Look at the following statements (Questions 35-40) and the list of
                            people below.</p>
                        <p class="instructions">Match each statement with the correct person, A-C.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-C</strong>, next to questions 35-40

                        </p>
                        <p><strong>NB</strong> You may use any letter more than once.</p>

                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">
                                <h3
                                    style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                    List of people
                                </h3>
                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> Stella Pachidi</li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> Hamish Low</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> Ewan McGaughey</li>


                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:10px; padding:25px; line-height:1.8; font-family:Arial, sans-serif; font-size:15px; color:#222; border:1px solid #ddd; background:#fff;">

                            <div style="margin-bottom:14px;">
                                <strong>35.</strong> Greater levels of automation will not result in lower employment.
                                <select name="q35"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; outline:none; background:#f9f9f9;">
                                    <option value="">35</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>

                            <div style="margin-bottom:14px;">
                                <strong>36.</strong> There are several reasons why AI is appealing to businesses.
                                <select name="q36"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
                                    <option value="">36</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>

                            <div style="margin-bottom:14px;">
                                <strong>37.</strong> AI's potential to transform people's lives has parallels with major
                                cultural shifts in previous eras.
                                <select name="q37"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
                                    <option value="">37</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>

                            <div style="margin-bottom:14px;">
                                <strong>38.</strong> It is important to be aware of the range of problems that AI
                                causes.
                                <select name="q38"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
                                    <option value="">38</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>

                            <div style="margin-bottom:14px;">
                                <strong>39.</strong> People are going to follow a less conventional career path than in
                                the past.
                                <select name="q39"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
                                    <option value="">39</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>

                            <div>
                                <strong>40.</strong> Authorities should take measures to ensure that there will be
                                adequately paid work for everyone.
                                <select name="q40"
                                    style="margin-left:10px; padding:6px 10px; border:1px solid #ccc; border-radius:6px; background:#f9f9f9;">
                                    <option value="">40</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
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
