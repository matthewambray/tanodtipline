/**
 * public/js/dashboard.js
 * ------------------------------------------------------------------
 * Draws the security dashboard (section 13) and refreshes it every 60 s.
 *
 * SAFETY RULE: log rows contain text an ATTACKER typed (usernames,
 * browser strings). So this file never uses innerHTML for data. Every
 * value goes in through textContent, which treats it as plain text even
 * if it looks like <script>.
 * ------------------------------------------------------------------
 */
(function () {
  'use strict';

  var root = document.getElementById('dashboard');
  if (!root) return;

  function el(tag, text, cls) {
    var n = document.createElement(tag);
    if (text !== undefined && text !== null) n.textContent = String(text);
    if (cls) n.className = cls;
    return n;
  }

  function fillBody(tableId, rows, columns, emptyText) {
    var body = document.querySelector('#' + tableId + ' tbody');
    body.textContent = '';
    if (!rows.length) {
      var tr = el('tr');
      var td = el('td', emptyText, 'empty');
      td.colSpan = columns;
      tr.appendChild(td);
      body.appendChild(tr);
    }
    return body;
  }

  // One line that answers "do I need to look closer?" from the same numbers.
  function renderStatus(s, flags) {
    var box = document.getElementById('dash-status');
    var high = flags.filter(function (f) { return String(f.severity).toLowerCase() === 'high'; }).length;
    var issues = [];
    if (s.ips_blocked > 0) issues.push(s.ips_blocked + (s.ips_blocked === 1 ? ' network is' : ' networks are') + ' blocked right now');
    if (s.locked_now > 0) issues.push(s.locked_now + (s.locked_now === 1 ? ' account is' : ' accounts are') + ' locked right now');
    if (high > 0) issues.push(high + ' high-severity ' + (high === 1 ? 'flag' : 'flags') + ' from the monitoring script');
    box.textContent = '';
    box.className = 'dash-status ' + (issues.length ? 'dash-status-alert' : 'dash-status-ok');
    box.appendChild(el('strong', issues.length ? 'Needs a look' : 'All quiet'));
    box.appendChild(el('span', issues.length ? issues.join('; ') + '.' : 'No account is locked, no network is blocked and there are no high-severity flags.'));
  }

  function eventTone(type) {
    var t = String(type);
    if (/FAIL|DENIED|BLOCK|LOCK|REJECT|EXPIRED/.test(t)) return 'ev ev-bad';
    if (/SUCCESS|SENT|SUBMITTED|CHANGED|RESET|REGISTER/.test(t)) return 'ev ev-ok';
    return 'ev ev-info';
  }

  function renderCards(s) {
    var items = [
      ['Successful log-ins', s.logins_ok, ''],
      ['Failed log-ins', s.logins_failed, s.logins_failed > 0 ? 'warn' : ''],
      ['Accounts locked now', s.locked_now, s.locked_now > 0 ? 'warn' : ''],
      ['IPs blocked now', s.ips_blocked, s.ips_blocked > 0 ? 'bad' : ''],
      ['OTPs sent', s.otp_sent, ''],
      ['OTPs failed', s.otp_failed, s.otp_failed > 0 ? 'warn' : ''],
      ['Alert emails sent', s.alerts_sent, '']
    ];
    var box = document.getElementById('dash-cards');
    box.textContent = '';
    items.forEach(function (it) {
      var c = el('div', null, 'stat ' + it[2]);
      c.appendChild(el('div', it[1], 'stat-number'));
      c.appendChild(el('div', it[0], 'stat-label'));
      box.appendChild(c);
    });
  }

  // Bar chart in plain SVG. Built with createElementNS, no markup strings.
  function renderChart(hourly) {
    var NS = 'http://www.w3.org/2000/svg';
    var box = document.getElementById('dash-chart');
    box.textContent = '';
    var W = 720, H = 220, L = 34, B = 26, T = 10;
    var max = Math.max(1, Math.max.apply(null, hourly.map(function (h) { return h.count; })));
    var svg = document.createElementNS(NS, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
    svg.setAttribute('role', 'img');
    var total = hourly.reduce(function (a, h) { return a + h.count; }, 0);
    svg.setAttribute('aria-label', total + ' failed log-ins in the last 24 hours');

    function add(name, attrs, text) {
      var n = document.createElementNS(NS, name);
      Object.keys(attrs).forEach(function (k) { n.setAttribute(k, attrs[k]); });
      if (text !== undefined) n.textContent = text;
      svg.appendChild(n);
      return n;
    }

    add('line', { x1: L, y1: H - B, x2: W, y2: H - B, 'class': 'axis' });
    add('text', { x: L - 6, y: T + 8, 'text-anchor': 'end', 'class': 'tick' }, max);
    add('text', { x: L - 6, y: H - B, 'text-anchor': 'end', 'class': 'tick' }, 0);

    var slot = (W - L) / hourly.length;
    hourly.forEach(function (h, i) {
      var bh = Math.round((H - B - T) * h.count / max);
      var x = L + i * slot + 3;
      var bar = add('rect', { x: x, y: H - B - bh, width: slot - 6, height: bh, 'class': 'bar' });
      var tip = document.createElementNS(NS, 'title');
      tip.textContent = h.label + ' - ' + h.count + ' failed';
      bar.appendChild(tip);
      if (i % 3 === 0) {
        add('text', { x: x + (slot - 6) / 2, y: H - 8, 'text-anchor': 'middle', 'class': 'tick' }, h.label);
      }
    });
    box.appendChild(svg);
  }

  function renderIps(rows) {
    var body = fillBody('dash-ips', rows, 3, 'No failed log-ins in the last 24 hours.');
    rows.forEach(function (r) {
      var tr = el('tr');
      tr.appendChild(el('td', r.ip));
      tr.appendChild(el('td', r.count));
      tr.appendChild(el('td', r.blocked ? 'Blocked' : 'No', r.blocked ? 'pill bad' : 'pill'));
      body.appendChild(tr);
    });
  }

  function renderFlags(rows) {
    var body = fillBody('dash-flags', rows, 5, 'No flags yet. Run scripts/monitor.php.');
    rows.forEach(function (r) {
      var tr = el('tr');
      tr.appendChild(el('td', r.severity, 'pill sev-' + String(r.severity).toLowerCase().replace(/[^a-z]/g, '')));
      tr.appendChild(el('td', r.pattern));
      tr.appendChild(el('td', r.target));
      tr.appendChild(el('td', r.details));
      tr.appendChild(el('td', r.date));
      body.appendChild(tr);
    });
  }

  // "Mozilla/5.0 (Windows NT 10.0 ...) Chrome/158 ... Edg/158" -> "Edge on Windows"
  function shortBrowser(ua) {
    ua = String(ua || '');
    if (!ua) return '';
    var b = /Edg\//.test(ua) ? 'Edge' : /OPR\//.test(ua) ? 'Opera' : /Firefox\//.test(ua) ? 'Firefox'
          : /Chrome\//.test(ua) ? 'Chrome' : /Safari\//.test(ua) ? 'Safari' : '';
    var o = /Windows/.test(ua) ? 'Windows' : /Android/.test(ua) ? 'Android' : /iPhone|iPad/.test(ua) ? 'iOS'
          : /Mac OS X/.test(ua) ? 'Mac' : /Linux/.test(ua) ? 'Linux' : '';
    if (b && o) return b + ' on ' + o;
    if (b || o) return b || o;
    return ua.length > 28 ? ua.slice(0, 28) + '...' : ua;
  }

  function renderEvents(rows) {
    var body = fillBody('dash-events', rows, 4, 'No events match.');
    var lastDay = null;
    rows.forEach(function (r) {
      // r.time looks like "Nov 23, 11:23:55 AM": the day becomes a heading row.
      var t = String(r.time || '');
      var cut = t.indexOf(', ');
      var day = cut > -1 ? t.slice(0, cut) : '';
      var clock = cut > -1 ? t.slice(cut + 2) : t;
      if (day && day !== lastDay) {
        var h = el('tr', null, 'day-row');
        var hd = el('td', day);
        hd.colSpan = 4;
        h.appendChild(hd);
        body.appendChild(h);
        lastDay = day;
      }
      var tr = el('tr');
      tr.appendChild(el('td', clock, 'ev-time'));

      var tdType = el('td');
      tdType.appendChild(el('span', r.type, eventTone(r.type)));
      tr.appendChild(tdType);

      var who = el('td', null, 'ev-who');
      who.appendChild(el('strong', r.username ? r.username : '(no username)', r.username ? '' : 'muted'));
      var meta = [r.ip, shortBrowser(r.browser)].filter(Boolean).join(' \u00b7 ');
      if (meta) who.appendChild(el('span', meta, 'ev-meta'));
      who.setAttribute('title', (r.user_id ? 'User ID ' + r.user_id + '\n' : '') + String(r.browser || ''));
      tr.appendChild(who);

      var det = String(r.details || '').split('; ').join(' \u00b7 ');
      tr.appendChild(el('td', det, 'ev-details'));
      body.appendChild(tr);
    });
  }

  function render(data) {
    renderStatus(data.summary, data.flags);
    renderCards(data.summary);
    renderChart(data.hourly);
    renderIps(data.top_ips);
    renderFlags(data.flags);
    renderEvents(data.events);
    document.getElementById('dash-updated').textContent = 'Updated ' + data.generated;
  }

  try {
    render(JSON.parse(root.dataset.snapshot));
  } catch (e) {
    document.getElementById('dash-updated').textContent = 'Could not draw the dashboard.';
  }

  // Refresh every 60 seconds with the same filters currently in the address bar.
  function refresh() {
    fetch('dashboard-data.php' + window.location.search, { credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) {
        if (r.status === 401 || r.status === 403) { window.location.href = 'login.php'; return null; }
        return r.ok ? r.json() : null;
      })
      .then(function (d) { if (d) render(d); })
      .catch(function () { /* keep the old numbers; try again next minute */ });
  }
  setInterval(refresh, 60000);
})();
