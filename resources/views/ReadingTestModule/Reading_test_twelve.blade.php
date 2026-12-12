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


                        <div class="passage-title">Bats to the rescue</div>
                        <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            How Madagascar's bats are helping to save the rainforest</p>
                        <br>
                        <div class="passage-text">

                            <p>There are few places in the world where relations between agriculture and conservation
                                are more strained. Madagascar's forests are being converted to agricultural land at a
                                rate of one percent every year. Much of this destruction is fuelled by the cultivation
                                of the country's main staple crop: rice. And a key reason for this destruction is that
                                insect pests are destroying vast quantities of what is grown by local subsistence
                                farmers, leading them to clear forest to create new paddy fields. The result is
                                devastating habitat and biodiversity loss on the island, but not all species are
                                suffering. In fact, some of the island's insectivorous bats are currently thriving and
                                this has important implications for farmers and conservationists alike.</p>

                            <p>Enter University of Cambridge zoologist Ricardo Rocha. He's passionate about
                                conservation, and bats. More specifically, he's interested in how bats are responding to
                                human activity and deforestation in particular. Rocha's new study shows that several
                                species of bats are giving Madagascar's rice farmers a vital pest control service by
                                feasting on plagues of insects. And this, he believes, can ease the financial pressure
                                on farmers to turn forest into fields.</p>

                            <p>Bats comprise roughly one-fifth of all mammal species in Madagascar and thirty-six
                                recorded bat species are native to the island, making it one of the most important
                                regions for conservation of this animal group anywhere in the world.</p>

                            <p>Co-leading an international team of scientists, Rocha found that several species of
                                indigenous bats are taking advantage of habitat modification to hunt insects swarming
                                above the country's rice fields. They include the Malagasy mouse-eared bat, Major's
                                long-fingered bat, the Malagasy white-bellied free-tailed bat and Peters' wrinkle-lipped
                                bat.</p>

                            <p>"These winner species are providing a valuable free service to Madagascar as biological
                                pest suppressors," says Rocha. "We found that six species of bat are preying on rice
                                pests, including the paddy swarming caterpillar and grass webworm. The damage which
                                these insects cause puts the island's farmers under huge financial pressure and that
                                encourages deforestation."</p>

                            <p>The study, now published in the journal Agriculture, Ecosystems and Environment, set out
                                to investigate the feeding activity of insectivorous bats in the farmland bordering the
                                Ranomafana National Park in the southeast of the country.</p>

                            <p>Rocha and his team used state-of-the-art ultrasonic recorders to record over a thousand
                                bat 'feeding buzzes' (echolocation sequences used by bats to target their prey) at 54
                                sites, in order to identify the favourite feeding spots of the bats. They next used DNA
                                barcoding techniques to analyse droppings collected from bats at the different sites.
                            </p>

                            <p>The recordings revealed that bat activity over rice fields was much higher than it was in
                                continuous forest - seven times higher over rice fields which were on flat ground, and
                                sixteen times higher over fields on the sides of hills - leaving no doubt that the
                                animals are preferentially foraging in these man-made ecosystems. The researchers
                                suggest that the bats favour these fields because lack of water and nutrient run-off
                                make these crops more susceptible to insect pest infestations. DNA analysis showed that
                                all six species of bat had fed on economically important insect pests. While the
                                findings indicated that rice farming benefits most from the bats, the scientists also
                                found indications that the bats were consuming pests of other crops, including the black
                                twig borer (which infests coffee plants), the sugarcane cicada, the macadamia nut-borer,
                                and the sober tabby (a pest of citrus fruits).</p>

                            <p>"The effectiveness of bats as pest controllers has already been proven in the USA and
                                Catalonia," said co-author James Kemp, from the University of Lisbon. "But our study is
                                the first to show this happening in Madagascar, where the stakes for both farmers and
                                conservationists are so high."</p>

                            <p>Local people may have a further reason to be grateful to their bats. While the animal is
                                often associated with spreading disease, Rocha and his team found evidence that Malagasy
                                bats feed not just on crop pests but also on mosquitoes - carriers of malaria, Rift
                                Valley fever virus and elephantiasis - as well as blackflies, which spread river
                                blindness.</p>

                            <p>Rocha points out that the relationship is complicated. When food is scarce, bats become a
                                crucial source of protein for local people. Even the children will hunt them. And as
                                well as roosting in trees, the bats sometimes roost in buildings, but are not welcomed
                                there because they make them unclean. At the same time, however, they are associated
                                with sacred caves and the ancestors, so they can be viewed as beings between worlds,
                                which makes them very significant in the culture of the people. And one potential
                                problem is that while these bats are benefiting from farming, at the same time
                                deforestation is reducing the places where they can roost, which could have long-term
                                effects on their numbers. Rocha says, "With the right help, we hope that farmers can
                                promote this mutually beneficial relationship by installing bat houses."</p>

                            <p>Rocha and his colleagues believe that maximising bat populations can help to boost crop
                                yields and promote sustainable livelihoods. The team is now calling for further research
                                to quantify this contribution. "I'm very optimistic," says Rocha. "If we give nature a
                                hand, we can speed up the process of regeneration."</p>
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
                        <div class="passage-title">Does education fuel economic growth?</div>
                        {{-- <p
                            style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                            In the first and second millennia BCE, pirates sailed around the Mediterranean, attacking
                            ships and avoiding pursuers</p> --}}
                        <div class="passage-text">
                            <br>
                            <h3>A</h3>
                            <p>Over the last decade, a huge database about the lives of southwest German villagers
                                between 1600 and 1900 has been compiled by a team led by Professor Sheilagh Ogilvie at
                                Cambridge University's Faculty of Economics. It includes court records, guild ledgers,
                                parish registers, village censuses, tax lists and - the most recent addition - 9,000
                                handwritten inventories listing over a million personal possessions belonging to
                                ordinary women and men across three centuries. Ogilvie, who discovered the inventories
                                in the archives of two German communities 30 years ago, believes they may hold the
                                answer to a conundrum that has long puzzled economists: the lack of evidence for a
                                causal link between education and a country's economic growth.</p>

                            <h3>B</h3>
                            <p>As Ogilvie explains, "Education helps us to work more productively, invent better
                                technology, and earn more... surely it must be critical for economic growth? But, if you
                                look back through history, there's no evidence that having a high literacy rate made a
                                country industrialise earlier." Between 1600 and 1900, England had only mediocre
                                literacy rates by European standards, yet its economy grew fast and it was the first
                                country to industrialise. During this period, Germany and Scandinavia had excellent
                                literacy rates, but their economies grew slowly and they industrialised late. "Modern
                                cross-country analyses have also struggled to find evidence that education causes
                                economic growth, even though there is plenty of evidence that growth increases
                                education," she adds.</p>

                            <h3>C</h3>
                            <p>In the handwritten inventories that Ogilvie is analysing are the belongings of women and
                                men at marriage, remarriage and death. From badger skins to Bibles, sewing machines to
                                scarlet bodices - the villagers' entire worldly goods are included. Inventories of
                                agricultural equipment and craft tools reveal economic activities; ownership of books
                                and education-related objects like pens and slates suggests how people learned. In
                                addition, the tax lists included in the database record the value of farms, workshops,
                                assets and debts; signatures and people's estimates of their age indicate literacy and
                                numeracy levels; and court records reveal obstacles (such as the activities of the
                                guilds*) that stifled industry.</p>

                            <p>Previous studies usually had just one way of linking education with economic growth - the
                                presence of schools and printing presses, perhaps, or school enrolment, or the ability
                                to sign names. According to Ogilvie, the database provides multiple indicators for the
                                same individuals, making it possible to analyse links between literacy, numeracy,
                                wealth, and industriousness, for individual women and men over the long term.</p>

                            <h3>D</h3>
                            <p>Ogilvie and her team have been building the vast database of material possessions on top
                                of their full demographic reconstruction of the people who lived in these two German
                                communities. "We can follow the same people - and their descendants - across 300 years
                                of educational and economic change," she says. Individual lives have unfolded before
                                their eyes. Stories like that of the 24-year-olds Ana Regina and Magdalena
                                Riethmüllerin, who were chastised in 1707 for reading books in church instead of
                                listening to the sermon. "This tells us they were continuing to develop their reading
                                skills at least a decade after leaving school," explains Ogilvie. The database also
                                reveals the case of Juliana Schweickherdt, a 50-year-old spinster living in the small
                                Black Forest community of Wildberg, who was reprimanded in 1752 by the local weavers'
                                guild for "weaving cloth and combing wool, counter to the guild ordinance". When Juliana
                                continued taking jobs reserved for male guild members, she was summoned before the guild
                                court and told to pay a fine equivalent to one third of a servant's annual wage. It was
                                a small act of defiance by today's standards, but it reflects a time when laws in
                                Germany and elsewhere regulated people's access to labour markets. The dominance of
                                guilds not only prevented people from using their skills, but also held back even the
                                simplest industrial innovation.</p>

                            <h3>E</h3>
                            <p>The data-gathering phase of the project has been completed and now, according to Ogilvie,
                                it is time 'to ask the big questions'. One way to look at whether education causes
                                economic growth is to 'hold wealth constant'. This involves following the lives of
                                different people with the same level of wealth over a period of time. If wealth is
                                constant, it is possible to discover whether education was, for example, linked to the
                                cultivation of new crops, or to the adoption of industrial innovations like sewing
                                machines. The team will also ask what aspect of education helped people engage more with
                                productive and innovative activities. Was it, for instance, literacy, numeracy, book
                                ownership, years of schooling? Was there a threshold level - a tipping point - that
                                needed to be reached to affect economic performance?</p>

                            <h3>F</h3>
                            <p>Ogilvie hopes to start finding answers to these questions over the next few years. One
                                thing is already clear, she says: the relationship between education and economic growth
                                is far from straightforward. "German-speaking central Europe is an excellent laboratory
                                for testing theories of economic growth," she explains. Between 1600 and 1900, literacy
                                rates and book ownership were high and yet the region remained poor. It was also the
                                case that local guilds and merchant associations were extremely powerful and legislated
                                against anything that undermined their monopolies. In villages throughout the region,
                                guilds blocked labour migration and resisted changes that might reduce their influence.
                            </p>

                            <p>"Early findings suggest that the potential benefits of education for the economy can be
                                held back by other barriers, and this has implications for today," says Ogilvie. "Huge
                                amounts are spent improving education in developing countries, but this spending can
                                fail to deliver economic growth if restrictions block people - especially women and the
                                poor - from using their education in economically productive ways. If economic
                                institutions are poorly set up, for instance, education can't lead to growth."</p>
                            <br>
                            <hr>
                            <h3>Glossary</h3>
                            <p>
                                * guild: an association of artisans or merchants which oversees the practice of their
                                craft or trade in a particular area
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

                        <div class="passage-text">
                            <h2 class="questions-title">PASSAGE 3</h2>

                            <p class="instructions">You should spend about 20 minutes on Questions 27-40, which are
                                based on Reading Passage 3 below.
                            </p>
                            <div class="passage-content">


                                <div class="passage-title">Timur Gareyev - blindfold chess champion</div>
                                {{-- <p
                                    style="text-align: center;justify-content:center;font-style:italic;font-weight:bold;font-size:14px;">
                                    Brian Southwell looks at how human brains verify information and discusses some of
                                    the challenges of battling widespread falsehoods</p> --}}
                                <div class="passage-text">

                                    <h3>A</h3>
                                    <p>Next month, a chess player named Timur Gareyev will take on nearly 50 opponents
                                        at once. But that is not the hard part. While his challengers will play the
                                        games as normal, Gareyev himself will be blindfolded. Even by world record
                                        standards, it sets a high bar for human performance. The 28-year-old already
                                        stands out in the rarefied world of blindfold chess. He has a fondness for
                                        bright clothes and unusual hairstyles, and he gets his kicks from the adventure
                                        sport of BASE jumping. He has already proved himself a strong chess player, too.
                                        In a 10-hour chess marathon in 2013, Gareyev played 33 games in his head
                                        simultaneously. He won 29 and lost none. The skill has become his brand: he
                                        calls himself the Blindfold King.</p>

                                    <h3>B</h3>
                                    <p>But Gareyev's prowess has drawn interest from beyond the chess-playing community.
                                        In the hope of understanding how he and others like him can perform such mental
                                        feats, researchers at the University of California in Los Angeles (UCLA) called
                                        him in for tests. They now have their first results. "The ability to play a game
                                        of chess with your eyes closed is not a far reach for most accomplished
                                        players," said Jesse Rissman, who runs a memory lab at UCLA. "But the thing
                                        that's so remarkable about Timur and a few other individuals is the number of
                                        games they can keep active at once. To me it is simply astonishing."</p>

                                    <h3>C</h3>
                                    <p>Gareyev learned to play chess in his native Uzbekistan when he was six years old.
                                        Tutored by his grandfather, he entered his first tournament aged eight and soon
                                        became obsessed with competitions. At 16, he was crowned Asia's youngest ever
                                        chess grandmaster. He moved to the US soon after, and as a student helped his
                                        university win its first national chess championship. In 2013, Gareyev was
                                        ranked the third best chess player in the US.</p>

                                    <h3>D</h3>
                                    <p>To the uninitiated, blindfold chess seems to call for superhuman skill. But
                                        displays of the feat go back centuries. The first recorded game in Europe was
                                        played in 13th-century Florence. In 1947, the Argentinian grandmaster Miguel
                                        Najdorf played 45 simultaneous games in his mind, winning 39 in the 24-hour
                                        session.</p>

                                    <h3>E</h3>
                                    <p>Accomplished players can develop the skill of playing blind even without
                                        realising it. The nature of the game is to run through possible moves in the
                                        mind to see how they play out. From this, regular players develop a memory for
                                        the patterns the pieces make, the defences and attacks. "You recreate it in your
                                        mind," said Gareyev. "A lot of players are capable of doing what I'm doing." The
                                        real mental challenge comes from playing multiple games at once in the head. Not
                                        only must the positions of each piece on every board be memorised, they must be
                                        recalled faithfully when needed, updated with each player's moves, and then
                                        reliably stored again, so the brain can move on to the next board. First moves
                                        can be tough to remember because they are fairly uninteresting. But the ends of
                                        games are taxing too, as exhaustion sets in. When Gareyev is tired, his recall
                                        can get patchy. He sometimes makes moves based on only a fragmented memory of
                                        the pieces' positions.</p>

                                    <h3>F</h3>
                                    <p>The scientists first had Gareyev perform some standard memory tests. These
                                        assessed his ability to hold numbers, pictures and words in mind. One classic
                                        test measures how many numbers a person can repeat, both forwards and backwards,
                                        soon after hearing them. Most people manage about seven. "He was not exceptional
                                        on any of these standard tests," said Rissman. "We didn't find anything other
                                        than playing chess that he seems to be supremely gifted at." But next came the
                                        brain scans. With Gareyev lying down in the machine, Rissman looked at how well
                                        connected the various regions of the chess player's brain were. Though the
                                        results are tentative and as yet unpublished, the scans found much greater than
                                        average communication between parts of Gareyev's brain that make up what is
                                        called the frontoparietal control network. Of 63 people scanned alongside the
                                        chess player, only one or two scored more highly on the measure. "You use this
                                        network in almost any complex task. It helps you to allocate attention, keep
                                        rules in mind, and work out whether you should be responding or not," said
                                        Rissman.</p>

                                    <h3>G</h3>
                                    <p>It was not the only hint of something special in Gareyev's brain. The scans also
                                        suggest that Gareyev's visual network is more highly connected to other brain
                                        parts than usual. Initial results suggest that the areas of his brain that
                                        process visual images - such as chess boards - may have stronger links to other
                                        brain regions, and so be more powerful than normal. While the analyses are not
                                        finalised yet, they may hold the first clues to Gareyev's extraordinary ability.
                                    </p>

                                    <h3>H</h3>
                                    <p>For the world record attempt, Gareyev hopes to play 47 blindfold games at once in
                                        about 16 hours. He will need to win 80% to claim the title. "I don't worry too
                                        much about the winning percentage, that's never been an issue for me," he said.
                                        "The most important part of blindfold chess for me is that I have found the one
                                        thing that I can fully dedicate myself to. I miss having an obsession."</p>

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
                            <h2 class="questions-title">Questions 1–6</h2>
                            <p class="instructions">Do the following statements agree with the information given in
                                Reading Passage 1?</p>
                            <p class="instructions">In boxes 1-6 on your answer sheet, choose.</p>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span>if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if there is no information on
                                this</p>
                            <br>
                            <div style="margin-top:20px;">

                                <div class="mc-question" id="field-q1">
                                    <p class="q-text"><span style="font-weight:700;">1.</span> Many Madagascan forests
                                        are being destroyed by attacks from insects.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q1" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q1" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q1" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q1" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q2">
                                    <p class="q-text"><span style="font-weight:700;">2.</span> Loss of habitat has
                                        badly affected insectivorous bats in Madagascar.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q2" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q2" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q2" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q2" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q3">
                                    <p class="q-text"><span style="font-weight:700;">3.</span> Ricardo Rocha has
                                        carried out studies of bats in different parts of the world.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q3" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q3" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q3" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q3" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q4">
                                    <p class="q-text"><span style="font-weight:700;">4.</span> Habitat modification
                                        has resulted in indigenous bats in Madagascar becoming useful to farmers.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q4" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q4" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q4" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q4" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q5">
                                    <p class="q-text"><span style="font-weight:700;">5.</span> The Malagasy
                                        mouse-eared bat is more common than other indigenous bat species in Madagascar.
                                    </p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q5" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q5" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q5" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q5" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q6">
                                    <p class="q-text"><span style="font-weight:700;">6.</span> Bats may feed on paddy
                                        swarming caterpillars and grass webworms.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q6" value="TRUE"> TRUE</label>
                                        <label><input type="radio" name="q6" value="FALSE"> FALSE</label>
                                        <label><input type="radio" name="q6" value="NOT GIVEN"> NOT
                                            GIVEN</label>
                                                <input type="radio" name="q6" value="" style="display: none;"
                                            checked>
                                    </div>
                                </div>

                            </div>
                        </div>



                        <div class="questions-section">
                            <h2 class="questions-title">Questions 7–13</h2>
                            <p class="instructions">Complete the table below.</p>
                            <p class="instructions">Choose ONE WORD ONLY from the passage for each answer.</p>
                            <p class="instructions">Write your answers in boxes 7-13 on your answer sheet.</p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">The
                                The study carried out by Rocha's team</div>
                            <br>





                            <div
                                style="margin-top:20px; font-family:sans-serif; max-width:700px; margin:0 auto;font-family:Arial;">

                                <table
                                    style="width:100%; border-collapse:collapse; font-size:16px; border:1px solid #ccc;">

                                    <!-- AIM -->
                                    <tr>
                                        <td style="padding:10px; font-weight:600; width:120px; border:1px solid #ccc;">
                                            Aim
                                        </td>
                                        <td style="padding:10px; border:1px solid #ccc;line-height:1.5">
                                            to investigate the feeding habits of bats in farmland near the Ranomafana
                                            National Park
                                        </td>
                                    </tr>

                                    <!-- METHOD -->
                                    <tr>
                                        <td style="padding:10px;  font-weight:600; border:1px solid #ccc;">
                                            Method
                                        </td>
                                        <td style="padding:10px; border:1px solid #ccc; line-height:1.8;">
                                            ultrasonic recording to identify favourite feeding spots

                                            <div style="margin-top:10px;">
                                                DNA analysis of bat
                                                <strong>7</strong>
                                                <input type="text" id="q7" name="q7"
                                                    class="answer-box">
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- FINDINGS -->
                                    <tr>
                                        <td style="padding:10px;  font-weight:600; border:1px solid #ccc;">
                                            Findings
                                        </td>
                                        <td style="padding:10px; border:1px solid #ccc; line-height:2;">

                                            <div>the bats </div>
                                            <p style="display: block;padding-left:10px;">were most active in rice
                                                fields located on hills</p>

                                            <div style="display: block;padding-left:10px;">
                                                ate pests of rice,
                                                <strong>8</strong>
                                                <input type="text" id="q8" name="q8"
                                                    class="answer-box">
                                                sugarcane, nuts and fruit
                                            </div>

                                            <div style="display: block;padding-left:10px;">
                                                prevent the spread of disease by eating
                                                <strong>9</strong>
                                                <input type="text" id="q9" name="q9"
                                                    class="answer-box">
                                                and blackflies
                                            </div>
                                            <br>
                                            <div>local attitudes to bats are mixed:</div>
                                            <div style="display: block;padding-left:10px;">
                                                they provide food rich in
                                                <strong>10</strong>
                                                <input type="text" id="q10" name="q10"
                                                    class="answer-box">
                                            </div>

                                            <div style="display: block;padding-left:10px;">
                                                the buildings where they roost become
                                                <strong>11</strong>
                                                <input type="text" id="q11" name="q11"
                                                    class="answer-box">
                                            </div>

                                            <div style="display: block;padding-left:10px;">
                                                they play an important role in local
                                                <strong>12</strong>
                                                <input type="text" id="q12" name="q12"
                                                    class="answer-box">
                                            </div>

                                        </td>
                                    </tr>

                                    <!-- RECOMMENDATION -->
                                    <tr>
                                        <td style="padding:10px;  font-weight:600; border:1px solid #ccc;">
                                            Recommendation
                                        </td>

                                        <td style="padding:20px; border:1px solid #ccc;">

                                            <p>farmers should provide special <strong>13</strong></p>
                                            <br>

                                            <div>
                                                <input type="text" id="q13" name="q13"
                                                    class="answer-box">
                                                to support the bat population
                                            </div>

                                        </td>
                                    </tr>

                                </table>

                            </div>
                            <br>
                        </div>
                    </div><!-- end Part 1 Questions -->

                    <!-- Part 2 Questions -->
                    <div class="part-content" data-part="2">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 14-18</h2>
                            <p class="instructions">Reading Passage 2 has six Section, A-G?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter, <strong>
                                    A-F</strong>,in boxes
                                <strong>14-18</strong> on your answer sheet.?
                            </p>

                            <div
                                style="margin-top:30px; font-family:Arial; font-size:16px; max-width:800px; font-family:Arial;">

                                <!-- Q14 -->
                                <div style="margin-bottom:15px;">
                                    <strong>14</strong>
                                    <span>an explanation of the need for research to focus on individuals with a fairly
                                        consistent income</span>
                                    <select name="q14"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                <div style="margin-bottom:15px;">
                                    <strong>15</strong>
                                    <span>examples of the sources the database has been compiled from</span>
                                    <select name="q15"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                <div style="margin-bottom:15px;">
                                    <strong>16</strong>
                                    <span>an account of one individual's refusal to obey an order</span>
                                    <select name="q16"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                <div style="margin-bottom:15px;">
                                    <strong>17</strong>
                                    <span>a reference to a region being particularly suited to research into the link
                                        between education and economic growth</span>
                                    <select name="q17"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">17</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                        <option value="E">E</option>
                                        <option value="F">F</option>

                                    </select>
                                </div>

                                <!-- Q18 -->
                                <div style="margin-bottom:15px;">
                                    <strong>18</strong>
                                    <span>examples of the items included in a list of personal possessions</span>
                                    <select name="q18"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">18</option>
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
                            <h2 class="questions-title">Questions 19-22</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Write your answers in boxes
                                <strong>19-22</strong> on your answer sheet.
                            </p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                Demographic reconstruction of two German communities</div>
                            <br>
                            <div
                                style="margin-top:20px; font-family:Arial; font-size:16px; line-height:2; max-width:900px; border:1px solid #ccc; padding:20px; border-radius:6px; margin:0 auto;">

                                <p>
                                    The database that Ogilvie and her team has compiled sheds light on the lives of a
                                    range of individuals, as well as those of their
                                    <strong>19</strong>
                                    <input type="text" id="q19" name="q19" class="answer-box">
                                    over a 300-year period. For example, Ana Regina and Magdalena Riethmüllerin were
                                    reprimanded for reading while they should have been paying attention to a
                                    <strong>20</strong>
                                    <input type="text" id="q20" name="q20" class="answer-box">
                                    . There was also Juliana Schweickherdt, who came to the notice of the weavers' guild
                                    in the year 1752 for breaking guild rules. As a punishment, she was later given a
                                    <strong>21</strong>
                                    <input type="text" id="q21" name="q21" class="answer-box">
                                    . Cases like this illustrate how the guilds could prevent
                                    <strong>22</strong>
                                    <input type="text" id="q22" name="q22" class="answer-box">
                                    and stop skilled people from working.
                                </p>

                            </div>
                            <br>
                        </div>

                        <div class="questions-section">
                            <h2 class="questions-title">Questions 23 and 24</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    23-24. Which TWO of the following statements does the writer make about literacy
                                    rates in Section B?
                                </p>

                                <div id="q23-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23a" name="q23" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q24a" name="q24" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q23" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q24" value="" checked
                                            style="display: none;">

                                        A. Very little research has been done into the link between high literacy rates
                                        and improved earnings.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23b" name="q23" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q24b" name="q24" value="B"
                                            style="display: none;">
                                        B. Literacy rates in Germany between 1600 and 1900 were very good.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23c" name="q23" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q24c" name="q24" value="C"
                                            style="display: none;">
                                        C. There is strong evidence that high literacy rates in the modern world result
                                        in economic growth.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23d" name="q23" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q24d" name="q24" value="D"
                                            style="display: none;">
                                        D. England is a good example of how high literacy rates helped a country
                                        industrialise.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q23e" name="q23" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q24e" name="q24" value="E"
                                            style="display: none;">
                                        E. Economic growth can help to improve literacy rates.
                                    </label>

                                </div>
                            </div>

                            <br>
                            <h2 class="questions-title">Questions 25 and 26</h2>

                            <p>Choose <strong>TWO </strong>letters, <strong> A-E</strong>.
                            </p>


                            <div style="margin-top:25px;">
                                <p style="font-weight:600; margin-bottom:15px;">
                                    25-26. Which TWO of the following statements does the writer make in Section F about
                                    guilds in German-speaking Central Europe between 1600 and 1900?
                                </p>

                                <div id="q25-options">

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25a" name="q25" value="A"
                                            class="radio-like">
                                        <input type="checkbox" id="q26a" name="q26" value="A"
                                            style="display: none;">

                                        <input type="checkbox" name="q25" value="" checked
                                            style="display: none;">

                                        <input type="checkbox" name="q26" value="" checked
                                            style="display: none;">

                                        A. They helped young people to learn a skill.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25b" name="q25" value="B"
                                            class="radio-like">
                                        <input type="checkbox" id="q26b" name="q26" value="B"
                                            style="display: none;">
                                        B. They were opposed to people moving to an area for work.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25c" name="q25" value="C"
                                            class="radio-like">
                                        <input type="checkbox" id="q26c" name="q26" value="C"
                                            style="display: none;">
                                        C. They kept better records than guilds in other parts of the world.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25d" name="q25" value="D"
                                            class="radio-like">
                                        <input type="checkbox" id="q26d" name="q26" value="D"
                                            style="display: none;">
                                        D. They opposed practices that threatened their control over a trade.
                                    </label>

                                    <label style="display:block; margin-bottom:8px; cursor:pointer;">
                                        <input type="checkbox" id="q25e" name="q25" value="E"
                                            class="radio-like">
                                        <input type="checkbox" id="q26e" name="q26" value="E"
                                            style="display: none;">
                                        E. They predominantly consisted of wealthy merchants.
                                    </label>

                                </div>
                            </div>

                            <br>

                        </div><!-- end Part 2 Questions -->
                    </div><!-- end questions-wrapper -->
                    <div class="part-content" data-part="3">
                        <div class="questions-section">
                            <h2 class="questions-title">Questions 27-32</h2>
                            <p class="instructions">Reading Passage 3 has six Section, A-H?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Which paragraph contains the following
                                information?</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose the correct letter, <strong>
                                    A-H</strong>,in boxes
                                <strong>27-32</strong> on your answer sheet.?
                            </p>
                            <p><strong>NB </strong>You may use any letter more than once.</p>


                            <div style="margin-top:30px; font-family:Arial; font-size:16px; max-width:800px;">

                                <!-- Q27 -->
                                <div style="margin-bottom:15px;">
                                    <strong>27</strong>
                                    <span>a reference to earlier examples of blindfold chess</span>
                                    <select name="q27"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">27</option>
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

                                <!-- Q28 -->
                                <div style="margin-bottom:15px;">
                                    <strong>28</strong>
                                    <span>an outline of what blindfold chess involves</span>
                                    <select name="q28"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">28</option>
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

                                <!-- Q29 -->
                                <div style="margin-bottom:15px;">
                                    <strong>29</strong>
                                    <span>a claim that Gareyev's skill is limited to chess</span>
                                    <select name="q29"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">29</option>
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

                                <!-- Q30 -->
                                <div style="margin-bottom:15px;">
                                    <strong>30</strong>
                                    <span>why Gareyev's skill is of interest to scientists</span>
                                    <select name="q30"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">30</option>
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

                                <!-- Q31 -->
                                <div style="margin-bottom:15px;">
                                    <strong>31</strong>
                                    <span>an outline of Gareyev's priorities</span>
                                    <select name="q31"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">31</option>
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

                                <!-- Q32 -->
                                <div style="margin-bottom:15px;">
                                    <strong>32</strong>
                                    <span>a reason why the last part of a game may be difficult</span>
                                    <select name="q32"
                                        style="padding:6px 12px; margin-left:6px; border:1px solid #ccc; border-radius:6px;">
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
                                </div>

                            </div>

                        </div>

                        <div class="questions-section">

                            <h2 class="questions-title">Questions 33-36</h2>

                            <p style="margin-bottom: 10px;">Do the following statements agree with the claims of the
                                writer in Reading <strong>Passage 3</strong>?</p>
                            <p style="margin-bottom: 10px;">In boxes <strong>33-36</strong> on your answer sheet,
                                choose.</p>
                            <br>
                            <p class="statement"><span class="highlight">TRUE</span>if the statement agrees with the
                                information</p>
                            <p class="statement"><span class="highlight">FALSE</span>if the statement contradicts the
                                information</p>
                            <p class="statement"><span class="highlight">NOT GIVEN</span>if there is no information on
                                this</p>
                            <br>


                            <div style="margin-top:25px;">

                                <div class="mc-question" id="field-q33">
                                    <p class="q-text"><span style="font-weight:700;">33.</span> &nbsp; In the
                                        forthcoming games, all the participants will be blindfolded.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q33" value="TRUE">TRUE .</label>
                                        <label style="display:none;"><input type="radio" name="q33"
                                                value="" checked></label>
                                        <label><input type="radio" name="q33" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q33" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q34">
                                    <p class="q-text"><span style="font-weight:700;">34.</span> &nbsp; Gareyev has won
                                        competitions in BASE jumping.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q34" value="TRUE">TRUE .</label>
                                        <label style="display:none;"><input type="radio" name="q34"
                                                value="" checked></label>
                                        <label><input type="radio" name="q34" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q34" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q35">
                                    <p class="q-text"><span style="font-weight:700;">35.</span> &nbsp; UCLA is the
                                        first university to carry out research into blindfold chess players.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q35" value="TRUE">TRUE .</label>
                                        <label style="display:none;"><input type="radio" name="q35"
                                                value="" checked></label>
                                        <label><input type="radio" name="q35" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q35" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                                <div class="mc-question" id="field-q36">
                                    <p class="q-text"><span style="font-weight:700;">36.</span> &nbsp; Good chess
                                        players are likely to be able to play blindfold chess.</p>
                                    <div class="mc-options">
                                        <label><input type="radio" name="q36" value="TRUE">TRUE .</label>
                                        <label style="display:none;"><input type="radio" name="q36"
                                                value="" checked></label>
                                        <label><input type="radio" name="q36" value="FALSE">FALSE .</label>
                                        <label><input type="radio" name="q36" value="NOT GIVEN">NOT GIVEN
                                            .</label>
                                    </div>
                                </div>

                            </div>

                            <br>
                            <h2 class="questions-title">Questions 37-40</h2>
                            <p style="font-size: 16px; margin-bottom: 10px;">Complete the summary below.</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Choose <strong> ONE WORD ONLY </strong>
                                from the passage for each answer</p>
                            <p style="font-size: 16px; margin-bottom: 10px;">Write your answers in boxes
                                <strong>37-40</strong> on your answer sheet.
                            </p>
                            <br>
                            <div style="text-align: center;justify-content:center;font-size:18px;font-weight:bold;">
                                How the research was carried out</div>
                            <br>
                            <div
                                style="margin-top:20px; font-family:Arial; font-size:16px; line-height:2; max-width:900px; border:1px solid #ccc; padding:20px; border-radius:6px; margin:0 auto;">

                                <p>
                                    The researchers started by testing Gareyev's
                                    <strong>37</strong>
                                    <input type="text" id="q37" name="q37" class="answer-box">
                                    ; for example, he was required to recall a string of
                                    <strong>38</strong>
                                    <input type="text" id="q38" name="q38" class="answer-box">
                                    in order and also in reverse order. Although his performance was normal, scans
                                    showed an unusual amount of
                                    <strong>39</strong>
                                    <input type="text" id="q39" name="q39" class="answer-box">
                                    within the areas of Gareyev's brain that are concerned with directing attention. In
                                    addition, the scans raised
                                    the possibility of unusual strength in the parts of his brain that deal with
                                    <strong>40</strong>
                                    <input type="text" id="q40" name="q40" class="answer-box">
                                    input.
                                </p>

                            </div>

                            <br>

                        </div><!-- end Part 2 Questions -->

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
            ["q25a", "q23a"],
            ["q25b", "q23b"],
            ["q25c", "q23c"],
            ["q25d", "q23d"],
            ["q25e", "q23e"]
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
        limitCheckboxSelection("q23-options", 2);
        limitCheckboxSelection("q25-options", 2);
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
