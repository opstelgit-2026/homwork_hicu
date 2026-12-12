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


                        <div class="passage-title">Green roofs</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            Concrete is everywhere, but it's bad for the planet, generating large amounts of carbon
                            dioxide - alternatives are being developed</p>
                        <br> --}}
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>
                                Rooftops covered with grass, vegetable gardens and lush foliage are now a common sight
                                in many cities around the world. More and more private companies and city authorities
                                are investing in green roofs, drawn to their wide-ranging benefits. Among the benefits
                                are saving on energy costs, mitigating the risk of floods, making habitats for urban
                                wildlife, tackling air pollution and even growing food. These increasingly radical urban
                                designs can help cities adapt to the monumental problems they face, such as access to
                                resources and a lack of green space due to development. But the involvement of city
                                authorities, businesses and other institutions is crucial to ensuring their success - as
                                is research investigating different options to suit the variety of rooftop spaces found
                                in cities. The UK is relatively new to developing green roofs, and local governments and
                                institutions are playing a major role in spreading the practice. London is home to much
                                of the UK's green roof market, mainly due to forward-thinking policies such as the
                                London Plan, which has paved the way to more than doubling the area of green roofs in
                                the capital.
                            </p>

                            <h3>B</h3>
                            <p>
                                Ongoing research is showcasing how green roofs in cities can integrate with 'living
                                walls': environmentally friendly walls which are partially or completely covered with
                                greenery, including a growing medium, such as soil or water. Research also indicates
                                that green roofs can be integrated with drainage systems on the ground, such as street
                                trees, so that the water is managed better and the built environment is made more
                                sustainable. There is also evidence to demonstrate the social value of green roofs.
                                Doctors are increasingly prescribing time spent gardening outdoors for patients dealing
                                with anxiety and depression. And research has found that access to even the most basic
                                green spaces can provide a better quality of life for dementia sufferers and help people
                                avoid obesity.
                            </p>

                            <h3>C</h3>
                            <p>
                                In North America, green roofs have become mainstream, with a wide array of expansive,
                                accessible and food-producing roofs installed in buildings. Again, city leaders and
                                authorities have helped push the movement forward - only recently, San Francisco, USA,
                                created a policy requiring new buildings to have green roofs. Toronto, Canada, has
                                policies dating from the 1990s, encouraging the development of urban farms on rooftops.
                                These countries also benefit from having newer buildings than in many parts of the
                                world, which makes it easier to install green roofs. Being able to keep enough water at
                                roof height and distribute it right across the rooftop is crucial to maintaining the
                                plants on any green roof - especially on 'edible roofs' where fruit and vegetables are
                                farmed. And it's much easier to do this in newer buildings, which can typically hold
                                greater weight, than to retro-fit old ones. Having a stronger roof also makes it easier
                                to grow a greater variety of plants, since the soil can be deeper.
                            </p>

                            <h3>D</h3>
                            <p>
                                For green roofs to become the norm for new developments, there needs to be support from
                                public authorities and private investors. Those responsible for maintaining buildings
                                may have to acquire new skills, such as landscaping, and in some cases, volunteers may
                                be needed to help out. Other considerations include installing drainage paths, meeting
                                health and safety requirements and perhaps allowing access for the public, as well as
                                planning restrictions and disruption from regular activities in and around the buildings
                                during installation. To convince investors and developers that installing green roofs is
                                worthwhile, economic arguments are still the most important. The term 'natural capital'
                                has been developed to explain the economic value of nature; for example, measuring the
                                money saved by installing natural solutions to protect against flood damage, adapt to
                                climate change or help people lead healthier and happier lives.
                            </p>

                            <h3>E</h3>
                            <p>
                                As the expertise about green roofs grows, official standards have been developed to
                                ensure that they are designed, constructed and maintained properly, and function well.
                                Improvements in the science and technology underpinning green roof development have also
                                led to new variations in the concept. For example, 'blue roofs' enable buildings to hold
                                water over longer periods of time, rather than draining it away quickly - crucial in
                                times of heavier rainfall. There are also combinations of green roofs with solar panels,
                                and 'brown roofs' which are wilder in nature and maximise biodiversity. If the trend
                                continues, it could create new jobs and a more vibrant and sustainable local food
                                economy - alongside many other benefits. There are still barriers to overcome, but the
                                evidence so far indicates that green roofs have the potential to transform cities and
                                help them function sustainably long into the future. The success stories need to be
                                studied and replicated elsewhere, to make green, blue, brown and food-producing roofs
                                the norm in cities around the world.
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
                        <div class="passage-title">The growth mindset</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            The successes and failures of the Doble brothers and their steam cars</p> --}}
                        <div class="passage-text">
                            <p>
                                Over the past century, a powerful idea has taken root in the educational landscape. The
                                concept of intelligence as something innate has been supplanted by the idea that
                                intelligence is not fixed, and that, with the right training, we can be the authors of
                                our own cognitive capabilities. Psychologist Alfred Binet, the developer of the first
                                intelligence tests, was one of many 19th-century scientists who held that earlier view
                                and sought to quantify cognitive ability. Then, in the early 20th century, progressive
                                thinkers revolted against the notion that inherent ability is destiny. Instead,
                                educators such as John Dewey argued that every child's intelligence could be developed,
                                given the right environment.
                            </p>

                            <p>
                                'Growth mindset theory' is a relatively new - and extremely popular - version of this
                                idea. In many schools today you will see hallways covered in motivational posters and
                                hear speeches on the mindset of great sporting heroes who simply believed their way to
                                the top. A major focus of the growth mindset in schools is coaxing students away from
                                seeing failure as an indication of their ability, and towards seeing it as a chance to
                                improve that ability. As educationalist Jeff Howard noted several decades ago: "Smart is
                                not something that you just are, smart is something that you can get."
                            </p>

                            <p>
                                The idea of the growth mindset is based on the work of psychologist Carol Dweck in
                                California in the 1990s. In one key experiment, Dweck divided a group of 10- to
                                12-year-olds into two groups. All were told that they had achieved a high score on a
                                test but the first group were praised for their intelligence in achieving this, while
                                the others were praised for their effort. The second group - those who had been
                                instilled with a 'growth mindset' - were subsequently far more likely to put effort into
                                future tasks. Meanwhile, the former took on only those tasks that would not risk their
                                sense of worth. This group had inferred that success or failure is due to innate
                                ability, and this 'fixed mindset' had led them to fear of failure and lack of effort.
                                Praising ability actually made the students perform worse, while praising effort
                                emphasised that change was possible.
                            </p>

                            <p>
                                One of the greatest impediments to successfully implementing a growth mindset, however,
                                is the education system itself: in many parts of the world, the school climate is
                                obsessed with performance in the form of constant testing, analysing and ranking of
                                students - a key characteristic of the fixed mindset. Nor is it unusual for schools to
                                create a certain cognitive dissonance, when they applaud the benefits of a growth
                                mindset but then hand out fixed target grades in lessons based on performance.
                            </p>

                            <p>
                                Aside from the implementation problem, the original growth mindset research has also
                                received harsh criticism. The statistician Andrew Gelman claims that "their research
                                designs have enough degrees of freedom that they could take their data to support just
                                about any theory at all". Professor of Psychology Timothy Bates, who has been trying to
                                replicate Dweck's work, is finding that the results are repeatedly null. He notes that:
                                "People with a growth mindset don't cope any better with failure... Kids with the growth
                                mindset aren't getting better grades, either before or after our intervention study."
                            </p>

                            <p>
                                Much of this criticism is not lost on Dweck, and she deserves great credit for
                                responding to it and adapting her work accordingly. In fact, she argues that her work
                                has been misunderstood and misapplied in a range of ways. She has also expressed
                                concerns that her theories are being misappropriated in schools by being conflated with
                                the self-esteem movement: "For me the growth mindset is a tool for learning and
                                improvement. It's not just a vehicle for making children feel good."
                            </p>

                            <p>
                                But there is another factor at work here. The failure to translate the growth mindset
                                into the classroom might reflect a misunderstanding of the nature of teaching and
                                learning itself. Growth mindset supporters David Yeager and Gregory Walton claim that
                                interventions should be delivered in a subtle way to maximise their effectiveness. They
                                say that if adolescents perceive a teacher's intervention as conveying that they are in
                                need of help, this could undo its intended effects.
                            </p>

                            <p>
                                A lot of what drives students is their innate beliefs and how they perceive themselves.
                                There is a strong correlation between self-perception and achievement, but there is
                                evidence to suggest that the actual effect of achievement on self-perception is stronger
                                than the other way round. To stand up in a classroom and successfully deliver a good
                                speech is a genuine achievement, and that is likely to be more powerfully motivating
                                than vague notions of 'motivation' itself.
                            </p>

                            <p>
                                Recent evidence would suggest that growth mindset interventions are not the elixir of
                                student learning that its proponents claim it to be. The growth mindset appears to be a
                                viable construct in the lab, which, when administered in the classroom via targeted
                                interventions, doesn't seem to work. It is hard to dispute that having faith in the
                                capacity to change is a good attribute for students. Paradoxically, however, that
                                aspiration is not well served by direct interventions that try to instil it.
                            </p>

                            <p>
                                Motivational posters and talks are often a waste of time, and might well give students a
                                deluded notion of what success actually means. Teaching concrete skills such as how to
                                write an effective introduction to an essay then praising students' effort in getting
                                there is probably a far better way of improving confidence than telling them how unique
                                they are, or indeed how capable they are of changing their own brains. Perhaps growth
                                mindset works best as a philosophy and not an intervention.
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


                                <div class="passage-title">Alfred Wegener: science, exploration and the theory of
                                    continental drift</div>
                                <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    by Mott T Greene</p>

                                <div class="passage-text">

                                    <h3>Introduction</h3>

                                    <p>
                                        This is a book about the life and scientific work of Alfred Wegener, whose
                                        reputation today rests with his theory of continental displacements, better
                                        known as 'continental drift'. Wegener proposed this theory in 1912 and developed
                                        it extensively for nearly 20 years. His book on the subject, "The Origin of
                                        Continents and Oceans", went through four editions and was the focus of an
                                        international controversy in his lifetime and for some years after his death.
                                    </p>

                                    <p>
                                        Wegener's basic idea was that many mysteries about the Earth's history could be
                                        solved if one supposed that the continents moved laterally, rather than
                                        supposing that they remained fixed in place. Wegener showed in great detail how
                                        such continental movements were plausible and how they worked, using evidence
                                        from a large number of sciences including geology, geophysics, paleontology, and
                                        climatology. Wegener's idea - that the continents move - is at the heart of the
                                        theory that guides Earth sciences today: namely plate tectonics. Plate tectonics
                                        is in many respects quite different from Wegener's proposal, in the same way
                                        that modern evolutionary theory is very different from the ideas Charles Darwin
                                        proposed in the 1850s about biological evolution. Yet plate tectonics is a
                                        descendant of Alfred Wegener's theory of continental drift, in quite the same
                                        way that modern evolutionary theory is a descendant of Darwin's theory of
                                        natural selection.
                                    </p>

                                    <p>
                                        When I started writing about Wegener's life and work, one of the most intriguing
                                        things about him for me was that, although he came up with a theory on
                                        continental drift, he was not a geologist. He trained as an astronomer and
                                        pursued a career in atmospheric physics. When he proposed the theory of
                                        continental displacements in 1912, he was a lecturer in physics and astronomy at
                                        the University of Marburg, in southern Germany. However, he was not an
                                        'unknown'. In 1906 he had set a world record (with his brother Kurt) for time
                                        aloft in a hot-air balloon: 52 hours. Between 1906 and 1908 he had taken part in
                                        a highly publicized and extremely dangerous expedition to the coast of northeast
                                        Greenland. He had also made a name for himself amongst a small circle of
                                        meteorologists and atmospheric physicists in Germany as the author of a
                                        textbook, "Thermodynamics of the Atmosphere" (1911), and of a number of
                                        interesting scientific papers.
                                    </p>

                                    <p>
                                        As important as Wegener's work on continental drift has turned out to be, it was
                                        largely a sideline to his interest in atmospheric physics, geophysics, and
                                        paleoclimatology*, and thus I have been at great pains to put Wegener's work on
                                        continental drift in the larger context of his other scientific work, and in the
                                        even larger context of atmospheric sciences in his lifetime. This is a
                                        'continental drift book' only to the extent that Wegener was interested in that
                                        topic and later became famous for it. My treatment of his other scientific work
                                        is no less detailed, though I certainly have devoted more attention to the
                                        reception of his ideas on continental displacement, as they were much more
                                        controversial than his other work.
                                    </p>

                                    <p>
                                        Readers interested in the specific detail of Wegener's career will see that he
                                        often stopped pursuing a given line of investigation (sometimes for years on
                                        end), only to pick it up later. I have tried to provide guideposts to his
                                        rapidly shifting interests by characterizing different phases of his life as
                                        careers in different sciences, which is reflected in the titles of the chapters.
                                        Thus, the index should be a sufficient guide for those interested in a
                                        particular aspect of Wegener's life but perhaps not all of it. My own feeling,
                                        however, is that the parts do not make as much sense on their own as do all of
                                        his activities taken together. In this respect I urge readers to try to
                                        experience Wegener's life as he lived it, with all the interruptions, changes of
                                        mind, and renewed efforts this entailed.
                                    </p>

                                    <p>
                                        Wegener left behind a few published works but, as was standard practice, these
                                        reported the results of his work - not the journey he took to reach that point.
                                        Only a few hundred of the many thousands of letters he wrote and received in his
                                        lifetime have survived and he didn't keep notebooks or diaries that recorded his
                                        life and activities. He was not active (with a few exceptions) in scientific
                                        societies, and did not seek to find influence or advance his ideas through
                                        professional contacts and politics, spending most of his time at home in his
                                        study reading and writing, or in the field collecting observations.
                                    </p>

                                    <p>
                                        Some famous scientists, such as Newton, Darwin, and Einstein, left mountains of
                                        written material behind, hundreds of notebooks and letters numbering in the tens
                                        of thousands. Others, like Michael Faraday, left extensive journals of their
                                        thoughts and speculations, parallel to their scientific notebooks. The more such
                                        material a scientist leaves behind, the better chance a biographer has of
                                        forming an accurate picture of how a scientist's ideas took shape and evolved.
                                    </p>

                                    <p>
                                        I am firmly of the opinion that most of us, Wegener included, are not in any
                                        real sense the authors of our own lives. We plan, think, and act, often with
                                        apparent freedom, but most of the time our lives 'happen to us', and we only
                                        retrospectively turn this happenstance into a coherent narrative of fulfilled
                                        intentions. This book, therefore, is a story both of the life and scientific
                                        work that Alfred Wegener planned and intended and of the life and scientific
                                        work that actually 'happened to him'. These are, as I think you will soon see,
                                        not always the same thing.
                                    </p>
                                    <hr>
                                    <p style="margin: 2px 0;">
                                        <strong>Glossary</strong><br>
                                        * Paleoclimatology: The study of past climates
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
                            <h2 class="questions-title">Questions 1-5</h2>
                            <p class="instructions">Reading Passage 1 has five paragraphs, <strong>A-E</strong> .</p>
                            <p class="instructions">Which paragraph contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-E</strong>, in boxes 1-5 on
                                your
                                answer sheet.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <div style="margin-top:20px;">



                                <!-- Q1 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">1.</strong>
                                    mention of several challenges to be overcome before a green roof can be installed
                                    <select name="q1"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">1</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <!-- Q2 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">2.</strong>
                                    reference to a city where green roofs have been promoted for many years
                                    <select name="q2"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">2</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <!-- Q3 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">3.</strong>
                                    a belief that existing green roofs should be used as a model for new ones
                                    <select name="q3"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">3</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <!-- Q4 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">4.</strong>
                                    examples of how green roofs can work in combination with other green urban
                                    initiatives
                                    <select name="q4"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">4</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <!-- Q5 -->
                                <div class="q-line"
                                    style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                    <strong style="margin-right:8px; color:#333;">5.</strong>
                                    the need to make a persuasive argument for the financial benefits of green roofs
                                    <select name="q5"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">5</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                            </div>
                            <br>
                            <h2 class="questions-title">Questions 6-9</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 0px;">Write your answers in boxes
                                <strong>6-9</strong> on your answer sheet.
                            </p>
                            <br>

                            <h3 style="text-align:center; margin:20px 0; font-family:Arial,sans-serif;">
                                Advantages of green roofs
                                </h2>


                                <div
                                    style="margin-top:0px; line-height:2; font-family:Arial,sans-serif;border:1px solid #ccc; padding:12px;border-radius:8px;">

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            City rooftops covered with greenery have many advantages. These include
                                            lessening the likelihood that floods will occur, reducing how much money is
                                            spent on
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">6</span>
                                            <input type="text" id="q6" name="q6" class="answer-box">
                                            and creating environments that are suitable for wildlife.
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            In many cases, they can also be used for producing
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">7</span>
                                            <input type="text" id="q7" name="q7" class="answer-box">.
                                        </label>
                                    </div>

                                    <div class="form-field" style="margin-bottom:10px;">
                                        <label>
                                            There are also social benefits of green roofs. For example, the medical
                                            profession recommends
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">8</span>
                                            <input type="text" id="q8" name="q8" class="answer-box">
                                            as an activity to help people cope with mental health issues.
                                        </label>
                                    </div>

                                    <div class="form-field">
                                        <label>
                                            Studies have also shown that the availability of green spaces can prevent
                                            physical problems such as
                                            <span
                                                style="display:inline-block; width:22px; height:22px; border:1px solid #333; border-radius:50%;
            text-align:center; line-height:22px; margin:0 6px;">9</span>
                                            <input type="text" id="q9" name="q9" class="answer-box">.
                                        </label>
                                    </div>

                                </div>

                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 10 and 11</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p style="font-weight:500; margin-bottom:15px;font-family:Arial,sans-serif;">
                                    10-11. Which TWO advantages of using newer buildings for green roofs are mentioned
                                    in Paragraph C of the passage?
                                </p>

                                <div id="q11-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q10a" name="q10" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q11a" name="q11" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q10" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q11" value="" checked
                                            style="display: none;">

                                        A. a longer growing season for edible produce.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q10b" name="q10" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q11b" name="q11" value="B"
                                            style="display: none;">
                                        B. more economical use of water.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q10c" name="q10" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q11c" name="q11" value="C"
                                            style="display: none;">
                                        C. greater water-storage capacity.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q10d" name="q10" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q11d" name="q11" value="D"
                                            style="display: none;">
                                        D. ability to cultivate more plant types.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q10e" name="q10" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q11e" name="q11" value="E"
                                            style="display: none;">
                                        E. a large surface area for growing plants.
                                    </label>

                                </div>
                            </div>

                            <br>

                            <h2 class="questions-title">Questions 12 and 13</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>

                            <div style="margin-top:25px;">
                                <p style="font-weight:500; margin-bottom:15px;font-family:Arial,sans-serif;">
                                    12-13. Which TWO aims of new variations on the concept of green roofs are mentioned
                                    in Paragraph E of the passage?
                                </p>

                                <div id="q13-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q12a" name="q12" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q13a" name="q13" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q12" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q13" value="" checked
                                            style="display: none;">
                                        A. to provide habitats for a wide range of species.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q12b" name="q12" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q13b" name="q13" value="B"
                                            style="display: none;">
                                        B. to grow plants successfully even in the wettest climates.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q12c" name="q12" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q13c" name="q13" value="C"
                                            style="display: none;">
                                        C. to regulate the temperature of the immediate environment.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q12d" name="q12" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q13d" name="q13" value="D"
                                            style="display: none;">
                                        D. to generate power from a sustainable source.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q12e" name="q12" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q13e" name="q13" value="E"
                                            style="display: none;">
                                        E. to collect water to supply other buildings.
                                    </label>

                                </div>
                            </div>

                            <br>
                        </div><!-- end Part 2 Questions -->

                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-16</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top:20px; font-family:Arial,sans-serif;">

                                <!-- Q14 -->
                                <div style="margin-top: 30px;">
                                    <p style="font-weight: 500; margin-bottom: 15px;">
                                        14. What can we learn from the first paragraph?
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q14" value="A"> A.
                                            where the notion of innate intelligence first began
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q14" value="B"> B.
                                            when ideas about the nature of intelligence began to shift
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q14" value="C"> C.
                                            how scientists have responded to changing views of intelligence
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q14" value="D"> D.
                                            why thinkers turned away from the idea of intelligence being fixed
                                        </label>
                                            <input type="radio" name="q14" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q15 -->
                                <div style="margin-top: 30px;">
                                    <p style="font-weight: 500; margin-bottom: 15px;">
                                        15. The second paragraph describes how schools encourage students to
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q15" value="A"> A.
                                            identify their personal ambitions.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q15" value="B"> B.
                                            help each other to realise their goals.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q15" value="C"> C.
                                            have confidence in their potential to succeed.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q15" value="D"> D.
                                            concentrate on where their particular strengths lie.
                                        </label>
                                            <input type="radio" name="q15" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <!-- Q16 -->
                                <div style="margin-top: 30px;">
                                    <p style="font-weight: 500; margin-bottom: 15px;">
                                        16. In the third paragraph, the writer suggests that students with a fixed
                                        mindset
                                    </p>
                                    <div style="margin-left: 30px;">
                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q16" value="A"> A.
                                            tend to be less competitive.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q16" value="B"> B.
                                            generally have a low sense of self-esteem.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q16" value="C"> C.
                                            will only work hard if they are given constant encouragement.
                                        </label>

                                        <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                            <input type="radio" name="q16" value="D"> D.
                                            are afraid to push themselves beyond what they see as their limitations.
                                        </label>
                                            <input type="radio" name="q16" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                            <br>
                            <div class="questions-section">
                                <h2 class="questions-title">Questions 17-22</h2>
                                <p class="instructions">Look at the following statements (Questions 17-22) and the list
                                    of people below.
                                </p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Match each statement with the correct
                                    person or people, A-E.</p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct number,
                                    <strong>A-E</strong>,next to Questions 17-22.
                                </p>
                                <p style="font-size: 16px; margin-bottom: 10px;"><strong>NB</strong> You may use any
                                    letter more than once.</p>

                                <div style="margin-top:20px;">

                                    <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                                        <div
                                            style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left;">

                                            <h3 style="margin:0 0 10px 0; text-align:center;">List of People</h3>

                                            <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                                <li><span style="display:inline-block; width:20px;">A.</span> Alfred
                                                    Binet</li>
                                                <li><span style="display:inline-block; width:20px;">B.</span> Carol
                                                    Dweck</li>
                                                <li><span style="display:inline-block; width:20px;">C.</span> Andrew
                                                    Gelman</li>
                                                <li><span style="display:inline-block; width:20px;">D.</span> Timothy
                                                    Bates</li>
                                                <li><span style="display:inline-block; width:20px;">E.</span> David
                                                    Yeager and Gregory Walton</li>
                                            </ul>

                                        </div>

                                    </div>

                                    <br>


                                    <div style="margin-top:20px;font-weight:500; font-family:Arial,sans-serif;">

                                        <!-- Q17 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">17.</strong>

                                            The methodology behind the growth mindset studies was not strict enough.
                                            <select name="q17"
                                                style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                                <option value="">17</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q18 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">18.</strong>

                                            The idea of the growth mindset has been incorrectly interpreted. <select
                                                name="q18"
                                                style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                                <option value="">18</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q19 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">19.</strong>

                                            Intellectual ability is an unchangeable feature of each individual.<select
                                                name="q19"
                                                style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                                <option value="">19</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q20 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">20.</strong>

                                            The growth mindset should be promoted without students being aware of it.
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

                                        <!-- Q21 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">21.</strong>

                                            The growth mindset is not simply about boosting students' morale. <select
                                                name="q21"
                                                style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                                <option value="">21</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                        <!-- Q22 -->
                                        <div class="q-line"
                                            style="background:#fff;border-radius:8px;line-height:1.6;font-family:Arial,sans-serif;">
                                            <strong style="margin-right:8px; color:#333;">22.</strong>

                                            Research shows that the growth mindset has no effect on academic
                                            achievement. <select name="q22"
                                                style="padding:6px 18px 6px 10px; margin-left:6px; border:1px solid #ccc; border-radius:6px; background:#fff; font-size:14px; cursor:pointer; outline:none;">
                                                <option value="">22</option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                                <option value="D">D</option>
                                                <option value="E">E</option>
                                            </select>
                                        </div>

                                    </div>
                                </div>


                            </div>

                            <div class="questions-section">


                                <h2 class="questions-title">Questions 23-26</h2>

                                <p style="margin-bottom: 10px;">Do the following statements agree with the claims of
                                    the writer in Reading Passage 2?</p>
                                <p style="margin-bottom: 10px;">In boxes 23-26 on your answer sheet,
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

                                    <div class="mc-question" id="field-q23">
                                        <p class=""><span style="font-weight:700;">23. </span>
                                            Dweck has handled criticisms of her work in an admirable way.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q23" value="YES">YES</label>
                                            <label style="display:none;"><input type="radio" name="q23"
                                                    value="" checked></label>
                                            <label><input type="radio" name="q23" value="NO">NO</label>
                                            <label><input type="radio" name="q23" value="NOT GIVEN">NOT
                                                GIVEN</label>
                                        </div>
                                    </div>

                                    <div class="mc-question" id="field-q24">
                                        <p class=""><span style="font-weight:700;">24. </span>
                                            Students' self-perception is a more effective driver of self-confidence than
                                            actual achievement is.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q24" value="YES">YES</label>
                                            <label style="display:none;"><input type="radio" name="q24"
                                                    value="" checked></label>
                                            <label><input type="radio" name="q24" value="NO">NO</label>
                                            <label><input type="radio" name="q24" value="NOT GIVEN">NOT
                                                GIVEN</label>
                                        </div>
                                    </div>

                                    <div class="mc-question" id="field-q25">
                                        <p class=""><span style="font-weight:700;">25. </span>
                                            Recent evidence about growth mindset interventions has attracted unfair
                                            coverage in the media.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q25" value="YES">YES</label>
                                            <label style="display:none;"><input type="radio" name="q25"
                                                    value="" checked></label>
                                            <label><input type="radio" name="q25" value="NO">NO</label>
                                            <label><input type="radio" name="q25" value="NOT GIVEN">NOT
                                                GIVEN</label>
                                        </div>
                                    </div>

                                    <div class="mc-question" id="field-q26">
                                        <p class=""><span style="font-weight:700;">26. </span>
                                            Deliberate attempts to encourage students to strive for high achievement may
                                            have a negative effect.
                                        </p>
                                        <div class="mc-options">
                                            <label><input type="radio" name="q26" value="YES">YES</label>
                                            <label style="display:none;"><input type="radio" name="q26"
                                                    value="" checked></label>
                                            <label><input type="radio" name="q26" value="NO">NO</label>
                                            <label><input type="radio" name="q26" value="NOT GIVEN">NOT
                                                GIVEN</label>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>




                    </div>


                </div><!-- end questions-wrapper -->
                <div class="part-content" data-part="3">
                    <div class="questions-section">


                        <h2 class="questions-title">Questions 27-30</h2>

                        <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the writer
                            in Reading Passage 3?</p>
                        <p style="margin-bottom: 10px;">In boxes 27-30 on your answer sheet,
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

                            <div class="mc-question" id="field-q27">
                                <p class=""><span style="font-weight:700;">27. </span>
                                    Wegener's ideas about continental drift were widely disputed while he was alive.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q27" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q27" value=""
                                            checked></label>
                                    <label><input type="radio" name="q27" value="NO">NO</label>
                                    <label><input type="radio" name="q27" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q28">
                                <p class=""><span style="font-weight:700;">28. </span>
                                    The idea that the continents remained fixed in place was defended in a number of
                                    respected scientific publications.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q28" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q28" value=""
                                            checked></label>
                                    <label><input type="radio" name="q28" value="NO">NO</label>
                                    <label><input type="radio" name="q28" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q29">
                                <p class=""><span style="font-weight:700;">29. </span>
                                    Wegener relied on a limited range of scientific fields to support his theory of
                                    continental drift.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q29" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q29" value=""
                                            checked></label>
                                    <label><input type="radio" name="q29" value="NO">NO</label>
                                    <label><input type="radio" name="q29" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                            <div class="mc-question" id="field-q30">
                                <p class=""><span style="font-weight:700;">30. </span>
                                    The similarities between Wegener's theory of continental drift and modern-day plate
                                    tectonics are enormous.
                                </p>
                                <div class="mc-options">
                                    <label><input type="radio" name="q30" value="YES">YES</label>
                                    <label style="display:none;"><input type="radio" name="q30" value=""
                                            checked></label>
                                    <label><input type="radio" name="q30" value="NO">NO</label>
                                    <label><input type="radio" name="q30" value="NOT GIVEN">NOT GIVEN</label>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="questions-section">

                        <h2 class="questions-title">Questions 31-36</h2>
                        <p class="instructions">Complete the summary using the list of words or phrases below.</p>

                        <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,
                            <strong>A-j</strong>, in boxes 31-36 on your answer sheet.
                            <strong> 31-36</strong>.
                        </p>


                        <div style="margin-top:20px; font-family:Arial,sans-serif; text-align:center;">

                            <div
                                style="display:inline-block; border:1px solid #ccc; padding:12px 20px; text-align:left; border-radius:10px;">

                                <h3 style="margin:0 0 10px 0; text-align:center;">List of Categories</h3>

                                <ul style="list-style:none; padding:0; margin:0; line-height:1.8;">
                                    <li><span style="display:inline-block; width:20px;">A.</span> modest fame</li>
                                    <li><span style="display:inline-block; width:20px;">B.</span> vast range</li>
                                    <li><span style="display:inline-block; width:20px;">C.</span> record-breaking
                                        achievement</li>
                                    <li><span style="display:inline-block; width:20px;">D.</span> research methods</li>
                                    <li><span style="display:inline-block; width:20px;">E.</span> select group</li>
                                    <li><span style="display:inline-block; width:20px;">F.</span> professional
                                        interests</li>
                                    <li><span style="display:inline-block; width:20px;">G.</span> scientific debate
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">H.</span> hazardous exploration
                                    </li>
                                    <li><span style="display:inline-block; width:20px;">I.</span> biographer's
                                        perspective</li>
                                    <li><span style="display:inline-block; width:20px;">J.</span> narrow investigation
                                    </li>
                                </ul>

                            </div>

                        </div>

                        <br>

                        <div
                            style="border-radius:8px; padding:0px; line-height:2.5; font-family:Arial; font-size:15.5px; color:black;">

                            <h3 style="text-align:center; margin:15px 0 20px; font-weight:600; letter-spacing:0.3px;">
                                Wegener's life and work
                            </h3>

                            One of the remarkable things about Wegener from a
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

                            is that although he proposed a theory of continental drift, he was not a geologist. His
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
                                <option>J</option>
                            </select>

                            were limited to atmospheric physics. However, at the time he proposed his theory of
                            continental drift in 1912, he was already a person of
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
                                <option>J</option>
                            </select>.

                            Six years previously, there had been his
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
                                <option>J</option>
                            </select>

                            of 52 hours in a hot-air balloon, followed by his well-publicised but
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
                                <option>J</option>
                            </select>

                            of Greenland's coast. With the publication of his textbook on thermodynamics, he had also
                            come to the attention of a
                            <span
                                style="display:inline-block; width:20px; height:20px; border:1px solid #444; border-radius:50%;
        text-align:center; line-height:20px; font-size:12px; margin:0 3px;">36</span>
                            <select name="q36"
                                style="padding:4px 8px; margin:0 3px; border:1px solid #bbb; border-radius:4px; font-size:14px;">
                                <option value="">36</option>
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

                            of German scientists.

                        </div>
                    </div>
                    <div class="questions-section">
                        <h2 class="questions-title">Questions 37-40</h2>
                        <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                        <div style="margin-top:20px; font-family:Arial,sans-serif;">
                            <!-- Q37 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    37. What is Mott T Greene doing in the fifth paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="A"> A.
                                        describing what motivated him to write the book
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="B"> B.
                                        explaining why it is desirable to read the whole book
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="C"> C.
                                        suggesting why Wegener pursued so many different careers
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q37" value="D"> D.
                                        indicating what aspects of Wegener's life interested him most
                                    </label>
                                        <input type="radio" name="q37" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q38 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    38. What is said about Wegener in the sixth paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="A"> A.
                                        He was not a particularly ambitious person.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="B"> B.
                                        He kept a record of all his scientific observations.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="C"> C.
                                        He did not adopt many of the scientific practices of the time.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q38" value="D"> D.
                                        He enjoyed discussing new discoveries with other scientists.
                                    </label>
                                        <input type="radio" name="q38" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q39 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    39. What does Greene say about some other famous scientists?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="A"> A.
                                        Their published works had a greater impact than Wegener's did.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="B"> B.
                                        They had fewer doubts about their scientific ideas than Wegener did.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="C"> C.
                                        Their scientific ideas were more controversial than Wegener's
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q39" value="D"> D.
                                        They are easier subjects to write about than Wegener.
                                    </label>
                                        <input type="radio" name="q39" value="" style="display: none;"
                                            checked>
                                </div>
                            </div>

                            <!-- Q40 -->
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 500; margin-bottom: 15px;">
                                    40. What is Greene's main point in the final paragraph?
                                </p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="A"> A.
                                        It is not enough in life to have good intentions.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="B"> B.
                                        People need to plan carefully if they want to succeed.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="C"> C.
                                        People have little control over many aspects of their lives.
                                    </label>

                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" name="q40" value="D"> D.
                                        It is important that people ensure they have the freedom to act.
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
            ["q10a", "q11a"],
            ["q10b", "q11b"],
            ["q10c", "q11c"],
            ["q10d", "q11d"],
            ["q10e", "q11e"],
            ["q12a", "q13a"],
            ["q12b", "q13b"],
            ["q12c", "q13c"],
            ["q12d", "q13d"],
            ["q12e", "q13e"]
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
        limitCheckboxSelection("q11-options", 2);
        limitCheckboxSelection("q13-options", 2);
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
