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
                        <div class="passage-title">Could urban engineers learn from dance?</div>
                       
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>The way we travel around cities has a major impact on whether they are sustainable. Transportation is estimated to account for 30% of energy consumption in most of the world's most developed nations, so lowering the need for energy-using vehicles is essential for decreasing the environmental impact of mobility. But as more and more people move to cities, it is important to think about other kinds of sustainable travel too. The ways we travel affect our physical and mental health, our social lives, our access to work and culture, and the air we breathe. Engineers are tasked with changing how we travel round cities through urban design, but the engineering industry still works on the assumptions that led to the creation of the energy-consuming transport systems we have now: the emphasis placed solely on efficiency, speed, and quantitative data. We need radical changes, to make it healthier, more enjoyable, and less environmentally damaging to travel around cities.</p>

                            <h3>B</h3>
                            <p>Dance might hold some of the answers. That is not to suggest everyone should dance their way to work, however healthy and happy it might make us, but rather that the techniques used by choreographers to experiment with and design movement in dance could provide engineers with tools to stimulate new ideas in city-making. Richard Sennett, an influential urbanist and sociologist who has transformed ideas about the way cities are made, argues that urban design has suffered from a separation between mind and body since the introduction of the architectural blueprint.</p>

                            <h3>C</h3>
                            <p>Whereas medieval builders improvised and adapted construction through their intimate knowledge of materials and personal experience of the conditions on a site, building designs are now conceived and stored in media technologies that detach the designer from the physical and social realities they are creating. While the design practices created by these new technologies are essential for managing the technical complexity of the modern city, they have the drawback of simplifying reality in the process.</p>

                            <h3>D</h3>
                            <p>To illustrate, Sennett discusses the Peachtree Center in Atlanta, USA, a development typical of the modernist approach to urban planning prevalent in the 1970s. Peachtree created a grid of streets and towers intended as a new pedestrian-friendly downtown for Atlanta. According to Sennett, this failed because its designers had invested too much faith in computer-aided design to tell them how it would operate. They failed to take into account that purpose-built street cafes could not operate in the hot sun without the protective awnings common in older buildings, and would need energy-consuming air conditioning instead, or that its giant car park would feel so welcoming that it would put people off getting out of their cars. What seems entirely predictable and controllable on screen has unexpected results when translated into reality.</p>

                            <h3>E</h3>
                            <p>The same is true in transport engineering, which uses models to predict and shape the way people move through the city. Again, these models are necessary, but they are built on specific world views in which certain forms of efficiency and safety are considered and other experiences of the city ignored. Designs that seem logical in models appear counter-intuitive in the actual experience of their users. The guard rails that will be familiar to anyone who has attempted to cross a British road, for example, were an engineering solution to pedestrian safety based on models that prioritise the smooth flow of traffic. On wide major roads, they often guide pedestrians to specific crossing points and slow down their progress across the road by using staggered access points to divide the crossing into two - one for each carriageway. In doing so they make crossings feel longer, introducing psychological barriers greatly impacting those that are the least mobile, and encouraging others to make dangerous crossings to get around the guard rails. These barriers don't just make it harder to cross the road: they divide communities and decrease opportunities for healthy transport. As a result, many are now being removed, causing disruption, cost, and waste.</p>

                            <h3>F</h3>
                            <p>If their designers had had the tools to think with their bodies - like dancers - and imagine how these barriers would feel, there might have been a better solution. In order to bring about fundamental changes to the ways we use our cities, engineering will need to develop a richer understanding of why people move in certain ways, and how this movement affects them. Choreography may not seem an obvious choice for tackling this problem. Yet it shares with engineering the aim of designing patterns of movement within limitations of space. It is an art form developed almost entirely by trying out ideas with the body, and gaining instant feedback on how the results feel. Choreographers have deep understanding of the psychological, aesthetic, and physical implications of different ways of moving.</p>

                            <h3>G</h3>
                            <p>Observing the choreographer Wayne McGregor, cognitive scientist David Kirsh described how he 'thinks with the body'. Kirsh argues that by using the body to simulate outcomes, McGregor is able to imagine solutions that would not be possible using purely abstract thought. This kind of physical knowledge is valued in many areas of expertise, but currently has no place in formal engineering design processes. A suggested method for transport engineers is to improvise design solutions and get instant feedback about how they would work from their own experience of them, or model designs at full scale in the way choreographers experiment with groups of dancers. Above all, perhaps, they might learn to design for emotional as well as functional effects.</p>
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
                        <div class="passage-title">Should we try to bring extinct species back to life?</div>
                       
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>The passenger pigeon was a legendary species. Flying in vast numbers across North America, with potentially many millions within a single flock, their migration was once one of nature's great spectacles. Sadly, the passenger pigeon's existence came to an end on 1 September 1914, when the last living specimen died at Cincinnati Zoo. Geneticist Ben Novak is lead researcher on an ambitious project which now aims to bring the bird back to life through a process known as 'de-extinction'. The basic premise involves using cloning technology to turn the DNA of extinct animals into a fertilised embryo, which is carried by the nearest relative still in existence - in this case, the abundant band-tailed pigeon - before being born as a living, breathing animal. Passenger pigeons are one of the pioneering species in this field, but they are far from the only ones on which this cutting-edge technology is being trialled.</p>

                            <h3>B</h3>
                            <p>In Australia, the thylacine, more commonly known as the Tasmanian tiger, is another extinct creature which genetic scientists are striving to bring back to life. "There is no carnivore now in Tasmania that fills the niche which thylacines once occupied," explains Michael Archer of the University of New South Wales. He points out that in the decades since the thylacine went extinct, there has been a spread in a 'dangerously debilitating' facial tumour syndrome which threatens the existence of the Tasmanian devils, the island's other notorious resident. Thylacines would have prevented this spread because they would have killed significant numbers of Tasmanian devils. If that contagious cancer had popped up previously, it would have burned out in whatever region it started. The return of thylacines to Tasmania could help to ensure that devils are never again subjected to risks of this kind.</p>

                            <h3>C</h3>
                            <p>If extinct species can be brought back to life, can humanity begin to correct the damage it has caused to the natural world over the past few millennia? "The idea of de-extinction is that we can reverse this process, bringing species that no longer exist back to life," says Beth Shapiro of University of California Santa Cruz's Genomics Institute. "I don't think that we can do this. There is no way to bring back something that is 100 percent identical to a species that went extinct a long time ago." A more practical approach for long-extinct species is to take the DNA of existing species as a template, ready for the insertion of strands of extinct animal DNA to create something new; a hybrid, based on the living species, but which looks and/or acts like the animal which died out.</p>

                            <h3>D</h3>
                            <p>This complicated process and questionable outcome begs the question: what is the actual point of this technology? "For us, the goal has always been replacing the extinct species with a suitable replacement," explains Novak. "When it comes to breeding, band-tailed pigeons scatter and make maybe one or two nests per hectare, whereas passenger pigeons were very social and would make 10,000 or more nests in one hectare." Since the disappearance of this key species, ecosystems in the eastern US have suffered, as the lack of disturbance caused by thousands of passenger pigeons wrecking trees and branches means there has been minimal need for regrowth. This has left forests stagnant and therefore unwelcoming to the plants and animals which evolved to help regenerate the forest after a disturbance. According to Novak, a hybridised band-tailed pigeon, with the added nesting habits of a passenger pigeon, could, in theory, re-establish that forest disturbance, thereby creating a habitat necessary for a great many other native species to thrive.</p>

                            <h3>E</h3>
                            <p>Another popular candidate for this technology is the woolly mammoth. George Church, professor at Harvard Medical School and leader of the Woolly Mammoth Revival Project, has been focusing on cold resistance, the main way in which the extinct woolly mammoth and its nearest living relative, the Asian elephant, differ. By pinpointing which genetic traits made it possible for mammoths to survive the icy climate of the tundra, the project's goal is to return mammoths, or a mammoth-like species, to the area. "My highest priority would be preserving the endangered Asian elephant," says Church, "expanding their range to the huge ecosystem of the tundra. Necessary adaptations would include smaller ears, thicker hair, and extra insulating fat, all for the purpose of reducing heat loss in the tundra, and all traits found in the now extinct woolly mammoth." This repopulation of the tundra and boreal forests of Eurasia and North America with large mammals could also be a useful factor in reducing carbon emissions - elephants punch holes through snow and knock down trees, which encourages grass growth. This grass growth would reduce temperatures, and mitigate emissions from melting permafrost.</p>

                            <h3>F</h3>
                            <p>While the prospect of bringing extinct animals back to life might capture imaginations, it is, of course, far easier to try to save an existing species which is merely threatened with extinction. "Many of the technologies that people have in mind when they think about de-extinction can be used as a form of 'genetic rescue'," explains Shapiro. She prefers to focus the debate on how this emerging technology could be used to fully understand why various species went extinct in the first place, and therefore how we could use it to make genetic modifications which could prevent mass extinctions in the future. "I would also say there's an incredible moral hazard to not do anything at all," she continues, "We know that what we are doing today is not enough, and we have to be willing to take some calculated and measured risks."</p>
                            <br>
                            <br>
                        </div>
                    </div>
                </div>
