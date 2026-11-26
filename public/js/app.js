document.addEventListener("DOMContentLoaded", function () {
    const menuBtn = document.querySelector(".menu-btn");
    const sidebar = document.querySelector(".sidebar");

    if (menuBtn && sidebar) {
        menuBtn.addEventListener("click", function () {
            // عند الضغط على الزر، سيتم تبديل كلاس toggle-sidebar للغلق والفتح
            sidebar.classList.toggle("collapsed");
        });
    }

    initDeclarativeDateRangeForms();
});

(function (global) {
    const DATE_VALUE_REGEX = /^(\d{4})-(\d{2})-(\d{2})(?:T(\d{2}):(\d{2})(?::(\d{2}))?)?$/;

    function parseCompleteDateValue(rawValue) {
        if (!rawValue || typeof rawValue !== "string") {
            return null;
        }
        const value = rawValue.trim();
        const match = DATE_VALUE_REGEX.exec(value);
        if (!match) {
            return null;
        }

        const year = parseInt(match[1], 10);
        const month = parseInt(match[2], 10);
        const day = parseInt(match[3], 10);
        const hasTime = match[4] !== undefined;
        const hour = hasTime ? parseInt(match[4], 10) : 0;
        const minute = hasTime ? parseInt(match[5], 10) : 0;
        const second = match[6] !== undefined ? parseInt(match[6], 10) : 0;

        if (year < 1900 || year > 9999) {
            return null;
        }
        if (month < 1 || month > 12 || day < 1 || day > 31) {
            return null;
        }
        if (hour > 23 || minute > 59 || second > 59) {
            return null;
        }

        const check = new Date(year, month - 1, day, hour, minute, second);
        if (
            check.getFullYear() !== year ||
            check.getMonth() !== month - 1 ||
            check.getDate() !== day
        ) {
            return null;
        }

        return {
            year,
            comparable: hasTime ? value.slice(0, 16) : value.slice(0, 10),
            raw: value
        };
    }

    function getOrCreateDateErrorEl(input) {
        if (!input) return null;
        const next = input.nextElementSibling;
        if (next && next.classList.contains("date-validation-error")) {
            return next;
        }
        const el = document.createElement("small");
        el.className = "date-validation-error";
        el.style.display = "none";
        el.style.color = "#dc2626";
        el.style.fontSize = "11.5px";
        el.style.fontWeight = "600";
        el.style.marginTop = "3px";
        el.style.lineHeight = "1.3";
        input.insertAdjacentElement("afterend", el);
        return el;
    }

    function setDateInputError(input, message) {
        if (!input) return;
        if (input.dataset.origBorderColor === undefined) {
            input.dataset.origBorderColor = input.style.borderColor || "";
        }
        if (input.dataset.origBoxShadow === undefined) {
            input.dataset.origBoxShadow = input.style.boxShadow || "";
        }
        input.style.borderColor = "#dc2626";
        input.style.boxShadow = "0 0 0 2px rgba(220, 38, 38, 0.15)";
        input.setAttribute("aria-invalid", "true");

        const errorEl = getOrCreateDateErrorEl(input);
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = "block";
        }
    }

    function clearDateInputError(input) {
        if (!input) return;
        if (input.dataset.origBorderColor !== undefined) {
            input.style.borderColor = input.dataset.origBorderColor;
        }
        if (input.dataset.origBoxShadow !== undefined) {
            input.style.boxShadow = input.dataset.origBoxShadow;
        }
        input.removeAttribute("aria-invalid");

        const next = input.nextElementSibling;
        if (next && next.classList.contains("date-validation-error")) {
            next.textContent = "";
            next.style.display = "none";
        }
    }

    function hasDateInputError(input) {
        return Boolean(input && input.getAttribute("aria-invalid") === "true");
    }

    function syncEndInputMin(startInput, endInput) {
        if (!startInput || !endInput) return;
        if (!startInput.value) {
            endInput.removeAttribute("min");
            return;
        }
        const parsed = parseCompleteDateValue(startInput.value);
        if (parsed) {
            endInput.min = startInput.value;
        }
    }

    function initDateRangeValidation(options) {
        const startInput = typeof options.startInput === "string"
            ? document.querySelector(options.startInput)
            : options.startInput;
        const endInput = typeof options.endInput === "string"
            ? document.querySelector(options.endInput)
            : options.endInput;
        const form = options.form
            ? (typeof options.form === "string" ? document.querySelector(options.form) : options.form)
            : null;
        const errorMessage = options.errorMessage || "La date de fin ne peut pas être antérieure à la date de début.";
        const onValidBlur = typeof options.onValidBlur === "function" ? options.onValidBlur : null;

        if (!startInput || !endInput) {
            return null;
        }

        function validate(opts) {
            const showError = !opts || opts.showError !== false;
            syncEndInputMin(startInput, endInput);

            if (!startInput.value || !endInput.value) {
                clearDateInputError(endInput);
                return true;
            }

            const startParsed = parseCompleteDateValue(startInput.value);
            const endParsed = parseCompleteDateValue(endInput.value);
            if (!startParsed || !endParsed) {
                return true;
            }

            if (endParsed.comparable < startParsed.comparable) {
                if (showError) {
                    setDateInputError(endInput, errorMessage);
                }
                return false;
            }

            clearDateInputError(endInput);
            return true;
        }

        function handleBlur() {
            const isValidRange = validate({ showError: true });
            if (onValidBlur && isValidRange) {
                const startCompleteOrEmpty = !startInput.value || parseCompleteDateValue(startInput.value) !== null;
                const endCompleteOrEmpty = !endInput.value || parseCompleteDateValue(endInput.value) !== null;
                if (startCompleteOrEmpty && endCompleteOrEmpty) {
                    onValidBlur();
                }
            }
        }

        function handleInputClearOnly() {
            if (!hasDateInputError(endInput)) {
                return;
            }
            if (!startInput.value || !endInput.value) {
                clearDateInputError(endInput);
                return;
            }
            const startParsed = parseCompleteDateValue(startInput.value);
            const endParsed = parseCompleteDateValue(endInput.value);
            if (startParsed && endParsed && endParsed.comparable >= startParsed.comparable) {
                clearDateInputError(endInput);
            }
        }

        startInput.addEventListener("blur", handleBlur);
        endInput.addEventListener("blur", handleBlur);
        startInput.addEventListener("input", handleInputClearOnly);
        endInput.addEventListener("input", handleInputClearOnly);

        endInput.addEventListener("invalid", function (e) {
            if (endInput.validity && endInput.validity.rangeUnderflow) {
                e.preventDefault();
                validate({ showError: true });
                endInput.focus();
            }
        });

        if (form) {
            form.addEventListener("submit", function (e) {
                if (!validate({ showError: true })) {
                    e.preventDefault();
                    endInput.focus();
                }
            });
        }

        syncEndInputMin(startInput, endInput);

        return {
            validate,
            syncMin: function () { syncEndInputMin(startInput, endInput); },
            clear: function () { clearDateInputError(endInput); }
        };
    }

    function initMinDateValidation(options) {
        const input = typeof options.input === "string"
            ? document.querySelector(options.input)
            : options.input;
        const form = options.form
            ? (typeof options.form === "string" ? document.querySelector(options.form) : options.form)
            : null;
        const getMinValue = options.getMinValue;
        const errorMessage = options.errorMessage || "La date saisie est antérieure à la date minimale autorisée.";

        if (!input || typeof getMinValue !== "function") {
            return null;
        }

        function syncMin() {
            const minVal = getMinValue();
            if (minVal && parseCompleteDateValue(minVal)) {
                input.min = minVal;
            } else {
                input.removeAttribute("min");
            }
        }

        function validate(opts) {
            const showError = !opts || opts.showError !== false;
            syncMin();

            const minVal = getMinValue();
            if (!minVal || !input.value) {
                clearDateInputError(input);
                return true;
            }

            const minParsed = parseCompleteDateValue(minVal);
            const valParsed = parseCompleteDateValue(input.value);
            if (!minParsed || !valParsed) {
                return true;
            }

            if (valParsed.comparable < minParsed.comparable) {
                if (showError) {
                    setDateInputError(input, errorMessage);
                }
                return false;
            }

            clearDateInputError(input);
            return true;
        }

        input.addEventListener("blur", function () {
            validate({ showError: true });
        });

        input.addEventListener("input", function () {
            if (!hasDateInputError(input)) return;
            const minVal = getMinValue();
            if (!minVal || !input.value) {
                clearDateInputError(input);
                return;
            }
            const minParsed = parseCompleteDateValue(minVal);
            const valParsed = parseCompleteDateValue(input.value);
            if (minParsed && valParsed && valParsed.comparable >= minParsed.comparable) {
                clearDateInputError(input);
            }
        });

        input.addEventListener("invalid", function (e) {
            if (input.validity && input.validity.rangeUnderflow) {
                e.preventDefault();
                validate({ showError: true });
                input.focus();
            }
        });

        if (form) {
            form.addEventListener("submit", function (e) {
                if (!validate({ showError: true })) {
                    e.preventDefault();
                    input.focus();
                }
            });
        }

        return {
            validate,
            syncMin,
            clear: function () { clearDateInputError(input); }
        };
    }

    global.MetalCycleDates = {
        parseCompleteDateValue,
        initDateRangeValidation,
        initMinDateValidation,
        clearDateInputError
    };
})(window);

function initDeclarativeDateRangeForms() {
    if (!window.MetalCycleDates) return;
    document.querySelectorAll("form[data-date-range-form]").forEach(function (form) {
        const startInput = form.querySelector("[data-date-start]");
        const endInput = form.querySelector("[data-date-end]");
        if (!startInput || !endInput) return;

        const controller = window.MetalCycleDates.initDateRangeValidation({
            form: form,
            startInput: startInput,
            endInput: endInput,
            errorMessage: form.dataset.dateErrorMessage || "La date de fin ne peut pas être antérieure à la date de début."
        });
        form._dateRangeController = controller;
    });
}