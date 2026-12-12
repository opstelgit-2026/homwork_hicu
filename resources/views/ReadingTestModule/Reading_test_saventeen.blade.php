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
                        <div class="passage-title">Nutmeg - a valuable spice</div>
                       
                        <div class="passage-text">
                            <p>The nutmeg tree, Myristica fragrans, is a large evergreen tree native to Southeast Asia. Until the late 18th century, it only grew in one place in the world: a small group of islands in the Banda Sea, part of the Moluccas - or Spice Islands - in northeastern Indonesia. The tree is thickly branched with dense foliage of tough, dark green oval leaves, and produces small, yellow, bell-shaped flowers and pale yellow pear-shaped fruits. The fruit is encased in a fleshy husk. When the fruit is ripe, this husk splits into two halves along a ridge running the length of the fruit. Inside is a purple-brown shiny seed, 2-3 cm long by about 2 cm across, surrounded by a lacy red or crimson covering called an 'aril'. These are the sources of the two spices nutmeg and mace, the former being produced from the dried seed and the latter from the aril.</p>

                            <p>Nutmeg was a highly prized and costly ingredient in European cuisine in the Middle Ages, and was used as a flavouring, medicinal, and preservative agent. Throughout this period, the Arabs were the exclusive importers of the spice to Europe. They sold nutmeg for high prices to merchants based in Venice, but they never revealed the exact location of the source of this extremely valuable commodity. The Arab-Venetian dominance of the trade finally ended in 1512, when the Portuguese reached the Banda Islands and began exploiting its precious resources.</p>

                            <p>Always in danger of competition from neighbouring Spain, the Portuguese began subcontracting their spice distribution to Dutch traders. Profits began to flow into the Netherlands, and the Dutch commercial fleet swiftly grew into one of the largest in the world. The Dutch quietly gained control of most of the shipping and trading of spices in Northern Europe. Then, in 1580, Portugal fell under Spanish rule, and by the end of the 16th century the Dutch found themselves locked out of the market. As prices for pepper, nutmeg, and other spices soared across Europe, they decided to fight back.</p>

                            <p>In 1602, Dutch merchants founded the VOC, a trading corporation better known as the Dutch East India Company. By 1617, the VOC was the richest commercial operation in the world. The company had 50,000 employees worldwide, with a private army of 30,000 men and a fleet of 200 ships. At the same time, thousands of people across Europe were dying of the plague, a highly contagious and deadly disease. Doctors were desperate for a way to stop the spread of this disease, and they decided nutmeg held the cure. Everybody wanted nutmeg, and many were willing to spare no expense to have it. Nutmeg bought for a few pennies in Indonesia could be sold for 68,000 times its original cost on the streets of London. The only problem was the short supply. And that's where the Dutch found their opportunity.</p>

                            <p>The Banda Islands were ruled by local sultans who insisted on maintaining a neutral trading policy towards foreign powers. This allowed them to avoid the presence of Portuguese or Spanish troops on their soil, but it also left them unprotected from other invaders. In 1621, the Dutch arrived and took over. Once securely in control of the Bandas, the Dutch went to work protecting their new investment. They concentrated all nutmeg production into a few easily guarded areas, uprooting and destroying any trees outside the plantation zones. Anyone caught growing a nutmeg seedling or carrying seeds without the proper authority was severely punished. In addition, all exported nutmeg was covered with lime to make sure there was no chance a fertile seed which could be grown elsewhere would leave the islands. There was only one obstacle to Dutch domination. One of the Banda Islands, a sliver of land called Run, only 3 km long by less than 1 km wide, was under the control of the British. After decades of fighting for control of this tiny island, the Dutch and British arrived at a compromise settlement, the Treaty of Breda, in 1667. Intent on securing their hold over every nutmeg-producing island, the Dutch offered a trade: if the British would give them the island of Run, they would in turn give Britain a distant and much less valuable island in North America. The British agreed. That other island was Manhattan, which is how New Amsterdam became New York. The Dutch now had a monopoly over the nutmeg trade which would last for another century.</p>

                            <p>Then, in 1770, a Frenchman named Pierre Poivre successfully smuggled nutmeg plants to safety in Mauritius, an island off the coast of Africa. Some of these were later exported to the Caribbean where they thrived, especially on the island of Grenada. Next, in 1778, a volcanic eruption in the Banda region caused a tsunami that wiped out half the nutmeg groves. Finally, in 1809, the British returned to Indonesia and seized the Banda Islands by force. They returned the islands to the Dutch in 1817, but not before transplanting hundreds of nutmeg seedlings to plantations in several locations across southern Asia. The Dutch nutmeg monopoly was over.</p>

                            <p>Today, nutmeg is grown in Indonesia, the Caribbean, India, Malaysia, Papua New Guinea and Sri Lanka, and world nutmeg production is estimated to average between 10,000 and 12,000 tonnes per year.</p>
                            <hr>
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
                        <div class="passage-title">Driverless cars</div>
                       
                        <div class="passage-text">

                            <h3>A</h3>
                            <p>The automotive sector is well used to adapting to automation in manufacturing. The implementation of robotic car manufacture from the 1970s onwards led to significant cost savings and improvements in the reliability and flexibility of vehicle mass production. A new challenge to vehicle production is now on the horizon and, again, it comes from automation. However, this time it is not to do with the manufacturing process, but with the vehicles themselves.</p>
                            <p>Research projects on vehicle automation are not new. Vehicles with limited self-driving capabilities have been around for more than 50 years, resulting in significant contributions towards driver assistance systems. But since Google announced in 2010 that it had been trialling self-driving cars on the streets of California, progress in this field has quickly gathered pace.</p>

                            <h3>B</h3>
                            <p>There are many reasons why technology is advancing so fast. One frequently cited motive is safety; indeed, research at the UK's Transport Research Laboratory has demonstrated that more than 90 percent of road collisions involve human error as a contributory factor, and it is the primary cause in the vast majority. Automation may help to reduce the incidence of this.</p>
                            <p>Another aim is to free the time people spend driving for other purposes. If the vehicle can do some or all of the driving, it may be possible to be productive, to socialise or simply to relax while automation systems have responsibility for safe control of the vehicle. If the vehicle can do the driving, those who are challenged by existing mobility models - such as older or disabled travellers - may be able to enjoy significantly greater travel autonomy.</p>

                            <h3>C</h3>
                            <p>Beyond these direct benefits, we can consider the wider implications for transport and society, and how manufacturing processes might need to respond as a result. At present, the average car spends more than 90 percent of its life parked. Automation means that initiatives for car-sharing become much more viable, particularly in urban areas with significant travel demand. If a significant proportion of the population choose to use shared automated vehicles, mobility demand can be met by far fewer vehicles.</p>

                            <h3>D</h3>
                            <p>The Massachusetts Institute of Technology investigated automated mobility in Singapore, finding that fewer than 30 percent of the vehicles currently used would be required if fully automated car sharing could be implemented. If this is the case, it might mean that we need to manufacture far fewer vehicles to meet demand. However, the number of trips being taken would probably increase, partly because empty vehicles would have to be moved from one customer to the next.</p>
                            <p>Modelling work by the University of Michigan Transportation Research Institute suggests automated vehicles might reduce vehicle ownership by 43 percent, but that vehicles' average annual mileage would double as a result. As a consequence, each vehicle would be used more intensively, and might need replacing sooner. This faster rate of turnover may mean that vehicle production will not necessarily decrease.</p>

                            <h3>E</h3>
                            <p>Automation may prompt other changes in vehicle manufacture. If we move to a model where consumers are tending not to own a single vehicle but to purchase access to a range of vehicles through a mobility provider, drivers will have the freedom to select one that best suits their needs for a particular journey, rather than making a compromise across all their requirements.</p>
                            <p>Since, for most of the time, most of the seats in most cars are unoccupied, this may boost production of a smaller, more efficient range of vehicles that suit the needs of individuals. Specialised vehicles may then be available for exceptional journeys, such as going on a family camping trip or helping a son or daughter move to university.</p>

                            <h3>F</h3>
                            <p>There are a number of hurdles to overcome in delivering automated vehicles to our roads. These include the technical difficulties in ensuring that the vehicle works reliably in the infinite range of traffic, weather and road situations it might encounter; the regulatory challenges in understanding how liability and enforcement might change when drivers are no longer essential for vehicle operation; and the societal changes that may require for communities to trust and accept automated vehicles as being a valuable part of the mobility landscape.</p>

                            <h3>G</h3>
                            <p>It's clear that there are many challenges that need to be addressed but, through robust and targeted research, these can most probably be conquered within the next 10 years. Mobility will change in such potentially significant ways and in association with so many other technological developments, such as telepresence and virtual reality, that it is hard to make concrete predictions about the future. However, one thing is certain: change is coming, and the need to be flexible in response to this will be vital for those involved in manufacturing the vehicles that will deliver future mobility.</p>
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
                        <div class="passage-title">What is exploration?</div>
                       
                        <div class="passage-text">
                            <p>We are all explorers. Our desire to discover, and then share that new-found knowledge, is part of what makes us human - indeed, this has played an important part in our success as a species. Long before the first caveman slumped down beside the fire and grunted news that there were plenty of wildebeest over yonder, our ancestors had learnt the value of sending out scouts to investigate the unknown. This questing nature of ours undoubtedly helped our species spread around the globe, just as it nowadays no doubt helps the last nomadic Penan maintain their existence in the depleted forests of Borneo, and a visitor negotiate the subways of New York.</p>

                            <p>Over the years, we've come to think of explorers as a peculiar breed - different from the rest of us, different from those of us who are merely 'well travelled', even; and perhaps there is a type of person more suited to seeking out the new, a type of caveman more inclined to risk venturing out. That, however, doesn't take away from the fact that we all have this enquiring instinct, even today; and that in all sorts of professions - whether artist, marine biologist or astronomer - borders of the unknown are being tested each day.</p>

                            <p>Thomas Hardy set some of his novels in Egdon Heath, a fictional area of uncultivated land, and used the landscape to suggest the desires and fears of his characters. He is delving into matters we all recognise because they are common to humanity. This is surely an act of exploration, and into a world as remote as the author chooses. Explorer and travel writer Peter Fleming talks of the moment when the explorer returns to the existence he has left behind with his loved ones. The traveller "who has for weeks or months seen himself only as a puny and irrelevant alien crawling laboriously over a country in which he has no roots and no background, suddenly encounters his other self, a relatively solid figure, with a place in the minds of certain people".</p>

                            <p>In this book about the exploration of the earth's surface, I have confined myself to those whose travels were real and who also aimed at more than personal discovery. But that still left me with another problem: the word 'explorer' has become associated with a past era. We think back to a golden age, as if exploration peaked somehow in the 19th century - as if the process of discovery is now on the decline, though the truth is that we have named only one and a half million of this planet's species, and there may be more than 10 million - and that's not including bacteria. We have studied only 5 percent of the species we know. We have scarcely mapped the ocean floors, and know even less about ourselves; we fully understand the workings of only 10 percent of our brains.</p>

                            <p>Here is how some of today's 'explorers' define the word. Ran Fiennes, dubbed the 'greatest living explorer', said, "An explorer is someone who has done something that no human has done before - and also done something scientifically useful." Chris Bonington, a leading mountaineer, felt exploration was to be found in the act of physically touching the unknown: "You have to have gone somewhere new." Then Robin Hanbury-Tenison, a campaigner on behalf of remote so-called 'tribal' peoples, said, "A traveller simply records information about some far-off world, and reports back; but an explorer 'changes' the world." Wilfred Thesiger, who crossed Arabia's Empty Quarter in 1946, and belongs to an era of unmechanised travel now lost to the rest of us, told me, "If I'd gone across by camel when I could have gone by car, it would have been a stunt," To him, exploration meant bringing back information from a remote place regardless of any great self-discovery.</p>

                            <p>Each definition is slightly different - and tends to reflect the field of endeavour of each pioneer. It was the same whoever I asked: the prominent historian would say exploration was a thing of the past, the cutting-edge scientist would say it was of the present. And so on. They each set their own particular criteria; the common factor in their approach being that they all had, unlike many of us who simply enjoy travel or discovering new things, both a very definite objective from the outset and also a desire to record their findings.</p>

                            <p>I'd best declare my own bias. As a writer, I'm interested in the exploration of ideas. I've done a great many expeditions and each one was unique. I've lived for months alone with isolated groups of people all around the world, even two 'uncontacted tribes'. But none of these things is of the slightest interest to anyone unless, through my books, I've found a new slant, explored a new idea. Why? Because the world has moved on. The time has long passed for the great continental voyages - another walk to the poles, another crossing of the Empty Quarter. We know how the land surface of our planet lies; exploration of it is now down to the details - the habits of microbes, say, or the grazing behaviour of buffalo. Aside from the deep sea and deep underground, it's the era of specialists. However, this is to disregard the role the human mind has in conveying remote places; and this is what interests me: how a fresh interpretation, even of a well-travelled route, can give its readers new insights.</p>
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
                                <h2 class="questions-title">Questions 1–4</h2>
                                <p class="instructions">Complete the notes below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>1-4</strong> on your answer sheet.</p>
                                <br>

                                <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                    <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">The nutmeg tree and fruit</h3>
                                    <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.8;">
                                        <li style="margin-bottom: 12px;">
                                            the leaves of the tree are 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">1</span>
                                            <input type="text" id="q1" name="q1" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                             in shape
                                        </li>
                                        <li style="margin-bottom: 12px;">
                                            the 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">2</span>
                                            <input type="text" id="q2" name="q2" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                             surrounds the fruit and breaks open when the fruit is ripe
                                        </li>
                                        <li style="margin-bottom: 12px;">
                                            the 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">3</span>
                                            <input type="text" id="q3" name="q3" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                             is used to produce the spice nutmeg
                                        </li>
                                        <li style="margin-bottom: 12px;">
                                            the covering known as the aril is used to produce 
                                            <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:12px; margin-left: 5px; margin-right: 5px;">4</span>
                                            <input type="text" id="q4" name="q4" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:15px; width:180px; outline:none;">
                                        </li>
                                        <li style="margin-bottom: 12px;">the tree has yellow flowers and fruit</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="questions-section" style="margin-top: 40px;">
                                <h2 class="questions-title">Questions 5–7</h2>
                                <p class="instructions">Do the following statements agree with the information given in Reading Passage 1?</p>
                                <p class="instructions">In boxes 5-7 on your answer sheet, choose</p>
                                <p class="statement"><span class="highlight">TRUE</span> if the statement agrees with the information</p>
                                <p class="statement"><span class="highlight">FALSE</span> if the statement contradicts the information</p>
                                <p class="statement"><span class="highlight">NOT GIVEN</span> if there is no information on this</p>
                                <br>

                                <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">
                                    <!-- Question 5 -->
                                    <div class="mc-question" style="margin-bottom: 20px;">
                                        <p><strong>5.</strong> In the Middle Ages, most Europeans knew where nutmeg was grown.</p>
                                        <div class="mc-options" style="margin-top: 8px;">
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q5" value="TRUE"> TRUE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q5" value="FALSE"> FALSE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q5" value="NOT GIVEN"> NOT GIVEN</label>
                                            <input type="radio" name="q5" value="" style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 6 -->
                                    <div class="mc-question" style="margin-bottom: 20px;">
                                        <p><strong>6.</strong> The VOC was the world's first major trading company.</p>
                                        <div class="mc-options" style="margin-top: 8px;">
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q6" value="TRUE"> TRUE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q6" value="FALSE"> FALSE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q6" value="NOT GIVEN"> NOT GIVEN</label>
                                            <input type="radio" name="q6" value="" style="display: none;" checked>
                                        </div>
                                    </div>

                                    <!-- Question 7 -->
                                    <div class="mc-question" style="margin-bottom: 20px;">
                                        <p><strong>7.</strong> Following the Treaty of Breda, the Dutch had control of all the islands where nutmeg grew.</p>
                                        <div class="mc-options" style="margin-top: 8px;">
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q7" value="TRUE"> TRUE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q7" value="FALSE"> FALSE</label>
                                            <label style="margin-right: 15px; cursor: pointer;"><input type="radio" name="q7" value="NOT GIVEN"> NOT GIVEN</label>
                                            <input type="radio" name="q7" value="" style="display: none;" checked>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="questions-section" style="margin-top: 40px;">
                                <h2 class="questions-title">Questions 8–13</h2>
                                <p class="instructions">Complete the table below.</p>
                                <p class="instructions">Choose <strong>ONE WORD ONLY</strong> from the passage for each answer.</p>
                                <p class="instructions">Write your answers in boxes <strong>8-13</strong> on your answer sheet.</p>
                                <br>

                                <table class="custom-table" style="width:100%; border-collapse:collapse; font-family:Arial, sans-serif; font-size:14px; line-height:1.6;">
                                    <thead>
                                        <tr>
                                            <th style="border:1px solid #ccc; padding:10px; width:25%; text-align:left; background:#f9f9f9;">Time Period</th>
                                            <th style="border:1px solid #ccc; padding:10px; width:75%; text-align:left; background:#f9f9f9;">Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">Middle Ages</td>
                                            <td style="border:1px solid #ccc; padding:10px;">
                                                Nutmeg was brought to Europe by the 
                                                <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">8</span>
                                                <input type="text" id="q8" name="q8" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">16th century</td>
                                            <td style="border:1px solid #ccc; padding:10px;">European nations took control of the nutmeg trade</td>
                                        </tr>
                                        <tr>
                                            <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">17th century</td>
                                            <td style="border:1px solid #ccc; padding:10px;">
                                                <ul style="list-style-type:disc; margin-left:15px; margin-bottom:5px;">
                                                    <li>
                                                        Demand for nutmeg grew, as it was believed to be effective against the disease known as the 
                                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">9</span>
                                                        <input type="text" id="q9" name="q9" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                    </li>
                                                    <li style="margin-top:5px;">
                                                        <strong>The Dutch</strong>
                                                        <ul style="list-style-type:circle; margin-left:15px; margin-top:5px;">
                                                            <li>took control of the Banda Islands</li>
                                                            <li>restricted nutmeg production to a few areas</li>
                                                            <li>
                                                                put 
                                                                <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">10</span>
                                                                <input type="text" id="q10" name="q10" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                                 on nutmeg to avoid it being cultivated outside the islands
                                                            </li>
                                                            <li>
                                                                finally obtained the island of 
                                                                <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">11</span>
                                                                <input type="text" id="q11" name="q11" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                                 from the British
                                                            </li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">Late 18th century</td>
                                            <td style="border:1px solid #ccc; padding:10px;">
                                                <ul style="list-style-type:disc; margin-left:15px;">
                                                    <li>
                                                        1770 - nutmeg plants were secretly taken to 
                                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">12</span>
                                                        <input type="text" id="q12" name="q12" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                    </li>
                                                    <li style="margin-top:5px;">
                                                        1778 - half the Banda Islands' nutmeg plantations were destroyed by a 
                                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">13</span>
                                                        <input type="text" id="q13" name="q13" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:150px; outline:none;">
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                        </div>
                    </div>