<!-- Part 3 Passage -->
                <div class="part-content" data-part="3">
                    <div class="passage-content">
                        <h2 class="questions-title">PASSAGE 3</h2>

                        <p class="instructions">You should spend about 20 minutes on Questions 27-40, which are based on
                            Reading Passage 3 below.
                        </p>
                        <div class="passage-title">Having a laugh</div>
                        <div style="text-align: center; justify-content:center; font-style:italic; font-weight:bold; font-size:14px; margin-bottom: 20px;">
                            The findings of psychological scientists reveal the importance of humour
                        </div>
                       
                        <div class="passage-text">
                            <p>Humans start developing a sense of humour as early as six weeks old, when babies begin to laugh and smile in response to stimuli. Laughter is universal across all human cultures and even exists in some form in rats, chimps, and bonobos. Like other human emotions and expressions, laughter and humour provide psychological scientists with rich resources for studying human psychology, ranging from the development of language to the neuroscience of social perception.</p>

                            <p>Theories focusing on the evolution of laughter point to it as an important adaptation for social communication. Take, for example, the recorded laughter in TV comedy shows. Back in 1950, US sound engineer Charley Douglass hated dealing with the unpredictable laughter of live audiences, so started recording his own 'laugh tracks'. These were intended to help people at home feel like they were in a social situation, such as a crowded theatre. Douglass even recorded various types of laughter, as well as mixtures of laughter from men, women, and children. In doing so, he picked up on a quality of laughter that is now interesting researchers: a simple 'haha' communicates a remarkable amount of socially relevant information.</p>

                            <p>In one study conducted in 2016, samples of laughter from pairs of English-speaking students were recorded at the University of California, Santa Cruz. A team made up of more than 30 psychological scientists, anthropologists, and biologists then played these recordings to listeners from 24 diverse societies, from indigenous tribes in New Guinea to city-dwellers in India and Europe. Participants were asked whether they thought the people laughing were friends or strangers. On average, the results were remarkably consistent: worldwide, people's guesses were correct approximately 60% of the time.</p>

                            <p>Researchers have also found that different types of laughter serve as codes to complex human social hierarchies. A team led by Christopher Oveis from the University of California, San Diego, found that high-status individuals had different laughs from low-status individuals, and that strangers' judgements of an individual's social status were influenced by the dominant or submissive quality of their laughter. In their study, 48 male college students were randomly assigned to groups of four, with each group composed of two low-status members, who had just joined their college fraternity group, and two high-status members, older students who had been active in the fraternity for at least two years. Laughter was recorded as each student took a turn at being teased by the others, involving the use of mildly insulting nicknames. Analysis revealed that, as expected, high-status individuals produced more dominant laughs and fewer submissive laughs relative to the low-status individuals. Meanwhile, low-status individuals were more likely to change their laughter based on their position of power; that is, the newcomers produced more dominant laughs when they were in the 'powerful' role of teasers. Dominant laughter was higher in pitch, louder, and more variable in tone than submissive laughter.</p>

                            <p>A random group of volunteers then listened to an equal number of dominant and submissive laughs from both the high- and low-status individuals, and were asked to estimate the social status of the laugher. In line with predictions, laughers producing dominant laughs were perceived to be significantly higher in status than laughers producing submissive laughs. "This was particularly true for low-status individuals, who were rated as significantly higher in status when displaying a dominant versus submissive laugh," Oveis and colleagues note. "Thus, by strategically displaying more dominant laughter when the context allows, low-status individuals may achieve higher status in the eyes of others." However, high-status individuals were rated as high-status whether they produced their natural dominant laugh or tried to do a submissive one.</p>

                            <p>Another study, conducted by David Cheng and Lu Wang of Australian National University, was based on the hypothesis that humour might provide a respite from tedious situations in the workplace. This 'mental break' might facilitate the replenishment of mental resources. To test this theory, the researchers recruited 74 business students, ostensibly for an experiment on perception. First, the students performed a tedious task in which they had to cross out every instance of the letter 'e' over two pages of text. The students then were randomly assigned to watch a video clip eliciting either humour, contentment, or neutral feelings. Some watched a clip of the BBC comedy Mr. Bean, others a relaxing scene with dolphins swimming in the ocean, and others a factual video about the management profession.</p>

                            <p>The students then completed a task requiring persistence in which they were asked to guess the potential performance of employees based on provided profiles, and were told that making 10 correct assessments in a row would lead to a win. However, the software was programmed such that it was nearly impossible to achieve 10 consecutive correct answers. Participants were allowed to quit the task at any point. Students who had watched the Mr. Bean video ended up spending significantly more time working on the task, making twice as many predictions as the other two groups.</p>

                            <p>Cheng and Wang then replicated these results in a second study, during which they had participants complete long multiplication questions by hand. Again, participants who watched the humorous video spent significantly more time working on this tedious task and completed more questions correctly than did the students in either of the other groups.</p>

                            <p>"Although humour has been found to help relieve stress and facilitate social relationships, the traditional view of task performance implies that individuals should avoid things such as humour that may distract them from the accomplishment of task goals," Cheng and Wang conclude. "We suggest that humour is not only enjoyable but more importantly, energising."</p>
                            <br>
                            <br>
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
                                <p class="instructions">Reading Passage 1 has seven paragraphs, <strong>A-G</strong>.</p>
                                <p class="instructions">Which paragraph contains the following information?</p>
                                <p class="instructions">Choose the correct letter, <strong>A-G</strong>, in boxes 1-6 on your answer sheet.</p>
                                <br>
                                <div style="margin-top:20px;">
                                    <!-- Q1 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">1.</strong>
                                        reference to an appealing way of using dance that the writer is not proposing
                                        <select name="q1" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">1</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                        </select>
                                    </div>

                                    <!-- Q2 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">2.</strong>
                                        an example of a contrast between past and present approaches to building
                                        <select name="q2" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">2</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                        </select>
                                    </div>

                                    <!-- Q3 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">3.</strong>
                                        mention of an objective of both dance and engineering
                                        <select name="q3" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">3</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                        </select>
                                    </div>

                                    <!-- Q4 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">4.</strong>
                                        reference to an unforeseen problem arising from ignoring the climate
                                        <select name="q4" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">4</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                        </select>
                                    </div>

                                    <!-- Q5 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">5.</strong>
                                        why some measures intended to help people are being reversed
                                        <select name="q5" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">5</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                        </select>
                                    </div>

                                    <!-- Q6 -->
                                    <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                        <strong style="margin-right:0px; color:#333;">6.</strong>
                                        reference to how transport has an impact on human lives
                                        <select name="q6" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
                                            <option value="">6</option>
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
                            </div>

                            <div class="questions-section" style="margin-top: 40px;">
                                <h2 class="questions-title">Questions 7–13</h2>
                                <p class="instructions">Complete the summary below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>7-13</strong> on your answer sheet.</p>
                                <br>

                                <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                    <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">Guard rails</h3>
                                    <div style="line-height: 1.8;">
                                        <p style="margin-bottom: 12px;">
                                            Guard rails were introduced on British roads to improve the 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">7</span>
                                            <input type="text" id="q7" name="q7" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                             of pedestrians, while ensuring that the movement of 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">8</span>
                                            <input type="text" id="q8" name="q8" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                             is not disrupted. Pedestrians are led to access points, and encouraged to cross one 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">9</span>
                                            <input type="text" id="q9" name="q9" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                             at a time.
                                        </p>
                                        <p>
                                            An unintended effect is to create psychological difficulties in crossing the road, particularly for less 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">10</span>
                                            <input type="text" id="q10" name="q10" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                             people. Another result is that some people cross the road in a 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">11</span>
                                            <input type="text" id="q11" name="q11" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                             way. The guard rails separate 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">12</span>
                                            <input type="text" id="q12" name="q12" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                            , and make it more difficult to introduce forms of transport that are 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">13</span>
                                            <input type="text" id="q13" name="q13" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                            .
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </div>
                    </div>
