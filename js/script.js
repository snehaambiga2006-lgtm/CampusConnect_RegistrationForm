/**
 * CampusConnect – Interactive UI & Client-Side Form Validation
 * Uses jQuery 3.7+ for navigation, event filtering, and registration validation.
 */
(function ($) {
    'use strict';

    $(function () {
        initMobileNav();
        initEventFilters();
        initRegistrationForm();
        initPrintAction();
    });

    /**
     * Responsive mobile navigation drawer with accessible ARIA state.
     */
    function initMobileNav() {
        var $toggle = $('#nav-toggle');
        var $nav = $('#primary-nav');

        if (!$toggle.length || !$nav.length) {
            return;
        }

        function setMenuState(isOpen) {
            $nav.toggleClass('is-open', isOpen);
            $toggle.attr('aria-expanded', isOpen ? 'true' : 'false');
        }

        $toggle.on('click', function () {
            var nextState = !$nav.hasClass('is-open');
            setMenuState(nextState);
        });

        $nav.on('click', 'a', function () {
            setMenuState(false);
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $nav.hasClass('is-open')) {
                setMenuState(false);
                $toggle.trigger('focus');
            }
        });

        $(document).on('click', function (e) {
            if (
                $nav.hasClass('is-open') &&
                !$(e.target).closest('#primary-nav, #nav-toggle').length
            ) {
                setMenuState(false);
            }
        });
    }

    /**
     * Live category filtering on events.php without full-page reload.
     */
    function initEventFilters() {
        var $pills = $('.filter-pill[data-filter]');
        var $cards = $('.event-card[data-category]');
        var $emptyState = $('#events-empty');

        if (!$pills.length || !$cards.length) {
            return;
        }

        function applyFilter(category, updateUrl) {
            var visibleCount = 0;
            var normalized = category || 'all';

            $pills.each(function () {
                var $pill = $(this);
                var isMatch = $pill.data('filter') === normalized;
                $pill.toggleClass('is-active', isMatch);
                $pill.attr('aria-pressed', isMatch ? 'true' : 'false');
            });

            $cards.each(function () {
                var $card = $(this);
                var cardCat = $card.data('category');
                var show = normalized === 'all' || cardCat === normalized;

                if (show) {
                    $card.removeClass('is-hidden').stop(true, true).fadeIn(220);
                    visibleCount += 1;
                } else {
                    $card.addClass('is-hidden').hide();
                }
            });

            if ($emptyState.length) {
                if (visibleCount === 0) {
                    $emptyState.prop('hidden', false).show();
                } else {
                    $emptyState.prop('hidden', true).hide();
                }
            }

            if (updateUrl && window.history && typeof window.history.replaceState === 'function') {
                var url = new URL(window.location.href);
                if (normalized === 'all') {
                    url.searchParams.delete('cat');
                } else {
                    url.searchParams.set('cat', normalized);
                }
                window.history.replaceState({}, '', url.toString());
            }
        }

        $pills.on('click', function () {
            var selected = $(this).data('filter');
            applyFilter(selected, true);
        });

        $('#reset-events-filter').on('click', function () {
            applyFilter('all', true);
        });
    }

    /**
     * Registration form dynamic behavior & authoritative-matching client validation.
     */
    function initRegistrationForm() {
        var $form = $('#registration-form');
        if (!$form.length) {
            return;
        }

        var eventsMap = {};
        try {
            var rawEvents = $form.attr('data-events');
            if (rawEvents) {
                eventsMap = JSON.parse(rawEvents);
            }
        } catch (err) {
            eventsMap = {};
        }

        var $eventSelect = $('#event');
        var $categoryInput = $('#category');
        var $participationSelect = $('#participation');
        var $teamWrap = $('#team-fields');
        var $teamName = $('#team_name');
        var $teamSize = $('#team_size');

        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        var phoneRegex = /^(?:\+91[\s-]?)?\d{10}$/;
        var usnRegex = /^[A-Za-z0-9]{6,20}$/;

        function setFieldState($el, message) {
            var fieldId = $el.attr('id');
            var $error = $('#' + fieldId + '-error');

            if (message) {
                $el.removeClass('is-valid').addClass('is-invalid').attr('aria-invalid', 'true');
                $error.text(message);
                return false;
            }

            $el.removeClass('is-invalid').addClass('is-valid').attr('aria-invalid', 'false');
            $error.text('');
            return true;
        }

        function clearFieldState($el) {
            var fieldId = $el.attr('id');
            $el.removeClass('is-invalid is-valid').removeAttr('aria-invalid');
            $('#' + fieldId + '-error').text('');
        }

        function toggleTeamFields(animate) {
            var isTeam = $participationSelect.val() === 'Team';

            if (isTeam) {
                $teamName.prop('required', true);
                $teamSize.prop('required', true);
                if (animate) {
                    $teamWrap.stop(true, true).slideDown(220);
                } else {
                    $teamWrap.show();
                }
            } else {
                $teamName.prop('required', false);
                $teamSize.prop('required', false);
                clearFieldState($teamName);
                clearFieldState($teamSize);
                if (animate) {
                    $teamWrap.stop(true, true).slideUp(200);
                } else {
                    $teamWrap.hide();
                }
            }
        }

        function syncEventConstraints(animateTeam) {
            var slug = $eventSelect.val();
            var eventObj = eventsMap[slug] || null;
            var $optIndividual = $participationSelect.find('option[value="Individual"]');
            var $optTeam = $participationSelect.find('option[value="Team"]');

            if (!eventObj) {
                $categoryInput.val('');
                $optIndividual.prop('disabled', false).prop('hidden', false);
                $optTeam.prop('disabled', false).prop('hidden', false);
                toggleTeamFields(animateTeam);
                return;
            }

            $categoryInput.val(eventObj.category || '');
            var rule = eventObj.participation || 'Both';

            if (rule === 'Individual') {
                $optIndividual.prop('disabled', false).prop('hidden', false);
                $optTeam.prop('disabled', true).prop('hidden', true);
                $participationSelect.val('Individual');
            } else if (rule === 'Team') {
                $optIndividual.prop('disabled', true).prop('hidden', true);
                $optTeam.prop('disabled', false).prop('hidden', false);
                $participationSelect.val('Team');
            } else {
                $optIndividual.prop('disabled', false).prop('hidden', false);
                $optTeam.prop('disabled', false).prop('hidden', false);
            }

            toggleTeamFields(animateTeam);
        }

        function validateField(fieldId) {
            var $el = $('#' + fieldId);
            if (!$el.length) {
                return true;
            }

            var val = $.trim($el.val() || '');

            switch (fieldId) {
                case 'full_name':
                    if (!val) {
                        return setFieldState($el, 'Full name is required.');
                    }
                    if (val.length < 2 || val.length > 80) {
                        return setFieldState($el, 'Full name must be between 2 and 80 characters.');
                    }
                    return setFieldState($el, '');

                case 'email':
                    if (!val) {
                        return setFieldState($el, 'Email address is required.');
                    }
                    if (val.length > 120 || !emailRegex.test(val)) {
                        return setFieldState($el, 'Enter a valid email address.');
                    }
                    return setFieldState($el, '');

                case 'phone':
                    if (!val) {
                        return setFieldState($el, 'Phone number is required.');
                    }
                    if (!phoneRegex.test(val)) {
                        return setFieldState($el, 'Enter a 10-digit phone number (optional +91 prefix).');
                    }
                    return setFieldState($el, '');

                case 'gender':
                    if (!val) {
                        return setFieldState($el, 'Please select your gender.');
                    }
                    return setFieldState($el, '');

                case 'usn':
                    if (!val) {
                        return setFieldState($el, 'USN / Student ID is required.');
                    }
                    if (!usnRegex.test(val)) {
                        return setFieldState($el, 'Use 6 to 20 alphanumeric characters (e.g., 1MS23CS045).');
                    }
                    return setFieldState($el, '');

                case 'college':
                    if (!val) {
                        return setFieldState($el, 'College name is required.');
                    }
                    if (val.length < 2 || val.length > 120) {
                        return setFieldState($el, 'College name must be between 2 and 120 characters.');
                    }
                    return setFieldState($el, '');

                case 'department':
                    if (!val) {
                        return setFieldState($el, 'Please select your department.');
                    }
                    return setFieldState($el, '');

                case 'semester':
                    var semNum = parseInt(val, 10);
                    if (!val || isNaN(semNum) || semNum < 1 || semNum > 8) {
                        return setFieldState($el, 'Select a valid semester between 1 and 8.');
                    }
                    return setFieldState($el, '');

                case 'event':
                    if (!val || !eventsMap[val]) {
                        return setFieldState($el, 'Please choose a valid campus event.');
                    }
                    return setFieldState($el, '');

                case 'participation':
                    var selectedEvent = eventsMap[$eventSelect.val()];
                    if (!val) {
                        return setFieldState($el, 'Please select a participation type.');
                    }
                    if (selectedEvent) {
                        var allowed = selectedEvent.participation;
                        if (allowed !== 'Both' && val !== allowed) {
                            return setFieldState($el, 'This event only allows ' + allowed + ' participation.');
                        }
                    }
                    return setFieldState($el, '');

                case 'team_name':
                    if ($participationSelect.val() !== 'Team') {
                        clearFieldState($el);
                        return true;
                    }
                    if (!val) {
                        return setFieldState($el, 'Team name is required for team registrations.');
                    }
                    if (val.length < 2 || val.length > 60) {
                        return setFieldState($el, 'Team name must be between 2 and 60 characters.');
                    }
                    return setFieldState($el, '');

                case 'team_size':
                    if ($participationSelect.val() !== 'Team') {
                        clearFieldState($el);
                        return true;
                    }
                    var size = parseInt(val, 10);
                    if (!val || isNaN(size) || size < 2 || size > 6 || String(size) !== val) {
                        return setFieldState($el, 'Team size must be a whole number from 2 to 6.');
                    }
                    return setFieldState($el, '');

                case 'terms':
                    if (!$el.is(':checked')) {
                        return setFieldState($el, 'You must accept the registration terms to proceed.');
                    }
                    return setFieldState($el, '');

                default:
                    return true;
            }
        }

        // Initialize event constraints without animating on initial paint
        syncEventConstraints(false);

        $eventSelect.on('change', function () {
            syncEventConstraints(true);
            validateField('event');
            if ($participationSelect.val()) {
                validateField('participation');
            }
        });

        $participationSelect.on('change', function () {
            toggleTeamFields(true);
            validateField('participation');
        });

        var fieldIds = [
            'full_name',
            'email',
            'phone',
            'gender',
            'usn',
            'college',
            'department',
            'semester',
            'event',
            'participation',
            'team_name',
            'team_size',
            'terms'
        ];

        $.each(fieldIds, function (_, id) {
            var $el = $('#' + id);
            var evt = ($el.is('select') || $el.is(':checkbox')) ? 'change' : 'blur';
            $el.on(evt, function () {
                validateField(id);
            });
            if ($el.is('input:not(:checkbox)')) {
                $el.on('input', function () {
                    if ($el.hasClass('is-invalid')) {
                        validateField(id);
                    }
                });
            }
        });

        $form.on('submit', function (e) {
            var firstInvalid = null;

            $.each(fieldIds, function (_, id) {
                var valid = validateField(id);
                if (!valid && !firstInvalid) {
                    firstInvalid = $('#' + id);
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                if (firstInvalid[0] && typeof firstInvalid[0].scrollIntoView === 'function') {
                    firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                firstInvalid.trigger('focus');
            }
        });
    }

    /**
     * Print button handler on success.php.
     */
    function initPrintAction() {
        $('#print-registration-btn').on('click', function () {
            window.print();
        });
    }
}(jQuery));
