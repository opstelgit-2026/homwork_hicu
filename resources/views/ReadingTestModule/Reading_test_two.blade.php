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
            font-weight: 700;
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


                        <div class="passage-title">The Industrial Revolution in Britain</div>
                        <div class="passage-text">

                            <p>The Industrial Revolution began in Britain in the mid-1700s and by the 1830s and 1840s
                                had spread to many other parts of the world, including the United States.In Britain, it
                                was a period when a largely rural, agrarian* society was transformed into an
                                industrialised, urban one.Goods that had once been crafted by hand started to be
                                produced in mass quantities by machines in factories, thanks to the invention of steam
                                power and the introduction of new machines and manufacturing techniques in textiles,
                                iron-making and other industries.</p>

                            <p>The foundations of the Industrial Revolution date back to the early 1700s, when the
                                English inventor Thomas Newcomen designed the first modern steam engine.Called the
                                "atmospheric steam engine", Newcomen's invention was originally used to power machines
                                that pumped water out of mines.In the 1760s, the Scottish engineer James Watt started to
                                adapt one of Newcomen's models, and succeeded in making it far more efficient.Watt later
                                worked with the English manufacturer Matthew Boulton to invent a new steam engine driven
                                by both the forward and backward strokes of the piston, while the gear mechanism it was
                                connected to produced rotary motion.It was a key innovation that would allow steam power
                                to spread across British industries</p>

                            <p>The demand for coal, which was a relatively cheap energy source, grew rapidly during the
                                Industrial Revolution, as it was needed to run not only the factories used to produce
                                manufactured goods, but also steam-powered transportation.In the early 1800s, the
                                English engineer Richard Trevithick built a steam-powered locomotive, and by 1830 goods
                                and passengers were being transported between the industrial centres of Manchester and
                                Liverpool.In addition, steam-powered boats and ships were widely used to carry goods
                                along Britain's canals as well as across the Atlantic</p>

                            <p>Britain had produced textiles like wool, linen and cotton, for hundreds of years, but
                                prior to the Industrial Revolution, the British textile business was a true "cottage
                                industry", with the work performed in small workshops or even homes by individual
                                spinners, weavers and dyers.Starting in the mid-1700s, innovations like the spinning
                                jenny and the power loom made weaving cloth and spinning yarn and thread much
                                easier.With these machines, relatively little labour was required to produce cloth, and
                                the new, mechanised textile factories that opened around the country were quickly able
                                to meet customer demand for cloth both at home and abroad.
                            </p>

                            <p>The British iron industry also underwent major change as it adopted new innovations.Chief
                                among the new techniques was the smelting of iron ore with coke (a material made by
                                heating coal) instead of the traditional charcoal.This method was cheaper and produced
                                metals that were of a higher quality, enabling Britain's iron and steel production to
                                expand in response to demand created by the Napoleonic Wars (1803-15) and the expansion
                                of the railways from the 1830s</p>

                            <p>The latter part of the Industrial Revolution also saw key advances in communication
                                methods, as people increasingly saw the need to communicate efficiently over long
                                distances.In 1837, British inventors William Cooke and Charles Wheatstone patented the
                                first commercial telegraphy system.In the 1830s and 1840s, Samuel Morse and other
                                inventors worked on their own versions in the United States.Cooke and Wheatstone's
                                system was soon used for railway signalling in the UK.As the speed of the new
                                locomotives increased, it was essential to have a fast and effective means of avoiding
                                collisions.</p>

                            <p>The impact of the Industrial Revolution on people's lives was immense.Although many
                                people in Britain had begun moving to the cities from rural areas before the Industrial
                                Revolution, this accelerated dramatically with industrialisation, as the rise of large
                                factories turned smaller towns into major cities in just a few decades.This rapid
                                urbanisation brought significant challenges, as overcrowded cities suffered from
                                pollution and inadequate sanitation.</p>

                            <p>Although industrialisation increased the country's economic output overall and improved
                                the standard of living for the middle and upper classes, many poor people continued to
                                struggle.Factory workers had to work long hours in dangerous conditions for extremely
                                low wages.These conditions along with the rapid pace of change fuelled opposition to
                                industrialisation.A group of British workers who became known as "Luddites" were British
                                weavers and textile workers who objected to the increased use of mechanised looms and
                                knitting frames.Many had spent years learning their craft, and they feared that
                                unskilled machine operators were robbing them of their livelihood.A few desperate
                                weavers began breaking into factories and smashing textile machines.They called
                                themselves Luddites after Ned Ludd, a young apprentice who was rumoured to have wrecked
                                a textile machine in 1779.</p>

                            <p>The first major instances of machine breaking took place in 1811 in the city of
                                Nottingham, and the practice soon spread across the country.Machine-breaking Luddites
                                attacked and burned factories, and in some cases they even exchanged gunfire with
                                company guards and soldiers.The workers wanted employers to stop installing new
                                machinery, but the British government responded to the uprisings by making
                                machine-breaking punishable by death.The unrest finally reached its peak in April 1812,
                                when a few Luddites were shot during an attack on a mill near Huddersfield.In the days
                                that followed, other Luddites were arrested, and dozens were hanged or transported to
                                Australia.By 1813, the Luddite resistance had all but vanished.</p>
                            <hr>
                            <h3>Glossary</h3>
                            <p>* agrarian: relating to the land, especially the use of land for farming</p>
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
                        <div class="passage-title">Athletes and stress</div>
                        {{-- <p style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                        Athletes and stress</p> --}}
                        <div class="passage-text">
                            <br>
                            <h3>A</h3>
                            <p>It isn't easy being a professional athlete.Not only are the physical demands greater than
                                most people could handle, athletes also face intense psychological pressure during
                                competition.This is something that British tennis player Emma Raducanu wrote about on
                                social media following her withdrawal from the 2021 Wimbledon tournament.Though the
                                young player had been doing well in the tournament, she began having difficulty
                                regulating her breathing and heart rate during a match, which she later attributed to
                                "the accumulation of the excitement and the buzz".</p>
                            <h3>B</h3>
                            <p>For athletes, some level of performance stress is almost unavoidable.But there are many
                                different factors that dictate just how people's minds and bodies respond to stressful
                                events.Typically, stress is the result of an exchange between two factors: demands and
                                resources.An athlete may feel stressed about an event if they feel the demands on them
                                are greater than they can handle.These demands include the high level of physical and
                                mental effort required to succeed, and also the athlete's concerns about the difficulty
                                of the event, their chance of succeeding, and any potential dangers such as
                                injury.Resources, on the other hand, are a person's ability to cope with these
                                demands.These include factors such as the competitor's degree of confidence, how much
                                they believe they can control the situation's outcome, and whether they're looking
                                forward to the event or not.</p>
                            <h3>C</h3>
                            <p>Each new demand or change in circumstances affects whether a person responds positively
                                or negatively to stress.Typically, the more resources a person feels they have in
                                handling the situation, the more positive their stress response.This positive stress
                                response is called a challenge state.But should the person feel there are too many
                                demands placed on them, the more likely they are to experience a negative stress
                                response - known as a threat state.Research shows that the challenge states lead to good
                                performance, while threat states lead to poorer performance.So, in Emma Raducanu's case,
                                a much larger audience, higher expectations and facing a more skilful opponent, may all
                                have led her to feel there were greater demands being placed on her at Wimbledon - but
                                she didn't have the resources to tackle them.This led to her experiencing a threat
                                response.</p>
                            <h3>D</h3>
                            <p>Our challenge and threat responses essentially influence how our body responds to
                                stressful situations, as both affect the production of adrenaline and cortisol - also
                                known as "stress hormones".During a challenge state, adrenaline increases the amount of
                                blood pumped from the heart and expands the blood vessels, which allows more energy to
                                be delivered to the muscles and brain.This increase of blood and decrease of pressure in
                                the blood vessels has been consistently related to superior sport performance in
                                everything from cricket batting, to golf putting and football penalty taking.But during
                                a threat state, cortisol inhibits the positive effect of adrenaline, resulting in
                                tighter blood vessels, higher blood pressure, slower psychological responses, and a
                                faster heart rate.In short, a threat state makes people more anxious - they make worse
                                decisions and perform more poorly.In tennis players, cortisol has been associated with
                                more unsuccessful serves and greater anxiety.</p>
                            <h3>E</h3>
                            <p>That said, anxiety is also a common experience for athletes when they're under
                                pressure.Anxiety can increase heart rate and perspiration, cause heart palpitations,
                                muscle tremors and shortness of breath, as well as headaches, nausea, stomach pain,
                                weakness and a desire to escape in more extreme cases.Anxiety can also reduce
                                concentration and self-control and cause overthinking.The intensity with which a person
                                experiences anxiety depends on the demands and resources they have.Anxiety may also
                                manifest itself in the form of excitement or nervousness depending on the stress
                                response.Negative stress responses can be damaging to both physical and mental health -
                                and repeated episodes of anxiety coupled with negative responses can increase risk of
                                heart disease and depression.</p>
                            <h3>F</h3>
                            <p>But there are many ways athletes can ensure they respond positively under
                                pressure.Positive stress responses can be promoted through the language that they and
                                others - such as coaches or parents - use.Psychologists can also help athletes change
                                how they see their physiological responses - such as helping them see a higher heart
                                rate as excitement, rather than nerves.Developing psychological skills, such as
                                visualisation, can also help decrease physiological responses to threat.Visualisation
                                may involve the athlete recreating a mental picture of a time when they performed well,
                                or picturing themselves doing well in the future.This can help create a feeling of
                                control over the stressful event.Recreating competitive pressure during training can
                                also help athletes learn how to deal with stress.An example of this might be scoring
                                athletes against their peers to create a sense of competition.This would increase the
                                demands which players experience compared to a normal training session, while still
                                allowing them to practise coping with stress.</p>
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


                                <div class="passage-title">An inquiry into the existence of the gifted child</div>

                                <div class="passage-text">

                                    <p>Let us start by looking at a modern "genius", Maryam Mirzakhani, who died at the
                                        early age of 40.She was the only woman to win the Fields Medal - the
                                        mathematical equivalent of a Nobel prize.It would be easy to assume that someone
                                        as special as Mirzakhani must have been one of those "gifted" children, those
                                        who have an extraordinary ability in a specific sphere of activity or
                                        knowledge.But look closer and a different story emerges.Mirzakhani was born in
                                        Tehran, Iran.She went to a highly selective girls' school but maths wasn't her
                                        interest - reading was.She loved novels and would read anything she could lay
                                        her hands on.As for maths, she did rather poorly at it for the first couple of
                                        years in her middle school, but became interested when her elder brother told
                                        her about what he'd learned.He shared a famous maths problem from a magazine
                                        that fascinated her - and she was hooked.</p>

                                    <p>In adult life it is clear that she was curious, excited by what she did and also
                                        resolute in the face of setbacks.One of her comments sums it up."Of course, the
                                        most rewarding part is the 'Aha' moment, the excitement of discovery and
                                        enjoyment of understanding something new...But most of the time, doing
                                        mathematics for me is like being on a long hike with no trail and no end in
                                        sight."That trail took her to the heights of original research into mathematics.
                                    </p>

                                    <p>Is her background unusual?Apparently not.Most Nobel prize winners were
                                        unexceptional in childhood.Einstein was slow to talk as a baby.He failed the
                                        general part of the entry test to Zurich Polytechnic - though they let him in
                                        because of high physics and maths scores.He struggled at work initially, but he
                                        kept plugging away and eventually rewrote the laws of Newtonian mechanics with
                                        his theory of relativity.
                                    </p>

                                    <p>There has been a considerable amount of research on high performance over the
                                        last century that suggests it goes way beyond tested intelligence.On top of
                                        that, research is clear that brains are flexible, new neural pathways can be
                                        created, and IQ isn't fixed.For example, just because you can read stories with
                                        hundreds of pages at the age of five doesn't mean you will still be ahead of
                                        your contemporaries in your teens.
                                    </p>

                                    <p>While the jury is out on giftedness being innate and other factors potentially
                                        making the difference, what is certain is that the behaviours associated with
                                        high levels of performance are replicable and most can be taught - even traits
                                        such as curiosity.</p>

                                    <p>
                                        According to my colleague Prof Deborah Eyre, with whom I've collaborated on the
                                        book Great Minds and How to Grow Them, the latest neuroscience and psychological
                                        research suggests most individuals can reach levels of performance associated in
                                        school with the gifted and talented.However, they must be taught the right
                                        attitudes and approaches to their learning and develop the attributes of high
                                        performers - curiosity, persistence and hard work, for example - an approach
                                        Eyre calls "high performance learning".Critically, they need the right support
                                        in developing those approaches at home as well as at school.
                                    </p>

                                    <p>Prof Anders Ericsson, an eminent education psychologist at Florida State
                                        University, US, is the co-author of Peak: Secrets from the New Science of
                                        Expertise.After research going back to 1980 into diverse achievements, from
                                        music to memory to sport, he doesn't think unique and innate talents are at the
                                        heart of performance.Deliberate practice, that stretches you every step of the
                                        way, and around 10,000 hours of it, is what produces the goods.It's not a magic
                                        number - the highest performers move on to doing a whole lot more, of
                                        course.Ericsson's memory research is particularly interesting because random
                                        students, trained in memory techniques for the study, went on to outperform
                                        others thought to have innately superior memories - those who you might call
                                        gifted.</p>

                                    <p>But it is perhaps the work of Benjamin Bloom, another distinguished American
                                        educationist working in the 1980s, that gives the most pause for thought.Bloom's
                                        team looked at a group of extraordinarily high achieving people in disciplines
                                        as varied as ballet, swimming, piano, tennis, maths, sculpture and neurology.He
                                        found a pattern of parents encouraging and supporting their children, often in
                                        areas they enjoyed themselves.Bloom's outstanding people had worked very hard
                                        and consistently at something they had become hooked on when at a young age, and
                                        their parents all emerged as having strong work ethics themselves.
                                    </p>
                                    <p>
                                        Eyre says we know how high performers learn.From that she has developed a high
                                        performing learning approach.She is working on this with a group of schools,
                                        both in Britain and abroad.Some spin-off research, which looked in detail at 24
                                        of the 3,000 children being studied who were succeeding despite difficult
                                        circumstances, found something remarkable.Half were getting free school meals
                                        because of poverty, more than half were living with a single parent, and four in
                                        five were living in disadvantaged areas.Interviews uncovered strong evidence of
                                        an adult or adults in the child's life who valued and supported education,
                                        either in the immediate or extended family or in the child's wider
                                        community.Children talked about the need to work hard at school, to listen in
                                        class and keep trying.
                                    </p>
                                    <p>
                                        Let us end with Einstein, the epitome of a genius.He clearly had curiosity,
                                        character and determination.He struggled against rejection in early life but was
                                        undeterred.Did he think he was a genius or even gifted?He once wrote: "It's not
                                        that I'm so smart, it's just that I stay with problems longer.Most people say it
                                        is the intellect which makes a great scientist.They are wrong: it is character."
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
                            <p class="instructions">Complete the notes below.</p>
                            <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each
                                answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>1-7</strong> on your answer
                                sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">The
                                tennis racket and how it has changed</div>


                            <div style="margin-top:20px;">
                                <label class="section-title">
                                    <strong>Steam power</strong>
                                </label>
                                <ul>
                                    <div class="form-field">
                                        &nbsp;&nbsp;<label>Newcomen's steam engine was used in mines to remove water.
                                        </label>
                                    </div>
                                    <div class="form-field" id="field-q1">
                                        &nbsp;&nbsp;<label>In Watt and Boulton's steam engine, the movement of the
                                            <strong>1</strong><input type="text" id="q1" name="q1"
                                                class="answer-box"> was linked to a gear system.</label>
                                    </div>

                                    <div class="form-field" id="field-q2">
                                        &nbsp;&nbsp;<label>A greater supply of
                                            &nbsp;<strong>2</strong><input type="text" id="q2" name="q2"
                                                class="answer-box">was required to power steam engines.</label>
                                    </div>
                                </ul>
                                <label class="section-title">
                                    <strong>Textile industry</strong>
                                </label>
                                <ul>
                                    <div class="form-field" id="field-q3">
                                        &nbsp;&nbsp;<label>Before the Industrial Revolution, spinners and weavers worked
                                            at home and in
                                            <strong>3</strong><input type="text" id="q3" name="q3"
                                                class="answer-box">.</label>
                                    </div>


                                    <div class="form-field" id="field-q4">
                                        &nbsp;&nbsp;<label>Not as much
                                            &nbsp;<strong>4</strong><input type="text" id="q4" name="q4"
                                                class="answer-box">was needed to produce cloth once the spinning jenny
                                            and
                                            power loom were invented.</label>
                                    </div>
                                </ul>
                                <label class="section-title">
                                    <strong>Iron industry</strong>
                                </label>
                                <ul>
                                    <div class="form-field" id="field-q5">
                                        &nbsp;&nbsp;<label>Smelting of iron ore with coke resulted in material that was
                                            better
                                            <strong>5</strong><input type="text" id="q5" name="q5"
                                                class="answer-box">.</label>
                                    </div>
                                    <div class="form-field" id="field-q6">
                                        &nbsp;&nbsp;<label>Demand for iron increased with the growth of the
                                            <strong>6</strong><input type="text" id="q6" name="q6"
                                                class="answer-box">.</label>
                                    </div>
                                </ul>
                                <label class="section-title">
                                    <strong>Communications</strong>
                                </label>
                                <ul>
                                    <div class="form-field" id="field-q7">
                                        &nbsp;&nbsp;<label>Cooke and Wheatstone patented the first telegraphy system.
                                        </label>
                                    </div>
                                    <div class="form-field" id="field-q7">
                                        &nbsp;&nbsp;<label>The telegraphy system was used to prevent locomotives
                                            colliding.
                                        </label>
                                    </div>
                                </ul>
                                <strong>Urbanisation</strong>
                                </label>
                                <ul>
                                    <div class="form-field" id="field-q7">
                                        &nbsp;&nbsp;<label>Small towns turned into cities very quickly..
                                        </label>
                                    </div>
                                    <div class="form-field" id="field-q7">
                                        &nbsp;&nbsp;<label>The new cities were dirty, crowded and lacked sufficient
                                            <strong>7</strong><input type="text" id="q7" name="q7"
                                                class="answer-box"></label>
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 8–13</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 8-13 on your answer sheet, choose.</p>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span>if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if there is no information on
                                this</p>
                            <br>

                            <div style="margin-top:20px;">
                                <div class="mc-question" id="field-q1">
                                    <p class="q-text"><span style="font-weight:700;">8.</span> &nbsp; Britain's canal
                                        network grew rapidly so that more goods could be transported around the country.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q8" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q8"
                                                value="" checked></label>
                                        <label><input type="radio" name="q8" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q8" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q2">
                                    <p class="q-text"><span style="font-weight:700;">9.</span> &nbsp; Costs in the
                                        iron industry rose when the technique of smelting iron ore with cokewas
                                        introduced.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q9" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q9"
                                                value="" checked></label>
                                        <label><input type="radio" name="q9" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q9" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q3">
                                    <p class="q-text"><span style="font-weight:700;">10.</span> &nbsp; Samuel Morse's
                                        communication system was more reliable than that developed by William Cooke and
                                        Charles Wheatstone.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q10" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q10"
                                                value="" checked></label>
                                        <label><input type="radio" name="q10" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q10" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q4">
                                    <p class="q-text"><span style="font-weight:700;">11.</span> &nbsp; The economic
                                        benefits of industrialisation were limited to certain sectors of society.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q11" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q11"
                                                value="" checked></label>
                                        <label><input type="radio" name="q11" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q11" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q5">
                                    <p class="q-text"><span style="font-weight:700;">12.</span> &nbsp;Some skilled
                                        weavers believed that the introduction of the new textile machines would lead to
                                        job losses.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q12" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q12"
                                                value="" checked></label>
                                        <label><input type="radio" name="q12" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q12" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q6">
                                    <p class="q-text"><span style="font-weight:700;">13.</span> &nbsp;There was some
                                        sympathy among local people for the Luddites who were arrested near
                                        Huddersfield.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q13" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q13"
                                                value="" checked></label>
                                        <label><input type="radio" name="q13" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q13" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-18</h2>
                            <p class="instructions">Reading Passage 2 has seven paragraphs, A-G?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter,<strong>
                                    A-F</strong>,in boxes
                                <strong>14-18</strong> on your answer sheet.?
                            </p>
                            <p style="font-size: 16px;margin-bottom: 10px;"> <strong>NB</strong> You may use any letter
                                more than once.</p>

                            <div style="margin-top:30px;">
                                <div class="tf-question" id="field-q14">
                                    <p class="q-text"><strong>14</strong> &nbsp; reference to two chemical compounds
                                        which impact on performance.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q14" value="A">A</label>
                                        <label style="display: none;"><input type="radio" name="q14"
                                                value="" checked></label>
                                        <label><input type="radio" name="q14" value="B">B</label>
                                        <label><input type="radio" name="q14" value="C">C</label>
                                        <label><input type="radio" name="q14" value="D">D</label>
                                        <label><input type="radio" name="q14" value="E">E</label>
                                        <label><input type="radio" name="q14" value="F">F</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q15">
                                    <p class="q-text"><strong>15</strong> &nbsp; examples of strategies for minimising
                                        the effects of stress.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q15" value="A">A</label>
                                        <label><input type="radio" name="q15" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q15"
                                                value="" checked></label>
                                        <label><input type="radio" name="q15" value="C">C</label>
                                        <label><input type="radio" name="q15" value="D">D</label>
                                        <label><input type="radio" name="q15" value="E">E</label>
                                        <label><input type="radio" name="q15" value="F">F</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q16">
                                    <p class="q-text"><strong>16</strong> &nbsp; how a sportsperson accounted for their
                                        own experience of stress.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q16" value="A">A</label>
                                        <label><input type="radio" name="q16" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q16"
                                                value="" checked></label>
                                        <label><input type="radio" name="q16" value="C">C</label>
                                        <label><input type="radio" name="q16" value="D">D</label>
                                        <label><input type="radio" name="q16" value="E">E</label>
                                        <label><input type="radio" name="q16" value="F">F</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q17">
                                    <p class="q-text"><strong>17</strong> &nbsp; study results indicating links between
                                        stress responses and performance.</p>
                                    <div class="tf-options">
                                        <label><input type="radio" name="q17" value="A">A</label>
                                        <label><input type="radio" name="q17" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q17"
                                                value="" checked></label>
                                        <label><input type="radio" name="q17" value="C">C</label>
                                        <label><input type="radio" name="q17" value="D">D</label>
                                        <label><input type="radio" name="q17" value="E">E</label>
                                        <label><input type="radio" name="q17" value="F">F</label>

                                    </div>
                                </div>
                                <div class="tf-question" id="field-q18">
                                    <p class="q-text"><strong>18</strong> &nbsp; mention of people who can influence
                                        how athletes perceive their stress responses.
                                    <div class="tf-options">
                                        <label><input type="radio" name="q18" value="A">A</label>
                                        <label><input type="radio" name="q18" value="B">B</label>
                                        <label style="display: none;"><input type="radio" name="q18"
                                                value="" checked></label>
                                        <label><input type="radio" name="q18" value="C">C</label>
                                        <label><input type="radio" name="q18" value="D">D</label>
                                        <label><input type="radio" name="q18" value="E">E</label>
                                        <label><input type="radio" name="q18" value="F">F</label>

                                    </div>
                                </div>
                                <br>
                                <h2 class="questions-title">Questions 19-22</h2>
                                <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY
                                    </strong>
                                    from the passage for each answer</p>
                                <p style="font-size: 16px; margin-bottom: 10px;">Write your answers in boxes
                                    <strong>19-22</strong> on your answer sheet.
                                </p>

                                <div style="margin-top:20px;line-height:1.5;" class="form-field" id="field-q19">
                                    <label>
                                        Performance stress involves many demands on the athlete, for example, coping
                                        with the possible risk of
                                        <strong>19</strong>
                                        <input type="text" id="q19" name="q19" class="answer-box">

                                    </label>
                                </div>

                                <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q20">
                                    <label>
                                        Cortisol can cause tennis players to produce fewer good
                                        <strong>20</strong>
                                        <input type="text" id="q20" name="q20" class="answer-box">

                                    </label>
                                </div>

                                <div style="margin-top:10px;line-height:1.5;" class="form-field" id="field-q21">
                                    <label>
                                        Psychologists can help athletes to view their physiological responses as the
                                        effect of a positive feeling such as
                                        <strong>21</strong>
                                        <input type="text" id="q21" name="q21" class="answer-box">

                                    </label>
                                </div>

                                <div style="margin-top:10px;line-height:1.8;" class="form-field" id="field-q22">
                                    <label>

                                        <strong>22</strong>
                                        <input type="text" id="q22" name="q22" class="answer-box">is an
                                        example of a psychological technique which can reduce an athlete's stress
                                        responses.

                                    </label>
                                </div>


                                <br>

                            </div>
                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 23 and 24</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    23-24. Which TWO facts about Emma Raducanu's withdrawal from the Wimbledon tournament are mentioned in the text?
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

                                        A. the stage at which she dropped out of the tournament.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23b" name="q23" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q24b" name="q24" value="B"
                                            style="display: none;">
                                        B. symptoms of her performance stress at the tournament.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23c" name="q23" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q24c" name="q24" value="C"
                                            style="display: none;">
                                        C. measures which she had taken to manage her stress levels.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23d" name="q23" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q24d" name="q24" value="D"
                                            style="display: none;">
                                        D.aspects of the Wimbledon tournament which increased her stress levels.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23e" name="q23" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q24e" name="q24" value="E"
                                            style="display: none;">
                                        E. reactions to her social media posts about her experience at Wimbledon.
                                    </label>

                                </div>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 25 and 26</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    25-26. Which TWO facts about anxiety are mentioned in Paragraph E of the text?
                                </p>

                                <div id="q26-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q25" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q26" value="" checked
                                            style="display: none;">
                                        A.the factors which determine how severe it may be.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B"
                                            style="display: none;">
                                        B. how long it takes for its effects to become apparent.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C"
                                            style="display: none;">
                                        C. which of its symptoms is most frequently encountered.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D"
                                            style="display: none;">
                                        D. the types of athletes who are most likely to suffer from it.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E"
                                            style="display: none;">
                                        E. the harm that can result if athletes experience it too often.
                                    </label>

                                </div>
                            </div>


                            <br>
                        </div><!-- end Part 2 Questions -->
                    </div><!-- end questions-wrapper -->
                    <div class="part-content" data-part="3">

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 27-32</h2>
                            <p style="margin-bottom: 10px;">Complete the summary using the list of words or phrases
                                below.</p>
                            <p>Choose the correct letter, <strong>A-K</strong>, in boxes <strong>27-32</strong> on your
                                answer sheet.</p>

                            <div style="margin-top:25px;">
                                <div class="option-wrapper">
                                    <div class="option-box">
                                        A. appeal <br>
                                        B. determined <br>
                                        C. intrigued <br>
                                        D. single <br>
                                        E. achievement <br>
                                        F. devoted <br>
                                        G. involved <br>
                                        H. unique <br>
                                        I. innovative <br>
                                        J. satisfaction <br>
                                        K. intent <br>
                                    </div>
                                </div>

                                <h4 style="text-align: center;margin-bottom:25px;">Maryam Mirzakhani</h4>

                                <p class="text">
                                    Maryam Mirzakhani is regarded as
                                    <strong>27</strong>
                                    <select class="select" name="q27" id="q27">
                                        <option value="">27</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    in the field of mathematics because she was the only female holder of the
                                    prestigious Fields Medal-a record that she retained at the time of her death.
                                    However, maths held little <strong>28</strong>
                                    <select class="select" name="q28" id="q28">
                                        <option value="">28</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    for her as a child and in fact her performance was belowaverage until she was
                                </p>

                                <p class="text">
                                    <strong>29</strong>
                                    <select class="select" name="q29" id="q29">
                                        <option value="">29</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    by a difficult puzzle that one of her siblings showed her.
                                    <br>
                                    Later, as a professional mathematician, she had an inquiring mind and proved herself
                                    to be <strong>30</strong>
                                    <select class="select" name="q30" id="q30">
                                        <option value="">30</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    when things did not go smoothly. She said she got the greatest <strong>31</strong>
                                    <select class="select" name="q31" id="q31">
                                        <option value="">31</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    from making ground-breaking discoveries and in fact she was responsible for some
                                    extremely <strong>32</strong>
                                    <select class="select" name="q32" id="q32">
                                        <option value="">32</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>
                                        <option value="G">G</option>
                                        <option value="H">H</option>
                                        <option value="I">I</option>
                                        <option value="J">J</option>
                                        <option value="k">k</option>
                                    </select>
                                    mathematical studies.
                                </p>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 33-37</h2>

                            <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the
                                writer in Reading <strong>Passage 3</strong>?</p>
                            <p style="margin-bottom: 10px;">In boxes <strong>33-37</strong> on your answer sheet,
                                choose.</p>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NO</span>if the statement contradicts the
                                claims of the writer</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if it is impossible to say
                                what the writer thinks about this</p>
                            <br>


                            <div style="margin-top:25px;">
                                <div class="mc-question" id="field-q33">
                                    <p class="q-text"><span style="font-weight:700;">33.</span> &nbsp;Many people who
                                        ended up winning prestigious intellectual prizes only reached an average
                                        standard when young.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q33" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q33"
                                                value="" checked></label>
                                        <label><input type="radio" name="q33" value="NO">NO .</label>
                                        <label><input type="radio" name="q33" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                                <div class="mc-question" id="field-q34">
                                    <p class="q-text"><span style="font-weight:700;">34.</span> &nbsp;Einstein's
                                        failures as a young man were due to his lack of confidence.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q34" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q34"
                                                value="" checked></label>
                                        <label><input type="radio" name="q34" value="NO">NO .</label>
                                        <label><input type="radio" name="q34" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q35">
                                    <p class="q-text"><span style="font-weight:700;">35.</span> &nbsp; It is difficult
                                        to reach agreement on whether some children are actually born gifted.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q35" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q35"
                                                value="" checked></label>
                                        <label><input type="radio" name="q35" value="NO">NO .</label>
                                        <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q36">
                                    <p class="q-text"><span style="font-weight:700;">36.</span> &nbsp; Einstein was
                                        upset by the public's view of his life's work.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q36" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q36"
                                                value="" checked></label>
                                        <label><input type="radio" name="q36" value="NO">NO .</label>
                                        <label><input type="radio" name="q36" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q37">
                                    <p class="q-text"><span style="font-weight:700;">37.</span> &nbsp; Einstein put
                                        his success down to the speed at which he dealt with scientific questions.?</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q37" value="TRUE">TRUE .</label>
                                        <label style="display: none;"><input type="radio" name="q37"
                                                value="" checked></label>
                                        <label><input type="radio" name="q37" value="NO">NO .</label>
                                        <label><input type="radio" name="q37" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>
                            </div>


                        </div><!-- end Part 2 Questions -->
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 38-40</h2>
                            <p>Choose the correct letter,<strong> A, B, C or D.</strong></p>
                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">38.What does Eyre believe is needed
                                    for children to equal 'gifted' standards?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q38a" name="q38" value="A"> A.

                                        strict discipline from the teaching staff.
                                        <input type="radio" name="q38" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q38b" name="q38" value="B"> B.
                                        assistance from their peers in the classroom.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q38c" name="q38" value="C"> C.

                                        the development of a spirit of inquiry towards their studies.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q38d" name="q38" value="D"> D.
                                        the determination to surpass everyone else's achievements.
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">39. What is the result of Ericsson's
                                    research?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q39a" name="q39" value="A"> A.Very
                                        gifted students do not need to work on improving memory skills.
                                        <input type="radio" name="q39" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q39b" name="q39" value="B"> B.
                                        Being born with a special gift is not the key factor in becoming expert.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q39c" name="q39" value="C"> C.
                                        Including time for physical exercise is crucial in raising performance.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q39d" name="q39" value="D"> D.
                                        10,000 hours of relevant and demanding work will create a genius.
                                    </label>
                                </div>
                            </div>

                            <div style="margin-top: 30px;">
                                <p style="font-weight: 600; margin-bottom: 15px;">40. In the penultimate paragraph, it
                                    is stated the key to some deprived children's success is?</p>
                                <div style="margin-left: 30px;">
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q40a" name="q40" value="A"> A.
                                        a regular and nourishing diet at home.
                                        <input type="radio" name="q40" value="" checked
                                            style="display:none;">
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q40b" name="q40" value="B"> B.
                                        explaining how the effects of misinformation have changed over time.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q40c" name="q40" value="C"> C.

                                        a community which has well-funded facilities for learning.
                                    </label>
                                    <label style="display: block; margin-bottom: 8px; cursor: pointer;">
                                        <input type="radio" id="q40d" name="q40" value="D"> D.

                                        the guidance of someone who recognises the benefits of learning.
                                    </label>
                                </div>
                            </div>
                        </div>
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