<!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14–17</h2>
                            <p class="instructions">Reading Passage 2 has six paragraphs, <strong>A-F</strong>.</p>
                            <p class="instructions">Which paragraph contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-F</strong>, in boxes 14-17 on your answer sheet.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>
                            <div style="margin-top:20px;">
                                <!-- Q14 -->
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">14.</strong>
                                    a reference to how further disappearance of multiple species could be avoided
                                    <select name="q14" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">15.</strong>
                                    explanation of a way of reproducing an extinct animal using the DNA of only that species
                                    <select name="q15" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">16.</strong>
                                    reference to a habitat which has suffered following the extinction of a species
                                    <select name="q16" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">17.</strong>
                                    mention of the exact point at which a particular species became extinct
                                    <select name="q17" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 18–22</h2>
                            <p class="instructions">Complete the summary below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS</strong> from the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>18-22</strong> on your answer sheet.</p>
                            <br>
                            
                            <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">The woolly mammoth revival project</h3>
                                <div style="line-height: 1.8;">
                                    <p style="margin-bottom: 12px;">
                                        Professor George Church and his team are trying to identify the 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">18</span>
                                        <input type="text" id="q18" name="q18" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:160px; outline:none;">
                                         which enabled mammoths to live in the tundra. The findings could help preserve the mammoth's close relative, the endangered Asian elephant.
                                    </p>
                                    <p style="margin-bottom: 12px;">
                                        According to Church, introducing Asian elephants to the tundra would involve certain physical adaptations to minimise 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">19</span>
                                        <input type="text" id="q19" name="q19" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                        . To survive in the tundra, the species would need to have the mammoth-like features of thicker hair, 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">20</span>
                                        <input type="text" id="q20" name="q20" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                         of a reduced size and more 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">21</span>
                                        <input type="text" id="q21" name="q21" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                        .
                                    </p>
                                    <p>
                                        Repopulating the tundra with mammoths or Asian elephant/mammoth hybrids would also have an impact on the environment, which could help to reduce temperatures and decrease 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">22</span>
                                        <input type="text" id="q22" name="q22" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                        .
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 23–26</h2>
                            <p class="instructions">Look at the following statements (Questions 23-26) and the list of people below.</p>
                            <p class="instructions">Match each statement with the correct person, <strong>A-C</strong>.</p>
                            <p class="instructions">Choose the correct letter, <strong>A-C</strong>, next to Questions <strong>23-26</strong>.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>

                            <div class="question-box" style="font-family:Arial; max-width:600px;">
                                <h3 style="text-align: center; margin-bottom: 10px;">List of People</h3>
                                <div style="border:1px solid #ddd; padding:15px; border-radius:8px; margin-bottom:20px; line-height: 1.6;">
                                    <div style="display: grid; grid-template-columns: 1fr; gap: 6px; padding-left: 20px;">
                                        <div>A. Ben Novak</div>
                                        <div>B. Michael Archer</div>
                                        <div>C. Beth Shapiro</div>
                                    </div>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>23</strong> Reintroducing an extinct species to its original habitat could improve the health of a particular species living there.</span>
                                    <select name="q23" id="q23" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">23</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>24</strong> It is important to concentrate on the causes of an animal's extinction.</span>
                                    <select name="q24" id="q24" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">24</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>25</strong> A species brought back from extinction could have an important beneficial impact on the vegetation of its habitat.</span>
                                    <select name="q25" id="q25" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">25</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>26</strong> Our current efforts at preserving biodiversity are insufficient.</span>
                                    <select name="q26" id="q26" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">26</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
