document.addEventListener('DOMContentLoaded', function () {
  var enableCheckbox = document.getElementById('binlate-enabled');
  var fallingCheckbox = document.getElementById('binlate-enable-falling');
  var decorationsCheckbox = document.getElementById('binlate-enable-decorations');
  var rangeInput = document.getElementById('binlate-count');
  var rangeValue = document.getElementById('binlate-count-label');
  var effectSelect = document.getElementById('binlate-effect');
  var windCheckbox = document.getElementById('binlate-wind');
  var fallingTable = document.getElementById('binlate-falling-options');
  var decorationTable = document.getElementById('binlate-decoration-options');

  if (rangeInput && rangeValue) {
    rangeValue.textContent = rangeInput.value;
    rangeInput.addEventListener('input', function () {
      rangeValue.textContent = this.value;
    });
  }

  function syncUi() {
    var masterOn = !enableCheckbox || enableCheckbox.checked;
    var fallingOn = masterOn && (!fallingCheckbox || fallingCheckbox.checked);
    var decorationsOn = masterOn && (!decorationsCheckbox || decorationsCheckbox.checked);

    [fallingCheckbox, decorationsCheckbox].filter(Boolean).forEach(function (el) {
      el.disabled = !masterOn;
      // The unchecked fallback must be omitted with its disabled checkbox.
      var hidden = el.previousElementSibling;
      if (hidden && hidden.type === 'hidden' && hidden.name === el.name) {
        hidden.disabled = !masterOn;
      }
    });

    if (fallingTable) {
      fallingTable.classList.toggle('is-disabled', !fallingOn);
      fallingTable.querySelectorAll('input, select').forEach(function (el) {
        el.disabled = !fallingOn;
      });
    }

    if (decorationTable) {
      decorationTable.classList.toggle('is-disabled', !decorationsOn);
      decorationTable.querySelectorAll('input').forEach(function (el) {
        el.disabled = !decorationsOn;
      });
    }

    // Count/wind apply to all engines after F1 — keep enabled when falling is on.
    if (rangeInput) rangeInput.disabled = !fallingOn;
    if (effectSelect) effectSelect.disabled = !fallingOn;
    if (windCheckbox) windCheckbox.disabled = !fallingOn;
  }

  [enableCheckbox, fallingCheckbox, decorationsCheckbox, effectSelect]
    .filter(Boolean)
    .forEach(function (el) {
      el.addEventListener('change', syncUi);
    });

  syncUi();
});
