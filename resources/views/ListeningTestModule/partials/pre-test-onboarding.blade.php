{{-- ==========================================================================
     Reusable Pre-Test Onboarding Partial
     Include this in any test blade with:
         @include('partials.pre-test-onboarding')

     Expects (optional, falls back to defaults if not passed):
         $student->name
         $student->candidate_number
         $testTitle   e.g. "IELTS Listening"
         $testMinutes e.g. 30
         $totalQuestions e.g. 40
         $totalParts  e.g. 4
     ========================================================================== --}}

<style>
    /* ============ Onboarding (Pre-test) Screens ============ */
    #onboarding-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #eaf2ff;
        z-index: 10000;
        display: flex;
        flex-direction: column;
        font-family: 'Poppins', sans-serif;
    }

    .onboarding-topbar {
        background-color: #2b3547;
        color: #fff;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .onboarding-user {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 500;
    }

    .onboarding-user svg {
        width: 18px;
        height: 18px;
    }

    .onboarding-volume {
        display: none;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }

    .onboarding-volume input[type="range"] {
        width: 140px;
    }

    .onboarding-step-indicator {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        margin-top: 20px;
    }

    .onboarding-dot {
        width: 34px;
        height: 5px;
        border-radius: 3px;
        background-color: #cfd8e3;
    }

    .onboarding-dot.done,
    .onboarding-dot.active {
        background-color: #2952e3;
    }

    .onboarding-step-text {
        text-align: center;
        font-size: 13px;
        color: #6b7280;
        margin-top: 6px;
    }

    .onboarding-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 14px 20px;
        overflow-y: auto;
    }

    .onboarding-step {
        width: 100%;
        max-width: 460px;
    }

    .onboarding-step[data-step="3"] {
        max-width: 620px;
    }

    .onboarding-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .onboarding-card-header {
        background-color: #1c2536;
        color: #fff;
        padding: 16px 20px;
        font-size: 15.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .onboarding-card-header .header-icons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .onboarding-icon-badge {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.12);
    }

    .onboarding-icon-badge.check {
        background-color: #22c55e;
    }

    .onboarding-card-body {
        padding: 24px 26px;
    }

    .onboarding-detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 14.5px;
        color: #374151;
    }

    .onboarding-detail-row strong {
        font-weight: 700;
        color: #111827;
    }

    .onboarding-info-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13.5px;
        color: #2563eb;
        margin: 18px 0 22px 0;
    }

    .onboarding-warning-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 13.5px;
        color: #dc2626;
        margin: 14px 0 20px 0;
        justify-content: center;
        text-align: center;
    }

    .onboarding-btn {
        display: block;
        width: 100%;
        padding: 11px 18px;
        font-size: 14.5px;
        font-weight: 600;
        border-radius: 7px;
        border: none;
        cursor: pointer;
        background-color: #e5e7eb;
        color: #374151;
        transition: background-color .15s;
    }

    .onboarding-btn:hover {
        background-color: #d1d5db;
    }

    .onboarding-btn.primary {
        background-color: #2952e3;
        color: #fff;
    }

    .onboarding-btn.primary:hover {
        background-color: #1e40c4;
    }

    .onboarding-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .onboarding-back-btn {
        position: fixed;
        left: 20px;
        bottom: 24px;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        background: #fff;
        color: #374151;
        cursor: pointer;
    }

    .onboarding-back-btn:hover {
        background: #f3f4f6;
    }

    /* Step 3 — compact, no-scroll Test Instructions */
    .oi-hero {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 24px;
        background: linear-gradient(135deg, #2952e3, #1c2536);
        color: #fff;
    }

    .oi-hero-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .oi-hero-title {
        font-size: 17px;
        font-weight: 700;
        line-height: 1.2;
    }

    .oi-hero-sub {
        font-size: 12px;
        color: #cdd7ff;
        margin-top: 2px;
    }

    .oi-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        padding: 14px 22px 0 22px;
    }

    .oi-stat {
        background: #f3f6ff;
        border: 1px solid #e3e9fb;
        border-radius: 9px;
        padding: 8px 6px;
        text-align: center;
    }

    .oi-stat-value {
        font-size: 15px;
        font-weight: 700;
        color: #2952e3;
    }

    .oi-stat-label {
        font-size: 10px;
        color: #6b7280;
        margin-top: 1px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .oi-section {
        padding: 0 22px;
    }

    .oi-section-title {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #111827;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin: 14px 0 8px 0;
    }

    .oi-section-title svg {
        width: 14px;
        height: 14px;
        color: #2952e3;
        flex-shrink: 0;
    }

    .oi-section-rules {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
    }

    .oi-rule {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 7px 10px;
        background: #f9fafb;
        border-radius: 8px;
        font-size: 12.5px;
        color: #374151;
        line-height: 1.4;
    }

    .oi-rule svg {
        width: 14px;
        height: 14px;
        color: #2952e3;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .oi-rule strong {
        color: #111827;
    }

    .oi-note-banner {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        background: #eef2ff;
        border: 1px solid #dbe4ff;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 12.5px;
        color: #2952e3;
        margin: 16px 22px 0 22px;
    }

    .oi-note-banner svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .oi-footer {
        padding: 14px 22px 20px 22px;
    }

    /* Pre-audio "Play" overlay */
    #pre-audio-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.72);
        z-index: 10001;
        display: none;
        justify-content: center;
        align-items: center;
    }

    .pre-audio-content {
        text-align: center;
        color: #fff;
        max-width: 480px;
        padding: 0 20px;
    }

    .pre-audio-content svg {
        width: 60px;
        height: 60px;
        margin-bottom: 20px;
        opacity: .9;
    }

    .pre-audio-content p {
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 10px;
        color: #e5e7eb;
    }

    .pre-audio-play-btn {
        margin-top: 24px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 30px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 7px;
        border: none;
        background-color: #2952e3;
        color: #fff;
        cursor: pointer;
    }

    .pre-audio-play-btn:hover {
        background-color: #1e40c4;
    }
