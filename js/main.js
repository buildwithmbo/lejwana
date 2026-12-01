/* ==========================================================================
   LEJWANA — main.js
   Minimal, dependency-free. No decorative animation, per brief.

   CONTENTS
   01. Navigation (mobile + Services dropdown)
   02. Copy email
   03. Enquiry form validation
   04. Cal.com lazy embed
   05. Filter pills (links that become buttons)
   06. Events: countdowns, filters, ticker (hub, calendar, homepage ticker)
   07. Intelligence archive filter
   08. Country tabs (SADC network)
   09. Scroll reveal + map entrance
   10. Map / country interlink
   11. Footer copyright year
   12. Provenance journey (provenance page only)
   ========================================================================== */

(function () {
  'use strict';

  // Progressive enhancement: without this class the reveal styles never apply,
  // so content is visible when JavaScript is unavailable.
  document.documentElement.classList.add('js');

  /* ------------------------------------------------------------------
     01. Navigation
     ------------------------------------------------------------------ */
  var burger = document.querySelector('.nav__burger');
  var navList = document.querySelector('.nav__list');

  if (burger && navList) {
    burger.addEventListener('click', function () {
      var open = navList.classList.toggle('nav__list--open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  var dropdownToggle = document.querySelector('.nav__toggle');
  var dropdown = document.querySelector('.nav__dropdown');

  if (dropdownToggle && dropdown) {
    dropdownToggle.addEventListener('click', function () {
      var open = dropdown.classList.toggle('nav__dropdown--open');
      dropdownToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
      if (!event.target.closest('.nav__item--dropdown')) {
        dropdown.classList.remove('nav__dropdown--open');
        dropdownToggle.setAttribute('aria-expanded', 'false');
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        dropdown.classList.remove('nav__dropdown--open');
        dropdownToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ------------------------------------------------------------------
     02. Copy email
     ------------------------------------------------------------------ */
  var copyButton = document.querySelector('.channel__copy-button');

  if (copyButton) {
    copyButton.addEventListener('click', function () {
      var email = copyButton.getAttribute('data-email');
      navigator.clipboard.writeText(email).then(function () {
        var original = copyButton.textContent;
        copyButton.textContent = 'Copied';
        window.setTimeout(function () {
          copyButton.textContent = original;
        }, 2000);
      });
    });
  }

  /* ------------------------------------------------------------------
     03. Enquiry form (validation + specification pre-fill from Sourcing)
     Validates only. When the form has an `action` (WordPress), a valid
     form posts natively; without one (static preview) it fakes success.
     ------------------------------------------------------------------ */
  var form = document.querySelector('.form');

  if (form) {
    // Sourcing's specification builder (.spec-builder, a plain method="get"
    // form) hands its fields to this page as a query string, so they arrive
    // with JS disabled too. This only mirrors them into the visible fields —
    // nothing here is required for the data itself to arrive.
    if (window.location.search) {
      var specParams = new URLSearchParams(window.location.search);
      specParams.forEach(function (value, key) {
        var field = form.elements.namedItem(key);
        if (field) { field.value = value; }
      });
    }

    form.addEventListener('submit', function (event) {
      var valid = true;
      var fields = form.querySelectorAll('[required]');

      fields.forEach(function (field) {
        var wrapper = field.closest('.form__field');
        var fieldValid = field.value.trim() !== '';

        if (field.type === 'email' && fieldValid) {
          fieldValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim());
        }

        wrapper.classList.toggle('form__field--invalid', !fieldValid);
        if (!fieldValid) { valid = false; }
      });

      if (!valid) { event.preventDefault(); return; }

      if (!form.getAttribute('action')) {
        event.preventDefault();
        form.querySelector('.form__success').classList.add('form__success--visible');
        form.reset();
      }
    });
  }

  /* ------------------------------------------------------------------
     04. Cal.com lazy embed
     Loads only when requested, so the Contact page stays fast.
     ------------------------------------------------------------------ */
  document.querySelectorAll('[data-cal-link]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      var container = document.querySelector(trigger.getAttribute('data-cal-target'));
      if (!container || container.querySelector('iframe')) { return; }

      var iframe = document.createElement('iframe');
      iframe.className = 'cal-embed__frame';
      iframe.src = 'https://cal.com/' + trigger.getAttribute('data-cal-link') + '?embed=true';
      iframe.title = 'Book a call with Lejwana';
      iframe.loading = 'lazy';
      container.appendChild(iframe);
      trigger.textContent = 'Booking calendar loaded below';
      trigger.disabled = true;
    });
  });

  /* ------------------------------------------------------------------
     05. Filter pills
     Filters are plain links first (?type=tender), so they work without JS.
     Here each link becomes a real button carrying aria-pressed, and the
     list filters in place. The URL is kept in step, so a filtered view can
     be shared and a reload keeps it.
     ------------------------------------------------------------------ */
  function linkToButton(link) {
    var button = document.createElement('button');
    button.type = 'button';
    button.className = link.className;
    button.textContent = link.textContent;
    button.setAttribute('data-filter', link.getAttribute('data-filter'));
    link.parentNode.replaceChild(button, link);
    return button;
  }

  function setActivePill(pills, value) {
    pills.forEach(function (pill) {
      var active = pill.getAttribute('data-filter') === value;
      pill.classList.toggle('pill--active', active);
      pill.setAttribute('aria-pressed', String(active));
    });
  }

  function wirePillGroup(group, initial, onChange) {
    if (!group) { return; }
    var pills = Array.prototype.slice.call(group.querySelectorAll('.pill')).map(function (pill) {
      return pill.tagName === 'A' ? linkToButton(pill) : pill;
    });
    setActivePill(pills, initial);
    pills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        setActivePill(pills, pill.getAttribute('data-filter'));
        onChange(pill.getAttribute('data-filter'));
      });
    });
  }

  function getParam(name) {
    return new URLSearchParams(window.location.search).get(name) || 'all';
  }

  function setParam(name, value) {
    var url = new URL(window.location.href);
    if (value === 'all') { url.searchParams.delete(name); } else { url.searchParams.set(name, value); }
    window.history.replaceState(null, '', url);
  }

  /* ------------------------------------------------------------------
     06. Events: countdowns, filters, the ticker
     Counts are worked out here, from today in Africa/Gaborone, so a cached
     page never shows a stale "In 3 days". The server still prints a first
     answer, so the page reads correctly without JS.
     ------------------------------------------------------------------ */
  var MS_PER_DAY = 86400000;
  var HUB_EVENT_LIMIT = 5;
  var TICKER_EVENT_LIMIT = 8;
  var gaboroneToday = new Intl.DateTimeFormat('en-CA', { timeZone: 'Africa/Gaborone' }).format(new Date());

  function dayNumber(isoDate) {
    return Date.parse(isoDate + 'T00:00:00Z') / MS_PER_DAY;
  }

  function countdown(start, end) {
    var today = dayNumber(gaboroneToday);
    var from = dayNumber(start);
    var to = dayNumber(end);
    var daysUntil = from - today;

    if (today > to) { return { label: 'Ended', modifier: 'ended', days: 0 }; }
    if (today === from) { return { label: 'Today', modifier: 'today', days: 0 }; }
    if (today > from) { return { label: 'On now', modifier: 'live', days: 0 }; }
    if (daysUntil === 1) { return { label: 'Tomorrow', modifier: 'upcoming', days: 1 }; }
    return { label: 'In ' + daysUntil + ' days', modifier: 'upcoming', days: daysUntil };
  }

  function countdownFor(el) {
    return countdown(el.getAttribute('data-start'), el.getAttribute('data-end'));
  }

  var eventRows = Array.prototype.slice.call(document.querySelectorAll('.event-row'));

  eventRows.forEach(function (row) {
    var status = countdownFor(row);
    row.dataset.status = status.modifier;
    row.querySelector('.event-row__status').textContent = status.label;
  });

  var nextCard = document.querySelector('.next-card');

  if (nextCard) {
    var nextStatus = countdownFor(nextCard);
    var nextCount = nextCard.querySelector('.next-card__count');
    var nextUnit = document.createElement('span');
    nextUnit.className = 'next-card__unit';
    nextUnit.textContent = nextStatus.days > 1 ? 'days' : '';
    nextCount.textContent = nextStatus.days > 1 ? String(nextStatus.days) : nextStatus.label;
    nextCount.classList.toggle('next-card__count--word', nextStatus.days <= 1);
    nextCount.appendChild(nextUnit);

    nextCard.querySelectorAll('.next-card__then-item').forEach(function (item) {
      item.querySelector('.next-card__then-days').textContent = countdownFor(item).label;
    });
  }

  var ticker = document.querySelector('.ticker');
  var tickerTrack = document.querySelector('.ticker__track');

  function buildTickerItem(name, status) {
    var item = document.createElement('li');
    item.className = 'ticker__item';
    var label = document.createElement('span');
    label.className = 'ticker__item-name';
    label.textContent = name;
    var badge = document.createElement('span');
    badge.className = 'trade-status trade-status--' + status.modifier;
    badge.textContent = status.label;
    item.appendChild(label);
    item.appendChild(badge);
    return item;
  }

  function showTicker(items) {
    if (!ticker || !tickerTrack || !items.length) { return; }
    // The duplicate set is only what makes the CSS animation's -50%
    // translate loop seamless. Under reduced motion (§16 kills the
    // animation outright) it would just show every item twice.
    var reducesMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var looped = reducesMotion ? items : items.concat(items.map(function (item) {
      return item.cloneNode(true);
    }));
    tickerTrack.textContent = '';
    looped.forEach(function (item) { tickerTrack.appendChild(item); });
    ticker.hidden = false;
  }

  // Homepage: the items are written in the markup with their own dates.
  // Hub and calendar: they come from the event rows.
  if (ticker && tickerTrack) {
    var markupItems = Array.prototype.slice.call(tickerTrack.children);
    var tickerItems = markupItems.length ? markupItems.filter(function (item) {
      var status = countdownFor(item);
      item.querySelector('.trade-status').className = 'trade-status trade-status--' + status.modifier;
      item.querySelector('.trade-status').textContent = status.label;
      return status.modifier !== 'ended';
    }) : eventRows.filter(function (row) {
      return row.dataset.status !== 'ended';
    }).slice(0, TICKER_EVENT_LIMIT).map(function (row) {
      return buildTickerItem(row.querySelector('.event-row__title').textContent.trim(), countdownFor(row));
    });
    showTicker(tickerItems);
  }

  // Hub: the next few events, by type.
  var hubEvents = document.querySelector('[data-event-list="hub"]');

  function showHubEvents(type) {
    var shown = 0;
    eventRows.forEach(function (row) {
      var match = row.dataset.status !== 'ended' && (type === 'all' || row.getAttribute('data-type') === type);
      row.hidden = !(match && shown < HUB_EVENT_LIMIT);
      if (!row.hidden) { shown += 1; }
    });
    document.querySelector('.event-empty').hidden = shown > 0;
  }

  if (hubEvents) {
    var hubType = getParam('type');
    wirePillGroup(document.querySelector('.event-types'), hubType, function (value) {
      setParam('type', value);
      showHubEvents(value);
    });
    showHubEvents(hubType);
  }

  // Calendar: month groups, type and country filters, past events.
  var calendar = document.querySelector('[data-event-list="calendar"]');

  function pluralise(count, noun) {
    return count + ' ' + noun + (count === 1 ? '' : 's');
  }

  function reverseChildren(parent, selector) {
    Array.prototype.slice.call(parent.querySelectorAll(selector)).reverse().forEach(function (child) {
      child.parentNode.appendChild(child);
    });
  }

  if (calendar) {
    var months = Array.prototype.slice.call(calendar.querySelectorAll('.event-month'));
    var countryField = document.querySelector('.event-filter__country');
    var pastLink = document.querySelector('.event-foot__past');
    var countEl = document.querySelector('.event-filter__count');
    var calendarState = { type: getParam('type'), country: getParam('country'), past: getParam('past') === '1' };

    function applyCalendar() {
      var total = 0;
      months.forEach(function (month) {
        var visible = 0;
        month.querySelectorAll('.event-row').forEach(function (row) {
          var ended = row.dataset.status === 'ended';
          var match = ended === calendarState.past &&
            (calendarState.type === 'all' || row.getAttribute('data-type') === calendarState.type) &&
            (calendarState.country === 'all' || row.getAttribute('data-region').split(' ').indexOf(calendarState.country) !== -1);
          row.hidden = !match;
          if (match) { visible += 1; }
        });
        month.hidden = visible === 0;
        month.querySelector('.event-month__count').textContent = pluralise(visible, 'event');
        total += visible;
      });
      countEl.textContent = pluralise(total, calendarState.past ? 'past event' : 'upcoming event');
      document.querySelector('.event-empty').hidden = total > 0;
      pastLink.textContent = calendarState.past ? 'Show upcoming events' : 'Show past events';
    }

    // Past events read newest first. The server already prints them that way
    // when it renders the past view; the static pages hold every event oldest first.
    var newestFirst = calendar.hasAttribute('data-newest-first');

    function setOrder(wantNewestFirst) {
      if (wantNewestFirst === newestFirst) { return; }
      reverseChildren(calendar, '.event-month');
      months = Array.prototype.slice.call(calendar.querySelectorAll('.event-month'));
      months.forEach(function (month) { reverseChildren(month, '.event-row'); });
      newestFirst = wantNewestFirst;
    }

    wirePillGroup(document.querySelector('.event-types'), calendarState.type, function (value) {
      calendarState.type = value;
      setParam('type', value);
      applyCalendar();
    });

    countryField.value = calendarState.country;
    countryField.addEventListener('change', function () {
      calendarState.country = countryField.value;
      setParam('country', calendarState.country);
      applyCalendar();
    });
    document.querySelector('.event-filter__apply').hidden = true;

    // WordPress only prints one of the two views, so there the link stays a link.
    if (calendar.hasAttribute('data-all-events')) {
      pastLink.addEventListener('click', function (event) {
        event.preventDefault();
        calendarState.past = !calendarState.past;
        setParam('past', calendarState.past ? '1' : 'all');
        setOrder(calendarState.past);
        applyCalendar();
      });
    }

    setOrder(calendarState.past);
    applyCalendar();
  }

  /* ------------------------------------------------------------------
     07. Intelligence archive filter
     Filtering hands the "Latest" feature card to whichever article is now
     first. With more than one page of articles the list is filtered by the
     server instead, so the links stay as they are.
     ------------------------------------------------------------------ */
  var intelGrid = document.querySelector('.intel-grid[data-filterable]');
  var intelCards = Array.prototype.slice.call(document.querySelectorAll('.intel-grid[data-filterable] .intel-card'));

  function applyIntelFilter(topic, topicName) {
    var first = null;
    intelCards.forEach(function (card) {
      var match = topic === 'all' || card.getAttribute('data-category') === topic;
      card.hidden = !match;
      card.classList.remove('intel-card--lead');
      if (match && !first) { first = card; }
    });
    if (first) { first.classList.add('intel-card--lead'); }
    var empty = document.querySelector('.intel-empty');
    empty.hidden = Boolean(first);
    empty.textContent = 'No reads tagged ' + topicName + ' yet.';
  }

  if (intelGrid) {
    var intelFilter = document.querySelector('.intel-filter');
    var intelTopic = getParam('topic');
    wirePillGroup(intelFilter, intelTopic, function (value) {
      setParam('topic', value);
      applyIntelFilter(value, intelFilter.querySelector('[data-filter="' + value + '"]').textContent);
    });
    var activeTopic = intelFilter.querySelector('[data-filter="' + intelTopic + '"]');
    applyIntelFilter(intelTopic, activeTopic ? activeTopic.textContent : '');
  }

  /* ------------------------------------------------------------------
     08. Country tabs (SADC network)
     The panels render stacked in the markup; JS reveals the tab row and
     shows one country at a time. Arrow keys, Home and End move between
     tabs, per the ARIA tabs pattern.
     ------------------------------------------------------------------ */
  var countryTabList = document.querySelector('.country-tabs__list');

  if (countryTabList) {
    var countryTabs = Array.prototype.slice.call(
      countryTabList.querySelectorAll('.country-tabs__tab')
    );

    var countryMapImages = Array.prototype.slice.call(
      document.querySelectorAll('.network__map-image')
    );

    var selectCountryTab = function (tab) {
      countryTabs.forEach(function (t) {
        var active = t === tab;
        t.setAttribute('aria-selected', String(active));
        t.tabIndex = active ? 0 : -1;
        document.getElementById(t.getAttribute('aria-controls')).hidden = !active;
      });
      var country = tab.getAttribute('aria-controls').replace('panel-', '');
      countryMapImages.forEach(function (img) {
        img.hidden = img.dataset.country !== country;
      });
    };

    countryTabList.hidden = false;
    selectCountryTab(countryTabs[0]);

    countryTabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () {
        selectCountryTab(tab);
      });

      tab.addEventListener('keydown', function (event) {
        var moves = {
          ArrowLeft: index - 1,
          ArrowRight: index + 1,
          Home: 0,
          End: countryTabs.length - 1
        };
        if (!(event.key in moves)) { return; }
        event.preventDefault();
        var next = countryTabs[(moves[event.key] + countryTabs.length) % countryTabs.length];
        selectCountryTab(next);
        next.focus();
      });
    });
  }

  /* ------------------------------------------------------------------
     09. Scroll reveal + map entrance
     ------------------------------------------------------------------ */
  // Deliberately not IntersectionObserver: a fast scroll can carry an element
  // from below the viewport to above it between two intersection computations,
  // so it never reports as intersecting and the section stays invisible for
  // good. A position check on scroll cannot skip an element.
  var pending = Array.prototype.slice.call(
    document.querySelectorAll('.reveal, .network-map')
  );
  var queued = false;

  function revealPassed() {
    queued = false;
    pending = pending.filter(function (target) {
      if (target.getBoundingClientRect().top > window.innerHeight * 0.9) {
        return true;
      }
      target.classList.add('is-visible');
      return false;
    });

    if (!pending.length) {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
    }
  }

  function onScroll() {
    if (queued) { return; }
    queued = true;
    window.requestAnimationFrame(revealPassed);
  }

  if (pending.length) {
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    revealPassed();
  }

  /* ------------------------------------------------------------------
     10. Map / country interlink
     Hovering or focusing a map node highlights the matching table row and
     panel, and the reverse. Country is matched on the data-country value.
     ------------------------------------------------------------------ */
  var linkables = document.querySelectorAll('[data-country]');

  function setLinked(country, on) {
    linkables.forEach(function (el) {
      if (el.getAttribute('data-country') === country) {
        el.classList.toggle('is-linked', on);
      }
    });
  }

  linkables.forEach(function (el) {
    var country = el.getAttribute('data-country');
    ['mouseenter', 'focusin'].forEach(function (type) {
      el.addEventListener(type, function () { setLinked(country, true); });
    });
    ['mouseleave', 'focusout'].forEach(function (type) {
      el.addEventListener(type, function () { setLinked(country, false); });
    });
  });

  /* ------------------------------------------------------------------
     11. Footer copyright year
     ------------------------------------------------------------------ */
  var yearEl = document.querySelector('.js-year');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  /* ------------------------------------------------------------------
     12. Provenance journey (provenance page only)
     Every control below starts [hidden] in the markup and is only shown
     here, once it can do something. Without JS the page reads as plain,
     stacked content.
     ------------------------------------------------------------------ */
  var journey = document.querySelector('[data-journey]');

  if (journey) {
    var provReducesMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var toArray = function (list) { return Array.prototype.slice.call(list); };
    var clamp01 = function (n) { return Math.max(0, Math.min(1, n)); };

    // 12a. Tabs — the ARIA tabs pattern, for every [data-tabs] block: each
    // stage's "The stage / Records", the grading switch, the phone screen.
    toArray(document.querySelectorAll('[data-tabs]')).forEach(function (block) {
      var tabList = block.querySelector('[role="tablist"]');
      if (!tabList) { return; }
      var tabs = toArray(tabList.querySelectorAll('[role="tab"]'));

      var selectTab = function (tab, moveFocus) {
        tabs.forEach(function (t) {
          var on = t === tab;
          t.setAttribute('aria-selected', String(on));
          t.tabIndex = on ? 0 : -1;
          document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
        if (moveFocus) { tab.focus(); }
      };

      tabs.forEach(function (tab, index) {
        tab.addEventListener('click', function () { selectTab(tab); });
        tab.addEventListener('keydown', function (event) {
          var moves = { ArrowLeft: index - 1, ArrowRight: index + 1, Home: 0, End: tabs.length - 1 };
          if (!(event.key in moves)) { return; }
          event.preventDefault();
          selectTab(tabs[(moves[event.key] + tabs.length) % tabs.length], true);
        });
      });

      tabList.hidden = false;
      selectTab(tabs[0]);
      block.classList.add('is-ready');
    });

    // 12b. Toggle groups — one pressed button at a time, styled as .pill.
    var wireToggle = function (group, attr, onChange) {
      if (!group) { return; }
      var buttons = toArray(group.querySelectorAll('[' + attr + ']'));
      buttons.forEach(function (button) {
        button.addEventListener('click', function () {
          buttons.forEach(function (b) {
            var on = b === button;
            b.classList.toggle('pill--active', on);
            b.setAttribute('aria-pressed', String(on));
          });
          onChange(button.getAttribute(attr), button);
        });
      });
      group.hidden = false;
    };

    // 01 — country maps.
    var mapImages = toArray(document.querySelectorAll('.origin-map__image'));
    wireToggle(document.querySelector('.origin-map__switch'), 'data-map-choice', function (value) {
      mapImages.forEach(function (img) {
        img.hidden = img.getAttribute('data-map') !== value;
      });
    });

    // 03 — planned shape inside the rough. The clip path shows the rough at
    // full strength inside the plan; outside it, the dimmed copy reads as
    // the material that will be removed.
    var plan = document.querySelector('[data-plan]');
    if (plan) {
      var planClip = plan.querySelector('[data-plan-clip]');
      var planShapes = toArray(plan.querySelectorAll('[data-plan-shape]'));
      var planCaption = plan.querySelector('[data-plan-caption]');
      var planPaths = {
        none: 'M0 0H400V400H0Z',
        round: 'M90 200a110 110 0 1 0 220 0a110 110 0 1 0 -220 0Z',
        oval: 'M110 200a90 125 0 1 0 180 0a90 125 0 1 0 -180 0Z',
        emerald: 'M150 85L250 85L270 105L270 295L250 315L150 315L130 295L130 105Z'
      };
      var planCaptions = {
        none: 'The rough stone, before a plan is drawn.',
        round: 'A round brilliant, planned within the rough.',
        oval: 'An oval, planned within the rough.',
        emerald: 'An emerald cut, planned within the rough.'
      };

      wireToggle(plan.querySelector('.plan-view__switch'), 'data-plan-choice', function (value) {
        planClip.setAttribute('d', planPaths[value]);
        // SVG elements have no .hidden property, so set the attribute.
        planShapes.forEach(function (shape) {
          if (shape.getAttribute('data-plan-shape') === value) {
            shape.removeAttribute('hidden');
          } else {
            shape.setAttribute('hidden', '');
          }
        });
        plan.setAttribute('data-plan-state', value === 'none' ? 'idle' : 'active');
        planCaption.textContent = planCaptions[value];
      });
    }

    // 04 — before / after. The pointer drags the frame (so a vertical swipe
    // still scrolls on a phone); the range input serves the keyboard.
    var compare = document.querySelector('[data-compare]');
    if (compare) {
      var compareFrame = compare.querySelector('.compare__frame');
      var compareRange = compare.querySelector('.compare__range');
      var compareHint = compare.querySelector('.compare__hint');
      var dragging = false;

      var setCompare = function (value) {
        value = Math.max(0, Math.min(100, value));
        compare.style.setProperty('--compare', value + '%');
        compareRange.value = Math.round(value);
      };

      var fromPointer = function (event) {
        var rect = compareFrame.getBoundingClientRect();
        setCompare((event.clientX - rect.left) / rect.width * 100);
      };

      compareRange.hidden = false;
      if (compareHint) { compareHint.hidden = false; }

      compareRange.addEventListener('input', function () {
        setCompare(Number(compareRange.value));
      });

      compareFrame.addEventListener('pointerdown', function (event) {
        dragging = true;
        compareFrame.setPointerCapture(event.pointerId);
        fromPointer(event);
      });

      compareFrame.addEventListener('pointermove', function (event) {
        if (dragging) { fromPointer(event); }
      });

      ['pointerup', 'pointercancel'].forEach(function (type) {
        compareFrame.addEventListener(type, function () { dragging = false; });
      });
    }

    // Records strip — arrow buttons step two cards at a time and grey out
    // at either end.
    var stripTrack = document.querySelector('.records-strip__track');
    var stripPrev = document.querySelector('[data-strip-prev]');
    var stripNext = document.querySelector('[data-strip-next]');

    if (stripTrack && stripPrev && stripNext) {
      var stripStep = function () {
        var card = stripTrack.querySelector('li');
        var gap = parseFloat(window.getComputedStyle(stripTrack).columnGap) || 16;
        return card ? (card.getBoundingClientRect().width + gap) * 2 : 480;
      };

      var updateStripArrows = function () {
        stripPrev.disabled = stripTrack.scrollLeft <= 2;
        stripNext.disabled = stripTrack.scrollLeft + stripTrack.clientWidth >= stripTrack.scrollWidth - 2;
      };

      stripPrev.addEventListener('click', function () {
        stripTrack.scrollBy({ left: -stripStep(), behavior: provReducesMotion ? 'auto' : 'smooth' });
      });

      stripNext.addEventListener('click', function () {
        stripTrack.scrollBy({ left: stripStep(), behavior: provReducesMotion ? 'auto' : 'smooth' });
      });

      stripTrack.addEventListener('scroll', updateStripArrows, { passive: true });
      window.addEventListener('resize', updateStripArrows);
      stripPrev.parentElement.hidden = false;
      updateStripArrows();
    }

    // Record preview — one <dialog>, filled from the card that opened it.
    // Buttons elsewhere on the page (the record card, the report, the
    // phone's Records tab) open the matching card by its data-record key.
    var previewDialog = document.querySelector('.record-preview');
    var recordCards = toArray(document.querySelectorAll('.records-card[data-record]'));

    if (previewDialog && recordCards.length && typeof previewDialog.showModal === 'function') {
      var previewMedia = previewDialog.querySelector('[data-preview-media]');
      var previewTitle = previewDialog.querySelector('[data-preview-title]');
      var previewStage = previewDialog.querySelector('[data-preview-stage]');
      var previewIndex = 0;

      var showRecord = function (index) {
        previewIndex = (index + recordCards.length) % recordCards.length;
        var card = recordCards[previewIndex];
        previewMedia.textContent = '';
        previewMedia.appendChild(card.querySelector('.records-card__thumb').cloneNode(true));
        previewTitle.textContent = card.querySelector('.records-card__title').textContent;
        previewStage.textContent = card.getAttribute('data-stage');
      };

      var openRecord = function (index) {
        showRecord(index);
        if (!previewDialog.open) { previewDialog.showModal(); }
      };

      recordCards.forEach(function (card, index) {
        card.addEventListener('click', function () { openRecord(index); });
      });

      toArray(document.querySelectorAll('[data-open-record]')).forEach(function (button) {
        button.addEventListener('click', function () {
          var key = button.getAttribute('data-open-record');
          for (var i = 0; i < recordCards.length; i++) {
            if (recordCards[i].getAttribute('data-record') === key) {
              openRecord(i);
              return;
            }
          }
        });
      });

      previewDialog.querySelector('[data-preview-prev]').addEventListener('click', function () {
        showRecord(previewIndex - 1);
      });

      previewDialog.querySelector('[data-preview-next]').addEventListener('click', function () {
        showRecord(previewIndex + 1);
      });

      previewDialog.querySelector('[data-preview-close]').addEventListener('click', function () {
        previewDialog.close();
      });

      // A click that lands on the dialog itself, not its content, is the backdrop.
      previewDialog.addEventListener('click', function (event) {
        if (event.target === previewDialog) { previewDialog.close(); }
      });

      previewDialog.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') { showRecord(previewIndex - 1); }
        if (event.key === 'ArrowRight') { showRecord(previewIndex + 1); }
      });
    }

    // Evidence — the same five stages, for a stone with full records and
    // one with records from cutting onwards.
    var evidence = document.querySelector('[data-evidence]');
    if (evidence) {
      var evidenceItems = toArray(evidence.querySelectorAll('.evidence__item'));
      var evidenceCount = evidence.querySelector('[data-evidence-count]');

      wireToggle(evidence.querySelector('.evidence__switch'), 'data-evidence-choice', function (value) {
        var documented = 0;
        evidenceItems.forEach(function (item) {
          var missing = value === 'partial' && item.getAttribute('data-partial') === 'missing';
          var state = item.querySelector('.evidence__state');
          item.classList.toggle('is-missing', missing);
          state.textContent = state.getAttribute(missing ? 'data-missing' : 'data-full');
          if (!missing) { documented += 1; }
        });
        evidenceCount.textContent = documented + ' of ' + evidenceItems.length;
      });
    }

    // Sticky stage nav + spine. A position check on scroll (same reasoning
    // as section 09): the active stage is the last one whose top has passed
    // 45% of the viewport; each spine segment fills as its stage goes by.
    var stages = toArray(journey.querySelectorAll('.stage'));
    var stageLinks = toArray(journey.querySelectorAll('.journey-nav__link'));
    var stageNav = journey.querySelector('.journey-nav');
    var stageNavList = journey.querySelector('.journey-nav__list');
    var activeStage = -2;
    var journeyQueued = false;

    var centreStageLink = function (link) {
      var listRect = stageNavList.getBoundingClientRect();
      var linkRect = link.getBoundingClientRect();
      var target = stageNavList.scrollLeft + (linkRect.left - listRect.left) - (listRect.width - linkRect.width) / 2;
      stageNavList.scrollTo({ left: target, behavior: provReducesMotion ? 'auto' : 'smooth' });
    };

    var updateJourney = function () {
      journeyQueued = false;
      var mark = window.innerHeight * 0.45;
      var current = -1;

      stages.forEach(function (stage, index) {
        var rect = stage.getBoundingClientRect();
        if (rect.top <= mark) { current = index; }
        stage.style.setProperty('--fill', clamp01((mark - rect.top) / rect.height).toFixed(3));
        stage.classList.toggle('is-past', rect.bottom <= mark);
      });

      var first = stages[0].getBoundingClientRect().top;
      var last = stages[stages.length - 1].getBoundingClientRect().bottom;
      stageNav.style.setProperty('--progress', clamp01((mark - first) / (last - first)).toFixed(3));

      if (current !== activeStage) {
        activeStage = current;
        stages.forEach(function (stage, index) {
          stage.classList.toggle('is-active', index === current);
        });
        stageLinks.forEach(function (link, index) {
          if (index === current) {
            link.setAttribute('aria-current', 'step');
          } else {
            link.removeAttribute('aria-current');
          }
        });
        if (current > -1 && stageNavList.scrollWidth > stageNavList.clientWidth) {
          centreStageLink(stageLinks[current]);
        }
      }
    };

    var onJourneyScroll = function () {
      if (journeyQueued) { return; }
      journeyQueued = true;
      window.requestAnimationFrame(updateJourney);
    };

    if (stages.length) {
      window.addEventListener('scroll', onJourneyScroll, { passive: true });
      window.addEventListener('resize', onJourneyScroll);
      updateJourney();
    }
  }
})();
