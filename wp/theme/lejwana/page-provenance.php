<?php
lejwana_set_page_meta(
  'Provenance | Natural Polished Diamonds from Southern Africa | Lejwana',
  'Follow a diamond\'s journey from rough to polished: origin, registration, planning, cutting, grading and a digital Diamond Passport, built from the records available for each stone.'
);
get_header();
?>

<main id="main">
  <!-- Gem artwork, drawn once and reused by <use> across the page: the
       slider, the planning view, the record thumbnails and the phone.
       Sized to nothing rather than [hidden], because gradients and filters
       inside a display:none SVG don't paint where they're referenced. -->
  <svg class="gem-sprite" width="0" height="0" aria-hidden="true" focusable="false">
    <defs>
      <linearGradient id="gem-ice-a" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#FFFFFF"/>
        <stop offset="1" stop-color="#E8F0F7"/>
      </linearGradient>
      <linearGradient id="gem-ice-b" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0" stop-color="#E8F0F7"/>
        <stop offset="1" stop-color="#A8CCE8"/>
      </linearGradient>
      <linearGradient id="gem-ice-c" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#C7DEF0"/>
        <stop offset="1" stop-color="#75AADB"/>
      </linearGradient>
      <filter id="gem-frost" x="-6%" y="-6%" width="112%" height="112%">
        <!-- A low-frequency warp roughens the edges; fine grain frosts the faces. -->
        <feTurbulence type="fractalNoise" baseFrequency="0.018" numOctaves="2" seed="3" result="warp"/>
        <feDisplacementMap in="SourceGraphic" in2="warp" scale="16" xChannelSelector="R" yChannelSelector="G" result="shape"/>
        <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="4" result="noise"/>
        <feColorMatrix in="noise" type="matrix" values="0 0 0 0 0.12  0 0 0 0 0.23  0 0 0 0 0.37  0 0 0 0.24 0" result="grain"/>
        <feComposite in="grain" in2="shape" operator="in" result="grainClip"/>
        <feMerge><feMergeNode in="shape"/><feMergeNode in="grainClip"/></feMerge>
      </filter>
    </defs>

    <!-- Rough: matte, frosted, irregular — a natural octahedral crystal. -->
    <symbol id="gem-rough" viewBox="0 0 400 400">
      <g filter="url(#gem-frost)" stroke="#1E3A5F" stroke-opacity="0.55" stroke-width="1.3" stroke-linejoin="round">
        <polygon points="200,38 292,78 196,150" fill="#EEF2F5"/>
        <polygon points="102,84 200,38 196,150" fill="#DCE4EC"/>
        <polygon points="52,180 102,84 196,150" fill="#C8D5E2"/>
        <polygon points="292,78 352,172 236,236 196,150" fill="#E3EAF1"/>
        <polygon points="352,172 330,282 236,236" fill="#CFDBE6"/>
        <polygon points="330,282 252,356 236,236" fill="#B9C9D9"/>
        <polygon points="252,356 150,360 150,250 236,236" fill="#D3DDE7"/>
        <polygon points="150,360 72,290 150,250" fill="#BCCBDB"/>
        <polygon points="72,290 52,180 150,250" fill="#D0DBE6"/>
        <polygon points="52,180 196,150 150,250" fill="#E6ECF2"/>
        <polygon points="196,150 236,236 150,250" fill="#F2F0EA"/>
      </g>
    </symbol>

    <!-- Polished: side profile of a round brilliant — crown, girdle, pavilion. -->
    <symbol id="gem-polished" viewBox="0 0 400 400">
      <g stroke="#1E3A5F" stroke-width="1.4" stroke-linejoin="round">
        <polygon points="62,165 140,105 120,165" fill="url(#gem-ice-b)"/>
        <polygon points="140,105 200,165 120,165" fill="url(#gem-ice-a)"/>
        <polygon points="140,105 260,105 200,165" fill="#FFFFFF"/>
        <polygon points="260,105 280,165 200,165" fill="url(#gem-ice-a)"/>
        <polygon points="260,105 338,165 280,165" fill="url(#gem-ice-c)"/>
        <polygon points="62,165 120,165 200,362" fill="url(#gem-ice-c)"/>
        <polygon points="120,165 200,165 200,362" fill="url(#gem-ice-a)"/>
        <polygon points="200,165 280,165 200,362" fill="url(#gem-ice-b)"/>
        <polygon points="280,165 338,165 200,362" fill="url(#gem-ice-c)"/>
        <path d="M91 165 L200 362 M309 165 L200 362 M160 165 L200 362 M240 165 L200 362" fill="none" stroke-opacity="0.35"/>
      </g>
      <g fill="#B08D57">
        <path d="M314 74 l4 12 l12 4 l-12 4 l-4 12 l-4 -12 l-12 -4 l12 -4z"/>
        <path d="M86 112 l3 8 l8 3 l-8 3 l-3 8 l-3 -8 l-8 -3 l8 -3z"/>
        <path d="M330 236 l2.5 7 l7 2.5 l-7 2.5 l-2.5 7 l-2.5 -7 l-7 -2.5 l7 -2.5z"/>
      </g>
    </symbol>
  </svg>


    <!-- Hero -->
    <section class="hero hero--split prov-hero">
      <div class="container hero__split prov-hero__grid">
        <div class="prov-hero__copy">
          <span class="eyebrow">Services &middot; Provenance</span>
          <h1 class="prov-hero__title">Every diamond has a journey. <span class="prov-hero__accent">Know what lies behind the stone.</span></h1>
        </div>
        <figure class="prov-hero__figure">
          <img class="prov-hero__image" src="<?php lejwana_the_asset( 'images/network-hero.jpg' ); ?>" width="1300" height="816" alt="Illustration of a polished diamond in watercolour blues, framed by gold lines.">
        </figure>
      </div>
    </section>

    <!-- Journey overview -->
    <section class="section journey-intro" id="journey" aria-labelledby="journey-title">
      <div class="container">
        <div class="journey-intro__head reveal">
          <span class="eyebrow">The journey</span>
          <h2 class="section__title" id="journey-title">From rough to polished</h2>
          <p>Explore how a diamond moves through the supply chain, what happens at each stage and the records that help establish its provenance.</p>
        </div>

        <ol class="journey-map reveal">
          <li class="journey-map__stage">
            <a class="journey-map__link" href="#stage-1">
              <img class="journey-map__image" src="<?php lejwana_the_asset( 'images/Mine.jpg' ); ?>" width="118" height="118" alt="" loading="lazy" decoding="async">
              <span class="journey-map__number">01</span>
              <span class="journey-map__name">Origin and sourcing</span>
            </a>
          </li>
          <li class="journey-map__stage">
            <a class="journey-map__link" href="#stage-2">
              <img class="journey-map__image" src="<?php lejwana_the_asset( 'images/RoughTrading.jpg' ); ?>" width="118" height="118" alt="" loading="lazy" decoding="async">
              <span class="journey-map__number">02</span>
              <span class="journey-map__name">Rough diamond registration</span>
            </a>
          </li>
          <li class="journey-map__stage">
            <a class="journey-map__link" href="#stage-3">
              <img class="journey-map__image" src="<?php lejwana_the_asset( 'images/Sort.jpg' ); ?>" width="118" height="118" alt="" loading="lazy" decoding="async">
              <span class="journey-map__number">03</span>
              <span class="journey-map__name">Planning and assessment</span>
            </a>
          </li>
          <li class="journey-map__stage">
            <a class="journey-map__link" href="#stage-4">
              <img class="journey-map__image" src="<?php lejwana_the_asset( 'images/Cut.jpg' ); ?>" width="118" height="118" alt="" loading="lazy" decoding="async">
              <span class="journey-map__number">04</span>
              <span class="journey-map__name">Cutting and polishing</span>
            </a>
          </li>
          <li class="journey-map__stage">
            <a class="journey-map__link" href="#stage-5">
              <img class="journey-map__image" src="<?php lejwana_the_asset( 'images/Polished.jpg' ); ?>" width="118" height="118" alt="" loading="lazy" decoding="async">
              <span class="journey-map__number">05</span>
              <span class="journey-map__name">Grading and identification</span>
            </a>
          </li>
          <li class="journey-map__stage journey-map__stage--here">
            <a class="journey-map__link" href="#stage-6">
              <span class="journey-map__image journey-map__image--qr" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="40" height="40"><path fill="none" stroke="currentColor" stroke-width="1.5" d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM6 6h1v1H6zM17 6h1v1h-1zM6 17h1v1H6zM14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14v2"/></svg>
              </span>
              <span class="journey-map__number">06</span>
              <span class="journey-map__name">Your Diamond Passport</span>
            </a>
          </li>
        </ol>
      </div>
    </section>

    <!-- The six stages. The sticky nav is scoped to this wrapper, so it
         appears with stage 1 and leaves with the records strip. -->
    <div class="journey" data-journey>
      <nav class="journey-nav" aria-label="Journey stages">
        <div class="container container--wide journey-nav__inner">
          <ol class="journey-nav__list">
            <li><a class="journey-nav__link" href="#stage-1"><span class="journey-nav__num">01</span> Origin</a></li>
            <li><a class="journey-nav__link" href="#stage-2"><span class="journey-nav__num">02</span> Registration</a></li>
            <li><a class="journey-nav__link" href="#stage-3"><span class="journey-nav__num">03</span> Planning</a></li>
            <li><a class="journey-nav__link" href="#stage-4"><span class="journey-nav__num">04</span> Cutting</a></li>
            <li><a class="journey-nav__link" href="#stage-5"><span class="journey-nav__num">05</span> Grading</a></li>
            <li><a class="journey-nav__link" href="#stage-6"><span class="journey-nav__num">06</span> Passport</a></li>
          </ol>
        </div>
        <div class="journey-nav__progress" aria-hidden="true"><span class="journey-nav__bar"></span></div>
      </nav>

      <!-- 01. Origin and sourcing -->
      <section class="stage" id="stage-1" aria-labelledby="stage-1-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">01</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">01</span>
            <h3 class="stage__title" id="stage-1-title"><span class="u-visually-hidden">01. </span>Origin and sourcing</h3>
            <p class="stage__tagline">Understanding where the journey begins.</p>
          </div>

          <div class="stage__visual reveal">
            <div class="origin-map">
              <div class="pill-group origin-map__switch" role="group" aria-label="Show a country" hidden>
                <button class="pill pill--active" type="button" aria-pressed="true" data-map-choice="botswana">Botswana</button>
                <button class="pill" type="button" aria-pressed="false" data-map-choice="angola">Angola</button>
                <button class="pill" type="button" aria-pressed="false" data-map-choice="south-africa">South Africa</button>
                <button class="pill" type="button" aria-pressed="false" data-map-choice="namibia">Namibia</button>
                <button class="pill" type="button" aria-pressed="false" data-map-choice="lesotho">Lesotho</button>
              </div>
              <figure class="origin-map__figure">
                <img class="origin-map__image" data-map="botswana" src="<?php lejwana_the_asset( 'images/botswan-map.jpeg' ); ?>" width="1024" height="1049" alt="Watercolour map of Botswana." loading="lazy" decoding="async">
                <img class="origin-map__image" data-map="angola" src="<?php lejwana_the_asset( 'images/angola-map.jpeg' ); ?>" width="976" height="1097" alt="Watercolour map of Angola." loading="lazy" decoding="async" hidden>
                <img class="origin-map__image" data-map="south-africa" src="<?php lejwana_the_asset( 'images/south-africa-map.jpeg' ); ?>" width="1111" height="944" alt="Watercolour map of South Africa." loading="lazy" decoding="async" hidden>
                <img class="origin-map__image" data-map="namibia" src="<?php lejwana_the_asset( 'images/namibia-map.jpeg' ); ?>" width="1053" height="1008" alt="Watercolour map of Namibia." loading="lazy" decoding="async" hidden>
                <img class="origin-map__image" data-map="lesotho" src="<?php lejwana_the_asset( 'images/lesotho-map.jpeg' ); ?>" width="1029" height="1024" alt="Watercolour map of Lesotho." loading="lazy" decoding="async" hidden>
              </figure>
            </div>
          </div>

          <div class="stage__body reveal">
            <div class="stage-tabs" data-tabs>
              <div class="stage-tabs__list" role="tablist" aria-label="Origin and sourcing" hidden>
                <button class="stage-tabs__tab" role="tab" id="s1-tab-a" aria-controls="s1-panel-a" aria-selected="true">The stage</button>
                <button class="stage-tabs__tab" role="tab" id="s1-tab-b" aria-controls="s1-panel-b" aria-selected="false" tabindex="-1">Records <span class="stage-tabs__count">4</span></button>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s1-panel-a" aria-labelledby="s1-tab-a">
                <p>Rough diamonds are sourced from established producers and suppliers across Botswana, Angola, South Africa, Namibia and Lesotho.</p>
                <p>Where origin documents exist, we collect them to mark where the journey starts.</p>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s1-panel-b" aria-labelledby="s1-tab-b">
                <h4 class="stage-tabs__heading">Records may include:</h4>
                <ul class="record-list">
                  <li class="record-list__item">Producer and supplier information</li>
                  <li class="record-list__item">Country of origin documentation</li>
                  <li class="record-list__item">Kimberley Process certificates</li>
                  <li class="record-list__item">Rough parcel records</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 02. Rough diamond registration -->
      <section class="stage stage--flip" id="stage-2" aria-labelledby="stage-2-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">02</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">02</span>
            <h3 class="stage__title" id="stage-2-title"><span class="u-visually-hidden">02. </span>Rough diamond registration</h3>
            <p class="stage__tagline">Recording the stone before transformation.</p>
          </div>

          <div class="stage__visual reveal">
            <article class="record-card" aria-label="Example rough diamond record">
              <header class="record-card__head">
                <span class="record-card__kicker">Rough diamond record</span>
                <span class="sample-tag">Illustrative</span>
              </header>
              <div class="record-card__stone">
                <svg class="record-card__gem" viewBox="0 0 400 400" aria-hidden="true"><use href="#gem-rough"/></svg>
                <div>
                  <span class="record-card__ref">Ref. LJ&ndash;R&ndash;0000</span>
                  <span class="record-card__status"><span class="record-card__status-gem" aria-hidden="true"></span>Registered</span>
                </div>
              </div>
              <dl class="record-card__fields">
                <div><dt>Form</dt><dd>Rough, single stone</dd></div>
                <div><dt>Origin</dt><dd>Southern Africa</dd></div>
                <div><dt>Parcel</dt><dd>Identified</dd></div>
              </dl>
              <div class="record-card__linked">
                <span class="record-card__linked-label">Linked to this record</span>
                <button class="record-card__doc" type="button" data-open-record="rough-photos">
                  <span class="record-card__doc-icon record-card__doc-icon--photo" aria-hidden="true"></span>Rough photographs
                </button>
                <button class="record-card__doc" type="button" data-open-record="kp-certificate">
                  <span class="record-card__doc-icon" aria-hidden="true"></span>Kimberley Process certificate
                </button>
                <button class="record-card__doc" type="button" data-open-record="movement">
                  <span class="record-card__doc-icon" aria-hidden="true"></span>Transaction and movement
                </button>
              </div>
            </article>
          </div>

          <div class="stage__body reveal">
            <div class="stage-tabs" data-tabs>
              <div class="stage-tabs__list" role="tablist" aria-label="Rough diamond registration" hidden>
                <button class="stage-tabs__tab" role="tab" id="s2-tab-a" aria-controls="s2-panel-a" aria-selected="true">The stage</button>
                <button class="stage-tabs__tab" role="tab" id="s2-tab-b" aria-controls="s2-panel-b" aria-selected="false" tabindex="-1">Records <span class="stage-tabs__count">4</span></button>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s2-panel-a" aria-labelledby="s2-tab-a">
                <p>The rough stone or parcel is recorded before cutting begins.</p>
                <p>Photographs and source documents are linked to its record, giving a fixed reference point.</p>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s2-panel-b" aria-labelledby="s2-tab-b">
                <h4 class="stage-tabs__heading">Records may include:</h4>
                <ul class="record-list">
                  <li class="record-list__item">Rough diamond photographs</li>
                  <li class="record-list__item">Parcel identification</li>
                  <li class="record-list__item">Source documentation</li>
                  <li class="record-list__item">Relevant transaction and movement records</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 03. Planning and assessment -->
      <section class="stage" id="stage-3" aria-labelledby="stage-3-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">03</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">03</span>
            <h3 class="stage__title" id="stage-3-title"><span class="u-visually-hidden">03. </span>Planning and assessment</h3>
            <p class="stage__tagline">Understanding the potential within the rough.</p>
          </div>

          <div class="stage__visual reveal">
            <div class="plan-view" data-plan>
              <div class="pill-group plan-view__switch" role="group" aria-label="Planned shape" hidden>
                <span class="pill-group__label">Plan</span>
                <button class="pill pill--active" type="button" aria-pressed="true" data-plan-choice="none">Rough</button>
                <button class="pill" type="button" aria-pressed="false" data-plan-choice="round">Round</button>
                <button class="pill" type="button" aria-pressed="false" data-plan-choice="oval">Oval</button>
                <button class="pill" type="button" aria-pressed="false" data-plan-choice="emerald">Emerald</button>
              </div>
              <figure class="plan-view__figure">
                <svg class="plan-view__svg" viewBox="0 0 400 400" role="img" aria-labelledby="plan-caption">
                  <defs>
                    <clipPath id="plan-clip"><path data-plan-clip d="M0 0H400V400H0Z"/></clipPath>
                  </defs>
                  <use class="plan-view__rough-dim" href="#gem-rough"/>
                  <use class="plan-view__rough" href="#gem-rough" clip-path="url(#plan-clip)"/>
                  <g class="plan-view__outline" fill="none" stroke="#84683E" stroke-width="2" stroke-dasharray="6 5">
                    <g data-plan-shape="round" hidden>
                      <circle cx="200" cy="200" r="110"/>
                      <path stroke-dasharray="none" stroke-opacity="0.55" stroke-width="1.2" d="M200 145 L239 161 L255 200 L239 239 L200 255 L161 239 L145 200 L161 161 Z M200 90 L200 145 M278 122 L239 161 M310 200 L255 200 M278 278 L239 239 M200 310 L200 255 M122 278 L161 239 M90 200 L145 200 M122 122 L161 161"/>
                    </g>
                    <g data-plan-shape="oval" hidden>
                      <ellipse cx="200" cy="200" rx="90" ry="125"/>
                      <path stroke-dasharray="none" stroke-opacity="0.55" stroke-width="1.2" d="M200 140 L232 170 L238 200 L232 230 L200 260 L168 230 L162 200 L168 170 Z M200 75 L200 140 M200 325 L200 260 M110 200 L162 200 M290 200 L238 200"/>
                    </g>
                    <g data-plan-shape="emerald" hidden>
                      <path d="M150 85 L250 85 L270 105 L270 295 L250 315 L150 315 L130 295 L130 105 Z"/>
                      <path stroke-dasharray="none" stroke-opacity="0.55" stroke-width="1.2" d="M160 103 L240 103 L252 115 L252 285 L240 297 L160 297 L148 285 L148 115 Z M170 121 L230 121 L234 125 L234 275 L230 279 L170 279 L166 275 L166 125 Z"/>
                    </g>
                  </g>
                </svg>
                <figcaption class="plan-view__caption" id="plan-caption" aria-live="polite" data-plan-caption>The rough stone, before a plan is drawn.</figcaption>
              </figure>
              <ul class="plan-view__legend" aria-hidden="true">
                <li><span class="plan-view__key plan-view__key--outline"></span>Planned outline</li>
                <li><span class="plan-view__key plan-view__key--removed"></span>Material removed</li>
              </ul>
            </div>
          </div>

          <div class="stage__body reveal">
            <div class="stage-tabs" data-tabs>
              <div class="stage-tabs__list" role="tablist" aria-label="Planning and assessment" hidden>
                <button class="stage-tabs__tab" role="tab" id="s3-tab-a" aria-controls="s3-panel-a" aria-selected="true">The stage</button>
                <button class="stage-tabs__tab" role="tab" id="s3-tab-b" aria-controls="s3-panel-b" aria-selected="false" tabindex="-1">Records <span class="stage-tabs__count">4</span></button>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s3-panel-a" aria-labelledby="s3-tab-a">
                <p>The rough is examined for shape, size, clarity and potential yield.</p>
                <p>This decides how it will be cut. Where available, the plan is added to its record.</p>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s3-panel-b" aria-labelledby="s3-tab-b">
                <h4 class="stage-tabs__heading">Records may include:</h4>
                <ul class="record-list">
                  <li class="record-list__item">Rough diamond images</li>
                  <li class="record-list__item">Assessment details</li>
                  <li class="record-list__item">Cutting plans</li>
                  <li class="record-list__item">Estimated polished yield</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 04. Cutting and polishing -->
      <section class="stage stage--flip" id="stage-4" aria-labelledby="stage-4-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">04</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">04</span>
            <h3 class="stage__title" id="stage-4-title"><span class="u-visually-hidden">04. </span>Cutting and polishing</h3>
            <p class="stage__tagline">From rough stone to finished diamond.</p>
          </div>

          <div class="stage__visual reveal">
            <div class="compare" data-compare style="--compare: 50%">
              <div class="compare__frame">
                <figure class="compare__layer compare__layer--after">
                  <svg class="compare__gem" viewBox="0 0 400 400" role="img" aria-label="The same diamond after cutting and polishing"><use href="#gem-polished"/></svg>
                  <figcaption class="compare__label compare__label--after">Polished</figcaption>
                </figure>
                <figure class="compare__layer compare__layer--before">
                  <svg class="compare__gem" viewBox="0 0 400 400" role="img" aria-label="A rough diamond before cutting"><use href="#gem-rough"/></svg>
                  <figcaption class="compare__label compare__label--before">Rough</figcaption>
                </figure>
                <span class="compare__handle" aria-hidden="true"><span class="compare__grip"></span></span>
                <label class="u-visually-hidden" for="compare-range">Slide between the rough and polished diamond</label>
                <input class="compare__range" id="compare-range" type="range" min="0" max="100" value="50" hidden>
              </div>
              <p class="compare__hint" aria-hidden="true" hidden>Drag to compare</p>
            </div>
          </div>

          <div class="stage__body reveal">
            <div class="stage-tabs" data-tabs>
              <div class="stage-tabs__list" role="tablist" aria-label="Cutting and polishing" hidden>
                <button class="stage-tabs__tab" role="tab" id="s4-tab-a" aria-controls="s4-panel-a" aria-selected="true">The stage</button>
                <button class="stage-tabs__tab" role="tab" id="s4-tab-b" aria-controls="s4-panel-b" aria-selected="false" tabindex="-1">Records <span class="stage-tabs__count">4</span></button>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s4-panel-a" aria-labelledby="s4-tab-a">
                <p>Skilled manufacturers cut and polish the rough, bringing out its brilliance and shape.</p>
                <p>Where documented, photographs, video and production records show the change.</p>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s4-panel-b" aria-labelledby="s4-tab-b">
                <h4 class="stage-tabs__heading">Records may include:</h4>
                <ul class="record-list">
                  <li class="record-list__item">Cutting and polishing information</li>
                  <li class="record-list__item">Before and after photographs</li>
                  <li class="record-list__item">Production records</li>
                  <li class="record-list__item">Manufacturing details</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 05. Grading and identification -->
      <section class="stage" id="stage-5" aria-labelledby="stage-5-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">05</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">05</span>
            <h3 class="stage__title" id="stage-5-title"><span class="u-visually-hidden">05. </span>Grading and identification</h3>
            <p class="stage__tagline">Establishing the identity of the polished diamond.</p>
          </div>

          <div class="stage__visual reveal">
            <div class="grading" data-tabs>
              <div class="grading__switch" role="tablist" aria-label="Grading and identification" hidden>
                <button class="grading__tab" role="tab" id="g-tab-a" aria-controls="g-panel-a" aria-selected="true">Grading report</button>
                <button class="grading__tab" role="tab" id="g-tab-b" aria-controls="g-panel-b" aria-selected="false" tabindex="-1">Laser inscription</button>
              </div>

              <div class="grading__panel" role="tabpanel" id="g-panel-a" aria-labelledby="g-tab-a">
                <button class="report-card" type="button" data-open-record="grading-report" aria-label="Preview an example grading report">
                  <span class="report-card__head">
                    <span class="report-card__kicker">Diamond grading report</span>
                    <span class="sample-tag">Illustrative</span>
                  </span>
                  <span class="report-card__body">
                    <span class="report-card__rows">
                      <span class="report-card__row"><span>Shape</span><span>Round brilliant</span></span>
                      <span class="report-card__row"><span>Carat weight</span><span>1.02 ct</span></span>
                      <span class="report-card__row"><span>Colour</span><span>F</span></span>
                      <span class="report-card__row"><span>Clarity</span><span>VS1</span></span>
                      <span class="report-card__row"><span>Cut</span><span>Excellent</span></span>
                      <span class="report-card__row"><span>Inscription</span><span>GIA 0000000000</span></span>
                    </span>
                    <svg class="report-card__gem" viewBox="0 0 400 400" aria-hidden="true"><use href="#gem-polished"/></svg>
                  </span>
                  <span class="report-card__open">View report</span>
                </button>
              </div>

              <div class="grading__panel" role="tabpanel" id="g-panel-b" aria-labelledby="g-tab-b">
                <figure class="loupe">
                  <svg class="loupe__svg" viewBox="0 0 400 300" role="img" aria-labelledby="loupe-caption">
                    <defs>
                      <clipPath id="loupe-clip"><circle cx="250" cy="150" r="110"/></clipPath>
                      <path id="girdle-text-path" d="M150 158 Q250 132 350 158"/>
                    </defs>
                    <!-- The whole stone, small, with the loupe's target marked. -->
                    <use href="#gem-polished" x="0" y="40" width="200" height="200"/>
                    <circle cx="100" cy="122" r="12" fill="none" stroke="#84683E" stroke-width="1.5"/>
                    <path d="M111 117 L146 98" stroke="#84683E" stroke-width="1" stroke-dasharray="3 3"/>
                    <!-- The girdle, magnified. -->
                    <g clip-path="url(#loupe-clip)">
                      <rect x="140" y="40" width="220" height="220" fill="#E8F0F7"/>
                      <path d="M140 100 Q250 70 360 100 L360 134 Q250 108 140 134 Z" fill="#C7DEF0" stroke="#1E3A5F" stroke-width="1"/>
                      <path d="M140 134 Q250 108 360 134 L360 182 Q250 156 140 182 Z" fill="#FFFFFF" stroke="#1E3A5F" stroke-width="1"/>
                      <path d="M140 182 Q250 156 360 182 L360 260 L140 260 Z" fill="#A8CCE8" stroke="#1E3A5F" stroke-width="1"/>
                      <text class="loupe__text"><textPath href="#girdle-text-path" startOffset="50%" text-anchor="middle">GIA 0000000000</textPath></text>
                    </g>
                    <circle cx="250" cy="150" r="110" fill="none" stroke="#1E3A5F" stroke-width="3"/>
                    <circle cx="250" cy="150" r="116" fill="none" stroke="#CDB78E" stroke-width="1"/>
                  </svg>
                  <figcaption class="loupe__caption" id="loupe-caption">Under magnification, an inscription on the girdle links the stone to its report. <span class="sample-tag">Illustrative</span></figcaption>
                </figure>
              </div>
            </div>
          </div>

          <div class="stage__body reveal">
            <div class="stage-tabs" data-tabs>
              <div class="stage-tabs__list" role="tablist" aria-label="Grading and identification" hidden>
                <button class="stage-tabs__tab" role="tab" id="s5-tab-a" aria-controls="s5-panel-a" aria-selected="true">The stage</button>
                <button class="stage-tabs__tab" role="tab" id="s5-tab-b" aria-controls="s5-panel-b" aria-selected="false" tabindex="-1">Records <span class="stage-tabs__count">4</span></button>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s5-panel-a" aria-labelledby="s5-tab-a">
                <p>The polished diamond can be graded by a recognised laboratory. Where available, a GIA report gives an independent record of its carat, colour, clarity and cut.</p>
                <p>A laser inscription, where present, links the stone to its report.</p>
              </div>
              <div class="stage-tabs__panel" role="tabpanel" id="s5-panel-b" aria-labelledby="s5-tab-b">
                <h4 class="stage-tabs__heading">Records may include:</h4>
                <ul class="record-list">
                  <li class="record-list__item">GIA grading report</li>
                  <li class="record-list__item">Carat weight, colour and clarity details</li>
                  <li class="record-list__item">Laser inscription information</li>
                  <li class="record-list__item">Final polished diamond photographs</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 06. Your Diamond Passport -->
      <section class="stage stage--flip stage--passport" id="stage-6" aria-labelledby="stage-6-title">
        <div class="container stage__grid">
          <div class="stage__spine" aria-hidden="true"><span class="stage__spine-fill"></span><span class="stage__node">06</span></div>

          <div class="stage__head reveal">
            <span class="stage__number" aria-hidden="true">06</span>
            <h3 class="stage__title" id="stage-6-title"><span class="u-visually-hidden">06. </span>Your Diamond Passport</h3>
            <p class="stage__tagline">The journey, brought together in one place.</p>
          </div>

          <div class="stage__visual stage__visual--bare reveal">
            <div class="passport">
              <div class="qr-card" aria-hidden="true">
                <svg class="qr-card__code" viewBox="-2 -2 29 29" width="132" height="132"><rect x="-2" y="-2" width="29" height="29" fill="#FFFFFF"/><path fill="#1E3A5F" d="M0 0h1v1h-1zM1 0h1v1h-1zM2 0h1v1h-1zM3 0h1v1h-1zM4 0h1v1h-1zM5 0h1v1h-1zM6 0h1v1h-1zM8 0h1v1h-1zM9 0h1v1h-1zM10 0h1v1h-1zM11 0h1v1h-1zM12 0h1v1h-1zM14 0h1v1h-1zM15 0h1v1h-1zM18 0h1v1h-1zM19 0h1v1h-1zM20 0h1v1h-1zM21 0h1v1h-1zM22 0h1v1h-1zM23 0h1v1h-1zM24 0h1v1h-1zM0 1h1v1h-1zM6 1h1v1h-1zM8 1h1v1h-1zM9 1h1v1h-1zM10 1h1v1h-1zM12 1h1v1h-1zM13 1h1v1h-1zM15 1h1v1h-1zM16 1h1v1h-1zM18 1h1v1h-1zM24 1h1v1h-1zM0 2h1v1h-1zM2 2h1v1h-1zM3 2h1v1h-1zM4 2h1v1h-1zM6 2h1v1h-1zM11 2h1v1h-1zM15 2h1v1h-1zM18 2h1v1h-1zM20 2h1v1h-1zM21 2h1v1h-1zM22 2h1v1h-1zM24 2h1v1h-1zM0 3h1v1h-1zM2 3h1v1h-1zM3 3h1v1h-1zM4 3h1v1h-1zM6 3h1v1h-1zM9 3h1v1h-1zM10 3h1v1h-1zM11 3h1v1h-1zM13 3h1v1h-1zM14 3h1v1h-1zM18 3h1v1h-1zM20 3h1v1h-1zM21 3h1v1h-1zM22 3h1v1h-1zM24 3h1v1h-1zM0 4h1v1h-1zM2 4h1v1h-1zM3 4h1v1h-1zM4 4h1v1h-1zM6 4h1v1h-1zM8 4h1v1h-1zM15 4h1v1h-1zM18 4h1v1h-1zM20 4h1v1h-1zM21 4h1v1h-1zM22 4h1v1h-1zM24 4h1v1h-1zM0 5h1v1h-1zM6 5h1v1h-1zM8 5h1v1h-1zM9 5h1v1h-1zM12 5h1v1h-1zM13 5h1v1h-1zM14 5h1v1h-1zM15 5h1v1h-1zM16 5h1v1h-1zM18 5h1v1h-1zM24 5h1v1h-1zM0 6h1v1h-1zM1 6h1v1h-1zM2 6h1v1h-1zM3 6h1v1h-1zM4 6h1v1h-1zM5 6h1v1h-1zM6 6h1v1h-1zM12 6h1v1h-1zM13 6h1v1h-1zM14 6h1v1h-1zM18 6h1v1h-1zM19 6h1v1h-1zM20 6h1v1h-1zM21 6h1v1h-1zM22 6h1v1h-1zM23 6h1v1h-1zM24 6h1v1h-1zM10 7h1v1h-1zM14 7h1v1h-1zM15 7h1v1h-1zM16 7h1v1h-1zM0 8h1v1h-1zM5 8h1v1h-1zM6 8h1v1h-1zM8 8h1v1h-1zM11 8h1v1h-1zM12 8h1v1h-1zM15 8h1v1h-1zM16 8h1v1h-1zM17 8h1v1h-1zM20 8h1v1h-1zM24 8h1v1h-1zM1 9h1v1h-1zM2 9h1v1h-1zM7 9h1v1h-1zM10 9h1v1h-1zM11 9h1v1h-1zM12 9h1v1h-1zM13 9h1v1h-1zM15 9h1v1h-1zM16 9h1v1h-1zM17 9h1v1h-1zM19 9h1v1h-1zM20 9h1v1h-1zM23 9h1v1h-1zM3 10h1v1h-1zM4 10h1v1h-1zM5 10h1v1h-1zM6 10h1v1h-1zM8 10h1v1h-1zM9 10h1v1h-1zM16 10h1v1h-1zM18 10h1v1h-1zM19 10h1v1h-1zM0 11h1v1h-1zM5 11h1v1h-1zM7 11h1v1h-1zM16 11h1v1h-1zM17 11h1v1h-1zM18 11h1v1h-1zM19 11h1v1h-1zM20 11h1v1h-1zM21 11h1v1h-1zM0 12h1v1h-1zM3 12h1v1h-1zM6 12h1v1h-1zM8 12h1v1h-1zM15 12h1v1h-1zM16 12h1v1h-1zM17 12h1v1h-1zM19 12h1v1h-1zM21 12h1v1h-1zM22 12h1v1h-1zM23 12h1v1h-1zM1 13h1v1h-1zM5 13h1v1h-1zM6 13h1v1h-1zM7 13h1v1h-1zM9 13h1v1h-1zM15 13h1v1h-1zM19 13h1v1h-1zM20 13h1v1h-1zM22 13h1v1h-1zM23 13h1v1h-1zM2 14h1v1h-1zM4 14h1v1h-1zM6 14h1v1h-1zM7 14h1v1h-1zM15 14h1v1h-1zM16 14h1v1h-1zM17 14h1v1h-1zM18 14h1v1h-1zM19 14h1v1h-1zM21 14h1v1h-1zM23 14h1v1h-1zM24 14h1v1h-1zM0 15h1v1h-1zM1 15h1v1h-1zM2 15h1v1h-1zM5 15h1v1h-1zM6 15h1v1h-1zM8 15h1v1h-1zM10 15h1v1h-1zM13 15h1v1h-1zM17 15h1v1h-1zM21 15h1v1h-1zM22 15h1v1h-1zM23 15h1v1h-1zM24 15h1v1h-1zM0 16h1v1h-1zM2 16h1v1h-1zM3 16h1v1h-1zM4 16h1v1h-1zM8 16h1v1h-1zM9 16h1v1h-1zM10 16h1v1h-1zM11 16h1v1h-1zM12 16h1v1h-1zM13 16h1v1h-1zM14 16h1v1h-1zM18 16h1v1h-1zM20 16h1v1h-1zM21 16h1v1h-1zM22 16h1v1h-1zM23 16h1v1h-1zM24 16h1v1h-1zM8 17h1v1h-1zM9 17h1v1h-1zM10 17h1v1h-1zM17 17h1v1h-1zM18 17h1v1h-1zM20 17h1v1h-1zM23 17h1v1h-1zM0 18h1v1h-1zM1 18h1v1h-1zM2 18h1v1h-1zM3 18h1v1h-1zM4 18h1v1h-1zM5 18h1v1h-1zM6 18h1v1h-1zM14 18h1v1h-1zM15 18h1v1h-1zM16 18h1v1h-1zM17 18h1v1h-1zM18 18h1v1h-1zM0 19h1v1h-1zM6 19h1v1h-1zM8 19h1v1h-1zM9 19h1v1h-1zM10 19h1v1h-1zM12 19h1v1h-1zM16 19h1v1h-1zM17 19h1v1h-1zM22 19h1v1h-1zM23 19h1v1h-1zM24 19h1v1h-1zM0 20h1v1h-1zM2 20h1v1h-1zM3 20h1v1h-1zM4 20h1v1h-1zM6 20h1v1h-1zM9 20h1v1h-1zM11 20h1v1h-1zM12 20h1v1h-1zM13 20h1v1h-1zM15 20h1v1h-1zM18 20h1v1h-1zM19 20h1v1h-1zM22 20h1v1h-1zM23 20h1v1h-1zM24 20h1v1h-1zM0 21h1v1h-1zM2 21h1v1h-1zM3 21h1v1h-1zM4 21h1v1h-1zM6 21h1v1h-1zM11 21h1v1h-1zM14 21h1v1h-1zM15 21h1v1h-1zM17 21h1v1h-1zM18 21h1v1h-1zM19 21h1v1h-1zM20 21h1v1h-1zM21 21h1v1h-1zM23 21h1v1h-1zM0 22h1v1h-1zM2 22h1v1h-1zM3 22h1v1h-1zM4 22h1v1h-1zM6 22h1v1h-1zM10 22h1v1h-1zM11 22h1v1h-1zM12 22h1v1h-1zM13 22h1v1h-1zM14 22h1v1h-1zM16 22h1v1h-1zM18 22h1v1h-1zM19 22h1v1h-1zM21 22h1v1h-1zM22 22h1v1h-1zM0 23h1v1h-1zM6 23h1v1h-1zM8 23h1v1h-1zM11 23h1v1h-1zM12 23h1v1h-1zM14 23h1v1h-1zM15 23h1v1h-1zM16 23h1v1h-1zM17 23h1v1h-1zM20 23h1v1h-1zM22 23h1v1h-1zM24 23h1v1h-1zM0 24h1v1h-1zM1 24h1v1h-1zM2 24h1v1h-1zM3 24h1v1h-1zM4 24h1v1h-1zM5 24h1v1h-1zM6 24h1v1h-1zM8 24h1v1h-1zM9 24h1v1h-1zM10 24h1v1h-1zM11 24h1v1h-1zM12 24h1v1h-1zM13 24h1v1h-1zM14 24h1v1h-1zM15 24h1v1h-1zM19 24h1v1h-1zM20 24h1v1h-1zM22 24h1v1h-1zM23 24h1v1h-1zM24 24h1v1h-1z"/><path fill="#B08D57" d="M12.5 10.6 L14.4 12.5 L12.5 14.4 L10.6 12.5 Z"/></svg>
                <span class="qr-card__label">Scan to open</span>
              </div>

              <div class="phone" role="group" aria-label="Example Diamond Passport on a phone">
                <div class="phone__screen">
                  <span class="phone__notch" aria-hidden="true"></span>
                  <div class="phone__top">
                    <img src="<?php lejwana_the_asset( 'images/lejwana-logo.svg' ); ?>" alt="Lejwana" width="78" height="18">
                    <span class="phone__badge">Diamond Passport</span>
                  </div>
                  <div class="phone__stone">
                    <svg class="phone__gem" viewBox="0 0 400 400" aria-hidden="true"><use href="#gem-polished"/></svg>
                    <div>
                      <span class="phone__stone-name">Natural polished diamond</span>
                      <span class="phone__stone-ref">Passport LJ&ndash;0000 &middot; illustrative</span>
                    </div>
                  </div>

                  <div class="phone__tabs" data-tabs>
                    <div class="phone__tablist" role="tablist" aria-label="Passport sections" hidden>
                      <button class="phone__tab" role="tab" id="p-tab-a" aria-controls="p-panel-a" aria-selected="true">Journey</button>
                      <button class="phone__tab" role="tab" id="p-tab-b" aria-controls="p-panel-b" aria-selected="false" tabindex="-1">Grading</button>
                      <button class="phone__tab" role="tab" id="p-tab-c" aria-controls="p-panel-c" aria-selected="false" tabindex="-1">Records</button>
                    </div>
                    <div class="phone__panel" role="tabpanel" id="p-panel-a" aria-labelledby="p-tab-a">
                      <ol class="phone__steps">
                        <li><span class="phone__tick" aria-hidden="true"></span>Origin and sourcing</li>
                        <li><span class="phone__tick" aria-hidden="true"></span>Rough registration</li>
                        <li><span class="phone__tick" aria-hidden="true"></span>Planning and assessment</li>
                        <li><span class="phone__tick" aria-hidden="true"></span>Cutting and polishing</li>
                        <li><span class="phone__tick" aria-hidden="true"></span>Grading and identification</li>
                      </ol>
                    </div>
                    <div class="phone__panel" role="tabpanel" id="p-panel-b" aria-labelledby="p-tab-b">
                      <dl class="phone__grades">
                        <div><dt>Carat</dt><dd>1.02</dd></div>
                        <div><dt>Colour</dt><dd>F</dd></div>
                        <div><dt>Clarity</dt><dd>VS1</dd></div>
                        <div><dt>Cut</dt><dd>Excellent</dd></div>
                      </dl>
                      <p class="phone__note">Inscription GIA 0000000000</p>
                    </div>
                    <div class="phone__panel" role="tabpanel" id="p-panel-c" aria-labelledby="p-tab-c">
                      <ul class="phone__docs">
                        <li><button type="button" data-open-record="kp-certificate">Kimberley Process certificate</button></li>
                        <li><button type="button" data-open-record="rough-photos">Rough photographs</button></li>
                        <li><button type="button" data-open-record="cutting-plan">Cutting plan</button></li>
                        <li><button type="button" data-open-record="before-after">Before and after</button></li>
                        <li><button type="button" data-open-record="grading-report">Grading report</button></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="stage__body reveal">
            <div class="stage__prose">
              <p>Scan its QR code to explore the stone's documented journey, from rough form to grading. Made for buyers, jewellers and their customers.</p>
            </div>
            <p class="stage__closing">One diamond. One record. A clearer understanding of its journey.</p>
            <a class="button" href="<?php lejwana_the_url( 'contact/' ); ?>">Discuss Diamond Provenance</a>
          </div>
        </div>
      </section>

      <!-- Records strip — every record type the stages name, side by side.
           Each card opens the preview dialog. -->
      <section class="records-strip" aria-labelledby="records-strip-title">
        <div class="container records-strip__head reveal">
          <div>
            <span class="eyebrow">Supporting records</span>
            <h3 class="records-strip__title" id="records-strip-title">Preview the records behind a passport</h3>
          </div>
          <div class="records-strip__controls" hidden>
            <button class="records-strip__arrow" type="button" data-strip-prev aria-label="Previous records"><span aria-hidden="true">&larr;</span></button>
            <button class="records-strip__arrow" type="button" data-strip-next aria-label="Next records"><span aria-hidden="true">&rarr;</span></button>
          </div>
        </div>
        <div class="records-strip__viewport">
          <ul class="records-strip__track" tabindex="0" aria-label="Supporting records, scroll sideways">
            <li>
              <button class="records-card" type="button" data-record="kp-certificate" data-stage="Stage 01 · Origin and sourcing">
                <span class="records-card__thumb doc-thumb" aria-hidden="true">
                  <span class="doc-thumb__seal"></span>
                  <span class="doc-thumb__title">Kimberley Process Certificate</span>
                  <span class="doc-thumb__line"></span><span class="doc-thumb__line doc-thumb__line--short"></span><span class="doc-thumb__line"></span><span class="doc-thumb__line doc-thumb__line--short"></span>
                </span>
                <span class="records-card__stage">Stage 01</span>
                <span class="records-card__title">Kimberley Process certificate</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="origin" data-stage="Stage 01 · Origin and sourcing">
                <span class="records-card__thumb doc-thumb" aria-hidden="true">
                  <span class="doc-thumb__mark"></span>
                  <span class="doc-thumb__title">Country of Origin</span>
                  <span class="doc-thumb__line"></span><span class="doc-thumb__line doc-thumb__line--short"></span><span class="doc-thumb__line"></span>
                </span>
                <span class="records-card__stage">Stage 01</span>
                <span class="records-card__title">Country of origin documentation</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="rough-photos" data-stage="Stage 02 · Rough diamond registration">
                <span class="records-card__thumb doc-thumb doc-thumb--photo" aria-hidden="true">
                  <svg viewBox="0 0 400 400"><use href="#gem-rough"/></svg>
                  <svg class="doc-thumb__alt" viewBox="0 0 400 400"><use href="#gem-rough"/></svg>
                </span>
                <span class="records-card__stage">Stage 02</span>
                <span class="records-card__title">Rough diamond photographs</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="movement" data-stage="Stage 02 · Rough diamond registration">
                <span class="records-card__thumb doc-thumb" aria-hidden="true">
                  <span class="doc-thumb__title">Transaction and Movement</span>
                  <span class="doc-thumb__table"><span></span><span></span><span></span><span></span><span></span><span></span></span>
                </span>
                <span class="records-card__stage">Stage 02</span>
                <span class="records-card__title">Transaction and movement records</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="cutting-plan" data-stage="Stage 03 · Planning and assessment">
                <span class="records-card__thumb doc-thumb doc-thumb--photo" aria-hidden="true">
                  <svg viewBox="0 0 400 400"><use href="#gem-rough" opacity="0.45"/><circle cx="200" cy="200" r="110" fill="none" stroke="#84683E" stroke-width="5" stroke-dasharray="14 10"/></svg>
                </span>
                <span class="records-card__stage">Stage 03</span>
                <span class="records-card__title">Cutting plan</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="before-after" data-stage="Stage 04 · Cutting and polishing">
                <span class="records-card__thumb doc-thumb doc-thumb--photo doc-thumb--pair" aria-hidden="true">
                  <svg viewBox="0 0 400 400"><use href="#gem-rough"/></svg>
                  <svg viewBox="0 0 400 400"><use href="#gem-polished"/></svg>
                </span>
                <span class="records-card__stage">Stage 04</span>
                <span class="records-card__title">Before and after photographs</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="production" data-stage="Stage 04 · Cutting and polishing">
                <span class="records-card__thumb doc-thumb" aria-hidden="true">
                  <span class="doc-thumb__title">Production Record</span>
                  <span class="doc-thumb__line"></span><span class="doc-thumb__line"></span><span class="doc-thumb__line doc-thumb__line--short"></span>
                  <span class="doc-thumb__stamp"></span>
                </span>
                <span class="records-card__stage">Stage 04</span>
                <span class="records-card__title">Production records</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="grading-report" data-stage="Stage 05 · Grading and identification">
                <span class="records-card__thumb doc-thumb doc-thumb--report" aria-hidden="true">
                  <span class="doc-thumb__title">Grading Report</span>
                  <span class="doc-thumb__grades"><span>1.02 ct</span><span>F</span><span>VS1</span><span>EX</span></span>
                  <svg class="doc-thumb__mini-gem" viewBox="0 0 400 400"><use href="#gem-polished"/></svg>
                </span>
                <span class="records-card__stage">Stage 05</span>
                <span class="records-card__title">GIA grading report</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="inscription" data-stage="Stage 05 · Grading and identification">
                <span class="records-card__thumb doc-thumb doc-thumb--photo" aria-hidden="true">
                  <span class="doc-thumb__loupe">GIA 0000000000</span>
                </span>
                <span class="records-card__stage">Stage 05</span>
                <span class="records-card__title">Laser inscription</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
            <li>
              <button class="records-card" type="button" data-record="polished-photos" data-stage="Stage 05 · Grading and identification">
                <span class="records-card__thumb doc-thumb doc-thumb--photo" aria-hidden="true">
                  <svg viewBox="0 0 400 400"><use href="#gem-polished"/></svg>
                </span>
                <span class="records-card__stage">Stage 05</span>
                <span class="records-card__title">Final polished photographs</span>
                <span class="records-card__action">Preview</span>
              </button>
            </li>
          </ul>
        </div>
      </section>
    </div>

    <!-- Evidence: the honest limit, shown rather than told. -->
    <section class="section section--sky evidence" aria-labelledby="evidence-title">
      <div class="container evidence__grid">
        <div class="evidence__copy reveal">
          <span class="eyebrow">Our approach</span>
          <h2 class="section__title" id="evidence-title">Provenance backed by available evidence</h2>
          <p>What we can show depends on what was recorded along the way. Some stones are documented from the rough stage, others for only part of the journey.</p>
          <p>We assess each stone individually and share what is available, without assuming every diamond is equally traceable.</p>
        </div>

        <div class="evidence__panel reveal" data-evidence>
          <div class="pill-group evidence__switch" role="group" aria-label="Compare two stones" hidden>
            <button class="pill pill--active" type="button" aria-pressed="true" data-evidence-choice="full">Detailed records</button>
            <button class="pill" type="button" aria-pressed="false" data-evidence-choice="partial">Partial records</button>
          </div>
          <ol class="evidence__list">
            <li class="evidence__item" data-partial="missing"><span class="evidence__gem" aria-hidden="true"></span><span class="evidence__name">Origin and sourcing</span><span class="evidence__state" data-full="Recorded" data-missing="Not captured">Recorded</span></li>
            <li class="evidence__item" data-partial="missing"><span class="evidence__gem" aria-hidden="true"></span><span class="evidence__name">Rough registration</span><span class="evidence__state" data-full="Recorded" data-missing="Not captured">Recorded</span></li>
            <li class="evidence__item" data-partial="missing"><span class="evidence__gem" aria-hidden="true"></span><span class="evidence__name">Planning and assessment</span><span class="evidence__state" data-full="Recorded" data-missing="Not captured">Recorded</span></li>
            <li class="evidence__item"><span class="evidence__gem" aria-hidden="true"></span><span class="evidence__name">Cutting and polishing</span><span class="evidence__state" data-full="Recorded" data-missing="Not captured">Recorded</span></li>
            <li class="evidence__item"><span class="evidence__gem" aria-hidden="true"></span><span class="evidence__name">Grading and identification</span><span class="evidence__state" data-full="Recorded" data-missing="Not captured">Recorded</span></li>
          </ol>
          <p class="evidence__summary" aria-live="polite"><strong data-evidence-count>5 of 5</strong> stages documented. The passport shows what is known, and nothing more.</p>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="cta-band">
      <div class="container">
        <h2 class="cta-band__title">Have a diamond you would like to trace?</h2>
        <p class="cta-band__body">Speak to our team about provenance documentation, sourcing and the Diamond Passport.</p>
        <a class="button button--on-dark" href="<?php lejwana_the_url( 'contact/' ); ?>">Contact Lejwana</a>
      </div>
    </section>

  <!-- Record preview — one dialog, filled from whichever card opened it. -->
  <dialog class="record-preview" aria-labelledby="record-preview-title">
    <div class="record-preview__inner">
      <button class="record-preview__close" type="button" data-preview-close aria-label="Close preview"><span aria-hidden="true">&times;</span></button>
      <div class="record-preview__media" data-preview-media></div>
      <div class="record-preview__text">
        <span class="eyebrow" data-preview-stage></span>
        <h2 class="record-preview__title" id="record-preview-title" data-preview-title></h2>
        <p class="record-preview__note">Illustrative preview. The records available vary from stone to stone.</p>
        <div class="record-preview__nav">
          <button class="button button--ghost" type="button" data-preview-prev>Previous</button>
          <button class="button button--ghost" type="button" data-preview-next>Next</button>
        </div>
      </div>
    </div>
  </dialog>
</main>

<?php get_footer(); ?>