<!-- Part 3 Questions -->
                    <div class="part-content" data-part="3">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 27–31</h2>
                            <p class="instructions">Choose the correct letter, <strong>A, B, C or D</strong>.</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">
                                <!-- Question 27 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>27.</strong> When referring to laughter in the first paragraph, the writer emphasises</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="A"> A. its impact on language.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="B"> B. its function in human culture.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="C"> C. its value to scientific research.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="D"> D. its universality in animal societies.</label>
                                        <input type="radio" name="q27" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 28 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>28.</strong> What does the writer suggest about Charley Douglass?</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="A"> A. He understood the importance of enjoying humour in a group setting.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="B"> B. He believed that TV viewers at home needed to be told when to laugh.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="C"> C. He wanted his shows to appeal to audiences across the social spectrum.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="D"> D. He preferred shows where audiences were present in the recording studio.</label>
                                        <input type="radio" name="q28" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 29 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>29.</strong> What makes the Santa Cruz study particularly significant?</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="A"> A. the various different types of laughter that were studied.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="B"> B. the similar results produced by a wide range of cultures.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="C"> C. the number of different academic disciplines involved.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="D"> D. the many kinds of people whose laughter was recorded.</label>
                                        <input type="radio" name="q29" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 30 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>30.</strong> Which of the following happened in the San Diego study?</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="A"> A. Some participants became very upset.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="B"> B. Participants exchanged roles.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="C"> C. Participants who had not met before became friends.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="D"> D. Some participants were unable to laugh.</label>
                                        <input type="radio" name="q30" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 31 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>31.</strong> In the fifth paragraph, what did the results of the San Diego study suggest?</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="A"> A. It is clear whether a dominant laugh is produced by a high- or low-status person.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="B"> B. Low-status individuals in a position of power will still produce submissive laughs.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="C"> C. The submissive laughs of low- and high-status individuals are surprisingly similar.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="D"> D. High-status individuals can always be identified by their way of laughing.</label>
                                        <input type="radio" name="q31" value="" style="display: none;" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 32–36</h2>
                            <p class="instructions">Complete the summary using the list of words or phrases below.</p>
                            <p class="instructions">Choose the correct letter, <strong>A-H</strong>, in boxes 32-36 on your answer sheet.</p>
                            <br>

                            <div class="question-box" style="font-family:Arial; max-width:600px; margin-bottom: 25px;">
                                <h3 style="text-align: center; margin-bottom: 10px;">List of Words/Phrases</h3>
                                <div style="border:1px solid #ddd; padding:15px; border-radius:8px; margin-bottom:20px; line-height: 1.6;">
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; padding-left: 20px;">
                                        <div>A. laughter</div>
                                        <div>B. relaxing</div>
                                        <div>C. boring</div>
                                        <div>D. anxiety</div>
                                        <div>E. stimulating</div>
                                        <div>F. emotion</div>
                                        <div>G. enjoyment</div>
                                        <div>H. amusing</div>
                                    </div>
                                </div>
                            </div>

                            <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">The benefits of humour</h3>
                                <div style="line-height: 1.8;">
                                    <p style="margin-bottom: 12px;">
                                        In one study at Australian National University, randomly chosen groups of participants were shown one of three videos, each designed to generate a different kind of 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">32</span>
                                        <select name="q32" id="q32" style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; outline:none; cursor: pointer;">
                                            <option value="">32</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                            <option value="F">F</option>
                                            <option value="G">G</option>
                                            <option value="H">H</option>
                                        </select>
                                         When all participants were then given a deliberately frustrating task to do, it was found that those who had watched the 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">33</span>
                                        <select name="q33" id="q33" style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; outline:none; cursor: pointer;">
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
                                         video persisted with the task for longer and tried harder to accomplish the task than either of the other two groups.
                                    </p>
                                    <p>
                                        A second study in which participants were asked to perform a particularly 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">34</span>
                                        <select name="q34" id="q34" style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; outline:none; cursor: pointer;">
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
                                         task produced similar results. According to researchers David Cheng and Lu Wang, these findings suggest that humour not only reduces 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">35</span>
                                        <select name="q35" id="q35" style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; outline:none; cursor: pointer;">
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
                                         and helps build social connections but it may also have a 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">36</span>
                                        <select name="q36" id="q36" style="padding:4px 8px; border-radius:4px; border:1px solid #ccc; outline:none; cursor: pointer;">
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
                                         effect on the body and mind.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px; font-family: Arial, sans-serif;">
                            <h2 class="questions-title">Questions 37–40</h2>
                            <p class="instructions">Do the following statements agree with the claims of the writer in Reading Passage 3?</p>
                            <p class="instructions">In boxes 37-40 on your answer sheet, choose</p>
                            <p class="instructions" style="margin-left: 20px; line-height: 1.6;">
                                <strong>YES</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; if the statement agrees with the claims of the writer<br>
                                <strong>NO</strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; if the statement contradicts the claims of the writer<br>
                                <strong>NOT GIVEN</strong> &nbsp;&nbsp;&nbsp;&nbsp; if it is impossible to say what the writer thinks about this
                            </p>
                            <br>

                            <div style="margin-top: 20px;">
                                <!-- Question 37 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>37.</strong> Participants in the Santa Cruz study were more accurate at identifying the laughs of friends than those of strangers.</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q37" value="YES"> YES</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q37" value="NO"> NO</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q37" value="NOT GIVEN"> NOT GIVEN</label>
                                        <input type="radio" name="q37" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 38 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>38.</strong> The researchers in the San Diego study were correct in their predictions regarding the behaviour of the high-status individuals.</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q38" value="YES"> YES</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q38" value="NO"> NO</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q38" value="NOT GIVEN"> NOT GIVEN</label>
                                        <input type="radio" name="q38" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 39 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>39.</strong> The participants in the Australian National University study were given a fixed amount of time to complete the task focusing on employee profiles.</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q39" value="YES"> YES</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q39" value="NO"> NO</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q39" value="NOT GIVEN"> NOT GIVEN</label>
                                        <input type="radio" name="q39" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 40 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>40.</strong> Cheng and Wang's conclusions were in line with established notions regarding task performance.</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q40" value="YES"> YES</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q40" value="NO"> NO</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q40" value="NOT GIVEN"> NOT GIVEN</label>
                                        <input type="radio" name="q40" value="" style="display: none;" checked>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
        const syncPairs = [];

        syncPairs.forEach(([fromId, toId]) => {
            const fromEl = document.getElementById(fromId);
            const toEl = document.getElementById(toId);
            if (fromEl && toEl) {
                fromEl.addEventListener("change", function() {
                    toEl.checked = this.checked;
                });
            }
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
