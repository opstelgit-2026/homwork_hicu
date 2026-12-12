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


                        <div class="passage-title">The development of the London underground railway</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">
                            <p>
                                In the first half of the 1800s, London's population grew at an astonishing rate, and the
                                central area became increasingly congested. In addition, the expansion of the overground
                                railway network resulted in more and more passengers arriving in the capital. However,
                                in 1846, a Royal Commission decided that the railways should not be allowed to enter the
                                City, the capital's historic and business centre. The result was that the overground
                                railway stations formed a ring around the City. The area within consisted of poorly
                                built, overcrowded slums and the streets were full of horse-drawn traffic. Crossing the
                                City became a nightmare. It could take an hour and a half to travel 8 km by horse-drawn
                                carriage or bus. Numerous schemes were proposed to resolve these problems, but few
                                succeeded.
                            </p>

                            <p>
                                Amongst the most vocal advocates for a solution to London's traffic problems was Charles
                                Pearson, who worked as a solicitor for the City of London. He saw both social and
                                economic advantages in building an underground railway that would link the overground
                                railway stations together and clear London slums at the same time. His idea was to
                                relocate the poor workers who lived in the inner-city slums to newly constructed
                                suburbs, and to provide cheap rail travel for them to get to work. Pearson's ideas
                                gained support amongst some businessmen and in 1851 he submitted a plan to Parliament.
                                It was rejected, but coincided with a proposal from another group for an underground
                                connecting line, which Parliament passed.
                            </p>

                            <p>
                                The two groups merged and established the Metropolitan Railway Company in August 1854.
                                The company's plan was to construct an underground railway line from the Great Western
                                Railway's (GWR) station at Paddington to the edge of the City at Farringdon Street - a
                                distance of almost 5 km. The organisation had difficulty in raising the funding for such
                                a radical and expensive scheme, not least because of the critical articles printed by
                                the press. Objectors argued that the tunnels would collapse under the weight of traffic
                                overhead, buildings would be shaken and passengers would be poisoned by the emissions
                                from the train engines. However, Pearson and his partners persisted.
                            </p>

                            <p>
                                The GWR, aware that the new line would finally enable them to run trains into the heart
                                of the City, invested almost £250,000 in the scheme. Eventually, over a five-year
                                period, £1m was raised. The chosen route ran beneath existing main roads to minimise the
                                expense of demolishing buildings. Originally scheduled to be completed in 21 months, the
                                construction of the underground line took three years. It was built just below street
                                level using a technique known as 'cut and cover'. A trench about ten metres wide and six
                                metres deep was dug, and the sides temporarily held up with timber beams. Brick walls
                                were then constructed, and finally a brick arch was added to create a tunnel. A
                                two-metre-deep layer of soil was laid on top of the tunnel and the road above rebuilt.
                            </p>

                            <p>
                                The Metropolitan line, which opened on 10 January 1863, was the world's first
                                underground railway. On its first day, almost 40,000 passengers were carried between
                                Paddington and Farringdon, the journey taking about 18 minutes. By the end of the
                                Metropolitan's first year of operation, 9.5 million journeys had been made.
                            </p>

                            <p>
                                Even as the Metropolitan began operation, the first extensions to the line were being
                                authorised; these were built over the next five years, reaching Moorgate in the east of
                                London and Hammersmith in the west. The original plan was to pull the trains with steam
                                locomotives, using firebricks in the boilers to provide steam, but these engines were
                                never introduced. Instead, the line used specially designed locomotives that were fitted
                                with water tanks in which steam could be condensed. However, smoke and fumes remained a
                                problem, even though ventilation shafts were added to the tunnels.
                            </p>

                            <p>
                                Despite the extension of the underground railway, by the 1880s, congestion on London's
                                streets had become worse. The problem was partly that the existing underground lines
                                formed a circuit around the centre of London and extended to the suburbs, but did not
                                cross the capital's centre. The 'cut and cover' method of construction was not an option
                                in this part of the capital. The only alternative was to tunnel deep underground.
                            </p>

                            <p>
                                Although the technology to create these tunnels existed, steam locomotives could not be
                                used in such a confined space. It wasn't until the development of a reliable electric
                                motor, and a means of transferring power from the generator to a moving train, that the
                                world's first deep-level electric railway, the City & South London, became possible. The
                                line opened in 1890, and ran from the City to Stockwell, south of the River Thames. The
                                trains were made up of three carriages and driven by electric engines. The carriages
                                were narrow and had tiny windows just below the roof because it was thought that
                                passengers would not want to look out at the tunnel walls. The line was not without its
                                problems, mainly caused by an unreliable power supply. Although the City & South London
                                Railway was a great technical achievement, it did not make a profit. Then, in 1900, the
                                Central London Railway, known as the 'Tuppenny Tube', began operation using new electric
                                locomotives. It was very popular and soon afterwards new railways and extensions were
                                added to the growing tube network. By 1907, the heart of today's Underground system was
                                in place.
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
                        <div class="passage-title">Stadiums: past, present and future</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>Stadiums are among the oldest forms of urban architecture: vast stadiums where the public
                                could watch sporting events were at the centre of western city life as far back as the
                                ancient Greek and Roman Empires, well before the construction of the great medieval
                                cathedrals and the grand 19th- and 20th-century railway stations which dominated urban
                                skylines in later eras.</p>

                            <p>Today, however, stadiums are regarded with growing scepticism. Construction costs can
                                soar above £1 billion, and stadiums finished for major events such as the Olympic Games
                                or the FIFA World Cup have notably fallen into disuse and disrepair.</p>

                            <p>But this need not be the case. History shows that stadiums can drive urban development
                                and adapt to the culture of every age. Even today, architects and planners are finding
                                new ways to adapt the mono-functional sports arenas which became emblematic of
                                modernisation during the 20th century.</p>


                            <h3>B</h3>
                            <p>The amphitheatre of Arles in southwest France, with a capacity of 25,000 spectators, is
                                perhaps the best example of just how versatile stadiums can be. Built by the Romans in
                                90 AD, it became a fortress with four towers after the fifth century, and was then
                                transformed into a village containing more than 200 houses. With the growing interest in
                                conservation during the 19th century, it was converted back into an arena for the
                                staging of bullfights, thereby returning the structure to its original use as a venue
                                for public spectacles.</p>

                            <p>Another example is the imposing arena of Verona in northern Italy, with space for 30,000
                                spectators, which was built 60 years before the Arles amphitheatre and 40 years before
                                Rome's famous Colosseum. It has endured the centuries and is currently considered one of
                                the world's prime sites for opera, thanks to its outstanding acoustics.</p>


                            <h3>C</h3>
                            <p>The area in the centre of the Italian town of Lucca, known as the Piazza dell'Anfiteatro,
                                is yet another impressive example of an amphitheatre becoming absorbed into the fabric
                                of the city. The site evolved in a similar way to Arles and was progressively filled
                                with buildings from the Middle Ages until the 19th century, variously used as houses, a
                                salt depot and a prison. But rather than reverting to an arena, it became a market
                                square, designed by Romanticist architect Lorenzo Nottolini. Today, the ruins of the
                                amphitheatre remain embedded in the various shops and residences surrounding the public
                                square.</p>


                            <h3>D</h3>
                            <p>There are many similarities between modern stadiums and the ancient amphitheatres
                                intended for games. But some of the flexibility was lost at the beginning of the 20th
                                century, as stadiums were developed using new products such as steel and reinforced
                                concrete, and made use of bright lights for night-time matches.</p>

                            <p>Many such stadiums are situated in suburban areas, designed for sporting use only and
                                surrounded by parking lots. These factors mean that they may not be as accessible to the
                                general public, require more energy to run and contribute to urban heat.</p>


                            <h3>E</h3>
                            <p>But many of today's most innovative architects see scope for the stadium to help improve
                                the city. Among the current strategies, two seem to be having particular success: the
                                stadium as an urban hub, and as a power plant.</p>

                            <p>There's a growing trend for stadiums to be equipped with public spaces and services that
                                serve a function beyond sport, such as hotels, retail outlets, conference centres,
                                restaurants and bars, children's playgrounds and green space. Creating mixed-use
                                developments such as this reinforces compactness and multi-functionality, making more
                                efficient use of land and helping to regenerate urban spaces.</p>

                            <p>This opens the space up to families and a wider cross-section of society, instead of
                                catering only to sportspeople and supporters. There have been many examples of this in
                                the UK: the mixed-use facilities at Wembley and Old Trafford have become a blueprint for
                                many other stadiums in the world.</p>


                            <h3>F</h3>
                            <p>The phenomenon of stadiums as power stations has arisen from the idea that energy
                                problems can be overcome by integrating interconnected buildings by means of a smart
                                grid, which is an electricity supply network that uses digital communications technology
                                to detect and react to local changes in usage, without significant energy losses.
                                Stadiums are ideal for these purposes, because their canopies have a large surface area
                                for fitting photovoltaic panels and rise high enough (more than 40 metres) to make use
                                of micro wind turbines.</p>

                            <p>Freiburg Mage Solar Stadium in Germany is the first of a new wave of stadiums as power
                                plants, which also includes the Amsterdam Arena and the Kaohsiung Stadium. The latter,
                                inaugurated in 2009, has 8,844 photovoltaic panels producing up to 1.14 GWh of
                                electricity annually. This reduces the annual output of carbon dioxide by 660 tons and
                                supplies up to 80 percent of the surrounding area when the stadium is not in use. This
                                is proof that a stadium can serve its city, and have a decidedly positive impact in
                                terms of reduction of CO2 emissions.</p>


                            <h3>G</h3>
                            <p>Sporting arenas have always been central to the life and culture of cities. In every era,
                                the stadium has acquired new value and uses: from military fortress to residential
                                village, public space to theatre and most recently a field for experimentation in
                                advanced engineering.</p>

                            <p>The stadium of today now brings together multiple functions, thus helping cities to
                                create a sustainable future.</p>
                            <hr>
                            <br>
                            <p style="margin: 2px 0;">
                                <strong>Glossary</strong><br>
                                * amphitheatre: (especially in Greek and Roman architecture) an open circular or oval
                                building with a central space surrounded by tiers of seats for spectators, for the
                                presentation of dramatic or sporting events.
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


                                <div class="passage-title">To catch a king</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Anna Keay reviews Charles Spencer's book about the hunt for King Charles II during
                                    the English Civil War of the seventeenth century</p>

                                <div class="passage-text">



                                    <p>Charles Spencer's latest book, <i>To Catch a King</i>, tells us the story of the
                                        hunt for King Charles II in the six weeks after his resounding defeat at the
                                        Battle of Worcester in September 1651. And what a story it is. After his father
                                        was executed by the Parliamentarians in 1649, the young Charles II sacrificed
                                        one of the very principles his father had died for and did a deal with the
                                        Scots, thereby accepting Presbyterianism as the national religion in return for
                                        being crowned King of Scots. His arrival in Edinburgh prompted the English
                                        Parliamentary army to invade Scotland in a pre-emptive strike. This was followed
                                        by a Scottish invasion of England. The two sides finally faced one another at
                                        Worcester in the west of England in 1651. After being comprehensively defeated
                                        on the meadows outside the city by the Parliamentarian army, the 21-year-old
                                        king found himself the subject of a national manhunt, with a huge sum offered
                                        for his capture. Over the following six weeks he managed, through a series of
                                        heart-poundingly close escapes, to evade the Parliamentarians before seeking
                                        refuge in France. For the next nine years, the penniless and defeated Charles
                                        wandered around Europe with only a small group of loyal supporters.</p>

                                    <p>Years later, after his restoration as king, the 50-year-old Charles II requested
                                        a meeting with the writer and diarist Samuel Pepys. His intention when asking
                                        Pepys to commit his story to paper was to ensure that this most extraordinary
                                        episode was never forgotten. Over two three-hour sittings, the king related to
                                        him in great detail his personal recollections of the six weeks he had spent as
                                        a fugitive. As the king and secretary settled down (a scene that is surely a
                                        gift for a future scriptwriter), Charles commenced his story: "After the battle
                                        was so absolutely lost as to be beyond hope of recovery, I began to think of the
                                        best way of saving myself."</p>

                                    <p>One of the joys of Spencer's book, a result not least of its use of Charles II's
                                        own narrative as well as those of his supporters, is just how close the reader
                                        gets to the action. The day-by-day retelling of the fugitives' doings provides
                                        delicious details: the cutting of the king's long hair with agricultural shears,
                                        the use of walnut leaves to dye his pale skin, and the day Charles spent lying
                                        on a branch of the great oak tree in Boscobel Wood as the Parliamentary soldiers
                                        scoured the forest floor below. Spencer draws out both the humour - such as the
                                        preposterous refusal of Charles's friend Henry Wilmot to adopt disguise on the
                                        grounds that it was beneath his dignity - and the emotional tension when the
                                        secret of the king's presence was cautiously revealed to his supporters.</p>

                                    <p>Charles's adventures after losing the Battle of Worcester hide the uncomfortable
                                        truth that whilst almost everyone in England had been appalled by the execution
                                        of his father, they had not welcomed the arrival of his son with the Scots army,
                                        but had instead firmly bolted their doors. This was partly because he rode at
                                        the head of what looked like a foreign invasion force and partly because, after
                                        almost a decade of civil war, people were desperate to avoid it beginning again.
                                        This makes it all the more interesting that Charles II himself loved the story
                                        so much ever after. As well as retelling it to anyone who would listen, causing
                                        eyerolling among courtiers, he set in train a series of initiatives to
                                        memorialise it. There was to be a new order of chivalry, the Knights of the
                                        Royal Oak. A series of enormous oil paintings depicting the episode were
                                        produced, including a two-metre-wide canvas of Boscobel Wood and a set of six
                                        similarly enormous paintings of the king on the run. In 1660, Charles II
                                        commissioned the artist John Michael Wright to paint a flying squadron of
                                        cherubs carrying an oak tree to the heavens on the ceiling of his bedchamber. It
                                        is hard to imagine many other kings marking the lowest point in their life so
                                        enthusiastically, or indeed pulling off such an escape in the first place.</p>

                                    <p>Charles Spencer is the perfect person to pass the story on to a new generation.
                                        His pacey, readable prose steers deftly clear of modern idioms and elegantly
                                        brings to life the details of the great tale. He has even-handed sympathy for
                                        both the fugitive king and the fierce republican regime that hunted him, and he
                                        succeeds in his desire to explore far more of the background of the story than
                                        previous books on the subject have done. Indeed, the opening third of the book
                                        is about how Charles II found himself at Worcester in the first place, which for
                                        some will be reason alone to read <i>To Catch a King</i>.</p>

                                    <p>The tantalising question left, in the end, is that of what it all meant. Would
                                        Charles II have been a different king had these six weeks never happened? The
                                        days and nights spent in hiding must have affected him in some way. Did the need
                                        to assume disguises, to survive on wit and charm alone, to use trickery and
                                        subterfuge to escape from tight corners help form him? This is the one area
                                        where the book doesn't quite hit the mark. Instead its depiction of Charles II
                                        in his final years as an ineffective, pleasure-loving monarch doesn't do justice
                                        to the man (neither is it accurate), or to the complexity of his character. But
                                        this one niggle aside, <i>To Catch a King</i> is an excellent read, and those
                                        who come to it knowing little of the famous tale will find they have a treat in
                                        store.</p>
                                    <hr>
                                    <p style="margin: 2px 0;">
                                        <strong>Glossary</strong><br>
                                        * Presbyterianism: part of the reformed Protestant religion
                                        * cherub: an image of angelic children used in paintings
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
                                <h2 class="questions-title">Questions 1–6</h2>
                                <p class="instructions">Complete the notes below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from
                                    the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>1-6</strong> on your answer
                                    sheet.</p>
                                <br>
                                <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                    The London underground railway</div>


                                <div style="margin-top:20px; font-family:Arial,sans-serif; line-height:1.6;">

                                    <ul style="list-style:none; padding-left:0;">
                                        <li style="margin-bottom:10px;"><strong>The London Underground Railway</strong>
                                        </li>

                                        <li style="margin-bottom:10px;"><strong>The problem</strong></li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            The
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                1
                                            </span>
                                            <input type="text" id="q1" name="q1" class="answer-box">
                                            of London increased rapidly between
                                            <span style="display:block; margin-top:10px;">1800 and 1850.</span>
                                        </li>

                                        <li style="margin-bottom:10px; padding-left:20px;">
                                            The streets were full of horse-drawn vehicles.
                                        </li>

                                        <li style="margin-bottom:10px;"><strong>The proposed solution</strong></li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Charles Pearson, a solicitor, suggested building an underground railway.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Building the railway would make it possible to move people to better housing
                                            in the
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                2
                                            </span>
                                            <input type="text" id="q2" name="q2" class="answer-box">
                                            .
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            A number of
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                3
                                            </span>
                                            <input type="text" id="q3" name="q3" class="answer-box">
                                            agreed with Pearson's idea.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            The company initially had problems getting the
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                4
                                            </span>
                                            <input type="text" id="q4" name="q4" class="answer-box">
                                            needed for the project.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            Negative articles about the project appeared in the
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                5
                                            </span>
                                            <input type="text" id="q5" name="q5" class="answer-box">
                                            .
                                        </li>

                                        <li style="margin-top:15px; margin-bottom:10px;"><strong>The
                                                construction</strong></li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            The chosen route did not require many buildings to be pulled down.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            The 'cut and cover' method was used to construct the tunnels.
                                        </li>

                                        <li style="margin-bottom:12px; padding-left:20px;">
                                            With the completion of the brick arch, the tunnel was covered with
                                            <span
                                                style="display:inline-flex; width:22px; height:22px; border-radius:50%;
                         border:1px solid #333; color:#333;
                         align-items:center; justify-content:center;
                         font-size:12px; font-weight:bold; margin:0 6px;">
                                                6
                                            </span>
                                            <input type="text" id="q6" name="q6" class="answer-box">
                                            .
                                        </li>

                                    </ul>

                                </div>

                            </div>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 7–13</h2>
                                <p class="instructions">Do the following statements agree with the information given in
                                    Reading Passage 1?</p>
                                <p class="instructions">In boxes 7-13 on your answer sheet, choose</p>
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

                                    <!-- Question 7 -->
                                    <div class="mc-question">
                                        <p class=""><strong>7.</strong> Other countries had built underground
                                            railways before the Metropolitan line opened.</p>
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
                                    <div class="mc-question">
                                        <p class=""><strong>8.</strong> More people than predicted travelled on
                                            the Metropolitan line on the first day.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q8" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q8" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q8" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q8" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 9 -->
                                    <div class="mc-question">
                                        <p class=""><strong>9.</strong> The use of ventilation shafts failed to
                                            prevent pollution in the tunnels.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q9" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q9" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q9" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q9" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 10 -->
                                    <div class="mc-question">
                                        <p class=""><strong>10.</strong> A different approach from the 'cut and
                                            cover' technique was required in London's central area.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q10" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q10" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q10" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q10" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 11 -->
                                    <div class="mc-question">
                                        <p class=""><strong>11.</strong> The windows on City & South London
                                            trains were at eye level.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q11" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q11" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q11" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q11" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 12 -->
                                    <div class="mc-question">
                                        <p class=""><strong>12.</strong> The City & South London Railway was a
                                            financial success.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q12" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q12" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q12" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q12" value=""
                                                style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 13 -->
                                    <div class="mc-question">
                                        <p class=""><strong>13.</strong> Trains on the 'Tuppenny Tube' nearly
                                            always ran on time.</p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q13" value="TRUE"> TRUE</label>
                                            <label><input type="radio" name="q13" value="FALSE"> FALSE</label>
                                            <label><input type="radio" name="q13" value="NOT GIVEN"> NOT
                                                GIVEN</label>
                                            <input type="radio" name="q13" value=""
                                                style="display: none;" checked>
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
                            <h2 class="questions-title">Questions 14-17</h2>
                            <p class="instructions">Reading Passage 2 has seven sections, <strong>A-G</strong> .</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-G</strong>, in boxes 14-17 on
                                your
                                answer sheet.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>
                            <div style="margin-top:20px;">

                                <!-- Q14 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">14.</strong>
                                    a mention of negative attitudes towards stadium building projects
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
                                    </select>
                                </div>

                                <!-- Q15 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">15.</strong>
                                    figures demonstrating the environmental benefits of a certain stadium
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
                                    </select>
                                </div>

                                <!-- Q16 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">16.</strong>
                                    examples of the wide range of facilities available at some new stadiums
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
                                    </select>
                                </div>

                                <!-- Q17 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:2;font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">17.</strong>
                                    reference to the disadvantages of the stadiums built during a certain era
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

                            <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                                Roman amphitheatres
                                </h2>


                                <div
                                    style="margin-top:0px; line-height:2; font-family:Arial,sans-serif;border:1px solid #ccc; padding:12px;border-radius:8px;">

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            The Roman stadiums of Europe have proved very versatile. The amphitheatre of
                                            Arles, for example, was converted first into a
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">18</span>
                                            <input type="text" id="q18" name="q18" class="answer-box">
                                            , then into a residential area and finally into an arena where spectators
                                            could watch
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">19</span>
                                            <input type="text" id="q19" name="q19" class="answer-box">
                                            .
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            Meanwhile, the arena in Verona, one of the oldest Roman amphitheatres, is
                                            famous today as a venue where
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">20</span>
                                            <input type="text" id="q20" name="q20" class="answer-box">
                                            is performed.
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            The site of Lucca's amphitheatre has also been used for many purposes over
                                            the centuries, including the storage of
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">21</span>
                                            <input type="text" id="q21" name="q21" class="answer-box">
                                            .
                                        </label>
                                    </div>

                                    <div class="form-field">
                                        <label>
                                            It is now a market square with
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">22</span>
                                            <input type="text" id="q22" name="q22" class="answer-box">
                                            and homes incorporated into the remains of the Roman amphitheatre.
                                        </label>
                                    </div>

                                </div>
                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 23 and 24</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p
                                    style="font-weight:500; margin-bottom:15px;line-height:1.5;font-family:Arial,sans-serif;">
                                    23-24. When comparing twentieth-century stadiums to ancient amphitheatres in Section
                                    D, which TWO negative features does the writer mention?
                                </p>

                                <div id="q24-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23a" name="q23" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q24a" name="q24" value="A"
                                            style="display: none;">
                                        <input type="checkbox" name="q23" value="" checked
                                            style="display: none;">
                                        <input type="checkbox" name="q24" value="" checked
                                            style="display: none;">
                                        A. They are less imaginatively designed.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23b" name="q23" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q24b" name="q24" value="B"
                                            style="display: none;">
                                        B. They are less spacious.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23c" name="q23" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q24c" name="q24" value="C"
                                            style="display: none;">
                                        C. They are in less convenient locations.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23d" name="q23" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q24d" name="q24" value="D"
                                            style="display: none;">
                                        D. They are less versatile.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23e" name="q23" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q24e" name="q24" value="E"
                                            style="display: none;">
                                        E. They are made of less durable materials.
                                    </label>

                                </div>
                            </div>

                            <br>

                            <h2 class="questions-title">Questions 25 and 26</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p
                                    style="font-weight:500; margin-bottom:15px;line-height:1.5;font-family:Arial,sans-serif;">
                                    25-26. Which TWO advantages of modern stadium design does the writer mention?
                                </p>

                                <div id="q26-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A"
                                            style="display: none;">
                                        <input type="checkbox" name="q25" value="" style="display: none;"
                                            checked>
                                        <input type="checkbox" name="q26" value="" style="display: none;"
                                            checked>
                                        A. offering improved amenities for the enjoyment of sports events
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B"
                                            style="display: none;">
                                        B. bringing community life back into the city environment
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C"
                                            style="display: none;">
                                        C. facilitating research into solar and wind energy solutions
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D"
                                            style="display: none;">
                                        D. enabling local residents to reduce their consumption of electricity
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E"
                                            style="display: none;">
                                        E. providing a suitable site for the installation of renewable power generators
                                    </label>

                                </div>
                            </div>
                            <br>
                        </div>





                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">

                        <h2 class="questions-title">Questions 27-31</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-j</strong>, in boxes 27-31 on your answer sheet.
                            <strong> 27-31</strong>.
                        </p>


                        <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">



                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> military innovation
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> large reward</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> widespread conspiracy
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> relative safety</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> new government</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> decisive victory</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> political debate</li>
                                    <li><span style="display:inline-block; width:20px;">H.</span> strategic alliance
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">I.</span> popular solution</li>
                                    <li><span style="display:inline-block; width:20px;">J.</span> religious conviction
                                    </li>
                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:8px; padding:0px; line-height:2.5; font-family:Arial; font-size:15.5px; color:black;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                The story behind the hunt for Charles II
                            </h3>

                            Charles II's father was executed by the Parliamentarian forces in 1649. Charles II then
                            formed a
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">27</span>
                            <select name="q27"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">27</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                                <option>J</option>
                            </select>

                            with the Scots, and in order to become King of Scots, he abandoned an important
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">28</span>
                            <select name="q28"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">28</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                                <option>J</option>
                            </select>

                            that was held by his father and had contributed to his father's death. The opposing sides
                            then met outside Worcester in 1651. The battle led to a
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">29</span>
                            <select name="q29"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">29</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                                <option>J</option>
                            </select>

                            for the Parliamentarians and Charles had to flee for his life. A
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">30</span>
                            <select name="q30"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">30</option>
                                <option>A</option>
                                <option>B</option>
                                <option>C</option>
                                <option>D</option>
                                <option>E</option>
                                <option>F</option>
                                <option>G</option>
                                <option>H</option>
                                <option>I</option>
                                <option>J</option>
                            </select>

                            was offered for Charles's capture, but after six weeks spent in hiding, he eventually
                            managed to reach the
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
                                <option>J</option>
                            </select>

                            of continental Europe.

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

                        <div style="margin-top:25px;font-weight:500; font-family:Arial,sans-serif;">

                            <div class="mc-question" id="field-q32">
                                <p><span style="font-weight:700;">32. </span>
                                    Charles chose Pepys for the task because he considered him to be trustworthy.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q32" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q32" value=""
                                            checked></label>
                                    <label><input type="radio" name="q32" value="NO">NO</label>
                                    <label><input type="radio" name="q32" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q33">
                                <p><span style="font-weight:700;">33. </span>
                                    Charles's personal recollection of the escape lacked sufficient detail.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q33" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q33" value=""
                                            checked></label>
                                    <label><input type="radio" name="q33" value="NO">NO</label>
                                    <label><input type="radio" name="q33" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q34">
                                <p><span style="font-weight:700;">34. </span>
                                    Charles indicated to Pepys that he had planned his escape before the battle.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q34" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q34" value=""
                                            checked></label>
                                    <label><input type="radio" name="q34" value="NO">NO</label>
                                    <label><input type="radio" name="q34" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q35">
                                <p><span style="font-weight:700;">35. </span>
                                    The inclusion of Charles's account is a positive aspect of the book.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q35" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q35" value=""
                                            checked></label>
                                    <label><input type="radio" name="q35" value="NO">NO</label>
                                    <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                        </div>

                    </div>


                    <div class="questions-section">
                        <h2 class="questions-title">Questions 36-40</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top:20px; font-family:Arial,sans-serif;">
                            <!-- Q37 -->
                            <!-- Q36 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    36. What is the reviewer's main purpose in the first paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q36" value="A"> A.
                                        to describe what happened during the Battle of Worcester
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q36" value="B"> B.
                                        to give an account of the circumstances leading to Charles II's escape
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q36" value="C"> C.
                                        to provide details of the Parliamentarians' political views
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q36" value="D"> D.
                                        to compare Charles II's beliefs with those of his father
                                    </label>
                                    <input type="radio" name="q36" value="" style="display: none;"
                                        checked>
                                </div>
                            </div>

                            <!-- Q37 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px; line-height:1.5;">
                                    37. Why does the reviewer include examples of the fugitives' behaviour in the third
                                    paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="A"> A.
                                        to explain how close Charles II came to losing his life
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="B"> B.
                                        to suggest that Charles II's supporters were badly prepared
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="C"> C.
                                        to illustrate how the events of the six weeks are brought to life
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="D"> D.
                                        to argue that certain aspects are not as well known as they should be
                                    </label>
                                    <input type="radio" name="q37" value="" style="display: none;"
                                        checked>
                                </div>
                            </div>

                            <!-- Q38 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    38. What point does the reviewer make about Charles II in the fourth paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="A"> A.
                                        He chose to celebrate what was essentially a defeat.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="B"> B.
                                        He misunderstood the motives of his opponents.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="C"> C.
                                        He aimed to restore people's faith in the monarchy.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="D"> D.
                                        He was driven by a desire to be popular.
                                    </label>
                                    <input type="radio" name="q38" value="" style="display: none;"
                                        checked>
                                </div>
                            </div>

                            <!-- Q39 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    39. What does the reviewer say about Charles Spencer in the fifth paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="A"> A.
                                        His decision to write the book comes as a surprise.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="B"> B.
                                        He takes an unbiased approach to the subject matter.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="C"> C.
                                        His descriptions of events would be better if they included more detail.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="D"> D.
                                        He chooses language that is suitable for a twenty-first-century audience.
                                    </label>
                                    <input type="radio" name="q39" value="" style="display: none;"
                                        checked>
                                </div>
                            </div>

                            <!-- Q40 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;line-height:1.5;">
                                    40. When the reviewer says the book 'doesn't quite hit the mark', she is making the
                                    point that
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="A"> A.
                                        it overlooks the impact of events on ordinary people.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="B"> B.
                                        it lacks an analysis of prevalent views on monarchy.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="C"> C.
                                        it omits any references to the deceit practised by Charles II during his time in
                                        hiding.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="D"> D.
                                        it fails to address whether Charles II's experiences had a lasting influence on
                                        him
                                    </label>
                                    <input type="radio" name="q40" value="" style="display: none;"
                                        checked>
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
