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


                        <div class="passage-title">Roman tunnels</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The Romans, who once controlled areas of Europe, North Africa and Asia Minor, adopted the
                            construction techniques of other civilizations to build tunnels in their territories</p>
                        <br>
                        <div class="passage-text">

                            <p>The Persians, who lived in present-day Iran, were one of the first civilizations to build
                                tunnels that provided a reliable supply of water to human settlements in dry areas. In
                                the early first millennium BCE, they introduced the qanat method of tunnel construction,
                                which consisted of placing posts over a hill in a straight line, to ensure that the
                                tunnel kept to its route, and then digging vertical shafts down into the ground at
                                regular intervals. Underground, workers removed the earth from between the ends of the
                                shafts, creating a tunnel. The excavated soil was taken up to the surface using the
                                shafts, which also provided ventilation during the work. Once the tunnel was completed,
                                it allowed water to flow from the top of a hillside down towards a canal, which supplied
                                water for human use. Remarkably, some qanats built by the Persians 2,700 years ago are
                                still in use today.</p>

                            <p>They later passed on their knowledge to the Romans, who also used the qanat method to
                                construct water-supply tunnels for agriculture. Roman qanat tunnels were constructed
                                with vertical shafts dug at intervals of between 30 and 60 meters. The shafts were
                                equipped with handholds and footholds to help those climbing in and out of them and were
                                covered with a wooden or stone lid. To ensure that the shafts were vertical, Romans hung
                                a plumb line from a rod placed across the top of each shaft and made sure that the
                                weight at the end of it hung in the center of the shaft. Plumb lines were also used to
                                measure the depth of the shaft and to determine the slope of the tunnel. The
                                5.6-kilometer-long Claudius tunnel, built in 41 CE to drain the Fucine Lake in central
                                Italy, had shafts that were up to 122 meters deep, took 11 years to build and involved
                                approximately 30,000 workers.</p>

                            <p>By the 6th century BCE, a second method of tunnel construction appeared called the
                                counter-excavation method, in which the tunnel was constructed from both ends. It was
                                used to cut through high mountains when the qanat method was not a practical
                                alternative. This method required greater planning and advanced knowledge of surveying,
                                mathematics and geometry as both ends of a tunnel had to meet correctly at the center of
                                the mountain. Adjustments to the direction of the tunnel also had to be made whenever
                                builders encountered geological problems or when it deviated from its set path. They
                                constantly checked the tunnel's advancing direction, for example, by looking back at the
                                light that penetrated through the tunnel mouth, and made corrections whenever necessary.
                                Large deviations could happen, and they could result in one end of the tunnel not being
                                usable. An inscription written on the side of a 428-meter tunnel, built by the Romans as
                                part of the Saldae aqueduct system in modern-day Algeria, describes how the two teams of
                                builders missed each other in the mountain and how the later construction of a lateral
                                link between both corridors corrected the initial error.</p>

                            <p>The Romans dug tunnels for their roads using the counter-excavation method, whenever they
                                encountered obstacles such as hills or mountains that were too high for roads to pass
                                over. An example is the 37-meter-long, 6-meter-high Furlo Pass Tunnel built in Italy in
                                69–79 CE. Remarkably, a modern road still uses this tunnel today. Tunnels were also
                                built for mineral extraction. Miners would locate a mineral vein and then pursue it with
                                shafts and tunnels underground. Traces of such tunnels used to mine gold can still be
                                found at the Dolaucothi mines in Wales. When the sole purpose of a tunnel was mineral
                                extraction, construction required less planning, as the tunnel route was determined by
                                the mineral vein.</p>

                            <p>Roman tunnel projects were carefully planned and carried out. The length of time it took
                                to construct a tunnel depended on the method being used and the type of rock being
                                excavated. The qanat construction method was usually faster than the counter-excavation
                                method as it was more straightforward. This was because the mountain could be excavated
                                not only from the tunnel mouths but also from shafts. The type of rock could also
                                influence construction times. When the rock was hard, the Romans employed a technique
                                called fire quenching, which consisted of heating the rock with fire and then suddenly
                                cooling it with cold water so that it would crack. Progress through hard rock could be
                                very slow, and it was not uncommon for tunnels to take years, if not decades, to be
                                built. Construction marks left on a Roman tunnel in Bologna show that the rate of
                                advance through solid rock was 30 centimeters per day. In contrast, the rate of advance
                                of the Claudius tunnel can be calculated at 1.4 meters per day. Most tunnels had
                                inscriptions showing the names of patrons who ordered construction and sometimes the
                                name of the architect. For example, the 1.4-kilometer Çevlik tunnel in Turkey, built to
                                divert the floodwater threatening the harbor of the ancient city of Seleuceia Pieria,
                                had inscriptions on the entrance, still visible today, that also indicate that the
                                tunnel was started in 69 CE and was completed in 81 CE.</p>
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
                        <div class="passage-title">Changes in reading habits</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            What are the implications of the way we read today?</p>
                        <br>
                        <div class="passage-text">
                            <p>Look around on your next plane trip. The iPad is the new pacifier for babies and
                                toddlers. Younger school-aged children read stories on smartphones; older kids don't
                                read at all, but hunch over video games. Parents and other passengers read on tablets or
                                skim a flotilla of email and news feeds. Unbeknown to most of us, an invisible,
                                game-changing transformation links everyone in this picture: the neuronal circuit that
                                underlies the brain's ability to read is subtly, rapidly changing and this has
                                implications for everyone from the pre-reading toddler to the expert adult.</p>

                            <p>As work in neurosciences indicates, the acquisition of literacy necessitated a new
                                circuit in our species' brain more than 6,000 years ago. That circuit evolved from a
                                very simple mechanism for decoding basic information, like the number of goats in one's
                                herd, to the present, highly elaborated reading brain. My research depicts how the
                                present reading brain enables the development of some of our most important intellectual
                                and affective processes: internalized knowledge, analogical reasoning, and inference;
                                perspective-taking and empathy; critical analysis and the generation of insight.
                                Research surfacing in many parts of the world now cautions that each of these essential
                                'deep reading' processes may be under threat as we move into digital-based modes of
                                reading.</p>

                            <p>This is not a simple, binary issue of print versus digital reading and technological
                                innovation. As MIT scholar Sherry Turkle has written, we do not err as a society when we
                                innovate but when we ignore what we disrupt or diminish while innovating. In this hinge
                                moment between print and digital cultures, society needs to confront what is diminishing
                                in the expert reading circuit, what our children and older students are not developing,
                                and what we can do about it.</p>

                            <p>We know from research that the reading circuit is not given to human beings through a
                                genetic blueprint like vision or language; it needs an environment to develop. Further,
                                it will adapt to that environment's requirements - from different writing systems to the
                                characteristics of whatever medium is used. If the dominant medium advantages processes
                                that are fast, multi-task oriented and well-suited for large volumes of information,
                                like the current digital medium, so will the reading circuit. As UCLA psychologist
                                Patricia Greenfield writes, the result is that less attention and time will be allocated
                                to slower, time-demanding deep reading processes.</p>

                            <p>Increasing reports from educators and from researchers in psychology and the humanities
                                bear this out. English literature scholar and teacher Mark Edmundson describes how many
                                college students actively avoid the classic literature of the 19th and 20th centuries in
                                favour of something simpler as they no longer have the patience to read longer, denser,
                                more difficult texts. We should be less concerned with students' 'cognitive impatience',
                                however, than by what may underlie it: the potential inability of large numbers of
                                students to read with a level of critical analysis sufficient to comprehend the
                                complexity of thought and argument found in more demanding texts.</p>

                            <p>Multiple studies show that digital screen use may be causing a variety of troubling
                                downstream effects on reading comprehension in older high school and college students.
                                In Stavanger, Norway, psychologist Anne Mangen and her colleagues studied how high
                                school students comprehend the same material in different mediums. Mangen's group asked
                                subjects questions about a short story whose plot had universal student appeal; half of
                                the students read the story on a tablet, the other half in paperback. Results indicated
                                that students who read on print were superior in their comprehension to screen-reading
                                peers, particularly in their ability to sequence detail and reconstruct the plot in
                                chronological order.</p>

                            <p>Ziming Liu from San Jose State University has conducted a series of studies which
                                indicate that the 'new norm' in reading is skimming, involving word-spotting and
                                browsing through the text. Many readers now use a pattern when reading in which they
                                sample the first line and then word-spot through the rest of the text. When the reading
                                brain skims like this, it reduces time allocated to deep reading processes. In other
                                words, we don't have time to grasp complexity, to understand another's feelings, to
                                perceive beauty, and to create thoughts of the reader's own.</p>

                            <p>The possibility that critical analysis, empathy and other deep reading processes could
                                become the unintended 'collateral damage' of our digital culture is not a
                                straightforward binary issue about print versus digital reading. It is about how we all
                                have begun to read on various mediums and how that changes not only what we read, but
                                also the purposes for which we read. Nor is it only about the young. The subtle atrophy
                                of critical analysis and empathy affects us all equally. It affects our ability to
                                navigate a constant bombardment of information. It incentivizes a retreat to the most
                                familiar stores of unchecked information, which require and receive no analysis, leaving
                                us susceptible to false information and irrational ideas.</p>

                            <p>There's an old rule in neuroscience that does not alter with age: use it or lose it. It
                                is a very hopeful principle when applied to critical thought in the reading brain
                                because it implies choice. The story of the changing reading brain is hardly finished.
                                We possess both the science and the technology to identify and redress the changes in
                                how we read before they become entrenched. If we work to understand exactly what we will
                                lose, alongside the extraordinary new capacities that the digital world has brought us,
                                there is as much reason for excitement as caution.</p>
                            <br>
                            <hr>
                            <br>
                            {{-- <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * Viking Age: a period of European history from around 700 CE to around 1050 CE when
                                Scandinavian Vikings migrated throughout Europe by means of trade and warfare <br>
                                * The Stone Age: a period in early history that began about 3.4 million years ago <br>
                            </p> --}}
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


                                <div class="passage-title">Attitudes towards Artificial Intelligence</div>
                                {{-- <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    A photoreceptor molecule in plant cells has been found to have a second job as a
                                    thermometer after dark - allowing plants to read seasonal temperature changes.
                                    Scientists say the discovery could help breed crops that are more resilient to the
                                    temperatures expected to result from climate change</p> --}}

                                <div class="passage-text">
                                    <h3>A</h3>
                                    <p>Artificial intelligence (AI) can already predict the future. Police forces are
                                        using it to map when and where crime is likely to occur. Doctors can use it to
                                        predict when a patient is most likely to have a heart attack or stroke.
                                        Researchers are even trying to give AI imagination so it can plan for unexpected
                                        consequences.</p>

                                    <p>Many decisions in our lives require a good forecast, and AI is almost always
                                        better at forecasting than we are. Yet for all these technological advances, we
                                        still seem to deeply lack confidence in AI predictions. Recent cases show that
                                        people don't like relying on AI and prefer to trust human experts, even if these
                                        experts are wrong.</p>

                                    <p>If we want AI to really benefit people, we need to find a way to get people to
                                        trust it. To do that, we need to understand why people are so reluctant to trust
                                        AI in the first place.</p>

                                    <h3>B</h3>
                                    <p>Take the case of Watson for Oncology, one of technology giant IBM's supercomputer
                                        programs. Their attempt to promote this program to cancer doctors was a PR
                                        disaster. The AI promised to deliver top-quality recommendations on the
                                        treatment of 12 cancers that accounted for 80% of the world's cases. But when
                                        doctors first interacted with Watson, they found themselves in a rather
                                        difficult situation. On the one hand, if Watson provided guidance about a
                                        treatment that coincided with their own opinions, physicians did not see much
                                        point in Watson's recommendations. The supercomputer was simply telling them
                                        what they already knew, and these recommendations did not change the actual
                                        treatment.</p>

                                    <p>On the other hand, if Watson generated a recommendation that contradicted the
                                        experts' opinion, doctors would typically conclude that Watson wasn't competent.
                                        And the machine wouldn't be able to explain why its treatment was plausible
                                        because its machine-learning algorithms were simply too complex to be fully
                                        understood by humans. Consequently, this has caused even more suspicion and
                                        disbelief, leading many doctors to ignore the seemingly outlandish AI
                                        recommendations and stick to their own expertise.</p>

                                    <h3>C</h3>
                                    <p>This is just one example of people's lack of confidence in AI and their
                                        reluctance to accept what AI has to offer. Trust in other people is often based
                                        on our understanding of how others think and having experience of their
                                        reliability. This helps create a psychological feeling of safety. AI, on the
                                        other hand, is still fairly new and unfamiliar to most people. Even if it can be
                                        technically explained (and that's not always the case), AI's decision-making
                                        process is usually too difficult for most people to comprehend. And interacting
                                        with something we don't understand can cause anxiety and give us a sense that
                                        we're losing control.</p>

                                    <p>Many people are also simply not familiar with many instances of AI actually
                                        working, because it often happens in the background. Instead, they are acutely
                                        aware of instances where AI goes wrong. Embarrassing AI failures receive a
                                        disproportionate amount of media attention, emphasising the message that we
                                        cannot rely on technology. Machine learning is not foolproof, in part because
                                        the humans who design it aren't.</p>

                                    <h3>D</h3>
                                    <p>Feelings about AI run deep. In a recent experiment, people from a range of
                                        backgrounds were given various sci-fi films about AI to watch and then asked
                                        questions about automation in everyday life. It was found that, regardless of
                                        whether the film they watched depicted AI in a positive or negative light,
                                        simply watching a cinematic vision of our technological future polarised the
                                        participants' attitudes. Optimists became more extreme in their enthusiasm for
                                        AI and sceptics became even more guarded.</p>

                                    <p>This suggests people use relevant evidence about AI in a biased manner to support
                                        their existing attitudes, a deep-rooted human tendency known as "confirmation
                                        bias". As AI is represented more and more in media and entertainment, it could
                                        lead to a society split between those who benefit from AI and those who reject
                                        it. More pertinently, refusing to accept the advantages offered by AI could
                                        place a large group of people at a serious disadvantage.</p>

                                    <h3>E</h3>
                                    <p>Fortunately, we already have some ideas about how to improve trust in AI. Simply
                                        having previous experience with AI can significantly improve people's opinions
                                        about the technology, as was found in the study mentioned above. Evidence also
                                        suggests the more you use other technologies such as the internet, the more you
                                        trust them.</p>

                                    <p>Another solution may be to reveal more about the algorithms which AI uses and the
                                        purposes they serve. Several high-profile social media companies and online
                                        marketplaces already release transparency reports about government requests and
                                        surveillance disclosures. A similar practice for AI could help people have a
                                        better understanding of the way algorithmic decisions are made.</p>

                                    <h3>F</h3>
                                    <p>Research suggests that allowing people some control over AI decision-making could
                                        also improve trust and enable AI to learn from human experience. For example,
                                        one study showed that when people were allowed the freedom to slightly modify an
                                        algorithm, they felt more satisfied with its decisions, more likely to believe
                                        it was superior and more likely to use it in the future.</p>

                                    <p>We don't need to understand the intricate inner workings of AI systems, but if
                                        people are given a degree of responsibility for how they are implemented, they
                                        will be more willing to accept AI into their lives.</p>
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
                                <h2 class="questions-title">Questions 1–6</h2>
                                <p class="instructions">Label the diagrams below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>1-6</strong> on your
                                    answer
                                    sheet.</p>
                                <br>
                                <div
                                    style="text-align: center; justify-content: center; font-size: 18px; font-weight: bold;">

                                    <br>
                                    <img src="{{ asset('/public/image/sixteen_reading.jpg') }}"
                                        alt="Warships and merchant ships"
                                        style="margin-top:10px; max-width:100%; height:auto;">
                                </div>



                                <div
                                    style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6; border:1px solid #ccc; padding:15px; border-radius:5px;">

                                    <ul style="list-style:none; padding-left:0;">
                                        <p><strong> The Persian Qanat Method</strong></p>
                                        <li style="margin-bottom:12px; padding-left:20px;">

                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">1</span>
                                            <input type="text" id="q1" name="q1" class="answer-box">
                                            to direct the tunnelling.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            water runs into a
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">2</span>
                                            <input type="text" id="q2" name="q2" class="answer-box">
                                            used by local people
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            vertical shafts to remove earth and for

                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">3</span>
                                            <input type="text" id="q3" name="q3" class="answer-box">

                                        </li>
                                        <p><strong> Cross-section of a Roman Qanat Shaft</strong></p>
                                        <li style="margin-bottom:12px; padding-left:20px;">

                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">4</span>
                                            <input type="text" id="q4" name="q4" class="answer-box">
                                            made of wood or stone
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">

                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">5</span>
                                            <input type="text" id="q5" name="q5" class="answer-box">
                                            attached to the plumb line
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Handholds and footholds were used for
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
            border:1px solid #333; color:#333;
            align-items:center; justify-content:center;
            font-size:12px; font-weight:bold; margin:0 6px;">6</span>
                                            <input type="text" id="q6" name="q6" class="answer-box">

                                        </li>

                                    </ul>

                                </div>


                            </div>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 7-10</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 7-10 on your answer sheet, choose</p>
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

                                <div style="margin-top:20px line-height:2; font-family:Arial, Helvetica, sans-serif">

                                    <!-- Question 7 -->
                                    <div class="mc-question" style="line-height: 1.5;">
                                        <p><strong>7.</strong> The counter-excavation method completely replaced the
                                            qanat method in the 6th century BCE.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q7" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q7" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q7" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q7" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 8 -->
                                    <div class="mc-question" style="line-height: 1.5;">
                                        <p><strong>8.</strong> Only experienced builders were employed to construct a
                                            tunnel using the counter-excavation method.</p>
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
                                    <div class="mc-question" style="line-height: 1.5;">
                                        <p><strong>9.</strong> The information about a problem that occurred during the
                                            construction of the Saldae aqueduct system was found in an ancient book.</p>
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
                                    <div class="mc-question" style="line-height: 1.5;">
                                        <p><strong>10.</strong> The mistake made by the builders of the Saldae aqueduct
                                            system was that the two parts of the tunnel failed to meet.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q10" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q10" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q10" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                                  <input type="radio" name="q10" value="" style="display: none;"
                                            checked>
                                        </div>
                                    </div>

                                </div>
                            </div>


                            <div class="questions-section">

                                <h2 class="questions-title">Questions 11-13</h2>
                                <p style="font-size: 16px; margin-bottom: 10px;">Answer the questions below..</p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> NO MORE THAN TWO WORDS
                                    </strong>
                                    from the passage for each answer</p>
                                <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                    <strong>11-13</strong> on your answer sheet.
                                </p>
                                <br>

                                <div style="margin-top:0px; line-height:2;font-family:Arial;">


                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label style="font-size: 15px;">
                                            <strong>11.</strong> What type of mineral were the Dolaucothi mines in Wales
                                            built to extract?
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">11</span>
                                            <input type="text" id="q11" name="q11" class="answer-box">
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label style="font-size: 15px;">
                                            <strong>12.</strong> In addition to the patron, whose name might be carved
                                            onto a tunnel?
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">12</span>
                                            <input type="text" id="q12" name="q12" class="answer-box">
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label style="font-size: 15px;">
                                            <strong>13.</strong> What part of Seleuceia Pieria was the Çevlik tunnel
                                            built to protect?
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">13</span>
                                            <input type="text" id="q13" name="q13" class="answer-box">
                                        </label>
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
                            <h2 class="questions-title">Questions 14-17</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top: 30px; line-height: 1.5; font-family: Arial;">


                                <!-- Q14 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        14. What is the writer's main point in the first paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q14" value="A"> A. Our use of
                                            technology is having a hidden effect on us.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q14" value="B"> B. Technology can be
                                            used to help youngsters to read.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q14" value="C"> C. Travellers should
                                            be encouraged to use technology on planes.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q14" value="D"> D. Playing games is
                                            a more popular use of technology than reading.
                                        </label>
                                          <input type="radio" name="q14" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q15 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        15. What main point does Sherry Turkle make about innovation?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q15" value="A"> A. Technological
                                            innovation has led to a reduction in print reading.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q15" value="B"> B. We should pay
                                            attention to what might be lost when innovation occurs.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q15" value="C"> C. We should
                                            encourage more young people to become involved in innovation.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q15" value="D"> D. There is a
                                            difference between developing products and developing ideas.
                                        </label>
                                          <input type="radio" name="q15" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q16 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        16. What point is the writer making in the fourth paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q16" value="A"> A. Humans have an
                                            inborn ability to read and write.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q16" value="B"> B. Reading can be
                                            done using many different mediums.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q16" value="C"> C. Writing systems
                                            make unexpected demands on the brain.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q16" value="D"> D. Some brain
                                            circuits adjust to whatever is required of them.
                                        </label>
                                          <input type="radio" name="q16" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q17 -->
                                <div style="margin-bottom: 18px;">
                                    <p style="font-weight: 500; margin-bottom: 10px;">
                                        17. According to Mark Edmundson, the attitude of college students
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q17" value="A"> A. has changed the
                                            way he teaches.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q17" value="B"> B. has influenced
                                            what they select to read.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q17" value="C"> C. does not worry
                                            him as much as it does others.
                                        </label>
                                        <label style="display:block; margin-bottom:6px;">
                                            <input type="radio" name="q17" value="D"> D. does not match
                                            the views of the general public.
                                        </label>
                                          <input type="radio" name="q17" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>


                            </div>


                        </div>

                        <div class="questions-section">

                            <h2 class="questions-title">Questions 18-22</h2>
                            <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                                <strong>A-H</strong>, in boxes 18-22 on your answer sheet.

                            </p>


                            <div style="margin-top:20px; font-family:Arial; text-align:center; ">

                                <div
                                    style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px; font-family:Arial; line-height:1.8;">

                                    <ul style="list-style:none; padding:0; margin:0;">
                                        <li><span style="display:inline-block; width:20px;">A.</span> fast</li>
                                        <li><span style="display:inline-block; width:20px;">B.</span> isolated</li>
                                        <li><span style="display:inline-block; width:20px;">C.</span> emotional</li>
                                        <li><span style="display:inline-block; width:20px;">D.</span> worrying</li>
                                        <li><span style="display:inline-block; width:20px;">E.</span> many</li>
                                        <li><span style="display:inline-block; width:20px;">F.</span> hard</li>
                                        <li><span style="display:inline-block; width:20px;">G.</span> combined</li>
                                        <li><span style="display:inline-block; width:20px;">H.</span> thorough</li>
                                    </ul>

                                </div>

                            </div>

                            <br>
                            <div
                                style="border-radius:8px; padding:30px; line-height:2; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc;">

                                <h3
                                    style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                    Studies on digital screen use
                                </h3>

                                There have been many studies on digital screen use, showing some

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
                                </select>

                                trends. Psychologist Anne Mangen gave high-school students a short story to read, half
                                using digital and half using print mediums. Her team then used a question-and-answer
                                technique to find out how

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
                                </select>

                                each group's understanding of the plot was. The findings showed a clear pattern in the
                                responses, with those who read screens finding the order of information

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

                                to recall.

                                <br><br>

                                Studies by Ziming Liu show that students are tending to read

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">21</span>

                                <select name="q21"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">21</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>

                                words and phrases in a text to save time. This approach, she says, gives the reader a
                                superficial understanding of the

                                <span
                                    style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
    text-align:center; line-height:20px; font-size:12px; margin:0 3px;">22</span>

                                <select name="q22"
                                    style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                    <option value="">22</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                    <option value="G">G</option>
                                    <option value="H">H</option>
                                </select>

                                content of material, leaving no time for thought.

                            </div>
                        </div>



                        <div class="questions-section">
                            <h2 class="questions-title">Questions 23–26</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 2?</p>
                            <p class="instructions">In boxes 23-26 on your answer sheet, choose</p>
                            <p class="statement"><span class="highlight">YES</span> if the statement agrees with the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NO</span> if the statement contradicts the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span> if it is impossible to say
                                what the writer thinks about this</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif; line-height:1.5;">

                                <!-- Question 23 -->
                                <div class="mc-question">
                                    <p><strong>23.</strong> The medium we use to read can affect our choice of reading
                                        content.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q23" value="TRUE"> YES</label>
                                        <label><input type="radio" name="q23" value="FALSE"> NO</label>
                                        <label><input type="radio" name="q23" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                              <input type="radio" name="q23" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 24 -->
                                <div class="mc-question">
                                    <p><strong>24.</strong> Some age groups are more likely to lose their complex
                                        reading skills than others.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q24" value="TRUE"> YES</label>
                                        <label><input type="radio" name="q24" value="FALSE"> NO</label>
                                        <label><input type="radio" name="q24" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                              <input type="radio" name="q24" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 25 -->
                                <div class="mc-question">
                                    <p><strong>25.</strong> False information has become more widespread in today's
                                        digital era.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q25" value="TRUE"> YES</label>
                                        <label><input type="radio" name="q25" value="FALSE"> NO</label>
                                        <label><input type="radio" name="q25" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                              <input type="radio" name="q25" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Question 26 -->
                                <div class="mc-question">
                                    <p><strong>26.</strong> We still have opportunities to rectify the problems that
                                        technology is presenting.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q26" value="TRUE"> YES</label>
                                        <label><input type="radio" name="q26" value="FALSE"> NO</label>
                                        <label><input type="radio" name="q26" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                              <input type="radio" name="q26" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>



                    </div><!-- end Part 2 Questions -->


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 27-32</h2>
                        <p class="instructions">Reading Passage 3 has six sections, A-F.</p>
                        <p class="instructions">Choose the correct heading for each section from the list of headings
                            below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct number,
                            <strong>i-viii</strong>, in boxes 27-32 on your answer sheet.

                        </p>


                        <div style="margin-top:20px; font-family:Arial; text-align:center; ">
                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                List of Headings
                            </h3>
                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px; font-family:Arial; line-height:1.8;">

                                <ul style="list-style:none; padding:0; margin:0;">
                                    <li><span style="display:inline-block; width:20px;">i.</span> An increasing
                                        divergence of attitudes towards AI</li>
                                    <li><span style="display:inline-block; width:20px;">ii.</span> Reasons why we have
                                        more faith in human judgement than in AI</li>
                                    <li><span style="display:inline-block; width:20px;">iii.</span> The superiority of
                                        AI projections over those made by humans</li>
                                    <li><span style="display:inline-block; width:20px;">iv.</span> The process by which
                                        AI can help us make good decisions</li>
                                    <li><span style="display:inline-block; width:20px;">v.</span> The advantages of
                                        involving users in AI processes</li>
                                    <li><span style="display:inline-block; width:20px;">vi.</span> Widespread distrust
                                        of an AI innovation</li>
                                    <li><span style="display:inline-block; width:20px;">vii.</span> Encouraging
                                        openness about how AI functions</li>
                                    <li><span style="display:inline-block; width:20px;">viii.</span> A surprisingly
                                        successful AI application</li>
                                </ul>

                            </div>

                        </div>

                        <br>
                        <div
                            style="border-radius:8px; padding:30px; line-height:2; font-family:Arial; font-size:15.5px; color:black; border:1px solid #ccc;">
                            <!-- 27 -->
                            <div>
                                <span style="display:inline-block; width:25px;">27.</span> Section A
                                <select name="q27"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">27</option>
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

                            <!-- 28 -->
                            <div>
                                <span style="display:inline-block; width:25px;">28.</span> Section B
                                <select name="q28"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">28</option>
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

                            <!-- 29 -->
                            <div>
                                <span style="display:inline-block; width:25px;">29.</span> Section C
                                <select name="q29"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">29</option>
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

                            <!-- 30 -->
                            <div>
                                <span style="display:inline-block; width:25px;">30.</span> Section D
                                <select name="q30"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">30</option>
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

                            <!-- 31 -->
                            <div>
                                <span style="display:inline-block; width:25px;">31.</span> Section E
                                <select name="q31"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">31</option>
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

                            <!-- 32 -->
                            <div>
                                <span style="display:inline-block; width:25px;">32.</span> Section F
                                <select name="q32"
                                    style="margin-left:10px; padding:4px; border:1px solid #bbb; border-radius:4px;">
                                    <option value="">32</option>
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
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 33-35</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top: 30px; line-height: 1.5; font-family: Arial;">

                            <!-- Q33 -->
                            <div style="margin-bottom: 18px;">
                                <p style="font-weight: 500; margin-bottom: 10px;">
                                    33. What is the writer doing in Section A?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q33" value="A"> A. providing a solution
                                        to a concern
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q33" value="B"> B. justifying an opinion
                                        about an issue
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q33" value="C"> C. highlighting the
                                        existence of a problem
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q33" value="D"> D. explaining the
                                        reasons for a phenomenon
                                    </label>
                                      <input type="radio" name="q33" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q34 -->
                            <div style="margin-bottom: 18px;">
                                <p style="font-weight: 500; margin-bottom: 10px;">
                                    34. According to Section C, why might some people be reluctant to accept AI?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q34" value="A"> A. They are afraid it
                                        will replace humans in decision-making jobs.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q34" value="B"> B. Its complexity makes
                                        them feel that they are at a disadvantage.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q34" value="C"> C. They would rather
                                        wait for the technology to be tested over a period of time.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q34" value="D"> D. Misunderstandings
                                        about how it works make it seem more challenging than it is.
                                    </label>
                                      <input type="radio" name="q34" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q35 -->
                            <div style="margin-bottom: 18px;">
                                <p style="font-weight: 500; margin-bottom: 10px;">
                                    35. What does the writer say about the media in Section C of the text?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q35" value="A"> A. It leads the public
                                        to be mistrustful of AI.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q35" value="B"> B. It devotes an
                                        excessive amount of attention to AI.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q35" value="C"> C. Its reports of
                                        incidents involving AI are often inaccurate.
                                    </label>
                                    <label style="display:block; margin-bottom:6px;">
                                        <input type="radio" name="q35" value="D"> D. It gives the
                                        impression that AI failures are due to designer error.
                                    </label>
                                      <input type="radio" name="q35" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                        </div>


                    </div>





                    <div class="questions-section">
                        <h2 class="questions-title">Questions 36–40</h2>
                        <p class="instructions">Do the following statements agree with the information given in
                            Reading Passage 2?</p>
                        <p class="instructions">In boxes 36-40 on your answer sheet, choose</p>
                        <p class="statement"><span class="highlight">YES</span> if the statement agrees with the
                            claims of the writer</p>
                        <p class="statement"><span class="highlight">NO</span> if the statement contradicts the
                            claims of the writer</p>
                        <p class="statement"><span class="highlight">NOT GIVEN</span> if it is impossible to say
                            what the writer thinks about this</p>
                        <br>

                        <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif; line-height:1.5;">

                            <!-- Question 36 -->
                            <div class="mc-question">
                                <p><strong>36.</strong> Subjective depictions of AI in sci-fi films make people change
                                    their opinions about automation.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q36" value="YES"> YES</label>
                                    <label><input type="radio" name="q36" value="NO"> NO</label>
                                    <label><input type="radio" name="q36" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                  <input type="radio" name="q36" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 37 -->
                            <div class="mc-question">
                                <p><strong>37.</strong> Portrayals of AI in media and entertainment are likely to become
                                    more positive.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q37" value="YES"> YES</label>
                                    <label><input type="radio" name="q37" value="NO"> NO</label>
                                    <label><input type="radio" name="q37" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                    <input type="radio" name="q37" value="" style="display: none;"
                                                checked>
                            </div>

                            <!-- Question 38 -->
                            <div class="mc-question">
                                <p><strong>38.</strong> Rejection of the possibilities of AI may have a negative effect
                                    on many people's lives.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q38" value="YES"> YES</label>
                                    <label><input type="radio" name="q38" value="NO"> NO</label>
                                    <label><input type="radio" name="q38" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                  <input type="radio" name="q38" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 39 -->
                            <div class="mc-question">
                                <p><strong>39.</strong> Familiarity with AI has very little impact on people's attitudes
                                    to the technology.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q39" value="YES"> YES</label>
                                    <label><input type="radio" name="q39" value="NO"> NO</label>
                                    <label><input type="radio" name="q39" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                  <input type="radio" name="q39" value="" style="display: none;"
                                            checked>
                            </div>

                            <!-- Question 40 -->
                            <div class="mc-question">
                                <p><strong>40.</strong> AI applications which users are able to modify are more likely
                                    to gain consumer approval.</p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q40" value="YES"> YES</label>
                                    <label><input type="radio" name="q40" value="NO"> NO</label>
                                    <label><input type="radio" name="q40" value="NOT GIVEN"> NOT GIVEN</label>
                                </div>
                                  <input type="radio" name="q40" value="" style="display: none;"
                                            checked>
                            </div>

                        </div>
                    </div>


                </div><!-- end Part 3 Questions -->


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