</style>

{{-- Sample sound used only for the Sound Check step --}}
<audio id="sample-audio" src="{{ asset('/public/audio/cd-audio-check.mp3') }}" preload="none"></audio>

<!-- ================= Onboarding (Pre-test) Screens ================= -->
<div id="onboarding-modal">
    <div class="onboarding-topbar">
        <div class="onboarding-user">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <span id="onboarding-username">{{ auth()->user()->name ?? 'Roy rahul' }} -
                {{ auth()->user() ? 'HICU-' . auth()->user()->id : 'HICU-024346' }}</span>
        </div>
        <div class="onboarding-volume" id="onboarding-volume">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <line x1="23" y1="9" x2="17" y2="15"></line>
                <line x1="17" y1="9" x2="23" y2="15"></line>
            </svg>
            <input type="range" id="onboarding-volume-slider" min="0" max="100" value="50">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
            </svg>
            <span id="onboarding-volume-text">50%</span>
        </div>
    </div>

    <div class="onboarding-step-indicator">
        <div class="onboarding-dot active" data-dot="1"></div>
        <div class="onboarding-dot" data-dot="2"></div>
        <div class="onboarding-dot" data-dot="3"></div>
    </div>
    <div class="onboarding-step-text" id="onboarding-step-text">Step 1 of 3</div>

    <div class="onboarding-body">

        <!-- Step 1: Confirm your details -->
        <div class="onboarding-step" data-step="1">
            <div class="onboarding-card">
                <div class="onboarding-card-header">
                    <div class="header-icons">
                        <div class="onboarding-icon-badge">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div class="onboarding-icon-badge check">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#fff"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                    </div>
                    Confirm your details
                </div>
                <div class="onboarding-card-body">
                    <div class="onboarding-detail-row">
                        <span>Name:</span>
                        <strong id="detail-name">{{ auth()->user()->name ?? 'Roy rahul' }}</strong>
                    </div>
                    <div class="onboarding-detail-row">
                        <span>Date of Test:</span>
                        <strong id="detail-date">{{ date('d-m-Y') }}</strong>
                    </div>
                    <div class="onboarding-detail-row">
                        <span>Candidate Number:</span>
                        <strong id="detail-candidate">{{ auth()->user() ? 'HICU-' . auth()->user()->id : 'CD-024346' }}</strong>
                    </div>

                    <div class="onboarding-info-note">
                        <span>ℹ️</span>
                        <span>If your details are not correct, please inform the invigilator.</span>
                    </div>

                    <button type="button" class="onboarding-btn primary" id="confirm-details-btn">My details are
                        correct</button>
                </div>
            </div>
        </div>

        <!-- Step 2: Sound Check -->
        <div class="onboarding-step" data-step="2" style="display:none;">
            <div class="onboarding-card">
                <div class="onboarding-card-header">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path
                            d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z">
                        </path>
                    </svg>
                    Sound Check
                </div>
                <div class="onboarding-card-body" style="text-align:center;">
                    <p style="font-size:14.5px; color:#374151; margin-bottom:22px;">
                        Put on your headphones and click on the Play Sound button to play a sample sound.
                    </p>
                    <button type="button" class="onboarding-btn primary" id="play-sound-btn"
                        style="width:auto; padding:11px 28px; margin:0 auto;">Play Sound</button>

                    <div class="onboarding-warning-note">
                        <span>⚠️</span>
                        <span>If you cannot hear the sound clearly, please check your audio settings.</span>
                    </div>

                    <button type="button" class="onboarding-btn" id="sound-continue-btn" disabled>Continue</button>
                </div>
            </div>
        </div>

        <!-- Step 3: Test Instructions (compact, no scroll) -->
        <div class="onboarding-step" data-step="3" style="display:none;">
            <div class="onboarding-card">

                <div class="oi-hero">
                    <div class="oi-hero-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                            <path
                                d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <div class="oi-hero-title">{{ $testTitle ?? 'IELTS Listening' }}</div>
                        <div class="oi-hero-sub">Test Instructions</div>
                    </div>
                </div>

                <div class="oi-stats">
                    <div class="oi-stat">
                        <div class="oi-stat-value">{{ $testMinutes ?? 30 }}</div>
                        <div class="oi-stat-label">Minutes</div>
                    </div>
                    <div class="oi-stat">
                        <div class="oi-stat-value">{{ $totalQuestions ?? 40 }}</div>
                        <div class="oi-stat-label">Questions</div>
                    </div>
                    <div class="oi-stat">
                        <div class="oi-stat-value">{{ $totalParts ?? 4 }}</div>
                        <div class="oi-stat-label">Parts</div>
                    </div>
                    <div class="oi-stat">
                        <div class="oi-stat-value">1x</div>
                        <div class="oi-stat-label">Each Part</div>
                    </div>
                </div>

                <div class="oi-section">
                    <div class="oi-section-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Instructions to candidates
                    </div>
                    <div class="oi-section-rules">
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Answer <strong>all</strong> questions.</span>
                        </div>
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Change answers anytime during the test.</span>
                        </div>
                    </div>
                </div>

                <div class="oi-section">
                    <div class="oi-section-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        Information for candidates
                    </div>
                    <div class="oi-section-rules">
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                            <span><strong>{{ $totalQuestions ?? 40 }} questions</strong> total.</span>
                        </div>
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                            <span>Each question = <strong>one mark</strong>.</span>
                        </div>
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                            <span><strong>{{ $totalParts ?? 4 }} parts</strong> in total.</span>
                        </div>
                        <div class="oi-rule">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                            <span>Each part plays <strong>once</strong>.</span>
                        </div>
                        <div class="oi-rule" style="grid-column: 1 / -1;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                            <span>Time is given to look through questions and check answers for each part.</span>
                        </div>
                    </div>
                </div>

                <div class="oi-note-banner">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>When you are ready to begin, click 'Start test'.</span>
                </div>

                <div class="oi-footer">
                    <button type="button" class="onboarding-btn primary" id="start-test-final-btn">Start
                        test</button>
                </div>
            </div>
        </div>

    </div>

    <button type="button" class="onboarding-back-btn" id="onboarding-back-btn" style="display:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        Back
    </button>
