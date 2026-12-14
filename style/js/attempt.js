(function () {
  var form = document.querySelector('.attempt-form');
  if (!form) return;

  var squares = Array.prototype.slice.call(document.querySelectorAll('.qnav-square'));
  var answeredBadge = document.getElementById('q-answered-count');

  function findQuestionElements(qid) {
    var prefix = 'q[' + qid + ']';
    var els = [];
    for (var i = 0; i < form.elements.length; i++) {
      var el = form.elements[i];
      if (el.name && el.name.indexOf(prefix) === 0) els.push(el);
    }
    return els;
  }

  function isAnswered(qid) {
    var els = findQuestionElements(qid);
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (el.type === 'radio' || el.type === 'checkbox') {
        if (el.checked) return true;
      } else if (el.value && String(el.value).trim() !== '') {
        return true;
      }
    }
    return false;
  }

  function updateSquares() {
    var answeredCount = 0;
    squares.forEach(function (sq) {
      var on = isAnswered(sq.dataset.qid);
      sq.classList.toggle('qnav-on', on);
      sq.setAttribute('aria-pressed', on ? 'true' : 'false');
      if (on) answeredCount++;
    });
    if (answeredBadge) answeredBadge.textContent = answeredCount;
  }

  squares.forEach(function (sq) {
    sq.addEventListener('click', function () {
      var target = document.getElementById('q-' + sq.dataset.qid);
      if (!target) return;
      document.querySelectorAll('.question-attempt.q-focus').forEach(function (el) { el.classList.remove('q-focus'); });
      target.classList.add('q-focus');
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  form.addEventListener('change', updateSquares);
  form.addEventListener('input', updateSquares);
  updateSquares();

  // Таймер
  var limit = parseInt(form.dataset.limit || '0', 10);
  var badge = document.getElementById('timer-badge');
  if (limit > 0 && badge) {
    var start = parseInt(form.dataset.start || '0', 10);
    if (start > 0) {
      var end = start + limit * 60;
      var remainingEl = document.getElementById('timer-remaining');
      var tick = function () {
        var left = end - Math.floor(Date.now() / 1000);
        if (left <= 0) {
          if (badge) { badge.classList.add('timer-badge-low'); }
          if (remainingEl) remainingEl.textContent = '00:00';
          form.submit();
          return;
        }
        var m = Math.floor(left / 60), s = left % 60;
        if (remainingEl) remainingEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        if (left <= 60) badge.classList.add('timer-badge-low');
        else badge.classList.remove('timer-badge-low');
      };
      tick();
      setInterval(tick, 1000);
    }
  }
})();