<!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14–18</h2>
                            <p class="instructions">Reading Passage 2 has seven sections, <strong>A-G</strong>.</p>
                            <p class="instructions">Which section contains the following information?</p>
                            <p class="instructions">Choose the correct letter, <strong>A-G</strong>, in boxes 14-18 on your answer sheet.</p>
                            <br>
                            <div style="margin-top:20px;">
                                <!-- Q14 -->
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">14.</strong>
                                    reference to the amount of time when a car is not in use
                                    <select name="q14" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">15.</strong>
                                    mention of several advantages of driverless vehicles for individual road-users
                                    <select name="q15" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">16.</strong>
                                    reference to the opportunity of choosing the most appropriate vehicle for each trip
                                    <select name="q16" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">17.</strong>
                                    an estimate of how long it will take to overcome a number of problems
                                    <select name="q17" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                                <div class="q-line" style="background:#fff; border-radius:8px; line-height:2; font-family:Arial,sans-serif; margin-bottom:10px;">
                                    <strong style="margin-right:0px; color:#333;">18.</strong>
                                    a suggestion that the use of driverless cars may have no effect on the number of vehicles manufactured
                                    <select name="q18" style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px; cursor:pointer; outline:none;">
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
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 19–22</h2>
                            <p class="instructions">Complete the summary below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS</strong> from the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>19-22</strong> on your answer sheet.</p>
                            <br>
                            
                            <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">The impact of driverless cars</h3>
                                <div style="line-height: 1.8;">
                                    <p style="margin-bottom: 12px;">
                                        Figures from the Transport Research Laboratory indicate that most motor accidents are partly due to 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">19</span>
                                        <input type="text" id="q19" name="q19" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:160px; outline:none;">
                                        , so the introduction of driverless vehicles will result in greater safety. In addition to the direct benefits of automation, it may bring other advantages. For example, schemes for 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">20</span>
                                        <input type="text" id="q20" name="q20" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:160px; outline:none;">
                                         will be more workable, especially in towns and cities, resulting in fewer cars on the road.
                                    </p>
                                    <p>
                                        According to the University of Michigan Transportation Research Institute, there could be a 43 percent drop in 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">21</span>
                                        <input type="text" id="q21" name="q21" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:160px; outline:none;">
                                         of cars. However, this would mean that the yearly 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">22</span>
                                        <input type="text" id="q22" name="q22" style="border:none; border-bottom:2px dotted #999; padding:2px 5px; font-size:14px; width:160px; outline:none;">
                                         of each car would, on average, be twice as high as it currently is. This would lead to a higher turnover of vehicles, and therefore no reduction in automotive manufacturing.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 23 and 24</h2>
                            <p class="instructions">Choose <strong>TWO</strong> letters, <strong>A-E</strong>.</p>
                            <p class="instructions" style="font-weight:600; margin-bottom:15px; margin-top: 15px;">
                                23-24 Which TWO benefits of automated vehicles does the writer mention?
                            </p>

                            <div style="margin-top:20px; margin-left: 20px;">
                                <div id="q24-options">
                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23a" name="q23" value="A" class="radio-like">
                                        <input type="checkbox" id="q24a" name="q24" value="A" style="display: none;">
                                        <input type="hidden" name="q23" value="" checked>
                                        <input type="hidden" name="q24" value="" checked>
                                        A. Car travellers could enjoy considerable cost savings.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23b" name="q23" value="B" class="radio-like">
                                        <input type="checkbox" id="q24b" name="q24" value="B" style="display: none;">
                                        B. It would be easier to find parking spaces in urban areas.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23c" name="q23" value="C" class="radio-like">
                                        <input type="checkbox" id="q24c" name="q24" value="C" style="display: none;">
                                        C. Travellers could spend journeys doing something other than driving.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23d" name="q23" value="D" class="radio-like">
                                        <input type="checkbox" id="q24d" name="q24" value="D" style="display: none;">
                                        D. People who find driving physically difficult could travel independently.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23e" name="q23" value="E" class="radio-like">
                                        <input type="checkbox" id="q24e" name="q24" value="E" style="display: none;">
                                        E. A reduction in the number of cars would mean a reduction in pollution.
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 25 and 26</h2>
                            <p class="instructions">Choose <strong>TWO</strong> letters, <strong>A-E</strong>.</p>
                            <p class="instructions" style="font-weight:600; margin-bottom:15px; margin-top: 15px;">
                                25-26 Which TWO challenges to automated vehicle development does the writer mention?
                            </p>

                            <div style="margin-top:20px; margin-left: 20px;">
                                <div id="q26-options">
                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A" class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A" style="display: none;">
                                        <input type="hidden" name="q25" value="" checked>
                                        <input type="hidden" name="q26" value="" checked>
                                        A. making sure the general public has confidence in automated vehicles
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B" class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B" style="display: none;">
                                        B. managing the pace of transition from conventional to automated vehicles
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C" class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C" style="display: none;">
                                        C. deciding how to compensate professional drivers who become redundant
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D" class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D" style="display: none;">
                                        D. setting up the infrastructure to make roads suitable for automated vehicles
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E" class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E" style="display: none;">
                                        E. getting automated vehicles to adapt to various different driving conditions
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
<!-- Part 3 Questions -->
                    <div class="part-content" data-part="3">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 27–32</h2>
                            <p class="instructions">Choose the correct letter, <strong>A, B, C or D</strong>.</p>
                            <br>

                            <div style="margin-top:20px; font-family:Arial, Helvetica, sans-serif">
                                <!-- Question 27 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>27.</strong> The writer refers to visitors to New York to illustrate the point that</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="A"> A. exploration is an intrinsic element of being human.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="B"> B. most people are enthusiastic about exploring.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="C"> C. exploration can lead to surprising results.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q27" value="D"> D. most people find exploration daunting.</label>
                                        <input type="radio" name="q27" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 28 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>28.</strong> According to the second paragraph, what is the writer's view of explorers?</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="A"> A. Their discoveries have brought both benefits and disadvantages.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="B"> B. Their main value is in teaching others.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="C"> C. They act on an urge that is common to everyone.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q28" value="D"> D. They tend to be more attracted to certain professions than to others.</label>
                                        <input type="radio" name="q28" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 29 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>29.</strong> The writer refers to a description of Egdon Heath to suggest that</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="A"> A. Hardy was writing about his own experience of exploration.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="B"> B. Hardy was mistaken about the nature of exploration.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="C"> C. Hardy's aim was to investigate people's emotional states.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q29" value="D"> D. Hardy's aim was to show the attraction of isolation.</label>
                                        <input type="radio" name="q29" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 30 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>30.</strong> In the fourth paragraph, the writer refers to 'a golden age' to suggest that</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="A"> A. the amount of useful information produced by exploration has decreased.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="B"> B. fewer people are interested in exploring than in the 19th century.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="C"> C. recent developments have made exploration less exciting.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q30" value="D"> D. we are wrong to think that exploration is no longer necessary.</label>
                                        <input type="radio" name="q30" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 31 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>31.</strong> In the sixth paragraph, when discussing the definition of exploration, the writer argues that</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="A"> A. people tend to relate exploration to their own professional interests.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="B"> B. certain people are likely to misunderstand the nature of exploration.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="C"> C. the generally accepted definition has changed over time.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q31" value="D"> D. historians and scientists have more valid definitions than the general public.</label>
                                        <input type="radio" name="q31" value="" style="display: none;" checked>
                                    </div>
                                </div>

                                <!-- Question 32 -->
                                <div class="mc-question" style="margin-bottom: 20px;">
                                    <p><strong>32.</strong> In the last paragraph, the writer explains that he is interested in</p>
                                    <div class="mc-options" style="margin-top: 8px;">
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q32" value="A"> A. how someone's personality is reflected in their choice of places to visit.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q32" value="B"> B. the human ability to cast new light on places that may be familiar.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q32" value="C"> C. how travel writing has evolved to meet changing demands.</label>
                                        <label style="display:block; margin-bottom:6px; cursor:pointer;"><input type="radio" name="q32" value="D"> D. the feelings that writers develop about the places that they explore.</label>
                                        <input type="radio" name="q32" value="" style="display: none;" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 33–37</h2>
                            <p class="instructions">Look at the following statements (Questions 33-37) and the list of explorers below.</p>
                            <p class="instructions">Match each statement with the correct explorer, <strong>A-E</strong>.</p>
                            <p class="instructions">Choose the correct letter, <strong>A-E</strong>, next to Questions <strong>33-37</strong>.</p>
                            <p class="instructions"><strong>NB</strong> You may use any letter more than once.</p>
                            <br>

                            <div class="question-box" style="font-family:Arial; max-width:600px; margin-bottom: 25px;">
                                <h3 style="text-align: center; margin-bottom: 10px;">List of Explorers</h3>
                                <div style="border:1px solid #ddd; padding:15px; border-radius:8px; margin-bottom:20px; line-height: 1.6;">
                                    <div style="display: grid; grid-template-columns: 1fr; gap: 6px; padding-left: 20px;">
                                        <div>A. Peter Fleming</div>
                                        <div>B. Ran Fiennes</div>
                                        <div>C. Chris Bonington</div>
                                        <div>D. Robin Hanbury-Tenison</div>
                                        <div>E. Wilfred Thesiger</div>
                                    </div>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>33</strong> He referred to the relevance of the form of transport used.</span>
                                    <select name="q33" id="q33" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">33</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>34</strong> He described feelings on coming back home after a long journey.</span>
                                    <select name="q34" id="q34" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">34</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>35</strong> He worked for the benefit of specific groups of people.</span>
                                    <select name="q35" id="q35" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">35</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>36</strong> He did not consider learning about oneself an essential part of exploration.</span>
                                    <select name="q36" id="q36" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">36</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items: center; margin-bottom:12px;">
                                    <span><strong>37</strong> He defined exploration as being both unique and of value to others.</span>
                                    <select name="q37" id="q37" style="padding:6px 12px; border-radius:6px; border:1px solid #ccc; outline:none; width: 80px; cursor: pointer;">
                                        <option value="">37</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="questions-section" style="margin-top: 40px;">
                            <h2 class="questions-title">Questions 38–40</h2>
                            <p class="instructions">Complete the summary below.</p>
                            <p class="instructions">Choose <strong>NO MORE THAN TWO WORDS</strong> from the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes <strong>38-40</strong> on your answer sheet.</p>
                            <br>

                            <div style="font-size:16px; font-family: Arial, sans-serif; border:1px solid #000; padding:25px; max-width:800px; margin:0px;">
                                <h3 class="form-title" style="text-align: center; margin-bottom: 20px; font-weight: bold;">The writer's own bias</h3>
                                <div style="line-height: 1.8;">
                                    <p>
                                        The writer has experience of a large number of 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">38</span>
                                        <input type="text" id="q38" name="q38" class="answer-box">
                                        , and was the first stranger that certain previously 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">39</span>
                                        <input type="text" id="q39" name="q39" class="answer-box">
                                         people had encountered. He believes there is no need for further exploration of Earth's 
                                        <span style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; border-radius:50%; border:1px solid #333; font-size:11px; margin-left: 3px; margin-right: 3px; font-weight:bold;">40</span>
                                        <input type="text" id="q40" name="q40" class="answer-box">
                                        , except to answer specific questions such as how buffalo eat.
                                    </p>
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
                   // document.getElementById("exam-form").submit();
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
