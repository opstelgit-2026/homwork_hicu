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


                        <div class="passage-title">Roman shipbuilding and navigation</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>Shipbuilding today is based on science and ships are built using computers and
                                sophisticated tools. Shipbuilding in ancient Rome, however, was more of an art relying
                                on estimation, inherited techniques and personal experience. The Romans were not
                                traditionally sailors but mostly land-based people, who learned to build ships from the
                                people that they conquered, namely the Greeks and the Egyptians.</p>

                            <p>There are a few surviving written documents that give descriptions and representations of
                                ancient Roman ships, including the sails and rigging. Excavated vessels also provide
                                some clues about ancient shipbuilding techniques. Studies of these have taught us that
                                ancient Roman shipbuilders built the outer hull first, then proceeded with the frame and
                                the rest of the ship. Planks used to build the outer hull were initially sewn together.
                                Starting from the 6th century BCE, they were fixed using a method called mortise and
                                tenon, whereby one plank locked into another without the need for stitching. Then in the
                                first centuries of the current era, Mediterranean shipbuilders shifted to another
                                shipbuilding method, still in use today, which consisted of building the frame first and
                                then proceeding with the hull and the other components of the ship. This method was more
                                systematic and dramatically shortened ship construction times. The ancient Romans built
                                large merchant ships and warships whose size and technology were unequalled until the
                                16th century CE.</p>

                            <p>Warships were built to be lightweight and very speedy. They had to be able to sail near
                                the coast, which is why they had no ballast or excess load and were built with a long,
                                narrow hull. They did not sink when damaged and often would lie crippled on the sea's
                                surface following naval battles. They had a bronze battering ram, which was used to
                                pierce the timber hulls or break the oars of enemy vessels. Warships used both wind
                                (sails) and human power (oarsmen) and were therefore very fast. Eventually, Rome's navy
                                became the largest and most powerful in the Mediterranean, and the Romans had control
                                over what they therefore called Mare Nostrum meaning 'our sea'.</p>

                            <p>There were many kinds of warship. The 'trireme' was the dominant warship from the 7th to
                                4th century BCE. It had rowers in the top, middle and lower levels, and approximately 50
                                rowers in each bank. The rowers at the bottom had the most uncomfortable position as
                                they were under the other rowers and were exposed to the water entering through the
                                oar-holes. It is worth noting that contrary to popular perception, rowers were not
                                slaves but mostly Roman citizens enrolled in the military. The trireme was superseded by
                                larger ships with even more rowers.</p>

                            <p>Merchant ships were built to transport lots of cargo over long distances and at a
                                reasonable cost. They had a wider hull, double planking and a solid interior for added
                                stability. Unlike warships, their V-shaped hull was deep underwater, meaning that they
                                could not sail too close to the coast. They usually had two huge side rudders located
                                off the stern and controlled by a small tiller bar connected to a system of cables. They
                                had from one to three masts with large square sails and a small triangular sail at the
                                bow. Just like warships, merchant ships used oarsmen, but coordinating the hundreds of
                                rowers in both types of ship was not an easy task. In order to assist them, music would
                                be played on an instrument, and oars would then keep time with this.</p>

                            <p>The cargo on merchant ships included raw materials (e.g. iron bars, copper, marble and
                                granite), and agricultural products (e.g. grain from Egypt's Nile valley). During the
                                Empire, Rome was a huge city by ancient standards of about one million inhabitants.
                                Goods from all over the world would come to the city through the port of Pozzuoli
                                situated west of the bay of Naples in Italy and through the gigantic port of Ostia
                                situated at the mouth of the Tiber River. Large merchant ships would approach the
                                destination port and, just like today, be intercepted by a number of towboats that would
                                drag them to the quay.</p>

                            <p>The time of travel along the many sailing routes could vary widely. Navigation in ancient
                                Rome did not rely on sophisticated instruments such as compasses but on experience,
                                local knowledge and observation of natural phenomena. In conditions of good visibility,
                                seamen in the Mediterranean often had the mainland or islands in sight, which greatly
                                facilitated navigation. They sailed by noting their position relative to a succession of
                                recognisable landmarks. When weather conditions were not good or where land was no
                                longer visible, Roman mariners estimated directions from the pole star or, with less
                                accuracy, from the Sun at noon. They also estimated directions relative to the wind and
                                swell. Overall, shipping in ancient Roman times resembled shipping today with large
                                vessels regularly crossing the seas and bringing supplies from their Empire.</p>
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
                        <div class="passage-title">Climate change reveals ancient artefacts in Norway's glaciers</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>Well above the treeline in Norway's highest mountains, ancient fields of ice are
                                shrinking as Earth's climate warms. As the ice has vanished, it has been giving up the
                                treasures it has preserved in cold storage for the last 6,000 years - items such as
                                ancient arrows and skis from Viking Age traders. And those artefacts have provided
                                archaeologists with some surprising insights into how ancient Norwegians made their
                                livings.</p>

                            <h3>B</h3>
                            <p>Organic materials like textiles and hides are relatively rare finds at archaeological
                                sites. This is because unless they're protected from the microorganisms that cause
                                decay, they tend not to last long. Extreme cold is one reliable way to keep artefacts
                                relatively fresh for a few thousand years, but once thawed out, these materials
                                experience degradation relatively swiftly.</p>

                            <p>With climate change shrinking ice cover around the world, glacial archaeologists need to
                                race the clock to find newly revealed artefacts, preserve them, and study them. If
                                something fragile dries and is windblown it might very soon be lost to science, or an
                                arrow might be exposed and then covered again by the next snow and remain
                                well-preserved. The unpredictability means that glacial archaeologists have to be
                                systematic in their approach to fieldwork.</p>

                            <h3>C</h3>
                            <p>Over a nine-year period, a team of archaeologists, which included Lars Pile of Oppland
                                County Council, Norway, and James Barrett of the McDonald Institute for Archaeological
                                Research, surveyed patches of ice in Oppland, an area of south-central Norway that is
                                home to some of the country's highest mountains. Reindeer once congregated on these icy
                                patches in the later summer months to escape biting insects, and from the late Stone Age
                                hunters followed. In addition, trade routes threaded through the mountain passes of
                                Oppland, linking settlements in Norway to the rest of Europe.</p>

                            <p>The slow but steady movement of glaciers tends to destroy anything at their bases, so the
                                team focused on stationary patches of ice, mostly above 1,400 metres. That ice is found
                                amid fields of frost-weathered boulders, fallen rocks, and exposed bedrock that for nine
                                months of the year is buried beneath snow.</p>

                            <p>"Fieldwork is hard work - hiking with all our equipment, often camping on permafrost -
                                but very rewarding. You're rescuing the archaeology, bringing the melting ice to wider
                                attention, discovering a unique environmental history and really connecting with the
                                natural environment," says Barrett.</p>

                            <h3>D</h3>
                            <p>At the edges of the contracting ice patches, archaeologists found more than 2,000
                                artefacts, which formed a material record that ran from 4,000 BCE to the beginnings of
                                the Renaissance in the 14th century. Many of the artefacts are associated with hunting.
                                Hunters would have easily misplaced arrows and they often discarded broken bows rather
                                than take them all the way home. Other items could have been used by hunters traversing
                                the high mountain passes of Oppland: all-purpose items like tools, skis, and horse tack.
                            </p>

                            <h3>E</h3>
                            <p>Barrett's team radiocarbon-dated 153 of the artefacts and compared those dates to the
                                timing of major environmental changes in the region - such as periods of cooling or
                                warming - and major social and economic shifts - such as the growth of farming
                                settlements and the spread of international trade networks leading up to the Viking Age.
                                They found that some periods had produced lots of artefacts, which indicates that people
                                had been pretty active in the mountains during those times. But there were few or no
                                signs of activity during other periods.</p>

                            <h3>F</h3>
                            <p>What was surprising, according to Barrett, was the timing of these periods. Oppland's
                                mountains present daunting terrain and in periods of extreme cold, glaciers could block
                                the higher mountain passes and make travel in the upper reaches of the mountains
                                extremely difficult. Archaeologists assumed people would stick to lower elevations
                                during a time like the Late Antique Little Ice Age, a short period of deeper-than-usual
                                cold from about 536-600 CE. But it turned out that hunters kept regularly venturing into
                                the mountains even when the climate turned cold, based on the amount of stuff they had
                                apparently dropped there.</p>

                            <p>"Remarkably, though, the finds from the ice may have continued through this period,
                                perhaps suggesting that the importance of mountain hunting increased to supplement
                                failing agricultural harvests in times of low temperatures," says Barrett. A colder turn
                                in the Scandinavian climate would likely have meant widespread crop failures, so more
                                people would have depended on hunting to make up for those losses.</p>

                            <h3>G</h3>
                            <p>Many of the artefacts Barrett's team recovered date from the beginning of the Viking Age,
                                the 700s through to the 900s CE. Trade networks connecting Scandinavia with Europe and
                                the Middle East were expanding around this time. Although we usually think of ships when
                                we think of Scandinavian expansion, these recent discoveries show that plenty of goods
                                travelled on overland routes, like the mountain passes of Oppland. And growing Norwegian
                                towns, along with export markets, would have created a booming demand for hides to fight
                                off the cold, as well as antlers to make useful things like combs. Business must have
                                been good for hunters.</p>

                            <h3>H</h3>
                            <p>Norway's mountains are probably still hiding a lot of history - and prehistory - in
                                remote ice patches. When Barrett's team looked at the dates for their sample of 153
                                artefacts, they noticed a gap with almost no artefacts from about 3,800 to 2,200 BCE. In
                                fact, archaeological finds from that period are rare all over Norway. The researchers
                                say that could be because many of those artefacts have already disintegrated or are
                                still frozen in the ice. That means archaeologists could be extracting some of those
                                artefacts from retreating ice in years to come.</p>

                            <br>
                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * Viking Age: a period of European history from around 700 CE to around 1050 CE when
                                Scandinavian Vikings migrated throughout Europe by means of trade and warfare <br>
                                * The Stone Age: a period in early history that began about 3.4 million years ago <br>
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


                                <div class="passage-title">Plant 'thermometer' triggers springtime growth by measuring
                                    night-time heat</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    A photoreceptor molecule in plant cells has been found to have a second job as a
                                    thermometer after dark - allowing plants to read seasonal temperature changes.
                                    Scientists say the discovery could help breed crops that are more resilient to the
                                    temperatures expected to result from climate change</p>

                                <div class="passage-text">
                                    <h3>A</h3>
                                    <p>An international team of scientists led by the University of Cambridge has
                                        discovered that the 'thermometer' molecule in plants enables them to develop
                                        according to seasonal temperature changes. Researchers have revealed that
                                        molecules called phytochromes - used by plants to detect light during the day -
                                        actually change their function in darkness to become cellular temperature gauges
                                        that measure the heat of the night.</p>

                                    <p>The new findings, published in the journal Science, show that phytochromes
                                        control genetic switches in response to temperature as well as light to dictate
                                        plant development.</p>

                                    <h3>B</h3>
                                    <p>At night, these molecules change states, and the pace at which they change is
                                        'directly proportional to temperature', say scientists, who compare phytochromes
                                        to mercury in a thermometer. The warmer it is, the faster the molecular change -
                                        stimulating plant growth.</p>

                                    <h3>C</h3>
                                    <p>Farmers and gardeners have known for hundreds of years how responsive plants are
                                        to temperature: warm winters cause many trees and flowers to bud early,
                                        something humans have long used to predict weather and harvest times for the
                                        coming year. The latest research pinpoints for the first time a molecular
                                        mechanism in plants that reacts to temperature - often triggering the buds of
                                        spring we long to see at the end of winter.</p>

                                    <h3>D</h3>
                                    <p>With weather and temperatures set to become ever more unpredictable due to
                                        climate change, researchers say the discovery that this light-sensing molecule
                                        also functions as the internal thermometer in plant cells could help us breed
                                        tougher crops. "It is estimated that agricultural yields will need to double by
                                        2050, but climate change is a major threat to achieving this. Key crops such as
                                        wheat and rice are sensitive to high temperatures. Thermal stress reduces crop
                                        yields by around 10% for every one degree increase in temperature," says lead
                                        researcher Dr Philip Wigge from Cambridge's Sainsbury Laboratory. "Discovering
                                        the molecules that allow plants to sense temperature has the potential to
                                        accelerate the breeding of crops resilient to thermal stress and climate
                                        change."</p>

                                    <h3>E</h3>
                                    <p>In their active state, phytochrome molecules bind themselves to DNA to restrict
                                        plant growth. During the day, sunlight activates the molecules, slowing down
                                        growth. If a plant finds itself in shade, phytochromes are quickly inactivated -
                                        enabling it to grow faster to find sunlight again. This is how plants compete to
                                        escape each other's shade. "Light-driven changes to phytochrome activity occur
                                        very fast, in less than a second," says Wigge.</p>

                                    <p>At night, however, it's a different story. Instead of a rapid deactivation
                                        following sundown, the molecules gradually change from their active to inactive
                                        state. This is called 'dark reversion'. "Just as mercury rises in a thermometer,
                                        the rate at which phytochromes revert to their inactive state during the night
                                        is a direct measure of temperature," says Wigge.</p>

                                    <h3>F</h3>
                                    <p>"The lower the temperature, the slower the rate at which phytochromes revert to
                                        inactivity, so the molecules spend more time in their active, growth-suppressing
                                        state. This is why plants are slower to grow in winter. Warm temperatures
                                        accelerate dark reversion, so that phytochromes rapidly reach an inactive state
                                        and detach themselves from the plant's DNA - allowing genes to be expressed and
                                        plant growth to resume." Wigge believes phytochrome thermo-sensing evolved at a
                                        later stage, and co-opted the biological network already used for light-based
                                        growth during the downtime of night.</p>

                                    <h3>G</h3>
                                    <p>Some plants mainly use day length as an indicator of the season. Other species,
                                        such as daffodils, have considerable temperature sensitivity, and can flower
                                        months in advance during a warm winter. In fact, the discovery of the dual role
                                        of phytochromes provides the science behind a well-known rhyme long used to
                                        predict the coming season: oak before ash we'll have a splash, ash before oak
                                        we're in for a soak.</p>

                                    <p>Wigge explains: "Oak trees rely much more on temperature, likely using
                                        phytochromes as thermometers to dictate development, whereas ash trees rely on
                                        measuring day length to determine their seasonal timing. A warmer spring, and
                                        consequently a higher likeliness of a hot summer, will result in oak leafing
                                        before ash. A cold spring will see the opposite. As the British know only too
                                        well, a colder summer is likely to be a rain-soaked one."</p>

                                    <h3>H</h3>
                                    <p>The new findings are the culmination of twelve years of research involving
                                        scientists from Germany, Argentina and the US, as well as the Cambridge team.
                                        The work was done in a model system, using a mustard plant called Arabidopsis,
                                        but Wigge says the phytochrome genes necessary for temperature sensing are found
                                        in crop plants as well. "Recent advances in plant genetics now mean that
                                        scientists are able to rapidly identify the genes controlling these processes in
                                        crop plants, and even alter their activity using precise molecular 'scalpels',"
                                        adds Wigge. "Cambridge is uniquely well-positioned to do this kind of research
                                        as we have outstanding collaborators nearby who work on more applied aspects of
                                        plant biology, and can help us transfer this new knowledge into the field."</p>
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
                                <h2 class="questions-title">Questions 1-5</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 1-5 on your answer sheet, choose</p>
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

                                <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">

                                    <!-- Question 1 -->
                                    <div class="mc-question">
                                        <p><strong>1.</strong> The Romans' shipbuilding skills were passed on to the
                                            Greeks and the Egyptians.</p>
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
                                        <p><strong>2.</strong> Skilled craftsmen were needed for the mortise and tenon
                                            method of fixing planks.</p>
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
                                        <p><strong>3.</strong> The later practice used by Mediterranean shipbuilders
                                            involved building the hull before the frame.</p>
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
                                        <p><strong>4.</strong> The Romans called the Mediterranean Sea Mare Nostrum
                                            because they dominated its use.</p>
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
                                        <p><strong>5.</strong> Most rowers on ships were people from the Roman army.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q5" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q5" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q5" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q5" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 6–13</h2>
                                <p class="instructions">Complete the notes below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>6-13</strong> on your
                                    answer
                                    sheet.</p>
                                <br>
                                <div
                                    style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                    Warships and merchant ships</div>



                                <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                    <ul style="list-style:none; padding-left:0;">

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Warships were designed so that they were
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                    border:1px solid #333; color:#333;
                                                    align-items:center; justify-content:center;
                                                    font-size:12px; font-weight:bold; margin:0 6px;">
                                                6
                                            </span>
                                            <input type="text" id="q6" name="q6" class="answer-box">
                                            and moved quickly. They often remained afloat after battles and were able to
                                            sail close to land as they lacked any additional weight. A battering ram
                                            made of
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                    border:1px solid #333; color:#333;
                                                    align-items:center; justify-content:center;
                                                    font-size:12px; font-weight:bold; margin:0 6px;">
                                                7
                                            </span>
                                            <input type="text" id="q7" name="q7" class="answer-box">
                                            was included in the design for attacking and damaging the timber and oars of
                                            enemy ships.Warships, such as the 'trireme', had rowers on three different
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                border:1px solid #333; color:#333;
                                                align-items:center; justify-content:center;
                                                font-size:12px; font-weight:bold; margin:0 6px;">
                                                8
                                            </span>
                                            <input type="text" id="q8" name="q8" class="answer-box">
                                            .
                                        </li>

                                        <br>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Unlike warships, merchant ships had a broad
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                border:1px solid #333; color:#333;
                                                align-items:center; justify-content:center;
                                                font-size:12px; font-weight:bold; margin:0 6px;">
                                                9
                                            </span>
                                            <input type="text" id="q9" name="q9" class="answer-box">
                                            that lay far below the surface of the sea. Merchant ships were steered
                                            through the water with the help of large rudders and a tiller bar.They had
                                            both square and
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                    border:1px solid #333; color:#333;
                                                    align-items:center; justify-content:center;
                                                    font-size:12px; font-weight:bold; margin:0 6px;">
                                                10
                                            </span>
                                            <input type="text" id="q10" name="q10" class="answer-box">
                                            sails.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            On merchant ships and warships,
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                border:1px solid #333; color:#333;
                                                align-items:center; justify-content:center;
                                                font-size:12px; font-weight:bold; margin:0 6px;">
                                                11
                                            </span>
                                            <input type="text" id="q11" name="q11" class="answer-box">
                                            was used to ensure rowers moved their oars in and out of the water at the
                                            same time.
                                        </li>
                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Quantities of agricultural goods such as
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                    border:1px solid #333; color:#333;
                                                    align-items:center; justify-content:center;
                                                    font-size:12px; font-weight:bold; margin:0 6px;">
                                                12
                                            </span>
                                            <input type="text" id="q12" name="q12" class="answer-box">
                                            were transported by merchant ships to two main ports in Italy. The ships
                                            were pulled to the shore by
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                                                    border:1px solid #333; color:#333;
                                                    align-items:center; justify-content:center;
                                                    font-size:12px; font-weight:bold; margin:0 6px;">
                                                13
                                            </span>
                                            <input type="text" id="q13" name="q13" class="answer-box">
                                            . When the weather was clear and they could see islands or land, sailors
                                            used
                                            landmarks that they knew to help them navigate their route.
                                        </li>


                                    </ul>

                                </div>


                            </div>

                            <br>

                        </div><!-- end Part 1 Questions -->
                        <!-- end Part 2 Questions -->

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-19</h2>
                            <p class="instructions">Reading Passage 2 has seven sections, <strong>A-G</strong> .</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-H</strong>, in boxes 14-19 on
                                your
                                answer sheet.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>
                            <div style="margin-top:20px;">

                                <!-- Q14 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">14.</strong>
                                    an explanation for weapons being left behind in the mountains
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
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">15.</strong>
                                    a reference to the physical difficulties involved in an archaeological expedition
                                    <select name="q15"
                                        style="padding:6px 5px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">16.</strong>
                                    an explanation of why less food may have been available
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
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">17.</strong>
                                    a reference to the possibility of future archaeological discoveries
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
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">18.</strong>
                                    examples of items that would have been traded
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
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">19.</strong>
                                    a reference to the pressure archaeologists are under to work quickly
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

                            </div>

                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 20–22</h2>
                            <p class="instructions">Complete the Summary below.</p>
                            <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>20-22</strong> on your
                                answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Interesting finds at an archaeological site</div>



                            <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6; border:1px solid #ccc; padding:20px; border-radius:8px;">

                                <ul style="list-style:none; padding-left:0;">

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        Organic materials such as animal skins and textiles are not discovered very
                                        often at archaeological sites. They have little protection against
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                border:1px solid #333; color:#333;
                align-items:center; justify-content:center;
                font-size:12px; font-weight:bold; margin:0 6px;">
                                            20
                                        </span>
                                        <input type="text" id="q20" name="q20" class="answer-box">
                                        , which means that they decay relatively quickly. But this is not always the
                                        case. If temperatures are low enough, fragile artefacts can be preserved for
                                        thousands of years.
                                    </li>

                                    <li style="margin-bottom:12px; padding-left:20px;">
                                        A team of archaeologists have been working in the mountains in Oppland in Norway
                                        to recover artefacts revealed by shrinking ice cover. In the past, there were
                                        trade routes through these mountains and
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                border:1px solid #333; color:#333;
                align-items:center; justify-content:center;
                font-size:12px; font-weight:bold; margin:0 6px;">
                                            21
                                        </span>
                                        <input type="text" id="q21" name="q21" class="answer-box">
                                        gathered there in the summer months to avoid being attacked by
                                        <span
                                            style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                border:1px solid #333; color:#333;
                align-items:center; justify-content:center;
                font-size:12px; font-weight:bold; margin:0 6px;">
                                            22
                                        </span>
                                        <input type="text" id="q22" name="q22" class="answer-box">
                                        on lower ground. The people who used these mountains left things behind and it
                                        is those objects that are of interest to archaeologists.
                                    </li>

                                </ul>

                            </div>


                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 23 and 24</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p
                                    style="font-weight:600; margin-bottom:15px;line-height:1.5;font-family:Arial,sans-serif;">
                                    23-24. Which TWO of the following statements does the writer make about the
                                    discoveries of Barrett's team?
                                </p>

                                <div id="q24-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q24a" name="q24" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            style="display: none;">
                                        <input type="checkbox" name="q24" value="" checked
                                            style="display: none;">
                                        <input type="checkbox" name="q25" value="" checked
                                            style="display: none;">
                                        A. Artefacts found in the higher mountain passes were limited to skiing
                                        equipment.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q24b" name="q24" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            style="display: none;">
                                        B. Hunters went into the mountains even during periods of extreme cold.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q24c" name="q24" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            style="display: none;">
                                        C. The number of artefacts from certain time periods was relatively low.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q24d" name="q24" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            style="display: none;">
                                        D. Radiocarbon dating of artefacts produced some unreliable results.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q24e" name="q24" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            style="display: none;">
                                        E. More artefacts were found in Oppland than at any other mountain site.
                                    </label>

                                </div>
                            </div>

                            <br>

                            <h2 class="questions-title">Questions 25 and 26</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p
                                    style="font-weight:600; margin-bottom:15px;line-height:1.5;font-family:Arial,sans-serif;">
                                    25-26. Which TWO of the following statements does the writer make about the Viking
                                    Age?
                                </p>

                                <div id="q26-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A"
                                            style="display: none;">
                                        A. Hunters at this time benefited from an increased demand for goods.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B"
                                            style="display: none;">
                                        B. The beginning of the period saw the greatest growth in the wealth of Vikings.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C"
                                            style="display: none;">
                                        C. Vikings did not rely on ships alone to transport goods.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D"
                                            style="display: none;">
                                        D. Norwegian towns at this time attracted traders from around the world.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E"
                                            style="display: none;">
                                        E. Vikings were primarily interested in their trading links with the Middle
                                        East.
                                    </label>

                                </div>
                            </div>
                            <br>
                        </div>





                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">


                        <h2 class="questions-title">Questions 27-32</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes 27-32 on your answer sheet,
                            choose.</p>
                        <br>
                        <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                            information</p>
                        <p class="statement"><span class="highlight">FALSE</span>if the statement contradicts the
                            information</p>
                        <p class="statement"><span class="highlight">NOT GIVEN</span>if there is no information on
                            this</p>
                        <br>

                        <div style="margin-top:25px;font-weight:500;line-height:1.5; font-family:Arial,sans-serif;">

                            <div class="mc-question" id="field-q27">
                                <p><span style="font-weight:700;">27. </span>
                                    The Cambridge scientists' discovery of the 'thermometer molecule' caused surprise
                                    among other scientists.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q27" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q27" value=""
                                            checked></label>
                                    <label><input type="radio" name="q27" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q27" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q28">
                                <p><span style="font-weight:700;">28. </span>
                                    The target for agricultural production by 2050 could be missed.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q28" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q28" value=""
                                            checked></label>
                                    <label><input type="radio" name="q28" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q28" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q29">
                                <p><span style="font-weight:700;">29. </span>
                                    Wheat and rice suffer from a rise in temperatures.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q29" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q29" value=""
                                            checked></label>
                                    <label><input type="radio" name="q29" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q29" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q30">
                                <p><span style="font-weight:700;">30. </span>
                                    It may be possible to develop crops that require less water.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q30" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q30" value=""
                                            checked></label>
                                    <label><input type="radio" name="q30" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q30" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q31">
                                <p><span style="font-weight:700;">31. </span>
                                    Plants grow faster in sunlight than in shade.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q31" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q31" value=""
                                            checked></label>
                                    <label><input type="radio" name="q31" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q31" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q32">
                                <p><span style="font-weight:700;">32. </span>
                                    Phytochromes change their state at the same speed day and night.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q32" value="TRUE">TRUE</label>
                                    <label style="display:none;"><input type="radio" name="q32" value=""
                                            checked></label>
                                    <label><input type="radio" name="q32" value="FALSE">FALSE</label>
                                    <label><input type="radio" name="q32" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                        </div>
                        <h2 class="questions-title">Questions 33-37</h2>
                        <p class="instructions">Reading Passage 3 has eight sections, <strong>A-H</strong> .</p>
                        <p class="instructions">Which section contains the following information?</p>
                        <p class="instructions">Choose the correct letter, <strong>A-H</strong>, in boxes 33-37 on
                            your
                            answer sheet.</p>

                        <br>

                        <div style="margin-top:20px;">

                            <!-- Q33 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif; margin-bottom:10px;">
                                <strong style="margin-right:0px; color:#333;">33.</strong>
                                mention of specialists who can make use of the research findings
                                <select name="q33"
                                    style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">33</option>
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

                            <!-- Q34 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                <strong style="margin-right:0px; color:#333;">34.</strong>
                                a reference to a potential benefit of the research findings
                                <select name="q34"
                                    style="padding:6px 5px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">34</option>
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

                            <!-- Q35 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                <strong style="margin-right:0px; color:#333;">35.</strong>
                                scientific support for a traditional saying
                                <select name="q35"
                                    style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">35</option>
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

                            <!-- Q36 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                <strong style="margin-right:0px; color:#333;">36.</strong>
                                a reference to people traditionally making plans based on plant behaviour
                                <select name="q36"
                                    style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">36</option>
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

                            <!-- Q37 -->
                            <div class="q-line"
                                style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                <strong style="margin-right:0px; color:#333;">37.</strong>
                                a reference to where the research has been reported
                                <select name="q37"
                                    style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                    <option value="">37</option>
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

                    <div class="questions-section">

                        <h2 class="questions-title">Questions 38-40</h2>
                        <p style="font-size: 16px; margin-bottom: 10px;">Complete the sentences below.</p>
                        <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> NO MORE THAN TWO WORDS
                            </strong>
                            from the passage for each answer</p>
                        <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                            <strong>38-40</strong> on your answer sheet.
                        </p>
                        <br>

                        <div style="margin-top:0px; line-height:2;font-family:Arial;">

                            <div class="form-field" style="margin-bottom:10px;">
                                <label style="font-size: 15px;">
                                    <strong>38.</strong> Daffodils are likely to flower early in response to
                                    <span
                                        style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                text-align:center; line-height:22px; margin:0 6px;">38</span>
                                    <input type="text" id="q38" name="q38" class="answer-box">
                                    weather.
                                </label>
                            </div>

                            <div class="form-field" style="margin-bottom:10px;">
                                <label style="font-size: 15px;">
                                    <strong>39.</strong> If ash trees come into leaf before oak trees, the weather in
                                    <span
                                        style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                text-align:center; line-height:22px; margin:0 6px;">39</span>
                                    <input type="text" id="q39" name="q39" class="answer-box">
                                    will probably be wet.
                                </label>
                            </div>

                            <div class="form-field" style="margin-bottom:10px;">
                                <label style="font-size: 15px;">
                                    <strong>40.</strong> The research was carried out using a particular species of
                                    <span
                                        style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
                text-align:center; line-height:22px; margin:0 6px;">40</span>
                                    <input type="text" id="q40" name="q40" class="answer-box">
                                    .
                                </label>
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