</div>

<!-- Pre-audio "Play" overlay — shown right before the exam audio starts -->
<div id="pre-audio-overlay">
    <div class="pre-audio-content">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
            <path
                d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z">
            </path>
        </svg>
        <p>You will be listening to an audio clip during this test. You will not be permitted to pause or rewind the
            audio while answering the questions.</p>
        <p>To continue, click Play.</p>
        <button type="button" class="pre-audio-play-btn" id="play-audio-btn">▶ Play</button>
    </div>
</div>

<!-- ============ Onboarding Screens Logic ============ -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const onboardingModal = document.getElementById('onboarding-modal');
        const preAudioOverlay = document.getElementById('pre-audio-overlay');
        const sampleAudio = document.getElementById('sample-audio');

        const dots = document.querySelectorAll('.onboarding-dot');
        const stepText = document.getElementById('onboarding-step-text');
        const steps = document.querySelectorAll('.onboarding-step');
        const volumeBox = document.getElementById('onboarding-volume');
        const volumeSlider = document.getElementById('onboarding-volume-slider');
        const volumeText = document.getElementById('onboarding-volume-text');
        const backBtn = document.getElementById('onboarding-back-btn');

        let currentOnboardingStep = 1;

        function goToOnboardingStep(step) {
            // Stop the sample sound whenever we navigate away from Sound Check
            if (currentOnboardingStep === 2 && step !== 2 && sampleAudio) {
                sampleAudio.pause();
                sampleAudio.currentTime = 0;
            }

            currentOnboardingStep = step;

            steps.forEach(s => {
                s.style.display = (parseInt(s.getAttribute('data-step'), 10) === step) ? 'block' :
                    'none';
            });

            dots.forEach(d => {
                const dNum = parseInt(d.getAttribute('data-dot'), 10);
                d.classList.remove('active', 'done');
                if (dNum < step) d.classList.add('done');
                else if (dNum === step) d.classList.add('active');
            });

            stepText.textContent = `Step ${step} of 3`;

            // Volume slider only shown during Sound Check (step 2)
            volumeBox.style.display = (step === 2) ? 'flex' : 'none';

            // Back button visible from step 2 onward
            backBtn.style.display = (step > 1) ? 'flex' : 'none';
        }

        // Step 1 -> Step 2
        document.getElementById('confirm-details-btn').addEventListener('click', function() {
            goToOnboardingStep(2);
        });

        // Sound check: play sample sound, then enable Continue
        const playSoundBtn = document.getElementById('play-sound-btn');
        const soundContinueBtn = document.getElementById('sound-continue-btn');

        playSoundBtn.addEventListener('click', function() {
            if (sampleAudio) {
                sampleAudio.currentTime = 0;
                sampleAudio.volume = (parseInt(volumeSlider.value, 10) || 50) / 100;
                sampleAudio.play().catch(function(err) {
                    console.log('Sample sound play blocked:', err);
                });
            }
            soundContinueBtn.disabled = false;
        });

        volumeSlider.addEventListener('input', function() {
            volumeText.textContent = this.value + '%';
            if (sampleAudio) sampleAudio.volume = (parseInt(this.value, 10) || 0) / 100;
        });

        // Step 2 -> Step 3
        soundContinueBtn.addEventListener('click', function() {
            if (sampleAudio) {
                sampleAudio.pause();
                sampleAudio.currentTime = 0;
            }
            goToOnboardingStep(3);
        });

        // Back button: go one step back
        backBtn.addEventListener('click', function() {
            if (currentOnboardingStep > 1) goToOnboardingStep(currentOnboardingStep - 1);
        });

        // Step 3 -> Pre-audio "Play" overlay (hand-off to the exam's own start logic)
        document.getElementById('start-test-final-btn').addEventListener('click', function() {
            onboardingModal.style.display = 'none';
            preAudioOverlay.style.display = 'flex';
        });

        goToOnboardingStep(1);
    });
</script>
