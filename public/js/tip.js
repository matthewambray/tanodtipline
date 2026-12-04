/**
 * public/js/tip.js
 * ------------------------------------------------------------------
 * Convenience only: a live character counter and the same checks the
 * server makes, shown under each field before the form is sent. The
 * SERVER repeats every check (php/validation.php), so deleting or
 * editing this file only removes the early warning, not the protection.
 * ------------------------------------------------------------------
 */
(function () {
  'use strict';
  var form = document.getElementById('form-tip');
  if (!form) return;

  var d = form.dataset;
  var descMin = parseInt(d.descMin, 10), descMax = parseInt(d.descMax, 10);
  var locMin = parseInt(d.locMin, 10), locMax = parseInt(d.locMax, 10);

  var desc = document.getElementById('description');
  var count = document.getElementById('desc-count');
  desc.addEventListener('input', function () { count.textContent = String(desc.value.length); });

  function msgFor(input) {
    return input.parentNode.querySelector('.error-msg');
  }
  function show(input, text) {
    var m = msgFor(input);
    m.textContent = text;
    m.classList.toggle('show', text !== '');
    input.classList.toggle('field-invalid', text !== '');
    return text === '';
  }

  var rules = {
    category: function (v) { return v === '' ? 'Please select a valid category.' : ''; },
    incident_date: function (v, el) {
      if (v === '') return 'Incident date is not valid.';
      if (el.max && v > el.max) return 'Incident date cannot be in the future.';
      if (el.min && v < el.min) return 'Incident date cannot be more than 1 year ago.';
      return '';
    },
    location: function (v) {
      v = v.trim();
      if (v === '') return 'Location details are required.';
      if (!/^[\p{L}\p{N} ,.\-'#\/]+$/u.test(v)) return "Location details may contain letters, numbers, spaces and , . - ' # / only.";
      if (v.length < locMin || v.length > locMax) return 'Location details must be between ' + locMin + ' and ' + locMax + ' characters.';
      return '';
    },
    description: function (v) {
      v = v.trim();
      if (v === '') return 'Please describe what happened.';
      if (v.length < descMin || v.length > descMax) return 'Description must be between ' + descMin + ' and ' + descMax + ' characters.';
      return '';
    }
  };

  Object.keys(rules).forEach(function (name) {
    var el = form.elements[name];
    el.addEventListener('blur', function () { show(el, rules[name](el.value, el)); });
  });

  form.addEventListener('submit', function (e) {
    var ok = true;
    Object.keys(rules).forEach(function (name) {
      var el = form.elements[name];
      if (!show(el, rules[name](el.value, el))) ok = false;
    });
    if (!ok) e.preventDefault();
  });
})();
